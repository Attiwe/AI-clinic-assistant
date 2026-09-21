<?php

namespace App\Actions;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PredictiveRiskAssessment;
use App\Services\Predictive\PredictiveRiskEngine;
use Illuminate\Support\Facades\Log;

class GeneratePatientRiskAnalysis
{
    public function __construct(
        protected PredictiveRiskEngine $engine,
    ) {}

    /**
     * Generate or refresh the predictive clinical risk assessment for a patient.
     */
    public function execute(Patient $patient, ?Doctor $doctor = null, ?int $branchId = null): PredictiveRiskAssessment
    {
        $doctorId = $doctor?->id ?? (current_actor_doctor_id() ?? $patient->doctor_id);
        $branchId = $branchId ?? $patient->branch_id;

        // Run the predictive engine
        $analysis = $this->engine->analyze($patient);

        // Convert risk DTOs to serializable arrays
        $serializableRisks = array_map(function ($r) {
            return $r->toArray();
        }, $analysis['risks']);

        // Mark previous active assessments as superseded
        PredictiveRiskAssessment::where('patient_id', $patient->id)
            ->where('status', 'active')
            ->update(['status' => 'superseded']);

        // Persist new assessment snapshot
        $assessment = PredictiveRiskAssessment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctorId,
            'branch_id' => $branchId,
            'status' => 'active',
            'risk_findings' => $serializableRisks,
            'biomarker_trends' => $analysis['trends'],
            'data_snapshot_hash' => $analysis['data_hash'],
            'engine_version' => '1.0',
            'ai_model_used' => config('services.ai.model', 'gpt-4o-mini'),
            'requires_physician_review' => true,
            'generated_at' => now(),
        ]);

        // Audit Trail Logging
        Log::info('PredictiveRiskEngine: Assessment generated for patient', [
            'assessment_id' => $assessment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctorId,
            'branch_id' => $branchId,
            'risks_count' => count($serializableRisks),
            'has_data' => $analysis['has_data'],
            'data_hash' => $analysis['data_hash'],
        ]);

        return $assessment;
    }
}
