<?php

namespace App\Models;

use App\Enums\Oncology\TreatmentIntent;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OncologyProfile extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'allergies',
        'prior_doxorubicin_mg_m2',
        'comorbidities',
        'cancer_type',
        'primary_site',
        'icd_o_code',
        'histological_type',
        'tumor_grade',
        'laterality',
        'staging_system',
        'stage_type',
        'tnm_t',
        'tnm_n',
        'tnm_m',
        'overall_stage',
        'staging_reference',
        'diagnosis_date',
        'staging_date',
        'clinical_history',
        'has_metastasis',
        'metastasis_sites',
        'metastasis_notes',
        'ecog_score',
        'treatment_intent',
        'disease_status',
        'staging_history',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'diagnosis_date' => 'date',
            'staging_date' => 'date',
            'has_metastasis' => 'boolean',
            'metastasis_sites' => 'array',
            'staging_history' => 'array',
            'ecog_score' => 'integer',
            'treatment_intent' => TreatmentIntent::class,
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

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function pathologyReports(): HasMany
    {
        return $this->hasMany(OncologyPathologyReport::class)->latest('report_date');
    }

    public function treatmentPlans(): HasMany
    {
        return $this->hasMany(OncologyTreatmentPlan::class)->latest('start_date');
    }

    public function getTnmSummaryAttribute(): ?string
    {
        $parts = array_filter([$this->tnm_t, $this->tnm_n, $this->tnm_m]);

        return ! empty($parts) ? implode(' ', $parts) : null;
    }

    public function getDiseaseStatusLabelAttribute(): string
    {
        return match ($this->disease_status) {
            'active' => 'نشط تحت العلاج',
            'remission' => 'هدأة / تحسن كامل',
            'progression' => 'تقدم المرض',
            'recurrence' => 'انتكاسة',
            'surveillance' => 'مراقبة ومتابعة',
            'palliative' => 'رعاية تلطيفية',
            default => $this->disease_status ?? '—',
        };
    }
}
