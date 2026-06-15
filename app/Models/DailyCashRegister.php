<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyCashRegister extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'register_date',
        'opening_balance',
        'total_income',
        'total_expenses',
        'closing_balance',
        'cash_in_hand',
        'notes',
        'is_closed',
        'closed_at',
    ];

    protected $attributes = [
        'is_closed' => false,
        'opening_balance' => 0.00,
        'total_income' => 0.00,
        'total_expenses' => 0.00,
        'closing_balance' => 0.00,
        'cash_in_hand' => 0.00,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'register_date' => 'date',
            'opening_balance' => 'decimal:2',
            'total_income' => 'decimal:2',
            'total_expenses' => 'decimal:2',
            'closing_balance' => 'decimal:2',
            'cash_in_hand' => 'decimal:2',
            'is_closed' => 'boolean',
            'closed_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForToday(Builder $query): Builder
    {
        return $query->whereDate('register_date', today());
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_closed', false);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('is_closed', true);
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * Recalculate totals from transactions for the register's date.
     */
    public function recalculate(): void
    {
        $doctorId = $this->doctor_id;
        $date = $this->register_date->toDateString();

        $income = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'income')
            ->sum('amount');

        $expenses = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'expense')
            ->sum('amount');

        $refunds = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'refund')
            ->sum('amount');

        $cashIncome = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'income')
            ->where('payment_method', 'cash')
            ->sum('amount');

        $cashExpenses = Transaction::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereDate('transaction_date', $date)
            ->where('type', 'expense')
            ->where('payment_method', 'cash')
            ->sum('amount');

        $this->update([
            'total_income' => (float) $income - (float) $refunds,
            'total_expenses' => (float) $expenses,
            'closing_balance' => (float) $this->opening_balance + (float) $income - (float) $refunds - (float) $expenses,
            'cash_in_hand' => (float) $this->opening_balance + (float) $cashIncome - (float) $cashExpenses,
        ]);
    }

    /**
     * Close the register for the day.
     */
    public function close(): void
    {
        $this->recalculate();
        $this->update([
            'is_closed' => true,
            'closed_at' => now(),
        ]);
    }

    public function getNetProfitAttribute(): float
    {
        return (float) $this->total_income - (float) $this->total_expenses;
    }
}
