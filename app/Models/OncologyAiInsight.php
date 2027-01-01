<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OncologyAiInsight extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'insight_type',
        'content',
        'clinical_alerts',
        'missing_information',
        'sources',
        'safety_passed',
        'safety_flags',
        'requires_physician_review',
        'generation_mode',
        'model_used',
        'reviewed_at',
        'reviewed_by_name',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'clinical_alerts' => 'array',
            'missing_information' => 'array',
            'sources' => 'array',
            'safety_passed' => 'boolean',
            'safety_flags' => 'array',
            'requires_physician_review' => 'boolean',
            'reviewed_at' => 'datetime',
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

    public function getInsightTypeLabelAttribute(): string
    {
        return match ($this->insight_type) {
            'history_summary' => 'ملخص التاريخ الطبي للأورام',
            'lab_trends' => 'تحليل اتجاهات التحاليل المخبرية',
            'treatment_timeline' => 'ملخص الجدول الزمني للعلاج',
            'imaging_comparison' => 'ملخص ومقارنة التصوير الطبي',
            'full_review' => 'مراجعة شاملة بمساندة الذكاء الاصطناعي',
            default => $this->insight_type,
        };
    }
}
