<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClinicSale extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'patient_id',
        'invoice_number',
        'total_amount',
        'discount',
        'paid_amount',
        'notes',
        'sold_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'sold_at' => 'datetime',
        ];
    }

    /**
     * Auto-generate a unique invoice number on creation.
     */
    protected static function booted(): void
    {
        static::creating(function (self $sale) {
            if (empty($sale->invoice_number)) {
                $sale->invoice_number = self::generateInvoiceNumber();
            }
        });
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.date('Ym').'-';
        $last = self::withoutGlobalScopes()
            ->where('invoice_number', 'LIKE', $prefix.'%')
            ->orderByDesc('id')
            ->value('invoice_number');

        $nextSeq = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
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
        return $this->belongsTo(Patient::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ClinicSaleItem::class, 'sale_id');
    }

    // ──────────────────────────────────────────
    // Scopes & Helpers
    // ──────────────────────────────────────────

    public function scopeForPeriod(Builder $query, string $period): Builder
    {
        return match ($period) {
            'today' => $query->whereDate('sold_at', today()),
            'week' => $query->whereBetween('sold_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('sold_at', now()->month)->whereYear('sold_at', now()->year),
            default => $query,
        };
    }

    public function getNetAmountAttribute(): float
    {
        return (float) $this->total_amount - (float) $this->discount;
    }

    public function getChangeAttribute(): float
    {
        return max(0, (float) $this->paid_amount - $this->net_amount);
    }
}
