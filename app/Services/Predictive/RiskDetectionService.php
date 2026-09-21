<?php

namespace App\Services\Predictive;

use App\DTOs\PredictiveRiskDTO;
use App\DTOs\TrendItemDTO;

class RiskDetectionService
{
    public function __construct(
        protected EvidenceCollector $evidenceCollector,
        protected ClinicalRecommendationService $recommendationService,
    ) {}

    /**
     * Detect clinical risks across domains using cross-domain correlation.
     *
     * @param  array<string, mixed>  $features
     * @param  array<string, TrendItemDTO>  $trends
     * @param  array<string, mixed>  $rawAggregated
     * @return array<int, PredictiveRiskDTO>
     */
    public function detect(array $features, array $trends, array $rawAggregated): array
    {
        $risks = [];

        // 1. Evaluate Metabolic Risk (خطر متزايد لاضطراب التمثيل الغذائي والسكري)
        $metabolicRisk = $this->evaluateMetabolicRisk($features, $trends, $rawAggregated);
        if ($metabolicRisk) {
            $risks[] = $metabolicRisk;
        }

        // 2. Evaluate Renal Deterioration Risk (خطر تراجع كفاءة وظائف الكلى)
        $renalRisk = $this->evaluateRenalRisk($features, $trends, $rawAggregated);
        if ($renalRisk) {
            $risks[] = $renalRisk;
        }

        // 3. Evaluate Cardiovascular Risk (خطر المضاعفات الوعائية والقلبية)
        $cardioRisk = $this->evaluateCardiovascularRisk($features, $trends, $rawAggregated);
        if ($cardioRisk) {
            $risks[] = $cardioRisk;
        }

        // 4. Evaluate Medication Safety & Adverse Reaction Risk
        $medSafetyRisk = $this->evaluateMedicationSafetyRisk($features, $rawAggregated);
        if ($medSafetyRisk) {
            $risks[] = $medSafetyRisk;
        }

        // 5. Evaluate Hepatic Risk (if indications exist)
        $hepaticRisk = $this->evaluateHepaticRisk($features, $trends, $rawAggregated);
        if ($hepaticRisk) {
            $risks[] = $hepaticRisk;
        }

        // If no elevated risks were detected and patient has adequate data, provide a baseline well-managed profile
        if (empty($risks) && ! empty($rawAggregated['has_sufficient_longitudinal_data'])) {
            $risks[] = new PredictiveRiskDTO(
                riskId: 'PR-STABLE-01',
                category: 'other',
                potentialCondition: 'المؤشرات الحيوية والأيضية تقع ضمن النطاق المستقر حالياً',
                riskLevel: 'low',
                evidenceStrength: 'moderate',
                clinicalRationale: 'بناءً على مراجعة السجلات المعملية والعلامات الحيوية الحالية، لم يتم رصد أي انحرافات حادة أو تدهور متسارع في المؤشرات الرئيسية.',
                supportingEvidence: [],
                trendAnalysis: array_values($trends),
                potentialContributingFactors: ['الالتزام بالخطة العلاجية الحالية', 'استقرار القراءات الدورية'],
                recommendedClinicalActions: ['الاستمرار في المتابعة السريرية الروتينية وفق المواعيد المجدولة.'],
                dataSources: [],
                requiresPhysicianReview: false,
                timeframeHorizon: 'متابعة روتينية',
            );
        }

        return $risks;
    }

