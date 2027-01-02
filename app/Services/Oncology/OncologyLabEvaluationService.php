<?php

namespace App\Services\Oncology;

use App\Enums\Oncology\LabFlag;
use App\Models\OncologyClinicalThreshold;
use App\Models\OncologyLabResult;
use App\Models\Patient;
use Illuminate\Support\Collection;

class OncologyLabEvaluationService
{
    /**
     * Evaluate a numeric lab value strictly against configurable clinical thresholds
     * (clinic override first, then global referenced default, then optional lab-provided range).
     * Zero hardcoded clinical numbers exist in this class.
     *
     * @return array{
     *     flag: LabFlag,
     *     requires_doctor_review: bool,
     *     alert_message: ?string,
     *     threshold_id: ?int,
     *     threshold_reference: ?string,
     *     unit: ?string
     * }
     */
    public function evaluate(
        int $doctorId,
        string $testCode,
        float $value,
        ?float $labRefMin = null,
        ?float $labRefMax = null,
        ?string $unit = null,
    ): array {
        $threshold = OncologyClinicalThreshold::resolveFor($doctorId, $testCode);

        if ($threshold) {
            if ($threshold->unit && self::normalizeUnit($unit) !== self::normalizeUnit($threshold->unit)) {
                return [
                    'flag' => LabFlag::NotEvaluated,
                    'requires_doctor_review' => true,
                    'alert_message' => "الوحدة لا تطابق وحدة حد التنبيه ({$threshold->unit}) — لم يتم تقييم النتيجة.",
                    'threshold_id' => $threshold->id,
                    'threshold_reference' => $threshold->reference_source,
                    'unit' => $unit,
                ];
            }

            return $this->evaluateAgainstThreshold($value, $threshold, $unit);
        }

        // Fallback strictly to lab-supplied reference bounds when no configured threshold exists
        if ($labRefMin !== null && $value < $labRefMin) {
            return [
                'flag' => LabFlag::Low,
                'requires_doctor_review' => true,
                'alert_message' => 'القيمة أقل من النطاق المرجعي المسجل من المختبر — يُرجى مراجعة الطبيب.',
                'threshold_id' => null,
                'threshold_reference' => 'Lab-Provided Reference Range',
                'unit' => $unit,
            ];
        }

        if ($labRefMax !== null && $value > $labRefMax) {
            return [
                'flag' => LabFlag::High,
                'requires_doctor_review' => true,
                'alert_message' => 'القيمة أعلى من النطاق المرجعي المسجل من المختبر — يُرجى مراجعة الطبيب.',
                'threshold_id' => null,
                'threshold_reference' => 'Lab-Provided Reference Range',
                'unit' => $unit,
            ];
        }

        // No rule and no lab range: never report this as normal.
        if ($labRefMin === null && $labRefMax === null) {
            return [
                'flag' => LabFlag::NotEvaluated,
                'requires_doctor_review' => true,
                'alert_message' => 'لا يوجد حد تنبيه ولا نطاق مرجعي لهذا التحليل — لم يتم تقييم النتيجة.',
                'threshold_id' => null,
                'threshold_reference' => null,
                'unit' => $unit,
            ];
        }

        return [
            'flag' => LabFlag::Normal,
            'requires_doctor_review' => false,
            'alert_message' => null,
            'threshold_id' => null,
            'threshold_reference' => null,
            'unit' => $unit,
        ];
    }

    /**
     * Build longitudinal trends grouped by test_code for charts and AI analysis.
     *
     * @return array<string, array{
     *     test_code: string,
     *     test_name: string,
     *     panel_category: string,
     *     unit: ?string,
     *     count: int,
     *     latest_value: float,
     *     previous_value: ?float,
     *     latest_date: string,
     *     latest_flag: string,
     *     min_value: float,
     *     max_value: float,
     *     change_percent: ?float,
     *     direction: string,
     *     points: array<int, array{id: int, date: string, value: float, flag: string}>
     * }>
     */
    /** Only spelling variants of the same unit are treated as equal; nothing is converted. */
    public static function normalizeUnit(?string $unit): string
    {
        $u = str_replace([' ', '×', '³', '⁹', 'µ', 'μ'], ['', 'x', '^3', '^9', 'u', 'u'], mb_strtolower(trim((string) $unit)));

        return in_array($u, ['x10^3/ul', '10^3/ul', 'k/ul', 'x10^9/l', '10^9/l'], true) ? '10^3/ul' : $u;
    }

