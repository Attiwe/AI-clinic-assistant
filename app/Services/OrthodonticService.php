<?php

namespace App\Services;

use App\Enums\BraceType;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\OrthodonticSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrthodonticService
{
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
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Upcoming periodic sessions
        $upcomingSessions = OrthodonticSession::with(['case.patient'])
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
