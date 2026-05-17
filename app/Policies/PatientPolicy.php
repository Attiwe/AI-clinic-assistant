<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Patient;

class PatientPolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, Patient $patient): bool
    {
        return $patient->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function update(Doctor $doctor, Patient $patient): bool
    {
        return $patient->doctor_id === $doctor->id;
    }

    public function delete(Doctor $doctor, Patient $patient): bool
    {
        return $patient->doctor_id === $doctor->id;
    }
}
