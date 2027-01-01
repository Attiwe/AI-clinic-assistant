<?php

namespace App\Models;

use App\Enums\Oncology\RecistResponse;
use App\Enums\Oncology\TreatmentIntent;
use App\Enums\Oncology\TreatmentModality;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OncologyTreatmentPlan extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'oncology_profile_id',
        'protocol_id',
        'plan_name',
        'modality',
        'intent',
        'line_of_therapy',
        'status',
        'start_date',
        'expected_end_date',
        'actual_end_date',
        'total_cycles',
        'cycle_length_days',
        'prescribed_drugs',
        'reference_weight_kg',
        'reference_bsa_m2',
        'radiotherapy_site',
        'radiotherapy_total_dose_gy',
        'radiotherapy_fractions',
        'radiotherapy_daily_dose_gy',
        'radiotherapy_technique',
        'response_status',
        'response_notes',
        'discontinuation_reason',
        'clinical_notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'modality' => TreatmentModality::class,
            'intent' => TreatmentIntent::class,
            'response_status' => RecistResponse::class,
            'start_date' => 'date',
            'expected_end_date' => 'date',
            'actual_end_date' => 'date',
            'total_cycles' => 'integer',
            'cycle_length_days' => 'integer',
            'prescribed_drugs' => 'array',
            'reference_weight_kg' => 'decimal:2',
            'reference_bsa_m2' => 'decimal:3',
            'radiotherapy_total_dose_gy' => 'decimal:2',
            'radiotherapy_fractions' => 'integer',
            'radiotherapy_daily_dose_gy' => 'decimal:2',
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

    public function profile(): BelongsTo
    {
        return $this->belongsTo(OncologyProfile::class, 'oncology_profile_id');
    }

    public function protocol(): BelongsTo
    {
        return $this->belongsTo(OncologyProtocol::class, 'protocol_id');
    }

    public function cycles(): HasMany
    {
        return $this->hasMany(OncologyTreatmentCycle::class, 'treatment_plan_id')
            ->orderBy('cycle_number')
            ->orderBy('session_number');
    }

    public function adverseEvents(): HasMany
    {
        return $this->hasMany(OncologyAdverseEvent::class, 'treatment_plan_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'planned' => 'مخططة',
            'active' => 'نشطة',
            'on_hold' => 'موقوفة مؤقتاً',
            'completed' => 'مكتملة',
            'discontinued' => 'متوقفة',
            default => $this->status ?? '—',
        };
    }
}
