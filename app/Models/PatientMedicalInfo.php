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

        // General lifestyle
        'smoking_status',
        'exercise_frequency',
        'alcohol_use',

        // 🦷 Dental
        'dental_history',

        // 🏋️ Physiotherapy
        'physio_chief_complaint',
        'physio_injury_date',
        'physio_previous_treatments',

        // 🥗 Nutrition
        'nutrition_goal',
        'nutrition_dietary_restrictions',
        'nutrition_food_allergies',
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
            'alcohol_use' => 'boolean',
            'dental_history' => 'array',
            'physio_injury_date' => 'date',
            'nutrition_dietary_restrictions' => 'array',
            'nutrition_food_allergies' => 'array',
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

    /**
     * Normalize medical info array fields.
     */
    public static function normalizeData(array $medicalData): array
    {
        foreach (['allergies', 'current_medications', 'previous_surgeries', 'dental_history', 'nutrition_dietary_restrictions', 'nutrition_food_allergies'] as $arrayField) {
            if (isset($medicalData[$arrayField])) {
                $value = $medicalData[$arrayField];

                if (is_array($value)) {
                    $normalized = [];
                    foreach ($value as $item) {
                        if (is_string($item)) {
                            // Split by both standard English comma (,) and Arabic comma (،)
                            $split = preg_split('/[,,،]/u', $item);
                            foreach ($split as $part) {
                                $trimmed = trim($part);
                                if ($trimmed !== '') {
                                    $normalized[] = $trimmed;
                                }
                            }
                        } else {
                            $normalized[] = $item;
                        }
                    }
                    $value = $normalized;
                } elseif (is_string($value)) {
                    $split = preg_split('/[,,،]/u', $value);
                    $value = [];
                    foreach ($split as $part) {
                        $trimmed = trim($part);
                        if ($trimmed !== '') {
                            $value[] = $trimmed;
                        }
                    }
                }

                $medicalData[$arrayField] = array_values($value);
            }
        }

        return $medicalData;
    }
}