    protected function evaluateMetabolicRisk(array $features, array $trends, array $raw): ?PredictiveRiskDTO
    {
        $hba1cTrend = $trends['hba1c'] ?? null;
        $fpgTrend = $trends['fasting_glucose'] ?? null;
        $bmiTrend = $trends['bmi'] ?? null;
        $corticosteroids = $features['drug_classes']['corticosteroids'] ?? [];
        $bmi = $features['current_metrics']['bmi'] ?? null;
        $hasKnownDiabetes = $features['comorbidities']['has_diabetes'] ?? false;

        $supportingEvidence = [];
        $contributingFactors = [];
        $dataSources = [];
        $scorePoints = 0;

        // Condition A: HbA1c progression or elevation
        if ($hba1cTrend && count($hba1cTrend->dataPoints) > 0) {
            $latest = end($hba1cTrend->dataPoints);
            $first = $hba1cTrend->dataPoints[0];
            $latestVal = (float) $latest['value'];
            $firstVal = (float) $first['value'];

            $isIncreasing = $hba1cTrend->direction === 'increasing' || ($latestVal > $firstVal);
            $isAbnormal = $latestVal >= 5.7;

            if ($isIncreasing || $isAbnormal) {
                $scorePoints += ($latestVal >= 6.5 ? 3 : ($latestVal >= 5.7 ? 2 : 1));
                if ($isIncreasing && count($hba1cTrend->dataPoints) >= 2) {
                    $scorePoints += 1;
                }

                $supportingEvidence[] = $this->evidenceCollector->collectItem(
                    factorName: 'السكر التراكمي (HbA1c)',
                    currentValue: "{$latestVal}%",
                    previousValue: count($hba1cTrend->dataPoints) >= 2 ? "{$firstVal}%" : null,
                    trendDirection: $isIncreasing ? 'increasing' : 'stable',
                    sourceType: $latest['source_type'] ?? 'laboratory',
                    sourceId: $latest['source_id'] ?? null,
                    sourceDate: $latest['date'],
                    isAbnormal: $isAbnormal,
                );

                $contributingFactors[] = "تسارع منحنى السكر التراكمي من {$firstVal}% إلى {$latestVal}%";
                $dataSources[] = ['type' => 'laboratory', 'label' => "تحليل سكر تراكمي ({$latestVal}%)", 'date' => $latest['date'], 'url' => null];
            }
        }

        // Condition B: Fasting Glucose
        if ($fpgTrend && count($fpgTrend->dataPoints) > 0) {
            $latestFpg = end($fpgTrend->dataPoints);
            $firstFpg = $fpgTrend->dataPoints[0];
            $fpgVal = (float) $latestFpg['value'];

            if ($fpgVal >= 100) {
                $scorePoints += ($fpgVal >= 126 ? 3 : 2);
                $supportingEvidence[] = $this->evidenceCollector->collectItem(
                    factorName: 'سكر الدم الصائم (FPG)',
                    currentValue: "{$fpgVal} mg/dL",
                    previousValue: count($fpgTrend->dataPoints) >= 2 ? "{$firstFpg['value']} mg/dL" : null,
                    trendDirection: $fpgVal > (float) $firstFpg['value'] ? 'increasing' : 'stable',
                    sourceType: $latestFpg['source_type'] ?? 'laboratory',
                    sourceId: $latestFpg['source_id'] ?? null,
                    sourceDate: $latestFpg['date'],
                    isAbnormal: true,
                );
                $contributingFactors[] = "قراءات سكر صائم مرتفعة ({$fpgVal} mg/dL)";
                $dataSources[] = ['type' => 'laboratory', 'label' => "فحص سكر صائم ({$fpgVal} mg/dL)", 'date' => $latestFpg['date'], 'url' => null];
            }
        }

        // Condition C: BMI & Obesity
        if ($bmi && $bmi >= 28.0) {
            $scorePoints += ($bmi >= 32.0 ? 3 : 2);
            $prevBmi = ($bmiTrend && count($bmiTrend->dataPoints) >= 2) ? $bmiTrend->dataPoints[0]['display'] : null;

            $supportingEvidence[] = $this->evidenceCollector->collectItem(
                factorName: 'مؤشر كتلة الجسم (BMI)',
                currentValue: (string) $bmi,
                previousValue: $prevBmi,
                trendDirection: ($bmiTrend && $bmiTrend->direction === 'increasing') ? 'increasing' : 'stable',
                sourceType: 'medical_info',
                sourceId: $raw['patient']->medicalInfo?->id ?? $raw['patient']->id,
                sourceDate: now()->format('Y-m-d'),
                isAbnormal: $bmi >= 30,
            );
            $contributingFactors[] = "ارتفاع مؤشر كتلة الجسم (BMI = {$bmi}) مصنف ضمن فئة السمنة";
        }

        // Condition D: Corticosteroid exposure
        if (! empty($corticosteroids)) {
            $scorePoints += 2;
            $drugName = $corticosteroids[0]['name'] ?? 'كورتيزون';
            $drugDate = $corticosteroids[0]['date'] ?? now()->format('Y-m-d');

            $supportingEvidence[] = $this->evidenceCollector->collectItem(
                factorName: 'علاج ستيرويدي قشري',
                currentValue: $drugName,
                previousValue: null,
                trendDirection: 'active',
                sourceType: 'prescription',
                sourceId: $corticosteroids[0]['source_id'] ?? null,
                sourceDate: $drugDate,
                isAbnormal: true,
            );
            $contributingFactors[] = "استخدام علاجات ستيرويدية قشرية ({$drugName}) ذات أثر مثبت في رفع مقاومة الأنسولين";
            $dataSources[] = ['type' => 'prescription', 'label' => "روشتة علاج: {$drugName}", 'date' => $drugDate, 'url' => null];
        }

        if ($scorePoints < 3) {
            return null; // Insufficient threshold for metabolic risk
        }

        $riskLevel = $scorePoints >= 6 ? 'high' : ($scorePoints >= 4 ? 'moderate' : 'low');
        $evidenceStrength = (count($supportingEvidence) >= 3 && $hba1cTrend) ? 'strong' : 'moderate';

        $title = $hasKnownDiabetes
            ? 'مؤشرات لاضطراب التحكم الأيضي وتصاعد مقاومة الأنسولين'
            : 'خطر سريري محتمل للإصابة بالسكري من النوع الثاني واضطراب التمثيل الغذائي';

        $rationale = 'استناداً إلى اقتران عدة محددات حيوية متزامنة: '.implode('، إضافة إلى ', $contributingFactors).'. تشير الأدبيات الطبية إلى أن تضافر زيادة الوزن مع تصاعد السكر التراكمي واستخدام الكورتيزون يمثل بيئة سريرية عالية الخطورة لتطور خلل أيضي يستدعي المتابعة.';

        $trendSubset = array_filter([$hba1cTrend, $fpgTrend, $bmiTrend]);

        return new PredictiveRiskDTO(
            riskId: 'PR-METABOLIC-01',
            category: 'metabolic',
            potentialCondition: $title,
            riskLevel: $riskLevel,
            evidenceStrength: $evidenceStrength,
            clinicalRationale: $rationale,
            supportingEvidence: $supportingEvidence,
            trendAnalysis: array_values($trendSubset),
            potentialContributingFactors: $contributingFactors,
            recommendedClinicalActions: $this->recommendationService->generate('metabolic', [
                'has_corticosteroids' => ! empty($corticosteroids),
                'elevated_bmi' => $bmi && $bmi >= 30,
            ]),
            dataSources: $dataSources,
            requiresPhysicianReview: true,
            timeframeHorizon: 'خلال 6 إلى 12 شهراً القادمة ما لم يتم التدخل',
            icd10Hint: 'E11.9 / R73.03',
        );
    }

