<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PredictiveRiskAssessment;

class PatientPredictionPolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, Patient $patient): bool
    {
        return $patient->doctor_id === $doctor->id;
    }

    public function generate(Doctor $doctor, Patient $patient): bool
    {
        return $patient->doctor_id === $doctor->id;
    }

    public function review(Doctor $doctor, PredictiveRiskAssessment $assessment): bool
    {
        return $assessment->doctor_id === $doctor->id;
    }
}
