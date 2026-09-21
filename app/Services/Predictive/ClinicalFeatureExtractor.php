<?php

namespace App\Services\Predictive;

use Illuminate\Support\Collection;

class ClinicalFeatureExtractor
{
    /**
     * Extract normalized clinical biomarkers, drug categories, and high-risk flags.
     *
     * @param  array<string, mixed>  $aggregatedData
     * @return array<string, mixed>
     */
    public function extract(array $aggregatedData): array
    {
        return [
            'biomarker_series' => $this->extractBiomarkerSeries($aggregatedData),
            'drug_classes' => $this->categorizeMedications($aggregatedData['medication_history'] ?? collect()),
            'comorbidities' => $this->detectComorbidities($aggregatedData),
            'current_vitals' => $this->extractLatestVitals($aggregatedData),
            'current_metrics' => $aggregatedData['demographics'] ?? [],
        ];
    }

    /**
     * Extract longitudinal chronological series for key laboratory & biometric markers.
     */
    protected function extractBiomarkerSeries(array $data): array
    {
        $series = [
            'hba1c' => [],
            'fasting_glucose' => [],
            'creatinine' => [],
            'egfr' => [],
            'alt' => [],
            'ast' => [],
            'bmi' => [],
            'weight' => [],
            'blood_pressure' => [],
        ];

        // 1. Process Lab Results
        /** @var Collection $labs */
        $labs = $data['lab_results'] ?? collect();
        foreach ($labs as $lab) {
            $text = mb_strtolower((string) ($lab['title'].' '.$lab['result']));
            $date = $lab['date'];
            $sourceId = $lab['source_id'];
            $sourceType = $lab['source_type'];

            // HbA1c matching (e.g. 5.4%, 6.1, 7.2%)
            if (preg_match('/(?:hba1c|تراكمي|السكر التراكمي)[^\d]*(\d{1,2}(?:\.\d{1,2})?)\s*%/iu', $text, $m) ||
                (preg_match('/(?:hba1c|تراكمي)/iu', $text) && preg_match('/(\d{1,2}\.\d{1,2})/u', $text, $m))) {
                $val = (float) $m[1];
                if ($val >= 3.5 && $val <= 20) {
                    $series['hba1c'][] = [
                        'date' => $date,
                        'value' => $val,
                        'display' => "{$val}%",
                        'source_id' => $sourceId,
                        'source_type' => $sourceType,
                    ];
                }
            }

            // Fasting Glucose (e.g. 118 mg/dL, 95 mg)
            if (preg_match('/(?:fasting|صائم|سكر صائم)[^\d]*(\d{2,3}(?:\.\d{1,2})?)/iu', $text, $m) ||
                (preg_match('/(?:glucose|سكر)/iu', $text) && preg_match('/(\d{2,3})\s*(?:mg\/dl|ملجم)/iu', $text, $m))) {
                $val = (float) $m[1];
                if ($val >= 40 && $val <= 600) {
                    $series['fasting_glucose'][] = [
                        'date' => $date,
                        'value' => $val,
                        'display' => "{$val} mg/dL",
                        'source_id' => $sourceId,
                        'source_type' => $sourceType,
                    ];
                }
            }

            // Serum Creatinine (e.g. 1.4 mg/dL, 0.9)
            if (preg_match('/(?:creatinine|كرياتينين)[^\d]*(\d{1,2}(?:\.\d{1,2})?)/iu', $text, $m)) {
                $val = (float) $m[1];
                if ($val >= 0.2 && $val <= 15) {
                    $series['creatinine'][] = [
                        'date' => $date,
                        'value' => $val,
                        'display' => "{$val} mg/dL",
                        'source_id' => $sourceId,
                        'source_type' => $sourceType,
                    ];
                }
            }

            // eGFR (e.g. 64 mL/min, 90)
            if (preg_match('/(?:egfr|gfr|ترشيح)[^\d]*(\d{2,3}(?:\.\d{1,2})?)/iu', $text, $m)) {
                $val = (float) $m[1];
                if ($val >= 5 && $val <= 200) {
                    $series['egfr'][] = [
                        'date' => $date,
                        'value' => $val,
                        'display' => "{$val} mL/min",
                        'source_id' => $sourceId,
                        'source_type' => $sourceType,
                    ];
                }
            }

            // ALT / AST (Liver Enzymes)
            if (preg_match('/(?:alt|sgpt)[^\d]*(\d{2,3})/iu', $text, $m)) {
                $val = (float) $m[1];
                $series['alt'][] = [
                    'date' => $date,
                    'value' => $val,
                    'display' => "{$val} U/L",
                    'source_id' => $sourceId,
                    'source_type' => $sourceType,
                ];
            }
            if (preg_match('/(?:ast|sgot)[^\d]*(\d{2,3})/iu', $text, $m)) {
                $val = (float) $m[1];
                $series['ast'][] = [
                    'date' => $date,
                    'value' => $val,
                    'display' => "{$val} U/L",
                    'source_id' => $sourceId,
                    'source_type' => $sourceType,
                ];
            }
        }

        // 2. Process Vitals History (Blood Pressure & Glucose from appointments)
        /** @var Collection $vitals */
        $vitals = $data['vitals_history'] ?? collect();
        foreach ($vitals as $v) {
            if (! empty($v['bp'])) {
                if (preg_match('/(\d{2,3})\s*[\/\\]\s*(\d{2,3})/', (string) $v['bp'], $m)) {
                    $sys = (int) $m[1];
                    $dia = (int) $m[2];
                    $series['blood_pressure'][] = [
                        'date' => $v['date'],
                        'value' => $sys,
                        'diastolic' => $dia,
                        'display' => "{$sys}/{$dia} mmHg",
                        'source_id' => $v['source_id'],
                        'source_type' => $v['source_type'],
                    ];
                }
            }
            if (! empty($v['sugar'])) {
                $sugVal = (float) preg_replace('/[^\d.]/', '', (string) $v['sugar']);
                if ($sugVal > 40 && $sugVal < 600) {
                    $series['fasting_glucose'][] = [
                        'date' => $v['date'],
                        'value' => $sugVal,
                        'display' => "{$sugVal} mg/dL",
                        'source_id' => $v['source_id'],
                        'source_type' => $v['source_type'],
                    ];
                }
            }
        }

        // 3. Process Nutrition Records (BMI and Weight longitudinal changes)
        /** @var Collection $nutrition */
        $nutrition = $data['nutrition_records'] ?? collect();
        foreach ($nutrition as $n) {
            if (! empty($n['bmi'])) {
                $series['bmi'][] = [
                    'date' => $n['date'],
                    'value' => (float) $n['bmi'],
                    'display' => (string) $n['bmi'],
                    'source_id' => $n['source_id'],
                    'source_type' => $n['source_type'],
                ];
            }
            if (! empty($n['weight'])) {
                $series['weight'][] = [
                    'date' => $n['date'],
                    'value' => (float) $n['weight'],
                    'display' => "{$n['weight']} kg",
                    'source_id' => $n['source_id'],
                    'source_type' => $n['source_type'],
                ];
            }
        }

        // Add latest BMI if not in series
        $demoBmi = $data['demographics']['bmi'] ?? null;
        if ($demoBmi && empty($series['bmi'])) {
            $series['bmi'][] = [
                'date' => now()->format('Y-m-d'),
                'value' => (float) $demoBmi,
                'display' => (string) $demoBmi,
                'source_id' => null,
                'source_type' => 'demographics',
            ];
        }

        // Sort all arrays chronologically
        foreach ($series as $key => $items) {
            usort($items, fn ($a, $b) => strcmp($a['date'], $b['date']));
            $series[$key] = $items;
        }

        return $series;
    }

