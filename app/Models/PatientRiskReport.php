<?php

namespace App\Models;

use App\Enums\RiskReportStatus;
use App\Enums\SentChannel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatientRiskReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'generated_by_user_id',
        'raw_findings',
        'formatted_message_ar',
        'edited_message_ar',
        'status',
        'reviewed_by_user_id',
        'reviewed_at',
        'sent_at',
        'sent_channel',
        'content_safety_flagged',
        'rule_version',
        'prompt_version',
        'ai_model_used',
        'generated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'raw_findings' => 'array',
            'status' => RiskReportStatus::class,
            'sent_channel' => SentChannel::class,
            'reviewed_at' => 'datetime',
            'sent_at' => 'datetime',
            'generated_at' => 'datetime',
            'content_safety_flagged' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'generated_by_user_id');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'reviewed_by_user_id');
    }

    public function portalMessages(): HasMany
    {
        return $this->hasMany(PatientPortalMessage::class, 'risk_report_id');
    }

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeForDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }
}
