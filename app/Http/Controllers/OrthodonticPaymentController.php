<?php

namespace App\Http\Controllers;

use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\Transaction;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrthodonticPaymentController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Store a manual payment.
     */
    public function store(Request $request, OrthodonticCase $case): RedirectResponse
    {
        abort_unless($case->doctor_id === auth()->id(), 403);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ]);

        $amount = (float) $validated['amount'];

        if ($amount > $case->remaining_amount) {
            return back()->withErrors(['amount' => 'المبلغ المدخل يتجاوز المتبقي من قيمة العلاج ('.number_format($case->remaining_amount, 2).' ج.م).'])->withInput();
        }

        DB::transaction(function () use ($case, $validated) {
            OrthodonticPayment::create(array_merge($validated, [
                'orthodontic_case_id' => $case->id,
                'doctor_id' => auth()->id(),
                'branch_id' => $case->branch_id,
                'status' => 'paid',
            ]));

            $this->recalculatePaidAmount($case);
        });

        // Record in accounting
        $payment = $case->payments()->latest()->first();
        if ($payment) {
            $this->accountingService->recordOrthodonticPayment($payment);
        }

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم تسجيل الدفعة المالية بنجاح.');
    }

    /**
     * Mark a pending installment as paid.
     */
    public function pay(Request $request, OrthodonticCase $case, OrthodonticPayment $payment): RedirectResponse
    {
        abort_unless($case->doctor_id === auth()->id(), 403);
        abort_unless($payment->orthodontic_case_id === $case->id, 404);

        $validated = $request->validate([
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($case, $payment, $validated) {
            $payment->update([
                'status' => 'paid',
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
            ]);

            $this->recalculatePaidAmount($case);
        });

        // Record in accounting
        $this->accountingService->recordOrthodonticPayment($payment->fresh());

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم سداد القسط بنجاح.');
    }

    /**
     * Delete a payment record.
     */
    public function destroy(OrthodonticCase $case, OrthodonticPayment $payment): RedirectResponse
    {
        abort_unless($case->doctor_id === auth()->id(), 403);
        abort_unless($payment->orthodontic_case_id === $case->id, 404);

        DB::transaction(function () use ($case, $payment) {
            // Reverse in accounting
            $transaction = Transaction::withoutGlobalScopes()
                ->where('reference_type', OrthodonticPayment::class)
                ->where('reference_id', $payment->id)
                ->first();
            if ($transaction) {
                $this->accountingService->reverseTransaction($transaction);
            }

            $payment->delete();
            $this->recalculatePaidAmount($case);
        });

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم حذف الدفعة وإعادة حساب الرصيد بنجاح.');
    }

    /**
     * Recalculate paid amount from registered paid payments.
     */
    protected function recalculatePaidAmount(OrthodonticCase $case): void
    {
        $paidSum = $case->payments()->paid()->sum('amount');
        $case->update(['paid_amount' => $paidSum]);
    }
}
