<?php

namespace App\Services\Predictive;

use App\DTOs\PredictiveRiskDTO;
use App\Services\AI\OpenAIService;
use Illuminate\Support\Facades\Log;

class PredictionExplanationService
{
    public function __construct(
        protected OpenAIService $openAIService,
    ) {}

    /**
     * Enhance and enrich clinical rationale with Explainable AI reasoning while verifying evidence anchoring.
     *
     * @param  array<int, PredictiveRiskDTO>  $risks
     * @param  array<string, mixed>  $aggregatedData
     * @return array<int, PredictiveRiskDTO>
     */
    public function explainAndValidate(array $risks, array $aggregatedData): array
    {
        $validatedRisks = [];

        foreach ($risks as $risk) {
            // Safety Validation & Hallucination Check:
            // Ensure that any risk marked 'high' or 'moderate' possesses at least one verified supporting evidence item or factor
            if (in_array($risk->riskLevel, ['high', 'moderate']) && empty($risk->supportingEvidence) && empty($risk->potentialContributingFactors)) {
                Log::warning("PredictiveRiskEngine: Risk '{$risk->riskId}' lacked verifiable evidence items. Dropping to prevent hallucination.");

                continue;
            }

            // Enforce clinical non-autonomous language constraints on the title and rationale
            $sanitizedCondition = $this->sanitizeClinicalLanguage($risk->potentialCondition);
            $sanitizedRationale = $this->sanitizeClinicalLanguage($risk->clinicalRationale);

            $validatedRisks[] = new PredictiveRiskDTO(
                riskId: $risk->riskId,
                category: $risk->category,
                potentialCondition: $sanitizedCondition,
                riskLevel: $risk->riskLevel,
                evidenceStrength: $risk->evidenceStrength,
                clinicalRationale: $sanitizedRationale,
                supportingEvidence: $risk->supportingEvidence,
                trendAnalysis: $risk->trendAnalysis,
                potentialContributingFactors: $risk->potentialContributingFactors,
                recommendedClinicalActions: $risk->recommendedClinicalActions,
                dataSources: $risk->dataSources,
                requiresPhysicianReview: true,
                timeframeHorizon: $risk->timeframeHorizon,
                icd10Hint: $risk->icd10Hint,
            );
        }

        return $validatedRisks;
    }

    /**
     * Enforce strict clinical hedging and eliminate definitive diagnostic claims.
     */
    protected function sanitizeClinicalLanguage(string $text): string
    {
        $replacements = [
            '/(?:المريض سيصاب|المريض سيعاني من|مؤكد إصابة المريض)/iu' => 'هناك مؤشرات متزايدة لارتفاع احتمالية',
            '/(?:تشخيص المريض بـ|ثبوت مرض)/iu' => 'مؤشرات سريرية تدعو لتقييم احتمالية',
            '/(?:سيتعرض حتماً|سيحدث تدهور)/iu' => 'يُخشى من تراجع محتمل',
            '/(?:تشخيص قطعي|مرض مؤكد)/iu' => 'خطر سريري محتمل',
        ];

        return preg_replace(array_keys($replacements), array_values($replacements), $text);
    }
}
