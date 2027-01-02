<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Written from the public portal, so queries must always filter by doctor_id explicitly. */
class OncologySymptomReport extends Model
{
    public const SIGNS = [
        'breathing' => 'ضيق في التنفس أو ألم في الصدر',
        'bleeding' => 'نزيف',
        'confusion' => 'تشوش أو إغماء',
        'chills' => 'رعشة شديدة',
    ];

    protected $fillable = [
        'doctor_id', 'patient_id', 'temperature', 'vomiting_count', 'diarrhea_count',
        'warning_signs', 'notes', 'is_urgent', 'reviewed_at', 'reviewed_by_name',
    ];

    protected function casts(): array
    {
        return ['warning_signs' => 'array', 'is_urgent' => 'boolean', 'reviewed_at' => 'datetime'];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withoutGlobalScopes();
    }

    public function summary(): string
    {
        $parts = array_filter([
            $this->temperature ? 'حرارة '.(float) $this->temperature : null,
            $this->vomiting_count ? "قيء {$this->vomiting_count} مرات" : null,
            $this->diarrhea_count ? "إسهال {$this->diarrhea_count} مرات" : null,
            ...array_map(fn ($s) => self::SIGNS[$s] ?? $s, $this->warning_signs ?? []),
            $this->notes,
        ]);

        return implode(' · ', $parts);
    }
}
