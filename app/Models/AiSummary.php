<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiSummary extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'patient_id', 'doctor_id', 'summary', 'risk_factors',
        'generated_at', 'model_used', 'tokens_used',
    ];

    protected function casts(): array
    {
        return [
            'generated_at' => 'datetime',
            'risk_factors' => 'array',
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
