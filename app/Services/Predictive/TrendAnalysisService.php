<?php

namespace App\Services\Predictive;

use App\DTOs\TrendItemDTO;

class TrendAnalysisService
{
    /**
     * Analyze longitudinal trends across biomarker series and return TrendItemDTO objects.
     *
     * @param  array<string, array<int, array<string, mixed>>>  $biomarkerSeries
     * @return array<string, TrendItemDTO>
     */
    public function analyze(array $biomarkerSeries): array
    {
        $trends = [];

        foreach ($biomarkerSeries as $markerKey => $points) {
            if (empty($points)) {
                continue;
            }

            $count = count($points);
            $first = $points[0];
            $last = $points[$count - 1];

            $firstVal = (float) $first['value'];
            $lastVal = (float) $last['value'];

            $deltaPct = null;
            if ($firstVal > 0 && $count >= 2) {
                $deltaPct = round((($lastVal - $firstVal) / $firstVal) * 100, 1);
            }

            $direction = $this->determineDirection($points, $deltaPct);
            $significance = $this->deriveClinicalSignificance($markerKey, $firstVal, $lastVal, $deltaPct, $count);
            $unit = $this->resolveUnit($markerKey);
            $markerLabel = $this->resolveMarkerLabel($markerKey);

            $formattedPoints = array_map(function ($p) {
                return [
                    'date' => $p['date'],
                    'value' => (float) $p['value'],
                    'display' => $p['display'] ?? (string) $p['value'],
                    'source_id' => $p['source_id'] ?? null,
                    'source_type' => $p['source_type'] ?? null,
                ];
            }, $points);

            $trends[$markerKey] = new TrendItemDTO(
                markerName: $markerLabel,
                dataPoints: $formattedPoints,
                deltaPercentage: $deltaPct,
                direction: $direction,
                clinicalSignificance: $significance,
                unit: $unit,
            );
        }

        return $trends;
    }

    protected function determineDirection(array $points, ?float $deltaPct): string
    {
        if (count($points) < 2 || $deltaPct === null) {
            return 'stable';
        }

        if ($deltaPct > 3.0) {
            return 'increasing';
        } elseif ($deltaPct < -3.0) {
            return 'decreasing';
        }

        return 'stable';
    }

    protected function deriveClinicalSignificance(string $key, float $first, float $last, ?float $delta, int $count): string
    {
        if ($count < 2) {
            return "قياس وحيد مسجل ({$last})";
        }

        return match ($key) {
            'hba1c' => $last > $first
                ? "ارتفاع تدريجي في نسبة السكر التراكمي من {$first}% إلى {$last}% بمعدل ({$delta}%)، مؤشر لتراجع حساسية الأنسولين."
                : ($last < $first ? "تحسن ملحوظ وانخفاض في السكر التراكمي من {$first}% إلى {$last}%." : 'استقرار قراءات السكر التراكمي.'),

            'fasting_glucose' => $last > $first
                ? "تصاعد في قراءات سكر الصائم من {$first} إلى {$last} mg/dL."
                : 'استقرار في قراءات سكر الصائم.',

            'creatinine' => $last > $first
                ? "ارتفاع في مستوى الكرياتينين من {$first} إلى {$last} mg/dL، يستدعي تقييم الوظيفة الكلوية."
                : 'مستويات الكرياتينين ضمن النطاق المستقر.',

            'egfr' => $last < $first
                ? "تراجع في معدل الترشيح الكبيبي (eGFR) من {$first} إلى {$last} mL/min بمعدل ({$delta}%)، مؤشر سريري يستلزم متابعة كلوية."
                : 'كفاءة الترشيح الكبيبي مستقرة.',

            'bmi' => $last > $first
                ? "زيادة في مؤشر كتلة الجسم من {$first} إلى {$last}، مما يزيد العبء الأيضي والقلبي."
                : ($last < $first ? "انخفاض إيجابي في مؤشر كتلة الجسم من {$first} إلى {$last}." : 'ثبات مؤشر كتلة الجسم.'),

            'weight' => $last > $first
                ? 'زيادة الوزن بمقدار '.round($last - $first, 1).' كجم خلال فترة المتابعة.'
                : 'استقرار الوزن المسجل.',

            'blood_pressure' => $last > 140
                ? "قراءات ضغط الدم تظهر اتجاهاً نحو الارتفاع ({$last} mmHg)، يتطلب ضبط المتابعة الوعائية."
                : 'قراءات ضغط الدم مستقرة سريرياً.',

            default => "تغير بنسبة ({$delta}%) عبر {$count} قياسات مسجلة.",
        };
    }

    protected function resolveUnit(string $key): string
    {
        return match ($key) {
            'hba1c' => '%',
            'fasting_glucose' => 'mg/dL',
            'creatinine' => 'mg/dL',
            'egfr' => 'mL/min',
            'alt', 'ast' => 'U/L',
            'weight' => 'kg',
            'blood_pressure' => 'mmHg',
            default => '',
        };
    }

    protected function resolveMarkerLabel(string $key): string
    {
        return match ($key) {
            'hba1c' => 'السكر التراكمي (HbA1c)',
            'fasting_glucose' => 'سكر الدم الصائم (FPG)',
            'creatinine' => 'الكرياتينين بالدم (Serum Creatinine)',
            'egfr' => 'معدل الترشيح الكبيبي (eGFR)',
            'alt' => 'إنزيم الكبد (ALT)',
            'ast' => 'إنزيم الكبد (AST)',
            'bmi' => 'مؤشر كتلة الجسم (BMI)',
            'weight' => 'الوزن (Weight)',
            'blood_pressure' => 'ضغط الدم الانقباضي (BP)',
            default => strtoupper($key),
        };
    }
}
