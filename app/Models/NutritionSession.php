<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutritionSession extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'branch_id',
        'appointment_id',
        'session_number',
        'session_date',

        // Body Measurements
        'weight',
        'height',
        'bmi',
        'body_fat_percentage',
        'muscle_mass',
        'water_percentage',
        'visceral_fat',
        'waist_circumference',
        'hip_circumference',

        // Dietary & Macronutrients Targets
        'calories',
        'carbs_grams',
        'protein_grams',
        'fat_grams',

        // Detailed Diet Meal Plan
        'meal_breakfast',
        'meal_snack1',
        'meal_lunch',
        'meal_snack2',
        'meal_dinner',
        'diet_notes',

        // Progress Notes & Goals
        'progress_notes',
        'goals',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'session_number' => 'integer',
            'weight' => 'float',
            'height' => 'float',
            'bmi' => 'float',
            'body_fat_percentage' => 'float',
            'muscle_mass' => 'float',
            'water_percentage' => 'float',
            'visceral_fat' => 'integer',
            'waist_circumference' => 'float',
            'hip_circumference' => 'float',
            'calories' => 'integer',
            'carbs_grams' => 'integer',
            'protein_grams' => 'integer',
            'fat_grams' => 'integer',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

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
        return $this->belongsTo(Branch::class)->withTrashed();
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class)->withTrashed();
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeOrderedBySession(Builder $query): Builder
    {
        return $query->orderBy('session_number');
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * Calculate BMI (Body Mass Index)
     */
    public static function calculateBmi(?float $weight, ?float $height): ?float
    {
        if (! $weight || ! $height) {
            return null;
        }

        $heightInMeters = $height / 100;
        if ($heightInMeters <= 0) {
            return null;
        }

        return round($weight / ($heightInMeters * $heightInMeters), 2);
    }

    /**
     * Get BMI Status label in Arabic
     */
    public function getBmiStatusAttribute(): string
    {
        if (! $this->bmi) {
            return '—';
        }

        return match (true) {
            $this->bmi < 18.5 => 'نقص وزن',
            $this->bmi < 25.0 => 'وزن طبيعي',
            $this->bmi < 30.0 => 'وزن زائد',
            $this->bmi < 35.0 => 'سمنة من الدرجة الأولى',
            $this->bmi < 40.0 => 'سمنة من الدرجة الثانية',
            default => 'سمنة مفرطة (درجة ثالثة)',
        };
    }

    /**
     * Get BMI Status color class
     */
    public function getBmiColorAttribute(): string
    {
        if (! $this->bmi) {
            return 'text-gray-400';
        }

        return match (true) {
            $this->bmi < 18.5 => 'text-amber-500',
            $this->bmi < 25.0 => 'text-green-500',
            $this->bmi < 30.0 => 'text-amber-500',
            $this->bmi < 35.0 => 'text-orange-500',
            default => 'text-rose-500',
        };
    }
}
