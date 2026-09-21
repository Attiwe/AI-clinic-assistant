<?php

namespace App\DTOs;

class PredictiveRiskDTO
{
    /**
     * @param  string  $riskId  Unique risk identifier (e.g. 'PR-METABOLIC-01')
     * @param  string  $category  'metabolic', 'cardiovascular', 'renal', 'hepatic', 'medication_safety', 'respiratory', 'other'
     * @param  string  $potentialCondition  Descriptive potential condition title (strictly hedged: 'خطر محتمل للإصابة بـ...')
     * @param  string  $riskLevel  'high', 'moderate', 'low'
     * @param  string  $evidenceStrength  'strong', 'moderate', 'limited'
     * @param  string  $clinicalRationale  Why this risk was flagged (detailed contextual reasoning)
     * @param  array<int, EvidenceItemDTO>  $supportingEvidence  Specific verified evidence items
     * @param  array<int, TrendItemDTO>  $trendAnalysis  Biomarker trends over time
     * @param  array<int, string>  $potentialContributingFactors  List of identified contributing causes
     * @param  array<int, string>  $recommendedClinicalActions  Actionable suggestions for the physician
     * @param  array<int, array{type: string, label: string, date: string, url: ?string}>  $dataSources  Origin trace
     * @param  bool  $requiresPhysicianReview  Safety flag
     * @param  string  $timeframeHorizon  Expected projection horizon (e.g. 'خلال 6 - 12 شهراً')
     */
    public function __construct(
        public string $riskId,
        public string $category,
        public string $potentialCondition,
        public string $riskLevel,
        public string $evidenceStrength,
        public string $clinicalRationale,
        public array $supportingEvidence = [],
        public array $trendAnalysis = [],
        public array $potentialContributingFactors = [],
        public array $recommendedClinicalActions = [],
        public array $dataSources = [],
        public bool $requiresPhysicianReview = true,
        public string $timeframeHorizon = 'متابعة سريرية مستمرة',
        public ?string $icd10Hint = null,
    ) {}

    public function toArray(): array
    {
        return [
            'risk_id' => $this->riskId,
            'category' => $this->category,
            'potential_condition' => $this->potentialCondition,
            'risk_level' => $this->riskLevel,
            'evidence_strength' => $this->evidenceStrength,
            'clinical_rationale' => $this->clinicalRationale,
            'supporting_evidence' => array_map(fn ($item) => $item instanceof EvidenceItemDTO ? $item->toArray() : $item, $this->supportingEvidence),
            'trend_analysis' => array_map(fn ($trend) => $trend instanceof TrendItemDTO ? $trend->toArray() : $trend, $this->trendAnalysis),
            'potential_contributing_factors' => $this->potentialContributingFactors,
            'recommended_clinical_actions' => $this->recommendedClinicalActions,
            'data_sources' => $this->dataSources,
            'requires_physician_review' => $this->requiresPhysicianReview,
            'timeframe_horizon' => $this->timeframeHorizon,
            'icd10_hint' => $this->icd10Hint,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            riskId: $data['risk_id'] ?? uniqid('PR-'),
            category: $data['category'] ?? 'other',
            potentialCondition: $data['potential_condition'] ?? '',
            riskLevel: $data['risk_level'] ?? 'low',
            evidenceStrength: $data['evidence_strength'] ?? 'limited',
            clinicalRationale: $data['clinical_rationale'] ?? '',
            supportingEvidence: array_map(
                fn ($e) => $e instanceof EvidenceItemDTO ? $e : EvidenceItemDTO::fromArray($e),
                $data['supporting_evidence'] ?? []
            ),
            trendAnalysis: array_map(
                fn ($t) => $t instanceof TrendItemDTO ? $t : TrendItemDTO::fromArray($t),
                $data['trend_analysis'] ?? []
            ),
            potentialContributingFactors: $data['potential_contributing_factors'] ?? [],
            recommendedClinicalActions: $data['recommended_clinical_actions'] ?? [],
            dataSources: $data['data_sources'] ?? [],
            requiresPhysicianReview: (bool) ($data['requires_physician_review'] ?? true),
            timeframeHorizon: $data['timeframe_horizon'] ?? 'متابعة سريرية مستمرة',
            icd10Hint: $data['icd10_hint'] ?? null,
        );
    }
}
