<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Expense extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'category',
        'amount',
        'description',
        'expense_date',
        'recurring',
        'recurring_period',
        'receipt_path',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expense_date' => 'date',
            'recurring' => 'boolean',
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

    public function transaction(): MorphOne
    {
        return $this->morphOne(Transaction::class, 'reference');
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where('recurring', true);
    }

    public function scopeForMonth(Builder $query, int $month, int $year): Builder
    {
        return $query->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopeForToday(Builder $query): Builder
    {
        return $query->whereDate('expense_date', today());
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'rent' => 'إيجار',
        'salary' => 'رواتب',
        'supplies' => 'مستلزمات طبية',
        'equipment' => 'أجهزة ومعدات',
        'maintenance' => 'صيانة',
        'utilities' => 'مرافق (كهرباء/مياه/غاز)',
        'marketing' => 'تسويق وإعلان',
        'insurance' => 'تأمين',
        'other' => 'مصروف آخر',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function getFormattedAmountAttribute(): string
    {
        return number_format((float) $this->amount, 2).' ج.م';
    }
}