    /**
     * Categorize all patient medications into high-risk clinical drug classes.
     */
    protected function categorizeMedications(Collection $medications): array
    {
        $classes = [
            'corticosteroids' => [],
            'chemotherapy' => [],
            'nsaids' => [],
            'ppis' => [],
            'antidiabetics' => [],
            'antihypertensives' => [],
            'antibiotics' => [],
            'immunosuppressants' => [],
            'anticoagulants' => [],
        ];

        $patterns = [
            'corticosteroids' => '/(?:prednis|dexamethas|hydrocortis|betamethas|cortisone|كورتيزون|بريدنيزولون|ديكساميثازون)/iu',
            'chemotherapy' => '/(?:vepesid|etoposide|cisplatin|doxorubicin|cyclophosphamide|fluorouracil|كيميائي|إيتوبوسيد|فيبسيد)/iu',
            'nsaids' => '/(?:ibuprofen|voltaren|diclofenac|ketoprofen|ketofan|celebrex|naproxen|فولتارين|بروفين|كتافلام|كيتوفان|أسبرين)/iu',
            'ppis' => '/(?:pantoprazole|omeprazole|nexium|esomeprazole|controloc|بانتوبرازول|اوميبرازول|نيكسيوم|كونترولوك)/iu',
            'antidiabetics' => '/(?:metformin|glimepiride|januvia|insulin|gliclazide|سيدوفاج|جلوكوفاج|أنسولين|دياميكرون)/iu',
            'antihypertensives' => '/(?:concor|amlodipine|lisinopril|losartan|valsartan|capoten|كونكور|أملوديبين|كابوتن)/iu',
            'antibiotics' => '/(?:augmentin|amoxicillin|cipro|azithromycin|أوجمنتين|مضاد حيوي)/iu',
            'immunosuppressants' => '/(?:methotrexate|azathioprine|cyclosporine|ميثوتريكسات)/iu',
            'anticoagulants' => '/(?:warfarin|eliquis|xarelto|plavix|وارفارين|بلافيكس|إليكويس)/iu',
        ];

        foreach ($medications as $med) {
            $name = (string) ($med['name'] ?? '');
            foreach ($patterns as $classKey => $regex) {
                if (preg_match($regex, $name)) {
                    $classes[$classKey][] = [
                        'name' => $name,
                        'dosage' => $med['dosage'] ?? null,
                        'date' => $med['date'] ?? null,
                        'source_id' => $med['source_id'] ?? null,
                        'source_type' => $med['source_type'] ?? 'medication',
                    ];
                }
            }
        }

        return $classes;
    }