    protected function evaluateRenalRisk(array $features, array $trends, array $raw): ?PredictiveRiskDTO
    {
        $creatTrend = $trends['creatinine'] ?? null;
        $egfrTrend = $trends['egfr'] ?? null;
        $chemo = $features['drug_classes']['chemotherapy'] ?? [];
        $nsaids = $features['drug_classes']['nsaids'] ?? [];

        $supportingEvidence = [];
        $contributingFactors = [];
        $dataSources = [];
        $scorePoints = 0;

        // Check Creatinine
        if ($creatTrend && count($creatTrend->dataPoints) > 0) {
            $latest = end($creatTrend->dataPoints);
            $first = $creatTrend->dataPoints[0];
            $latestVal = (float) $latest['value'];

            if ($latestVal >= 1.2 || $creatTrend->direction === 'increasing') {
                $scorePoints += ($latestVal >= 1.5 ? 3 : 2);
                $supportingEvidence[] = $this->evidenceCollector->collectItem(
                    factorName: 'الكرياتينين بالدم (Creatinine)',
                    currentValue: "{$latestVal} mg/dL",
                    previousValue: count($creatTrend->dataPoints) >= 2 ? "{$first['value']} mg/dL" : null,
                    trendDirection: $creatTrend->direction,
                    sourceType: $latest['source_type'] ?? 'laboratory',
                    sourceId: $latest['source_id'] ?? null,
                    sourceDate: $latest['date'],
                    isAbnormal: $latestVal >= 1.2,
                );
                $contributingFactors[] = "ارتفاع مستوى الكرياتينين بالدم إلى ({$latestVal} mg/dL)";
                $dataSources[] = ['type' => 'laboratory', 'label' => "تحليل وظائف كلى ({$latestVal} mg/dL)", 'date' => $latest['date'], 'url' => null];
            }
        }

        // Check eGFR
        if ($egfrTrend && count($egfrTrend->dataPoints) > 0) {
            $latestEgfr = end($egfrTrend->dataPoints);
            $firstEgfr = $egfrTrend->dataPoints[0];
            $egfrVal = (float) $latestEgfr['value'];

            if ($egfrVal < 90 || $egfrTrend->direction === 'decreasing') {
                $scorePoints += ($egfrVal < 60 ? 3 : 2);
                $supportingEvidence[] = $this->evidenceCollector->collectItem(
                    factorName: 'معدل الترشيح الكبيبي (eGFR)',
                    currentValue: "{$egfrVal} mL/min",
                    previousValue: count($egfrTrend->dataPoints) >= 2 ? "{$firstEgfr['value']} mL/min" : null,
                    trendDirection: $egfrTrend->direction,
                    sourceType: $latestEgfr['source_type'] ?? 'laboratory',
                    sourceId: $latestEgfr['source_id'] ?? null,
                    sourceDate: $latestEgfr['date'],
                    isAbnormal: $egfrVal < 60,
                );
                $contributingFactors[] = "انخفاض معدل الترشيح الكبيبي (eGFR) إلى ({$egfrVal} mL/min)";
                $dataSources[] = ['type' => 'laboratory', 'label' => "قياس معدل الترشيح ({$egfrVal} mL/min)", 'date' => $latestEgfr['date'], 'url' => null];
            }
        }

        // Check Chemotherapy (Vepesid / Etoposide)
        if (! empty($chemo)) {
            $scorePoints += 2;
            $chemoName = $chemo[0]['name'] ?? 'علاج كيميائي';
            $supportingEvidence[] = $this->evidenceCollector->collectItem(
                factorName: 'علاج كيميائي عالي الأثر',
                currentValue: $chemoName,
                previousValue: null,
                trendDirection: 'active',
                sourceType: 'prescription',
                sourceId: $chemo[0]['source_id'] ?? null,
                sourceDate: $chemo[0]['date'] ?? null,
                isAbnormal: true,
            );
            $contributingFactors[] = "تلقي علاج كيميائي ({$chemoName}) يتطلب متابعة مستمرة للسمية الكلوية";
            $dataSources[] = ['type' => 'prescription', 'label' => "علاج: {$chemoName}", 'date' => $chemo[0]['date'] ?? now()->format('Y-m-d'), 'url' => null];
        }

        // Check NSAIDs
        if (! empty($nsaids)) {
            $scorePoints += 2;
            $nsaidName = $nsaids[0]['name'] ?? 'مسكن NSAID';
            $supportingEvidence[] = $this->evidenceCollector->collectItem(
                factorName: 'مضادات الالتهاب اللاستيرويدية (NSAIDs)',
                currentValue: $nsaidName,
                previousValue: null,
                trendDirection: 'active',
                sourceType: 'prescription',
                sourceId: $nsaids[0]['source_id'] ?? null,
                sourceDate: $nsaids[0]['date'] ?? null,
                isAbnormal: true,
            );
            $contributingFactors[] = "استخدام مسكنات ومضادات التهاب ({$nsaidName}) قد تحد من تدفق الدم الكلوي";
        }

        if ($scorePoints < 3) {
            return null;
        }

        $riskLevel = $scorePoints >= 5 ? 'high' : 'moderate';
        $evidenceStrength = count($supportingEvidence) >= 2 ? 'strong' : 'moderate';

        $rationale = 'رصدت الخوارزمية تزامن '.implode(' مع ', $contributingFactors).'. هذا الاقتران يزيد من احتمالية حدوث قصور أو إجهاد كلوي حاد/مزمن ويستلزم مراقبة سريرية دقيقة للشوارد ووظائف الإخراج.';

        return new PredictiveRiskDTO(
            riskId: 'PR-RENAL-01',
            category: 'renal',
            potentialCondition: 'مؤشرات احتمالية لتراجع الوظيفة الكلوية وإجهاد الإفراز الدوائي',
            riskLevel: $riskLevel,
            evidenceStrength: $evidenceStrength,
            clinicalRationale: $rationale,
            supportingEvidence: $supportingEvidence,
            trendAnalysis: array_values(array_filter([$creatTrend, $egfrTrend])),
            potentialContributingFactors: $contributingFactors,
            recommendedClinicalActions: $this->recommendationService->generate('renal', [
                'has_chemo' => ! empty($chemo),
                'has_nsaids' => ! empty($nsaids),
            ]),
            dataSources: $dataSources,
            requiresPhysicianReview: true,
            timeframeHorizon: 'خلال 30 إلى 90 يوماً القادمة',
            icd10Hint: 'N18.9 / N17.9',
        );
    }

