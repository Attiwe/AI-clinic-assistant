<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PredictiveRiskAssessment extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'branch_id',
        'status',
        'risk_findings',
        'biomarker_trends',
        'data_snapshot_hash',
        'engine_version',
        'ai_model_used',
        'requires_physician_review',
        'reviewed_by_user_id',
        'reviewed_at',
        'generated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'risk_findings' => 'array',
            'biomarker_trends' => 'array',
            'requires_physician_review' => 'boolean',
            'reviewed_at' => 'datetime',
            'generated_at' => 'datetime',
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

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'reviewed_by_user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
