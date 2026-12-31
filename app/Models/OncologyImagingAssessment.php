<?php

namespace App\Models;

use App\Enums\Oncology\RecistResponse;
use App\Enums\Oncology\ResponseAssessmentSystem;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OncologyImagingAssessment extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'radiology_id',
        'previous_radiology_id',
        'treatment_plan_id',
        'assessment_system',
        'recist_category',
        'deauville_score',
        'target_lesions_sum_mm',
        'baseline_sum_mm',
        'percent_change',
        'new_lesions_detected',
        'original_report_summary',
        'doctor_interpretation',
        'comparison_notes',
        'assessed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assessment_system' => ResponseAssessmentSystem::class,
            'recist_category' => RecistResponse::class,
            'deauville_score' => 'integer',
            'target_lesions_sum_mm' => 'decimal:2',
            'baseline_sum_mm' => 'decimal:2',
            'percent_change' => 'decimal:2',
            'new_lesions_detected' => 'boolean',
            'assessed_at' => 'date',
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

    public function radiology(): BelongsTo
    {
        return $this->belongsTo(Radiology::class, 'radiology_id');
    }

    public function previousRadiology(): BelongsTo
    {
        return $this->belongsTo(Radiology::class, 'previous_radiology_id');
    }

    public function treatmentPlan(): BelongsTo
    {
        return $this->belongsTo(OncologyTreatmentPlan::class, 'treatment_plan_id');
    }
}
