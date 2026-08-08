<?php

namespace App\Services\HealthRisk;

use App\DTOs\RiskFinding;
use App\Models\HealthRiskRule;
use App\Models\Patient;
use Illuminate\Support\Collection;

class HealthRiskEngineService
{
    /**
     * Analyze patient data against active medical rules and return raw findings.
     *
     * @return Collection<int, RiskFinding>
     */
    public function analyze(Patient $patient): Collection
    {
        $patient->unsetRelation('medicalInfo')->unsetRelation('conditions');
        $patient->load(['medicalInfo', 'conditions']);

        $medications = (array) ($patient->medicalInfo?->current_medications ?? []);
        $chronicDiseases = $patient->all_chronic_diseases;
        $allergies = $patient->all_allergies;
        $age = $patient->computed_age;

        // debug
        if (app()->runningUnitTests()) {
            // Log::info('DEBUG ANALYZE', ['meds' => $medications, 'chronic' => $chronicDiseases, 'age' => $age]);
        }

        $rules = HealthRiskRule::active()->get();
        $findings = collect();

        foreach ($rules as $rule) {
            $conditions = $rule->trigger_conditions;
            if (empty($conditions) || ! is_array($conditions)) {
                continue;
            }

            $matchedData = [];
            $isMatched = true;

            // 1. Check Age criteria
            if (isset($conditions['min_age'])) {
                if ($age === null || $age < (int) $conditions['min_age']) {
                    $isMatched = false;
                } else {
                    $matchedData['age'] = "العمر ({$age} سنة) >= {$conditions['min_age']}";
                }
            }

            if ($isMatched && isset($conditions['max_age'])) {
                if ($age === null || $age > (int) $conditions['max_age']) {
                    $isMatched = false;
                } else {
                    $matchedData['age'] = "العمر ({$age} سنة) <= {$conditions['max_age']}";
                }
            }

            // 2. Check Primary Drug criteria
            if ($isMatched && isset($conditions['drug_contains'])) {
                $matchedDrug = $this->findMatchingString($medications, (array) $conditions['drug_contains']);
                if ($matchedDrug === null) {
                    $isMatched = false;
                } else {
                    $matchedData['primary_drug'] = $matchedDrug;
                }
            }

            // 3. Check Secondary Drug criteria
            if ($isMatched && isset($conditions['drug_contains_secondary'])) {
                $matchedSecondaryDrug = $this->findMatchingString($medications, (array) $conditions['drug_contains_secondary']);
                if ($matchedSecondaryDrug === null) {
                    $isMatched = false;
                } else {
                    $matchedData['secondary_drug'] = $matchedSecondaryDrug;
                }
            }

            // 4. Check Primary Chronic Condition criteria
            if ($isMatched && isset($conditions['condition_contains'])) {
                $matchedCondition = $this->findMatchingString($chronicDiseases, (array) $conditions['condition_contains']);
                if ($matchedCondition === null) {
                    $isMatched = false;
                } else {
                    $matchedData['primary_condition'] = $matchedCondition;
                }
            }

            // 5. Check Secondary Chronic Condition criteria
            if ($isMatched && isset($conditions['condition_contains_secondary'])) {
                $matchedSecondaryCondition = $this->findMatchingString($chronicDiseases, (array) $conditions['condition_contains_secondary']);
                if ($matchedSecondaryCondition === null) {
                    $isMatched = false;
                } else {
                    $matchedData['secondary_condition'] = $matchedSecondaryCondition;
                }
            }

            // 6. Check Allergy criteria
            if ($isMatched && isset($conditions['allergy_contains'])) {
                $matchedAllergy = $this->findMatchingString($allergies, (array) $conditions['allergy_contains']);
                if ($matchedAllergy === null) {
                    $isMatched = false;
                } else {
                    $matchedData['allergy'] = $matchedAllergy;
                }
            }

            if ($isMatched) {
                $findings->push(new RiskFinding(
                    ruleId: $rule->id,
                    ruleCode: $rule->rule_code,
                    conditionType: $rule->condition_type,
                    findingTextAr: $rule->finding_text_ar,
                    recommendedActionAr: $rule->recommended_action_ar,
                    severityLevel: $rule->severity_level,
                    sourceReference: $rule->source_reference,
                    matchedData: $matchedData,
                ));
            }
        }

        return $findings;
    }

    /**
     * Check whether the patient has any medical data recorded for meaningful analysis.
     */
    public function hasPatientMedicalData(Patient $patient): bool
    {
        $patient->loadMissing(['medicalInfo', 'conditions']);

        $medications = (array) ($patient->medicalInfo?->current_medications ?? []);
        $chronicDiseases = $patient->all_chronic_diseases;
        $allergies = $patient->all_allergies;

        return ! empty($medications) || ! empty($chronicDiseases) || ! empty($allergies);
    }

    /**
     * Find if any item in subjectArray matches any keyword in keywordsArray.
     */
    protected function findMatchingString(array $subjectArray, array $keywordsArray): ?string
    {
        foreach ($subjectArray as $subject) {
            $subjectStr = (string) $subject;
            foreach ($keywordsArray as $keyword) {
                $keywordStr = (string) $keyword;
                if ($keywordStr !== '' && mb_stripos($subjectStr, $keywordStr) !== false) {
                    return $subjectStr;
                }
            }
        }

        return null;
    }
}
