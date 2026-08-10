<?php

namespace App\Services\HealthRisk;

use App\Contracts\Services\HealthRiskEngineInterface;
use App\DTOs\RiskFinding;
use App\Enums\EvidenceStrength;
use App\Enums\RiskType;
use App\Enums\VerificationStatus;
use App\Models\HealthRiskRule;
use App\Models\Patient;
use Illuminate\Support\Collection;

class HealthRiskEngineService implements HealthRiskEngineInterface
{
    /**
     * Analyze patient data against active medical rules and return raw findings.
     *
     * @return Collection<int, RiskFinding>
     */
    public function analyze(Patient $patient): Collection
    {
        $patient->unsetRelation('medicalInfo')
            ->unsetRelation('conditions')
            ->unsetRelation('prescriptions')
            ->unsetRelation('radiologies')
            ->unsetRelation('medicalRequests')
            ->unsetRelation('appointments');

        $patient->load(['medicalInfo', 'conditions', 'prescriptions', 'radiologies', 'medicalRequests', 'appointments']);

        $medications = $patient->all_medications;
        $chronicDiseases = $patient->all_chronic_diseases;
        $allergies = $patient->all_allergies;
        $age = $patient->computed_age;

        // Augment chronic diseases with diagnoses recorded in appointment visits
        $diagnosesFromAppointments = $patient->appointments
            ->whereNotNull('diagnosis')
            ->pluck('diagnosis')
            ->filter()
            ->flatMap(fn (string $d) => array_map('trim', preg_split('/[\n,،;]+/u', $d)))
            ->filter()
            ->values()
            ->toArray();

        // Augment with findings/results from radiology reports
        $radiologyTerms = $patient->radiologies
            ->flatMap(fn ($r) => [$r->title, $r->body_part, $r->result, $r->notes, $r->doctor_note])
            ->filter()
            ->flatMap(fn (string $t) => array_map('trim', preg_split('/[\n,،;]+/u', $t)))
            ->filter()
            ->values()
            ->toArray();

        // Augment with findings/results from medical requests (lab/radiology orders & results)
        $medicalRequestTerms = $patient->medicalRequests
            ->flatMap(fn ($mr) => [$mr->title, $mr->description, $mr->clinical_info, $mr->result_summary, $mr->doctor_notes])
            ->filter()
            ->flatMap(fn (string $t) => array_map('trim', preg_split('/[\n,،;]+/u', $t)))
            ->filter()
            ->values()
            ->toArray();

        $extraConditions = array_merge($diagnosesFromAppointments, $radiologyTerms, $medicalRequestTerms);
        if (! empty($extraConditions)) {
            $chronicDiseases = array_values(array_unique(array_merge($chronicDiseases, $extraConditions)));
        }

        // Fetch active rules
        $rules = HealthRiskRule::active()->get();
        $findings = collect();

        foreach ($rules as $rule) {
            $conditions = $rule->trigger_conditions;
            if (empty($conditions) || ! is_array($conditions)) {
                continue;
            }

            $matchedData = [];
            $supportingFactors = [];
            $isMatched = true;

            // 1. Check Age criteria
            if (isset($conditions['min_age'])) {
                if ($age === null || $age < (int) $conditions['min_age']) {
                    $isMatched = false;
                } else {
                    $matchedData['age'] = "العمر ({$age} سنة) >= {$conditions['min_age']}";
                    $supportingFactors[] = "عمر المريض الحالي ({$age} سنة) يقع ضمن الفئة العمرية المحددة بالنوع المتقدم (أكبر من أو يساوي {$conditions['min_age']} سنة).";
                }
            }

            if ($isMatched && isset($conditions['max_age'])) {
                if ($age === null || $age > (int) $conditions['max_age']) {
                    $isMatched = false;
                } else {
                    $matchedData['age'] = "العمر ({$age} سنة) <= {$conditions['max_age']}";
                    $supportingFactors[] = "عمر المريض الحالي ({$age} سنة) أصغر من أو يساوي {$conditions['max_age']} سنة.";
                }
            }

            // 2. Check Primary Drug criteria
            if ($isMatched && isset($conditions['drug_contains'])) {
                $matchedDrug = $this->findMatchingString($medications, (array) $conditions['drug_contains']);
                if ($matchedDrug === null) {
                    $isMatched = false;
                } else {
                    $matchedData['primary_drug'] = $matchedDrug;
                    $supportingFactors[] = "تناول دواء مسجل: «{$matchedDrug}».";
                }
            }

            // 3. Check Secondary Drug criteria
            if ($isMatched && isset($conditions['drug_contains_secondary'])) {
                $matchedSecondaryDrug = $this->findMatchingString($medications, (array) $conditions['drug_contains_secondary']);
                if ($matchedSecondaryDrug === null) {
                    $isMatched = false;
                } else {
                    $matchedData['secondary_drug'] = $matchedSecondaryDrug;
                    $supportingFactors[] = "تزامن استخدام دواء ثانٍ مسجل: «{$matchedSecondaryDrug}».";
                }
            }

            // 4. Check Primary Chronic Condition criteria
            if ($isMatched && isset($conditions['condition_contains'])) {
                $matchedCondition = $this->findMatchingString($chronicDiseases, (array) $conditions['condition_contains']);
                if ($matchedCondition === null) {
                    $isMatched = false;
                } else {
                    $matchedData['primary_condition'] = $matchedCondition;
                    $supportingFactors[] = "وجود تشخيص/حالة مزمنة مسجلة: «{$matchedCondition}».";
                }
            }

            // 5. Check Secondary Chronic Condition criteria
            if ($isMatched && isset($conditions['condition_contains_secondary'])) {
                $matchedSecondaryCondition = $this->findMatchingString($chronicDiseases, (array) $conditions['condition_contains_secondary']);
                if ($matchedSecondaryCondition === null) {
                    $isMatched = false;
                } else {
                    $matchedData['secondary_condition'] = $matchedSecondaryCondition;
                    $supportingFactors[] = "وجود حالة مزمنة ثانية مسجلة: «{$matchedSecondaryCondition}».";
                }
            }

            // 6. Check Allergy criteria
            if ($isMatched && isset($conditions['allergy_contains'])) {
                $matchedAllergy = $this->findMatchingString($allergies, (array) $conditions['allergy_contains']);
                if ($matchedAllergy === null) {
                    $isMatched = false;
                } else {
                    $matchedData['allergy'] = $matchedAllergy;
                    $supportingFactors[] = "تسجيل حساسية من: «{$matchedAllergy}».";
                }
            }

            if ($isMatched) {
                $riskType = $rule->risk_type instanceof RiskType ? $rule->risk_type : ($rule->risk_type ? RiskType::from($rule->risk_type) : RiskType::Safety);
                $evidenceStrength = $rule->evidence_strength instanceof EvidenceStrength ? $rule->evidence_strength : ($rule->evidence_strength ? EvidenceStrength::from($rule->evidence_strength) : EvidenceStrength::Moderate);
                $verificationStatus = $rule->verification_status instanceof VerificationStatus ? $rule->verification_status : ($rule->verification_status ? VerificationStatus::from($rule->verification_status) : VerificationStatus::Draft);

                $findings->push(new RiskFinding(
                    ruleId: $rule->id,
                    ruleCode: $rule->rule_code,
                    conditionType: $rule->condition_type,
                    findingTextAr: $rule->finding_text_ar,
                    recommendedActionAr: $rule->recommended_action_ar,
                    severityLevel: $rule->severity_level,
                    sourceReference: $rule->source_reference,
                    matchedData: $matchedData,
                    riskType: $riskType,
                    riskCategory: $rule->risk_category,
                    ruleVersion: $rule->rule_version ?? '1.0',
                    potentialRiskAr: $rule->potential_risk_ar,
                    monitoringActionAr: $rule->monitoring_action_ar ?? $rule->recommended_action_ar,
                    monitoringInterval: $rule->monitoring_interval,
                    monitoringIntervalUnit: $rule->monitoring_interval_unit,
                    timeHorizon: $rule->time_horizon,
                    evidenceStrength: $evidenceStrength,
                    verificationStatus: $verificationStatus,
                    supportingFactors: $supportingFactors,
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
        $patient->unsetRelation('medicalInfo')
            ->unsetRelation('conditions')
            ->unsetRelation('prescriptions')
            ->unsetRelation('radiologies')
            ->unsetRelation('medicalRequests')
            ->unsetRelation('appointments');

        $patient->load(['medicalInfo', 'conditions', 'prescriptions', 'radiologies', 'medicalRequests', 'appointments']);

        $medications = $patient->all_medications;
        $chronicDiseases = $patient->all_chronic_diseases;
        $allergies = $patient->all_allergies;
        $hasRadiologies = $patient->radiologies->isNotEmpty();
        $hasMedicalRequests = $patient->medicalRequests->isNotEmpty();

        // Also count appointments that carry a diagnosis or linked prescriptions
        $hasAppointmentDiagnosis = $patient->appointments
            ->filter(fn ($apt) => ! empty(trim((string) ($apt->diagnosis ?? ''))))
            ->isNotEmpty();

        $hasAppointmentPrescriptions = $patient->appointments
            ->filter(fn ($apt) => $apt->prescriptions()->exists())
            ->isNotEmpty();

        return ! empty($medications)
            || ! empty($chronicDiseases)
            || ! empty($allergies)
            || $hasRadiologies
            || $hasMedicalRequests
            || $hasAppointmentDiagnosis
            || $hasAppointmentPrescriptions;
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
