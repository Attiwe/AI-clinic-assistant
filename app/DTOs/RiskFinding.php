<?php

namespace App\DTOs;

use App\Enums\RiskConditionType;
use App\Enums\RiskSeverityLevel;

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
    ) {}

    public function toArray(): array
    {
        return [
            'rule_id' => $this->ruleId,
            'rule_code' => $this->ruleCode,
            'condition_type' => $this->conditionType->value,
            'finding_text_ar' => $this->findingTextAr,
            'recommended_action_ar' => $this->recommendedActionAr,
            'severity_level' => $this->severityLevel->value,
            'source_reference' => $this->sourceReference,
            'matched_data' => $this->matchedData,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            ruleId: (int) ($data['rule_id'] ?? 0),
            ruleCode: (string) ($data['rule_code'] ?? ''),
            conditionType: is_string($data['condition_type']) ? RiskConditionType::from($data['condition_type']) : $data['condition_type'],
            findingTextAr: (string) ($data['finding_text_ar'] ?? ''),
            recommendedActionAr: (string) ($data['recommended_action_ar'] ?? ''),
            severityLevel: is_string($data['severity_level']) ? RiskSeverityLevel::from($data['severity_level']) : $data['severity_level'],
            sourceReference: (string) ($data['source_reference'] ?? ''),
            matchedData: (array) ($data['matched_data'] ?? []),
        );
    }
}
