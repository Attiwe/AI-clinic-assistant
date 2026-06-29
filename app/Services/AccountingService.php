<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\ClinicSale;
use App\Models\DailyCashRegister;
use App\Models\Expense;
use App\Models\OrthodonticPayment;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    /**
     * Record a payment for an appointment (consultation fee).
     */
    public function recordAppointmentPayment(Appointment $appointment, float $amount, string $method = 'cash'): Transaction
    {
        return DB::transaction(function () use ($appointment, $amount, $method) {
            $appointment->update([
                'paid_amount' => $amount,
                'payment_method' => $method,
                'payment_status' => $amount >= (float) ($appointment->fee ?? 0) ? 'paid' : 'partial',
            ]);

            return Transaction::create([
                'doctor_id' => $appointment->doctor_id,
                'branch_id' => $appointment->branch_id,
                'patient_id' => $appointment->patient_id,
                'type' => 'income',
                'category' => 'appointment_fee',
                'amount' => $amount,
                'payment_method' => $method,
                'reference_type' => Appointment::class,
                'reference_id' => $appointment->id,
                'description' => 'كشف طبي — '.$appointment->patient?->name,
                'transaction_date' => now()->toDateString(),
            ]);
        });
    }

    /**
     * Record income from a clinic sale (medicine sales).
     */
    public function recordSaleIncome(ClinicSale $sale): Transaction
    {
        $netAmount = (float) $sale->total_amount - (float) $sale->discount;

        return Transaction::create([
            'doctor_id' => $sale->doctor_id,
            'branch_id' => $sale->branch_id,
            'patient_id' => $sale->patient_id,
            'type' => 'income',
            'category' => 'medicine_sale',
            'amount' => $netAmount,
            'payment_method' => 'cash',
            'reference_type' => ClinicSale::class,
            'reference_id' => $sale->id,
            'description' => 'مبيعات أدوية — فاتورة '.$sale->invoice_number,
            'transaction_date' => $sale->sold_at?->toDateString() ?? now()->toDateString(),
        ]);
    }

    /**
     * Record income from an orthodontic payment.
     */
    public function recordOrthodonticPayment(OrthodonticPayment $payment): Transaction
    {
        return Transaction::create([
            'doctor_id' => $payment->doctor_id,
            'branch_id' => $payment->branch_id,
            'patient_id' => $payment->case?->patient_id,
            'type' => 'income',
            'category' => 'orthodontic_payment',
            'amount' => (float) $payment->amount,
            'payment_method' => $payment->payment_method ?? 'cash',
            'reference_type' => OrthodonticPayment::class,
            'reference_id' => $payment->id,
            'description' => 'قسط تقويم أسنان',
            'transaction_date' => $payment->payment_date?->toDateString() ?? now()->toDateString(),
        ]);
    }

    /**
     * Record an expense and its corresponding transaction.
     *
     * @param  array{doctor_id: int, branch_id?: int, category: string, amount: float, description?: string, expense_date: string, recurring?: bool, recurring_period?: string, receipt_path?: string, payment_method?: string}  $data
     */
    public function recordExpense(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $expense = Expense::create([
                'doctor_id' => $data['doctor_id'],
                'branch_id' => $data['branch_id'] ?? current_branch_id(),
                'category' => $data['category'],
                'amount' => $data['amount'],
                'description' => $data['description'] ?? null,
                'expense_date' => $data['expense_date'],
                'recurring' => $data['recurring'] ?? false,
                'recurring_period' => $data['recurring_period'] ?? null,
                'receipt_path' => $data['receipt_path'] ?? null,
            ]);

            return Transaction::create([
                'doctor_id' => $data['doctor_id'],
                'branch_id' => $data['branch_id'] ?? current_branch_id(),
                'patient_id' => null,
                'type' => 'expense',
                'category' => $data['category'],
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'] ?? 'cash',
                'reference_type' => Expense::class,
                'reference_id' => $expense->id,
                'description' => $data['description'] ?? Expense::CATEGORIES[$data['category']] ?? $data['category'],
                'transaction_date' => $data['expense_date'],
            ]);
        });
    }

    /**
     * Reverse a transaction (create a refund entry).
     */
    public function reverseTransaction(Transaction $transaction): Transaction
    {
        return Transaction::create([
            'doctor_id' => $transaction->doctor_id,
            'branch_id' => $transaction->branch_id,
            'patient_id' => $transaction->patient_id,
            'type' => 'refund',
            'category' => $transaction->category,
            'amount' => $transaction->amount,
            'payment_method' => $transaction->payment_method,
            'reference_type' => $transaction->reference_type,
            'reference_id' => $transaction->reference_id,
            'description' => 'إلغاء/إرجاع — '.$transaction->description,
            'transaction_date' => now()->toDateString(),
        ]);
    }

    /**
     * Get a financial summary for a given period.
     *
     * @return array{total_income: float, total_expenses: float, total_refunds: float, net_profit: float, by_category: array<string, float>, by_payment_method: array<string, float>}
     */
    public function getFinancialSummary(int $doctorId, string $from, string $to): array
    {
        $query = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereBetween('transaction_date', [$from, $to]);

        $branchId = current_branch_id();
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $totalIncome = (float) (clone $query)->where('type', 'income')->sum('amount');
        $totalExpenses = (float) (clone $query)->where('type', 'expense')->sum('amount');
        $totalRefunds = (float) (clone $query)->where('type', 'refund')->sum('amount');

        $byCategory = (clone $query)->where('type', 'income')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        $byPaymentMethod = (clone $query)->where('type', 'income')
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->toArray();

        return [
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpenses,
            'total_refunds' => $totalRefunds,
            'net_profit' => $totalIncome - $totalRefunds - $totalExpenses,
            'by_category' => $byCategory,
            'by_payment_method' => $byPaymentMethod,
        ];
    }

    /**
     * Get Profit & Loss report for a given period.
     *
     * @return array{revenue: array<string, float>, expenses: array<string, float>, total_revenue: float, total_expenses: float, net_profit: float}
     */
    public function getProfitAndLoss(int $doctorId, string $from, string $to): array
    {
        $baseQuery = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereBetween('transaction_date', [$from, $to]);

        $branchId = current_branch_id();
        if ($branchId) {
            $baseQuery->where('branch_id', $branchId);
        }

        $revenue = (clone $baseQuery)->where('type', 'income')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        $refunds = (float) (clone $baseQuery)->where('type', 'refund')->sum('amount');

        $expenses = (clone $baseQuery)->where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        $totalRevenue = array_sum($revenue) - $refunds;
        $totalExpenses = array_sum($expenses);

        return [
            'revenue' => $revenue,
            'expenses' => $expenses,
            'refunds' => $refunds,
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_profit' => $totalRevenue - $totalExpenses,
        ];
    }

    /**
     * Open or get today's daily cash register.
     */
    public function getOrCreateTodayRegister(int $doctorId): DailyCashRegister
    {
        $branchId = current_branch_id();
        $today = today()->toDateString();

        $register = DailyCashRegister::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->where('register_date', $today)
            ->first();

        if ($register) {
            return $register;
        }

        // Get yesterday's closing balance as today's opening balance
        $yesterday = DailyCashRegister::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->where('register_date', '<', $today)
            ->orderByDesc('register_date')
            ->first();

        $openingBalance = $yesterday ? (float) $yesterday->closing_balance : 0;

        return DailyCashRegister::create([
            'doctor_id' => $doctorId,
            'branch_id' => $branchId,
            'register_date' => $today,
            'opening_balance' => $openingBalance,
        ]);
    }

    /**
     * Close today's cash register.
     */
    public function closeDailyRegister(DailyCashRegister $register): DailyCashRegister
    {
        $register->close();

        return $register->fresh();
    }

    /**
     * Get daily trend data for the last N days.
     *
     * @return array<int, array{date: string, day: string, income: float, expenses: float, net: float}>
     */
    public function getDailyTrend(int $doctorId, int $days = 7): array
    {
        $startDate = now()->subDays($days - 1)->toDateString();
        $endDate = now()->toDateString();

        $branchId = current_branch_id();

        $incomeTrend = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->selectRaw('DATE(transaction_date) as date, SUM(amount) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $expenseTrend = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->selectRaw('DATE(transaction_date) as date, SUM(amount) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $trend = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->toDateString();
            $income = (float) ($incomeTrend[$dateStr] ?? 0);
            $expenses = (float) ($expenseTrend[$dateStr] ?? 0);

            $trend[] = [
                'date' => $dateStr,
                'day' => $date->translatedFormat('l'),
                'income' => $income,
                'expenses' => $expenses,
                'net' => $income - $expenses,
            ];
        }

        return $trend;
    }

    /**
     * Recalculate totals from transactions for the register's date.
     */
    public function recalculateRegister(DailyCashRegister $register): void
    {
        $doctorId = $register->doctor_id;
        $date = $register->register_date->toDateString();

        $branchId = $register->branch_id;

        $income = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'income')
            ->sum('amount');

        $expenses = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'expense')
            ->sum('amount');

        $refunds = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'refund')
            ->sum('amount');

        $cashIncome = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'income')
            ->where('payment_method', 'cash')
            ->sum('amount');

        $cashExpenses = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'expense')
            ->where('payment_method', 'cash')
            ->sum('amount');

        $register->update([
            'total_income' => (float) $income - (float) $refunds,
            'total_expenses' => (float) $expenses,
            'closing_balance' => (float) $register->opening_balance + (float) $income - (float) $refunds - (float) $expenses,
            'cash_in_hand' => (float) $register->opening_balance + (float) $cashIncome - (float) $cashExpenses,
        ]);
    }

    /**
     * Get start and end date for a given period range.
     *
     * @return array{0: string, 1: string}
     */
    public static function getDateRangeForPeriod(string $period): array
    {
        return match ($period) {
            'today' => [today()->toDateString(), today()->toDateString()],
            'week' => [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()],
            'month' => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            'year' => [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString()],
            default => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
        };
    }
}
