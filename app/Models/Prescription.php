<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'appointment_id',
        'patient_id',
        'doctor_id',
        'branch_id',
        'medication_name',
        'dosage',
        'frequency',
        'duration',
        'instructions',
        'prescription_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prescription_date' => 'date',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class)->withTrashed();
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function pharmacies(): BelongsToMany
    {
        return $this->belongsToMany(Pharmacy::class, 'prescription_pharmacy')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function medicationSchedules(): HasMany
    {
        return $this->hasMany(MedicationSchedule::class);
    }

    /**
     * Calculate adherence percentage across all schedules linked to this prescription.
     */
    public function adherencePercentage(): ?float
    {
        $doses = MedicationDoseLog::whereHas('medicationSchedule', function ($query) {
            $query->where('prescription_id', $this->id);
        })
            ->where('scheduled_at', '<=', now())
            ->whereIn('status', ['taken', 'skipped', 'sent'])
            ->get();

        if ($doses->isEmpty()) {
            return null;
        }

        $taken = $doses->where('status', 'taken')->count();

        return round(($taken / $doses->count()) * 100, 1);
    }
}