    protected function evaluateCardiovascularRisk(array $features, array $trends, array $raw): ?PredictiveRiskDTO
    {
        $bpTrend = $trends['blood_pressure'] ?? null;
        $hasHypertension = $features['comorbidities']['has_hypertension'] ?? false;
        $age = $features['current_metrics']['age'] ?? 0;
        $bmi = $features['current_metrics']['bmi'] ?? null;

        $supportingEvidence = [];
        $contributingFactors = [];
        $dataSources = [];
        $scorePoints = 0;

        if ($bpTrend && count($bpTrend->dataPoints) > 0) {
            $latest = end($bpTrend->dataPoints);
            $sys = (int) $latest['value'];

            if ($sys >= 135) {
                $scorePoints += ($sys >= 150 ? 3 : 2);
                $supportingEvidence[] = $this->evidenceCollector->collectItem(
                    factorName: 'ضغط الدم الانقباضي (SBP)',
                    currentValue: "{$sys} mmHg",
                    previousValue: count($bpTrend->dataPoints) >= 2 ? "{$bpTrend->dataPoints[0]['value']} mmHg" : null,
                    trendDirection: $bpTrend->direction,
                    sourceType: 'appointment',
                    sourceDate: $latest['date'],
                    isAbnormal: $sys >= 140,
                );
                $contributingFactors[] = "تسجيل قراءات ضغط دم انقباضي متصاعدة تصل إلى ({$sys} mmHg)";
                $dataSources[] = ['type' => 'appointment', 'label' => "قياس ضغط الدم ({$sys} mmHg)", 'date' => $latest['date'], 'url' => null];
            }
        } elseif ($hasHypertension) {
            $scorePoints += 2;
            $contributingFactors[] = 'تشخيص مرضي سابق بارتفاع ضغط الدم المزمن';
        }

        if ($age >= 55) {
            $scorePoints += 1;
            $contributingFactors[] = "العمر ({$age} سنة) يشكل عاملاً مساعداً في المخاطر الوعائية";
        }

        if ($bmi && $bmi >= 30) {
            $scorePoints += 1;
        }

        if ($scorePoints < 3) {
            return null;
        }

        $riskLevel = $scorePoints >= 4 ? 'moderate' : 'low';

        return new PredictiveRiskDTO(
            riskId: 'PR-CARDIO-01',
            category: 'cardiovascular',
            potentialCondition: 'مؤشرات سريرية تدعو لمراجعة وتقييم المخاطر القلبية الوعائية',
            riskLevel: $riskLevel,
            evidenceStrength: count($supportingEvidence) >= 2 ? 'strong' : 'moderate',
            clinicalRationale: 'البيانات المسجلة توضح '.implode(' بالإضافة إلى ', $contributingFactors).'، مما يبرر تكثيف الفحص الوعائي وضبط الضغط الشرياني.',
            supportingEvidence: $supportingEvidence,
            trendAnalysis: array_values(array_filter([$bpTrend])),
            potentialContributingFactors: $contributingFactors,
            recommendedClinicalActions: $this->recommendationService->generate('cardiovascular', []),
            dataSources: $dataSources,
            requiresPhysicianReview: true,
            timeframeHorizon: 'خلال 6 أشهر',
            icd10Hint: 'I10 / I25.9',
        );
    }

