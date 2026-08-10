<?php

namespace App\Contracts\Services;

use App\DTOs\RiskFinding;
use App\Models\Patient;
use Illuminate\Support\Collection;

interface HealthRiskEngineInterface
{
    /**
     * Analyze patient data against active medical rules and return raw findings.
     *
     * @return Collection<int, RiskFinding>
     */
    public function analyze(Patient $patient): Collection;

    /**
     * Check whether the patient has any medical data recorded for meaningful analysis.
     */
    public function hasPatientMedicalData(Patient $patient): bool;
}
