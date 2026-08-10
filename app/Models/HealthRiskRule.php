<?php

namespace App\Models;

use App\Enums\EvidenceStrength;
use App\Enums\RiskConditionType;
use App\Enums\RiskSeverityLevel;
use App\Enums\RiskType;
use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthRiskRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rule_code',
        'rule_version',
        'condition_type',
        'risk_type',
        'risk_category',
        'trigger_conditions',
        'finding_text_ar',
        'potential_risk_ar',
        'recommended_action_ar',
        'monitoring_action_ar',
        'monitoring_interval',
        'monitoring_interval_unit',
        'time_horizon',
        'severity_level',
        'evidence_strength',
        'verification_status',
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
            'risk_type' => RiskType::class,
            'trigger_conditions' => 'array',
            'severity_level' => RiskSeverityLevel::class,
            'evidence_strength' => EvidenceStrength::class,
            'verification_status' => VerificationStatus::class,
            'is_active' => 'boolean',
            'monitoring_interval' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('verification_status', VerificationStatus::Approved->value);
    }

    public function scopeByType(Builder $query, RiskConditionType $type): Builder
    {
        return $query->where('condition_type', $type->value);
    }

    public function scopeByRiskType(Builder $query, RiskType|string $riskType): Builder
    {
        $val = $riskType instanceof RiskType ? $riskType->value : $riskType;

        return $query->where('risk_type', $val);
    }
}
