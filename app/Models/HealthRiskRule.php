<?php

namespace App\Models;

use App\Enums\RiskConditionType;
use App\Enums\RiskSeverityLevel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthRiskRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rule_code',
        'condition_type',
        'trigger_conditions',
        'finding_text_ar',
        'recommended_action_ar',
        'severity_level',
        'source_reference',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'condition_type' => RiskConditionType::class,
            'trigger_conditions' => 'array',
            'severity_level' => RiskSeverityLevel::class,
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeByType(Builder $query, RiskConditionType $type): Builder
    {
        return $query->where('condition_type', $type->value);
    }
}
