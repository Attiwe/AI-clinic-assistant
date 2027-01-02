<?php

namespace App\Models;

use App\Enums\Oncology\AdverseEventAction;
use App\Enums\Oncology\AdverseEventOutcome;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class OncologyAdverseEvent extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'treatment_plan_id',
        'treatment_cycle_id',
        'event_term',
        'category',
        'ctcae_version',
        'ctcae_grade',
        'severity_label',
        'onset_date',
        'resolution_date',
        'outcome',
        'causality',
        'action_taken',
        'is_serious',
        'description',
        'management_notes',
        'progression_history',
        'file_path',
        'original_file_name',
        'file_mime_type',
        'file_size',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ctcae_grade' => 'integer',
            'onset_date' => 'date',
            'resolution_date' => 'date',
            'outcome' => AdverseEventOutcome::class,
            'action_taken' => AdverseEventAction::class,
            'is_serious' => 'boolean',
            'progression_history' => 'array',
            'file_size' => 'integer',
        ];
    }

    public function hasFile(): bool
    {
        return ! empty($this->file_path) && Storage::disk('local')->exists($this->file_path);
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->file_mime_type, 'image/');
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

    public function treatmentCycle(): BelongsTo
    {
        return $this->belongsTo(OncologyTreatmentCycle::class, 'treatment_cycle_id');
    }

    public function getCtcaeGradeLabelAttribute(): string
    {
        return match ($this->ctcae_grade) {
            1 => 'درجة 1 — خفيف',
            2 => 'درجة 2 — متوسط',
            3 => 'درجة 3 — شديد',
            4 => 'درجة 4 — مهدد للحياة',
            5 => 'درجة 5 — وفاة مرتبطة بالحدث',
            default => $this->severity_label ?? 'غير مصنف',
        };
    }

    public function getGradeBadgeClassesAttribute(): string
    {
        return match ($this->ctcae_grade) {
            1 => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            2 => 'bg-amber-50 text-amber-800 border-amber-200',
            3 => 'bg-orange-50 text-orange-800 border-orange-200',
            4, 5 => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
