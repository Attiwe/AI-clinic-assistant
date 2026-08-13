<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Prescription;
use App\Models\RadiologyFile;
use App\Services\AI\AiVisionLabService;
use App\Services\AI\DigitalSignatureService;
use App\Services\AI\MedicalTaskAutomationService;
use App\Services\AI\TrendRiskPredictionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientIntelligenceController extends Controller
{
    public function __construct(
        protected AiVisionLabService $visionService,
        protected TrendRiskPredictionService $trendService,
        protected MedicalTaskAutomationService $automationService,
        protected DigitalSignatureService $signatureService
    ) {}

    /**
     * Get comprehensive AI-driven insights for a patient.
     * Combines trends, automated triggers, and historical analysis.
     */
    public function getInsights(Patient $patient): JsonResponse
    {
        // 1. Run automated tasks (e.g., send portal reminders if needed)
        $this->automationService->runAutomatedTriggers($patient);

        // 2. Analyze health trends (Pain scale, weight, missed appointments)
        $trends = $this->trendService->analyzeTrends($patient);

        return response()->json([
            'status' => 'success',
            'patient_id' => $patient->id,
            'patient_name' => $patient->name,
            'insights' => [
                'trends' => $trends,
                'summary' => 'تم تحليل التاريخ المرضي والمؤشرات الحيوية للمريض بنجاح وتوليد الرؤى الوقائية.',
            ]
        ]);
    }

    /**
     * Analyze a radiology or lab file using AI Vision.
     */
    public function analyzeFile(RadiologyFile $radiologyFile): JsonResponse
    {
        $doctor = Auth::user(); // Assuming the doctor is logged in
        
        $analysis = $this->visionService->analyzeFile($radiologyFile, $doctor);

        if (isset($analysis['error'])) {
            return response()->json([
                'status' => 'error',
                'message' => $analysis['error']
            ], 422);
        }

        // Store the AI analysis result in the file's extra_data or description
        $radiologyFile->update([
            'extra_data' => array_merge($radiologyFile->extra_data ?? [], ['ai_analysis' => $analysis])
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $analysis
        ]);
    }

    /**
     * Sign a prescription digitally to ensure its authenticity.
     */
    public function signPrescription(Prescription $prescription): JsonResponse
    {
        $signature = $this->signatureService->signPrescription($prescription);

        return response()->json([
            'status' => 'success',
            'message' => 'تم توقيع الروشتة رقمياً بنجاح.',
            'signature' => $signature,
            'signed_at' => now()->toDateTimeString()
        ]);
    }

    /**
     * Verify a prescription signature.
     */
    public function verifySignature(Prescription $prescription): JsonResponse
    {
        $isValid = $this->signatureService->verifyPrescription($prescription);

        return response()->json([
            'status' => 'success',
            'is_valid' => $isValid,
            'details' => $prescription->extra_data['digital_signature'] ?? null
        ]);
    }
}
