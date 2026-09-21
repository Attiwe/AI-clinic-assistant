<?php

namespace App\Services\Predictive;

use App\DTOs\PredictiveRiskDTO;
use App\Models\Patient;

class PredictiveRiskEngine
{
    public function __construct(
        protected PatientDataAggregator $aggregator,
        protected ClinicalFeatureExtractor $featureExtractor,
        protected TrendAnalysisService $trendService,
        protected RiskDetectionService $riskDetectionService,
        protected PredictionExplanationService $explanationService,
    ) {}

    /**
     * Run the complete predictive risk pipeline for a patient.
     *
     * @return array{
     *     has_data: bool,
     *     risks: array<int, PredictiveRiskDTO>,
     *     trends: array<string, mixed>,
     *     data_hash: string,
     *     empty_reason: ?string,
     *     recommended_inputs: array<int, string>
     * }
     */
    public function analyze(Patient $patient): array
    {
        // 1. Aggregate multimodal patient data
        $aggregated = $this->aggregator->aggregate($patient);

        // Check if patient has sufficient data for meaningful predictive analytics
        if (! $aggregated['has_sufficient_longitudinal_data']) {
            return [
                'has_data' => false,
                'risks' => [],
                'trends' => [],
                'data_hash' => $this->computeDataHash($aggregated),
                'empty_reason' => 'يحتاج النظام إلى بيانات سريرية أو معملية إضافية لإجراء التحليل التنبؤي بدقة وموثوقية.',
                'recommended_inputs' => [
                    'تسجيل نتائج التحاليل المخبرية (مثل HbA1c، سكر الصائم، وظائف كلى).',
                    'تسجيل القياسات والعلامات الحيوية (ضغط الدم، الوزن، النبض).',
                    'توثيق الروشتات والأدوية الحالية والسابقة.',
                    'تسجيل زيارات المتابعة والتشخيصات السريرية السابقة.',
                ],
            ];
        }

        // 2. Extract clinical features & biomarker series
        $features = $this->featureExtractor->extract($aggregated);

        // 3. Perform longitudinal trend analysis
        $trends = $this->trendService->analyze($features['biomarker_series']);

        // 4. Detect clinical risks via cross-domain correlation
        $rawRisks = $this->riskDetectionService->detect($features, $trends, $aggregated);

        // 5. Enhance explanation, validate evidence anchoring, and enforce safety hedging
        $validatedRisks = $this->explanationService->explainAndValidate($rawRisks, $aggregated);

        // Format trends array for frontend chart consumption
        $formattedTrends = [];
        foreach ($trends as $key => $trendDTO) {
            $formattedTrends[$key] = $trendDTO->toArray();
        }

        return [
            'has_data' => true,
            'risks' => $validatedRisks,
            'trends' => $formattedTrends,
            'data_hash' => $this->computeDataHash($aggregated),
            'empty_reason' => null,
            'recommended_inputs' => [],
        ];
    }

    /**
     * Compute fingerprint hash of patient clinical data to detect changes and enable smart caching.
     */
    protected function computeDataHash(array $aggregated): string
    {
        $components = [
            $aggregated['patient_id'],
            count($aggregated['medication_history']),
            count($aggregated['lab_results']),
            count($aggregated['clinical_visits']),
            count($aggregated['vitals_history']),
            $aggregated['demographics']['bmi'] ?? 0,
            $aggregated['demographics']['weight'] ?? 0,
        ];

        return md5(implode('|', $components));
    }
}
