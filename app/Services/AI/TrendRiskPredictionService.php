<?php

namespace App\Services\AI;

use App\Models\Patient;

class TrendRiskPredictionService
{
    /**
     * Analyze patient historical sessions and vital signs to detect negative trends.
     */
    public function analyzeTrends(Patient $patient): array
    {
        $warnings = [];

        // 1. Generic Session/Follow-up Trend (e.g., Pain or Symptom Scale)
        // Checking for any clinical sessions that record progress/pain
        if (method_exists($patient, 'sessions')) {
            $sessions = $patient->sessions()->orderBy('session_number')->get();
            if ($sessions->count() >= 2) {
                $lastTwo = $sessions->take(-2)->values();
                if (isset($lastTwo[1]->progress_scale, $lastTwo[0]->progress_scale) && $lastTwo[1]->progress_scale < $lastTwo[0]->progress_scale) {
                    $warnings[] = [
                        'type' => 'clinical_progress_decrease',
                        'severity' => 'warning',
                        'message' => 'هناك تراجع في مؤشر التحسن السريري مقارنة بالجلسة السابقة.'
                    ];
                }
            }
        }

        // 2. Vital Signs Trend (e.g., Weight, Blood Pressure if available)
        if ($patient->medicalInfo) {
            $info = $patient->medicalInfo;
            // Check for weight gain if a goal is set (generic)
            if (isset($info->target_weight) && $info->current_weight > $info->target_weight && $info->weight_trend === 'increasing') {
                $warnings[] = [
                    'type' => 'weight_trend_warning',
                    'severity' => 'warning',
                    'message' => 'يوجد انحراف في اتجاه الوزن الحالي عن الهدف الطبي المحدد للمريض.'
                ];
            }
        }

        // 3. Missed Appointments Trend
        $missedCount = $patient->appointments()->where('status', 'missed')->count();
        if ($missedCount >= 2) {
            $warnings[] = [
                'type' => 'frequent_missed_appointments',
                'severity' => 'warning',
                'message' => 'المريض تغيب عن ' . $missedCount . ' مواعيد سابقة، مما قد يؤثر على خطة العلاج.'
            ];
        }

        return [
            'has_trends' => !empty($warnings),
            'trend_warnings' => $warnings,
        ];
    }
}
