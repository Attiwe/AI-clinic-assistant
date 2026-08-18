<?php

namespace App\Models;

use App\Enums\DoseFrequencyType;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicationSchedule extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'branch_id',
        'prescription_id',
        'medication_name',
        'dosage',
        'instructions',
        'frequency_type',
        'dose_times',
        'specific_days',
        'interval_hours',
        'timezone',
        'starts_at',
        'ends_at',
        'is_active',
        'auto_remind',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'frequency_type' => DoseFrequencyType::class,
            'dose_times' => 'array',
            'specific_days' => 'array',
            'interval_hours' => 'integer',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_active' => 'boolean',
            'auto_remind' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function doseLogs(): HasMany
    {
        return $this->hasMany(MedicationDoseLog::class, 'medication_schedule_id');
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    /**
     * Scope to active schedules that haven't ended yet.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('starts_at', '<=', today())
            ->where(function (Builder $q) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', today());
            });
    }

    /**
     * Scope for a specific patient.
     */
    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Calculate adherence percentage for this schedule.
     */
    public function adherencePercentage(): ?float
    {
        $pastDoses = $this->doseLogs()
            ->where('scheduled_at', '<=', now())
            ->whereIn('status', ['taken', 'skipped', 'sent'])
            ->get();

        if ($pastDoses->isEmpty()) {
            return null;
        }

        $takenCount = $pastDoses->where('status', 'taken')->count();

        return round(($takenCount / $pastDoses->count()) * 100, 1);
    }
}
