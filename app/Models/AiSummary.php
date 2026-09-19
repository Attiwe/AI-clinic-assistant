<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiSummary extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'patient_id', 'doctor_id', 'branch_id', 'summary',
        'executive_summary', 'patient_overview', 'radiology_analysis',
        'medications_analysis', 'follow_up_plan', 'cds_alerts',
        'risk_factors', 'contraindicated_medications', 'warnings', 'recommendations',
        'generated_at', 'model_used', 'tokens_used',
    ];

    protected function casts(): array
    {
        return [
            'generated_at' => 'datetime',
            'risk_factors' => 'array',
            'contraindicated_medications' => 'array',
            'warnings' => 'array',
            'radiology_analysis' => 'array',
            'medications_analysis' => 'array',
            'cds_alerts' => 'array',
            'recommendations' => 'array',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
}
