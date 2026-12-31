<?php

namespace App\Models;

use App\Enums\Oncology\LabPanelCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OncologyClinicalThreshold extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'panel_category',
        'test_code',
        'test_name_ar',
        'test_name_en',
        'unit',
        'normal_min',
        'normal_max',
        'warning_min',
        'warning_max',
        'critical_min',
        'critical_max',
        'reference_source',
        'alert_message_low_ar',
        'alert_message_high_ar',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'panel_category' => LabPanelCategory::class,
            'normal_min' => 'decimal:4',
            'normal_max' => 'decimal:4',
            'warning_min' => 'decimal:4',
            'warning_max' => 'decimal:4',
            'critical_min' => 'decimal:4',
            'critical_max' => 'decimal:4',
            'is_active' => 'boolean',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    /**
     * Visible thresholds for a doctor (clinic overrides + global defaults).
     */
    public function scopeVisibleToDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where(function (Builder $q) use ($doctorId) {
            $q->whereNull('doctor_id')->orWhere('doctor_id', $doctorId);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isGlobalDefault(): bool
    {
        return $this->doctor_id === null;
    }

    /**
     * Resolve the effective threshold for a doctor and test code (doctor override wins over global default).
     */
    public static function resolveFor(int $doctorId, string $testCode): ?self
    {
        $normalized = strtoupper(trim($testCode));

        return static::query()
            ->active()
            ->where('test_code', $normalized)
            ->visibleToDoctor($doctorId)
            ->orderByRaw('CASE WHEN doctor_id IS NULL THEN 1 ELSE 0 END ASC')
            ->first();
    }
}
