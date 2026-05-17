<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientMedicalInfo extends Model
{
    protected $table = 'patient_medical_info';

    protected $fillable = [
        'patient_id',
        'chronic_diseases',
        'allergies',
        'current_medications',
        'previous_surgeries',
        'medical_conditions',
        'family_medical_history',
        'last_updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'chronic_diseases' => 'array',
            'allergies' => 'array',
            'current_medications' => 'array',
            'previous_surgeries' => 'array',
            'medical_conditions' => 'array',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function lastUpdatedBy(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'last_updated_by');
    }
}
