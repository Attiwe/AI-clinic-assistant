<?php

namespace App\Http\Controllers\Doctor;

use App\Actions\GeneratePatientRiskAnalysis;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PredictiveRiskController extends Controller
{
    /**
     * Re-run the predictive risk engine and refresh the assessment for a patient.
     */
    public function refresh(Request $request, Patient $patient, GeneratePatientRiskAnalysis $action): RedirectResponse|JsonResponse
    {
        Gate::authorize('view', $patient);

        try {
            $assessment = $action->execute($patient);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تحديث واستشراف المخاطر السريرية التنبؤية بنجاح.',
                    'assessment' => $assessment,
                ]);
            }

            return back()->with('success', 'تم تحديث واستشراف المخاطر السريرية التنبؤية بنجاح.');
        } catch (\Throwable $e) {
            report($e);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'تعذر إتمام التحليل التنبؤي: '.$e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'تعذر إتمام التحليل التنبؤي: '.$e->getMessage());
        }
    }

    /**
     * Fetch detailed analysis and trend history for a specific predictive risk item.
     */
    public function showRiskDetail(Request $request, Patient $patient, string $riskId): JsonResponse
    {
        Gate::authorize('view', $patient);

        $assessment = $patient->predictiveRiskAssessments()
            ->where('status', 'active')
            ->latest()
            ->first();

        if (! $assessment || empty($assessment->risk_findings)) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد تحليلات تنبؤية مسجلة حالياً لهذا المريض.',
            ], 404);
        }

        $matchedRisk = null;
        foreach ($assessment->risk_findings as $risk) {
            if (($risk['risk_id'] ?? '') === $riskId) {
                $matchedRisk = $risk;
                break;
            }
        }

        if (! $matchedRisk) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم العثور على تقرير الخطر المطلوب.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'risk' => $matchedRisk,
            'all_trends' => $assessment->biomarker_trends ?? [],
            'generated_at' => $assessment->generated_at?->format('Y-m-d H:i') ?? $assessment->created_at->format('Y-m-d H:i'),
        ]);
    }
}
