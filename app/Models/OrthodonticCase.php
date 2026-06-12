<?php

namespace App\Models;

use App\Enums\BraceType;
use App\Enums\OrthodonticCaseStatus;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrthodonticCase extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'brace_type',
        'status',
        'start_date',
        'estimated_duration_months',
        'total_amount',
        'paid_amount',
        'notes',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'brace_type' => BraceType::class,
            'status' => OrthodonticCaseStatus::class,
            'start_date' => 'date',
            'estimated_duration_months' => 'integer',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    // Relationships
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(OrthodonticSession::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(OrthodonticPayment::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(OrthodonticPhoto::class);
    }

    // Helper attributes/methods
    public function getRemainingAmountAttribute(): float
    {
        return max(0.0, (float) $this->total_amount - (float) $this->paid_amount);
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->total_amount <= 0) {
            return 0;
        }

        return (int) round(($this->paid_amount / $this->total_amount) * 100);
    }
}
