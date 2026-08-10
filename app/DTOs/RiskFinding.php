<?php

namespace App\DTOs;

use App\Enums\EvidenceStrength;
use App\Enums\RiskConditionType;
use App\Enums\RiskSeverityLevel;
use App\Enums\RiskType;
use App\Enums\VerificationStatus;

class RiskFinding
{
    public function __construct(
        public readonly int $ruleId,
        public readonly string $ruleCode,
        public readonly RiskConditionType $conditionType,
        public readonly string $findingTextAr,
        public readonly string $recommendedActionAr,
        public readonly RiskSeverityLevel $severityLevel,
        public readonly string $sourceReference,
        public readonly array $matchedData = [],
        public readonly RiskType $riskType = RiskType::Safety,
        public readonly ?string $riskCategory = null,
        public readonly string $ruleVersion = '1.0',
        public readonly ?string $potentialRiskAr = null,
        public readonly ?string $monitoringActionAr = null,
        public readonly ?int $monitoringInterval = null,
        public readonly ?string $monitoringIntervalUnit = null,
        public readonly ?string $timeHorizon = null,
        public readonly EvidenceStrength $evidenceStrength = EvidenceStrength::Moderate,
        public readonly VerificationStatus $verificationStatus = VerificationStatus::Draft,
        public readonly array $supportingFactors = [],
    ) {}

    public function toArray(): array
    {
        return [
            'rule_id' => $this->ruleId,
            'rule_code' => $this->ruleCode,
            'rule_version' => $this->ruleVersion,
            'condition_type' => $this->conditionType->value,
            'risk_type' => $this->riskType->value,
            'risk_category' => $this->riskCategory,
            'finding_text_ar' => $this->findingTextAr,
            'potential_risk_ar' => $this->potentialRiskAr,
            'recommended_action_ar' => $this->recommendedActionAr,
            'monitoring_action_ar' => $this->monitoringActionAr,
            'monitoring_interval' => $this->monitoringInterval,
            'monitoring_interval_unit' => $this->monitoringIntervalUnit,
            'time_horizon' => $this->timeHorizon,
            'severity_level' => $this->severityLevel->value,
            'evidence_strength' => $this->evidenceStrength->value,
            'verification_status' => $this->verificationStatus->value,
            'source_reference' => $this->sourceReference,
            'matched_data' => $this->matchedData,
            'supporting_factors' => $this->supportingFactors,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            ruleId: (int) ($data['rule_id'] ?? 0),
            ruleCode: (string) ($data['rule_code'] ?? ''),
            conditionType: is_string($data['condition_type'] ?? null) ? RiskConditionType::from($data['condition_type']) : ($data['condition_type'] ?? RiskConditionType::AgeConditionFlag),
            findingTextAr: (string) ($data['finding_text_ar'] ?? ''),
            recommendedActionAr: (string) ($data['recommended_action_ar'] ?? ''),
            severityLevel: is_string($data['severity_level'] ?? null) ? RiskSeverityLevel::from($data['severity_level']) : ($data['severity_level'] ?? RiskSeverityLevel::Medium),
            sourceReference: (string) ($data['source_reference'] ?? ''),
            matchedData: (array) ($data['matched_data'] ?? []),
            riskType: is_string($data['risk_type'] ?? null) ? RiskType::from($data['risk_type']) : ($data['risk_type'] ?? RiskType::Safety),
            riskCategory: $data['risk_category'] ?? null,
            ruleVersion: (string) ($data['rule_version'] ?? '1.0'),
            potentialRiskAr: $data['potential_risk_ar'] ?? null,
            monitoringActionAr: $data['monitoring_action_ar'] ?? null,
            monitoringInterval: isset($data['monitoring_interval']) ? (int) $data['monitoring_interval'] : null,
            monitoringIntervalUnit: $data['monitoring_interval_unit'] ?? null,
            timeHorizon: $data['time_horizon'] ?? null,
            evidenceStrength: is_string($data['evidence_strength'] ?? null) ? EvidenceStrength::from($data['evidence_strength']) : ($data['evidence_strength'] ?? EvidenceStrength::Moderate),
            verificationStatus: is_string($data['verification_status'] ?? null) ? VerificationStatus::from($data['verification_status']) : ($data['verification_status'] ?? VerificationStatus::Draft),
            supportingFactors: (array) ($data['supporting_factors'] ?? []),
        );
    }
}
