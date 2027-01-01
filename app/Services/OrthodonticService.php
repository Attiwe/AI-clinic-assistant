<?php

namespace App\Services;

use App\Enums\BraceType;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\OrthodonticSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrthodonticService
{
    public function __construct(protected AccountingService $accountingService) {}

    /**
     * Register a new payment and its accounting entry atomically.
     */
    public function recordPayment(OrthodonticCase $case, array $data): OrthodonticPayment
    {
        return DB::transaction(function () use ($case, $data) {
            $locked = OrthodonticCase::whereKey($case->id)->lockForUpdate()->firstOrFail();
            $this->ensureWithinRemaining($locked, (float) $data['amount']);

            $payment = OrthodonticPayment::create(array_merge($data, [
                'orthodontic_case_id' => $locked->id,
                'branch_id' => $locked->branch_id,
                'status' => 'paid',
            ]));

            $this->accountingService->recordOrthodonticPayment($payment);
            $this->recalculatePaidAmount($locked);
            $this->rebalancePendingInstallments($locked);

            return $payment;
        });
    }

    /**
     * Settle a pending installment exactly once.
     */
    public function payInstallment(OrthodonticCase $case, OrthodonticPayment $payment, array $data): void
    {
        DB::transaction(function () use ($case, $payment, $data) {
            $locked = OrthodonticCase::whereKey($case->id)->lockForUpdate()->firstOrFail();
            $installment = OrthodonticPayment::whereKey($payment->id)->lockForUpdate()->first();

            if (! $installment || $installment->status !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'هذا القسط تم سداده أو إلغاؤه بالفعل.']);
            }

            $this->ensureWithinRemaining($locked, (float) $installment->amount);

            $installment->update([
                'status' => 'paid',
                'payment_date' => $data['payment_date'],
                'payment_method' => $data['payment_method'],
            ]);

            $this->accountingService->recordOrthodonticPayment($installment);
            $this->recalculatePaidAmount($locked);
        });
    }

    /**
     * Trim the oldest pending installments so the schedule never exceeds the remaining balance.
     */
    public function rebalancePendingInstallments(OrthodonticCase $case): void
    {
        $pending = $case->payments()->pending()->orderBy('due_date')->orderBy('id')->get();
        // Work in piasters to avoid floating point drift.
        $excess = (int) round(($pending->sum('amount') - $case->remaining_amount) * 100);

        foreach ($pending as $installment) {
            if ($excess <= 0) {
                break;
            }

            $amount = (int) round($installment->amount * 100);

            if ($amount <= $excess) {
                $installment->delete();
            } else {
                $installment->update(['amount' => ($amount - $excess) / 100]);
            }

            $excess -= $amount;
        }
    }

    protected function ensureWithinRemaining(OrthodonticCase $case, float $amount): void
    {
        if (round($amount, 2) > round($case->remaining_amount, 2)) {
            throw ValidationException::withMessages([
                'amount' => 'المبلغ المدخل يتجاوز المتبقي من قيمة العلاج ('.number_format($case->remaining_amount, 2).' ج.م).',
            ]);
        }
    }

    /**
     * Get Orthodontics Dashboard statistics and data.
     */
    public function getDashboardStats(int $doctorId, int $branchId): array
    {
        // Stats — scoped to doctor and branch
        $caseBase = OrthodonticCase::where('doctor_id', $doctorId)->where('branch_id', $branchId);

        $activeCases = (clone $caseBase)->where('status', 'active')->count();

        $monthlyRevenue = OrthodonticPayment::paid()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $totalOutstanding = (clone $caseBase)->sum('total_amount') - (clone $caseBase)->sum('paid_amount');

        $overdueInstallmentsCount = OrthodonticPayment::overdue()
            ->whereHas('case')
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->count();

        // Distribution by Brace Type
        $braceStats = [
            'metal' => (clone $caseBase)->where('brace_type', BraceType::Metal)->count(),
            'ceramic' => (clone $caseBase)->where('brace_type', BraceType::Ceramic)->count(),
            'clear_aligners' => (clone $caseBase)->where('brace_type', BraceType::ClearAligners)->count(),
        ];

        // Recent cases
        $recentCases = (clone $caseBase)->with(['patient', 'branch'])
            ->latest()
            ->take(5)
            ->get();

        // Overdue payments
        $overduePayments = OrthodonticPayment::with(['case.patient'])
            ->overdue()
            ->whereHas('case')
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Upcoming periodic sessions
        $upcomingSessions = OrthodonticSession::with(['case.patient'])
            ->whereHas('case')
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->where('next_appointment_date', '>=', now()->toDateString())
            ->orderBy('next_appointment_date')
            ->take(5)
            ->get();

        return compact(
            'activeCases',
            'monthlyRevenue',
            'totalOutstanding',
            'overdueInstallmentsCount',
            'braceStats',
            'recentCases',
            'overduePayments',
            'upcomingSessions'
        );
    }

    /**
     * Generate installment schedule for an orthodontic case.
     *
     * @throws \InvalidArgumentException
     */
    public function generateInstallments(OrthodonticCase $case, float $installmentAmount, string $startDateStr, int $doctorId): void
    {
        $remaining = $case->remaining_amount;

        if ($remaining <= 0) {
            throw new \InvalidArgumentException('لا يوجد رصيد متبقي لتقسيطه.');
        }

        $startDate = Carbon::parse($startDateStr);

        DB::transaction(function () use ($case, $installmentAmount, $remaining, $startDate, $doctorId) {
            // Delete existing pending payments to regenerate schedule
            $case->payments()->pending()->delete();

            $balance = $remaining;
            $count = 1;

            while ($balance > 0) {
                $amountToSchedule = min($installmentAmount, $balance);

                OrthodonticPayment::create([
                    'orthodontic_case_id' => $case->id,
                    'doctor_id' => $doctorId,
                    'branch_id' => $case->branch_id,
                    'amount' => $amountToSchedule,
                    'payment_date' => null,
                    'due_date' => $startDate->copy()->addMonths($count - 1)->format('Y-m-d'),
                    'payment_method' => 'cash',
                    'status' => 'pending',
                    'notes' => "قسط شهري رقم {$count}",
                ]);

                $balance -= $amountToSchedule;
                $count++;
            }
        });
    }

    /**
     * Recalculate paid amount from registered paid payments.
     */
    public function recalculatePaidAmount(OrthodonticCase $case): void
    {
        $paidSum = $case->payments()->paid()->sum('amount');
        $case->update(['paid_amount' => $paidSum]);
    }
}