    protected function evaluateMedicationSafetyRisk(array $features, array $raw): ?PredictiveRiskDTO
    {
        $chemo = $features['drug_classes']['chemotherapy'] ?? [];
        $nsaids = $features['drug_classes']['nsaids'] ?? [];
        $corticosteroids = $features['drug_classes']['corticosteroids'] ?? [];

        // Check dangerous combination: Chemotherapy + NSAID
        if (! empty($chemo) && ! empty($nsaids)) {
            $chemoName = $chemo[0]['name'];
            $nsaidName = $nsaids[0]['name'];

            $supportingEvidence = [
                $this->evidenceCollector->collectItem('دواء أولي (العلاج الكيميائي)', $chemoName, null, 'active', 'prescription', $chemo[0]['source_id'] ?? null, $chemo[0]['date'] ?? null, true),
                $this->evidenceCollector->collectItem('دواء متزامن (مسكن NSAID)', $nsaidName, null, 'active', 'prescription', $nsaids[0]['source_id'] ?? null, $nsaids[0]['date'] ?? null, true),
            ];

            return new PredictiveRiskDTO(
                riskId: 'PR-SAFETY-01',
                category: 'medication_safety',
                potentialCondition: 'خطر تداخل دوائي محتمل: سمية كلوية ومخاطر نزف هضمي متزايدة',
                riskLevel: 'high',
                evidenceStrength: 'strong',
                clinicalRationale: "تم رصد التزامن الدوائي بين العلاج الكيميائي ({$chemoName}) ومضادات الالتهاب غير الستيرويدية ({$nsaidName}). هذا التزامن يثبط إنتاج البروستاجلاندين الكلوي ويزيد من خطر النزف الهضمي في ظل تثبيط الصفائح.",
                supportingEvidence: $supportingEvidence,
                trendAnalysis: [],
                potentialContributingFactors: [
                    "تزامن صرف {$chemoName} مع {$nsaidName}",
                    'آلية التداخل الدوائي التثبيطية للوظيفة الكلوية والصفائح',
                ],
                recommendedClinicalActions: $this->recommendationService->generate('medication_safety', []),
                dataSources: [
                    ['type' => 'prescription', 'label' => "علاج: {$chemoName}", 'date' => $chemo[0]['date'] ?? now()->format('Y-m-d'), 'url' => null],
                    ['type' => 'prescription', 'label' => "علاج: {$nsaidName}", 'date' => $nsaids[0]['date'] ?? now()->format('Y-m-d'), 'url' => null],
                ],
                requiresPhysicianReview: true,
                timeframeHorizon: 'إجراء سريري فوري',
                icd10Hint: 'T88.7',
            );
        }

        // Check Corticosteroid + NSAID (ulcerogenic risk)
        if (! empty($corticosteroids) && ! empty($nsaids)) {
            $cortName = $corticosteroids[0]['name'];
            $nsaidName = $nsaids[0]['name'];

            return new PredictiveRiskDTO(
                riskId: 'PR-SAFETY-02',
                category: 'medication_safety',
                potentialCondition: 'خطر تداخل دوائي: تقرحات ونزف الغشاء المخاطي الهضمي',
                riskLevel: 'moderate',
                evidenceStrength: 'strong',
                clinicalRationale: "الجمع بين الستيرويد ({$cortName}) ومسكنات NSAID ({$nsaidName}) يضاعف خطر التقرحات الهضمية بنحو 4 أضعاف ما لم يتم استخدام حماية معدية كافية.",
                supportingEvidence: [
                    $this->evidenceCollector->collectItem('كورتيزون', $cortName, null, 'active', 'prescription'),
                    $this->evidenceCollector->collectItem('مسكن NSAID', $nsaidName, null, 'active', 'prescription'),
                ],
                trendAnalysis: [],
                potentialContributingFactors: ["الجمع بين {$cortName} و {$nsaidName}"],
                recommendedClinicalActions: [
                    'التأكد من استخدام مثبط لمضخة البروتون (PPI) لحماية بطانة المعدة.',
                    'تقييم إمكانية استبدال الـ NSAID بمسكن باراسيتامول.',
                ],
                dataSources: [],
                requiresPhysicianReview: true,
                timeframeHorizon: 'خلال فترة الاستخدام المتزامن',
            );
        }

        return null;
    }

