<?php

namespace App\Models;

use App\Enums\ToothCondition;
use App\Enums\TreatmentStatus;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DentalTooth extends Model
{
    use BelongsToDoctor;

    protected $table = 'dental_teeth';

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'branch_id',
        'tooth_number',
        'surface',
        'condition',
        'treatment_plan',
        'treatment_status',
        'notes',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'tooth_number' => 'integer',
            'condition' => ToothCondition::class,
            'treatment_status' => TreatmentStatus::class,
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeNeedsTreatment(Builder $query): Builder
    {
        return $query->whereNotIn('condition', [
            ToothCondition::Healthy->value,
            ToothCondition::Filled->value,
            ToothCondition::Crown->value,
            ToothCondition::Implant->value,
        ]);
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * Label for tooth (e.g. "السن 11 — العلوي الأيمن").
     */
    public function getToothLabelAttribute(): string
    {
        return 'السن '.self::toothCode($this->tooth_number).' — '.self::toothPosition($this->tooth_number);
    }

    /** Stored as 1-32 (permanent) and 33-52 (primary); displayed in FDI notation. */
    public static function toothCode(int $number): string
    {
        return (string) match (true) {
            $number <= 8 => 19 - $number,
            $number <= 16 => $number + 12,
            $number <= 24 => 55 - $number,
            $number <= 32 => $number + 16,
            $number <= 37 => 88 - $number,
            $number <= 42 => $number + 23,
            $number <= 47 => 118 - $number,
            default => $number + 33,
        };
    }

    /**
     * Map tooth number (1-32, FDI or Universal) to Arabic position label.
     */
    public static function toothPosition(int $number): string
    {
        return match (true) {
            $number >= 1 && $number <= 8 => 'علوي أيمن',
            $number >= 9 && $number <= 16 => 'علوي أيسر',
            $number >= 17 && $number <= 24 => 'سفلي أيسر',
            $number >= 25 && $number <= 32 => 'سفلي أيمن',
            $number >= 33 && $number <= 37 => 'علوي أيمن (لبني)',
            $number >= 38 && $number <= 42 => 'علوي أيسر (لبني)',
            $number >= 43 && $number <= 47 => 'سفلي أيسر (لبني)',
            $number >= 48 && $number <= 52 => 'سفلي أيمن (لبني)',
            default => "سن {$number}",
        };
    }
}
