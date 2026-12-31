<?php

namespace App\Models;

use App\Enums\Oncology\CycleStatus;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OncologyTreatmentCycle extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'treatment_plan_id',
        'appointment_id',
        'cycle_number',
        'session_number',
        'scheduled_date',
        'actual_date',
        'status',
        'delay_days',
        'delay_reason',
        'administered_drugs',
        'radiotherapy_fraction_number',
        'radiotherapy_dose_given_gy',
        'pre_treatment_assessment',
        'clinical_notes',
        'completed_by_name',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => CycleStatus::class,
            'scheduled_date' => 'date',
            'actual_date' => 'date',
            'cycle_number' => 'integer',
            'session_number' => 'integer',
            'delay_days' => 'integer',
            'administered_drugs' => 'array',
            'radiotherapy_fraction_number' => 'integer',
            'radiotherapy_dose_given_gy' => 'decimal:2',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function treatmentPlan(): BelongsTo
    {
        return $this->belongsTo(OncologyTreatmentPlan::class, 'treatment_plan_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function labResults(): HasMany
    {
        return $this->hasMany(OncologyLabResult::class, 'treatment_cycle_id');
    }

    public function adverseEvents(): HasMany
    {
        return $this->hasMany(OncologyAdverseEvent::class, 'treatment_cycle_id');
    }
}
