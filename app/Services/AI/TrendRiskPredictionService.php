<?php

namespace App\Services\AI;

use App\Models\Patient;

class TrendRiskPredictionService
{
    /**
     * Analyze patient historical sessions (nutrition weight, physio pain scale) to detect negative trends.
     */
    public function analyzeTrends(Patient $patient): array
    {
        $warnings = [];

        // 1. Check Physiotherapy Pain Scale Trend
        $physioSessions = $patient->physioSessions()->orderBy('session_number')->get();
        if ($physioSessions->count() >= 2) {
            $lastTwo = $physioSessions->take(-2)->values();
            if ($lastTwo[1]->pain_scale > $lastTwo[0]->pain_scale) {
                $warnings[] = [
                    'type' => 'physio_pain_increase',
                    'severity' => 'warning',
                    'message' => 'مؤشر الألم في تزايد مقارنة بالجلسة السابقة (ارتفع من ' . $lastTwo[0]->pain_scale . ' إلى ' . $lastTwo[1]->pain_scale . ').'
                ];
            }
        }

        // 2. Check Nutrition Weight Trend vs Goal
        $nutritionSessions = $patient->nutritionSessions()->orderBy('session_number')->get();
        if ($nutritionSessions->count() >= 2) {
            $first = $nutritionSessions->first();
            $latest = $nutritionSessions->last();
            $goal = $patient->medicalInfo?->nutrition_goal;

            if ($goal === 'weight_loss' && $latest->weight > $first->weight) {
                $warnings[] = [
                    'type' => 'nutrition_weight_gain',
                    'severity' => 'warning',
                    'message' => 'المريض يستهدف خسارة الوزن، ولكن الوزن زاد بمقدار ' . round($latest->weight - $first->weight, 1) . ' كجم منذ البداية.'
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