    protected function evaluateHepaticRisk(array $features, array $trends, array $raw): ?PredictiveRiskDTO
    {
        $altTrend = $trends['alt'] ?? null;
        $astTrend = $trends['ast'] ?? null;
        $antibiotics = $features['drug_classes']['antibiotics'] ?? [];

        if (($altTrend && count($altTrend->dataPoints) > 0) || ($astTrend && count($astTrend->dataPoints) > 0)) {
            $latestAlt = $altTrend ? end($altTrend->dataPoints)['value'] : 0;
            $latestAst = $astTrend ? end($astTrend->dataPoints)['value'] : 0;

            if ($latestAlt > 50 || $latestAst > 50) {
                $supportingEvidence = [];
                if ($latestAlt > 50) {
                    $supportingEvidence[] = $this->evidenceCollector->collectItem('إنزيم الكبد ALT', "{$latestAlt} U/L", null, 'elevated', 'laboratory', null, null, true);
                }
                if ($latestAst > 50) {
                    $supportingEvidence[] = $this->evidenceCollector->collectItem('إنزيم الكبد AST', "{$latestAst} U/L", null, 'elevated', 'laboratory', null, null, true);
                }

                return new PredictiveRiskDTO(
                    riskId: 'PR-HEPATIC-01',
                    category: 'hepatic',
                    potentialCondition: 'مؤشرات لإجهاد أو سمية كبدية تتطلب المتابعة الإنزيمية',
                    riskLevel: ($latestAlt > 100 || $latestAst > 100) ? 'high' : 'moderate',
                    evidenceStrength: 'moderate',
                    clinicalRationale: "تسجيل ارتفاع في إنزيمات الكبد (ALT: {$latestAlt} U/L, AST: {$latestAst} U/L) يستدعي التحقق السريري ومراجعة الأدوية المستقلبة كبدياً.",
                    supportingEvidence: $supportingEvidence,
                    trendAnalysis: array_values(array_filter([$altTrend, $astTrend])),
                    potentialContributingFactors: ['ارتفاع الإنزيمات الكبدية المسجلة'],
                    recommendedClinicalActions: $this->recommendationService->generate('hepatic', []),
                    dataSources: [],
                    requiresPhysicianReview: true,
                    timeframeHorizon: 'خلال 30 يوماً',
                    icd10Hint: 'R74.0',
                );
            }
        }

        return null;
    }
}
