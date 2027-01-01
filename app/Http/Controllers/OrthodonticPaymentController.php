<?php

namespace App\Http\Controllers;

use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\Transaction;
use App\Services\AccountingService;
use App\Services\OrthodonticService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrthodonticPaymentController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected OrthodonticService $orthodonticService
    ) {}

    /**
     * Store a manual payment.
     */
    public function store(Request $request, OrthodonticCase $case): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->orthodonticService->recordPayment($case, array_merge($validated, [
            'doctor_id' => current_actor_doctor_id(),
        ]));

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم تسجيل الدفعة المالية بنجاح.');
    }

    /**
     * Mark a pending installment as paid.
     */
    public function pay(Request $request, OrthodonticCase $case, OrthodonticPayment $payment): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);
        abort_unless($payment->orthodontic_case_id === $case->id, 404);

        $validated = $request->validate([
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
        ]);

        $this->orthodonticService->payInstallment($case, $payment, $validated);

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم سداد القسط بنجاح.');
    }

    /**
     * Delete a payment record.
     */
    public function destroy(OrthodonticCase $case, OrthodonticPayment $payment): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);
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
            $this->orthodonticService->recalculatePaidAmount($case);
        });

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم حذف الدفعة وإعادة حساب الرصيد بنجاح.');
    }
}
