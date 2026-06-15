<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Transaction extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'patient_id',
        'type',
        'category',
        'amount',
        'payment_method',
        'reference_type',
        'reference_id',
        'description',
        'transaction_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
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

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('type', 'expense');
    }

    public function scopeRefund(Builder $query): Builder
    {
        return $query->where('type', 'refund');
    }

    public function scopeForPeriod(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('transaction_date', [$from, $to]);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopeForMonth(Builder $query, int $month, int $year): Builder
    {
        return $query->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year);
    }

    public function scopeForToday(Builder $query): Builder
    {
        return $query->whereDate('transaction_date', today());
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * @var array<string, string>
     */
    public const INCOME_CATEGORIES = [
        'appointment_fee' => 'كشف طبي',
        'medicine_sale' => 'بيع أدوية',
        'orthodontic_payment' => 'قسط تقويم',
        'other_income' => 'إيراد آخر',
    ];

    /**
     * @var array<string, string>
     */
    public const EXPENSE_CATEGORIES = [
        'rent' => 'إيجار',
        'salary' => 'رواتب',
        'supplies' => 'مستلزمات طبية',
        'equipment' => 'أجهزة ومعدات',
        'maintenance' => 'صيانة',
        'utilities' => 'مرافق (كهرباء/مياه/غاز)',
        'marketing' => 'تسويق وإعلان',
        'insurance' => 'تأمين',
        'other_expense' => 'مصروف آخر',
    ];

    /**
     * @var array<string, string>
     */
    public const PAYMENT_METHODS = [
        'cash' => 'نقداً',
        'card' => 'بطاقة ائتمان',
        'bank_transfer' => 'تحويل بنكي',
        'mobile_wallet' => 'محفظة إلكترونية',
    ];

    public function getCategoryLabelAttribute(): string
    {
        $allCategories = array_merge(self::INCOME_CATEGORIES, self::EXPENSE_CATEGORIES);

        return $allCategories[$this->category] ?? $this->category;
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'income' => 'إيراد',
            'expense' => 'مصروف',
            'refund' => 'إرجاع',
            default => $this->type,
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method ?? 'نقداً';
    }

    public function getFormattedAmountAttribute(): string
    {
        $prefix = $this->type === 'expense' ? '-' : '+';

        return $prefix.' '.number_format((float) $this->amount, 2).' ج.م';
    }
}