    /**
     * Identify established chronic conditions and comorbidities.
     */
    protected function detectComorbidities(array $data): array
    {
        $chronicList = array_map('mb_strtolower', $data['medical_history']['chronic_diseases'] ?? []);
        $historyText = implode(' ', $chronicList).' '.mb_strtolower((string) ($data['medical_history']['family_medical_history'] ?? ''));

        return [
            'has_diabetes' => (bool) preg_match('/(?:diabetes|سكري|سكر)/iu', $historyText),
            'has_hypertension' => (bool) preg_match('/(?:hypertension|ضغط|ضغط الدم)/iu', $historyText),
            'has_ckd' => (bool) preg_match('/(?:ckd|kidney|كلى|قصور كلوي)/iu', $historyText),
            'has_cvd' => (bool) preg_match('/(?:heart|قلب|شريان|احتشاء|cvd)/iu', $historyText),
            'has_liver_disease' => (bool) preg_match('/(?:liver|كبد|تليف)/iu', $historyText),
            'has_family_diabetes' => (bool) preg_match('/(?:سكر|diabetes)/iu', mb_strtolower((string) ($data['medical_history']['family_medical_history'] ?? ''))),
            'has_family_cardiac' => (bool) preg_match('/(?:قلب|heart)/iu', mb_strtolower((string) ($data['medical_history']['family_medical_history'] ?? ''))),
        ];
    }

    protected function extractLatestVitals(array $data): array
    {
        /** @var Collection $vitals */
        $vitals = $data['vitals_history'] ?? collect();
        $latest = $vitals->last();

        return [
            'bp' => $latest['bp'] ?? null,
            'pulse' => $latest['pulse'] ?? null,
            'sugar' => $latest['sugar'] ?? null,
            'date' => $latest['date'] ?? null,
        ];
    }
}
