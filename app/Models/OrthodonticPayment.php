<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrthodonticPayment extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'orthodontic_case_id',
        'doctor_id',
        'branch_id',
        'amount',
        'payment_date',
        'due_date',
        'payment_method',
        'status',
        'notes',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'due_date' => 'date',
        ];
    }

    // Relationships
    public function case(): BelongsTo
    {
        return $this->belongsTo(OrthodonticCase::class, 'orthodontic_case_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    // Scopes
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'paid');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', 'pending')
            ->where('due_date', '<', now()->startOfDay());
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cash' => 'نقداً',
            'card' => 'بطاقة ائتمان',
            'bank_transfer' => 'تحويل بنكي',
            default => $this->payment_method ?: 'نقداً',
        };
    }
}