    public function computeTrends(Patient $patient): array
    {
        $results = $patient->oncologyLabResults()
            ->reorder('test_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return $this->computeTrendsFromCollection($results);
    }

    /**
     * @param  Collection<int, OncologyLabResult>  $results
     * @return array<string, array<string, mixed>>
     */
    public function computeTrendsFromCollection(Collection $results): array
    {
        $grouped = $results->groupBy(fn ($r) => strtoupper($r->test_code));
        $trends = [];

        foreach ($grouped as $code => $items) {
            $sorted = $items->sortBy(fn ($r) => $r->test_date->format('Y-m-d').'-'.str_pad((string) $r->id, 10, '0', STR_PAD_LEFT))->values();
            $latest = $sorted->last();
            $previous = $sorted->count() >= 2 ? $sorted->get($sorted->count() - 2) : null;

            $latestVal = (float) $latest->value_numeric;
            $prevVal = $previous ? (float) $previous->value_numeric : null;

            $changePercent = null;
            $direction = 'single';

            if ($prevVal !== null) {
                if (abs($prevVal) > 0.00001) {
                    $changePercent = round((($latestVal - $prevVal) / abs($prevVal)) * 100, 1);
                }

                if ($latestVal > $prevVal) {
                    $direction = 'up';
                } elseif ($latestVal < $prevVal) {
                    $direction = 'down';
                } else {
                    $direction = 'stable';
                }
            }

            $values = $sorted->map(fn ($r) => (float) $r->value_numeric);

            $trends[$code] = [
                'test_code' => $code,
                'test_name' => $latest->test_name,
                'panel_category' => $latest->panel_category->value,
                'unit' => $latest->unit,
                'count' => $sorted->count(),
                'latest_value' => $latestVal,
                'previous_value' => $prevVal,
                'latest_date' => $latest->test_date->format('Y-m-d'),
                'latest_flag' => $latest->flag->value,
                'min_value' => (float) $values->min(),
                'max_value' => (float) $values->max(),
                'change_percent' => $changePercent,
                'direction' => $direction,
                'points' => $sorted->map(fn ($r) => [
                    'id' => $r->id,
                    'date' => $r->test_date->format('Y-m-d'),
                    'value' => (float) $r->value_numeric,
                    'flag' => $r->flag->value,
                ])->all(),
            ];
        }

        return $trends;
    }

    /**
     * @return array{
     *     flag: LabFlag,
     *     requires_doctor_review: bool,
     *     alert_message: ?string,
     *     threshold_id: int,
     *     threshold_reference: string,
     *     unit: ?string
     * }
     */
    protected function evaluateAgainstThreshold(float $value, OncologyClinicalThreshold $threshold, ?string $unit): array
    {
        $resolvedUnit = $unit ?: $threshold->unit;

        // 1. Critical bounds first
        if ($threshold->critical_min !== null && $value < (float) $threshold->critical_min) {
            return [
                'flag' => LabFlag::CriticalLow,
                'requires_doctor_review' => true,
                'alert_message' => $threshold->alert_message_low_ar ?: 'قيمة منخفضة بشكل حرج تتطلب مراجعة عاجلة من الطبيب.',
                'threshold_id' => $threshold->id,
                'threshold_reference' => $threshold->reference_source,
                'unit' => $resolvedUnit,
            ];
        }

        if ($threshold->critical_max !== null && $value > (float) $threshold->critical_max) {
            return [
                'flag' => LabFlag::CriticalHigh,
                'requires_doctor_review' => true,
                'alert_message' => $threshold->alert_message_high_ar ?: 'قيمة مرتفعة بشكل حرج تتطلب مراجعة عاجلة من الطبيب.',
                'threshold_id' => $threshold->id,
                'threshold_reference' => $threshold->reference_source,
                'unit' => $resolvedUnit,
            ];
        }

        // 2. Warning bounds
        if ($threshold->warning_min !== null && $value < (float) $threshold->warning_min) {
            return [
                'flag' => LabFlag::WarningLow,
                'requires_doctor_review' => true,
                'alert_message' => $threshold->alert_message_low_ar ?: 'قيمة منخفضة عن حد التنبيه وتتطلب مراجعة الطبيب.',
                'threshold_id' => $threshold->id,
                'threshold_reference' => $threshold->reference_source,
                'unit' => $resolvedUnit,
            ];
        }

        if ($threshold->warning_max !== null && $value > (float) $threshold->warning_max) {
            return [
                'flag' => LabFlag::WarningHigh,
                'requires_doctor_review' => true,
                'alert_message' => $threshold->alert_message_high_ar ?: 'قيمة مرتفعة عن حد التنبيه وتتطلب مراجعة الطبيب.',
                'threshold_id' => $threshold->id,
                'threshold_reference' => $threshold->reference_source,
                'unit' => $resolvedUnit,
            ];
        }

        // 3. Normal bounds
        if ($threshold->normal_min !== null && $value < (float) $threshold->normal_min) {
            return [
                'flag' => LabFlag::Low,
                'requires_doctor_review' => true,
                'alert_message' => $threshold->alert_message_low_ar ?: 'القيمة أقل من النطاق المرجعي الطبيعي.',
                'threshold_id' => $threshold->id,
                'threshold_reference' => $threshold->reference_source,
                'unit' => $resolvedUnit,
            ];
        }

        if ($threshold->normal_max !== null && $value > (float) $threshold->normal_max) {
            return [
                'flag' => LabFlag::High,
                'requires_doctor_review' => true,
                'alert_message' => $threshold->alert_message_high_ar ?: 'القيمة أعلى من النطاق المرجعي الطبيعي.',
                'threshold_id' => $threshold->id,
                'threshold_reference' => $threshold->reference_source,
                'unit' => $resolvedUnit,
            ];
        }

        return [
            'flag' => LabFlag::Normal,
            'requires_doctor_review' => false,
            'alert_message' => null,
            'threshold_id' => $threshold->id,
            'threshold_reference' => $threshold->reference_source,
            'unit' => $resolvedUnit,
        ];
    }
}
