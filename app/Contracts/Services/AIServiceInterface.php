<?php

namespace App\Contracts\Services;

use App\Models\Doctor;
use App\Models\Patient;

interface AIServiceInterface
{
    public function chat(array $messages, Doctor $doctor, ?int $maxTokens = null): string;

    public function analyzeFollowUp(string $patientReply, string $medicalSummary, Doctor $doctor): array;

    public function generatePatientSummary(Patient $patient, Doctor $doctor): string;
}
