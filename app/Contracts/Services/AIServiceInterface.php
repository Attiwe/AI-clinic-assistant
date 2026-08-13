<?php

namespace App\Contracts\Services;

use App\Models\Doctor;
use App\Models\Patient;

interface AIServiceInterface
{
    public function chat(array $messages, Doctor $doctor, ?int $maxTokens = null): string;

    public function analyzeFollowUp(string $patientReply, string $medicalSummary, Doctor $doctor): array;

    public function generatePatientSummary(Patient $patient, Doctor $doctor): string;

    public function generateComprehensiveInsight(Patient $patient, Doctor $doctor): string;

    /**
     * Check if a specific medication is safe for a patient.
     *
     * @return array{is_safe: bool, risk_level: string, alerts: array<int, array{type: string, message: string, severity: string}>, alternatives: array<int, string>, notes: string}
     */
    public function checkPrescriptionSafety(string $medicationName, Patient $patient, Doctor $doctor): array;
}
