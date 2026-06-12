<?php

namespace App\Policies;

use App\Models\ClinicMedicine;
use App\Models\Doctor;

class ClinicMedicinePolicy
{
    /**
     * All doctors can view their own medicines.
     */
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, ClinicMedicine $clinicMedicine): bool
    {
        return $doctor->id === $clinicMedicine->doctor_id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function update(Doctor $doctor, ClinicMedicine $clinicMedicine): bool
    {
        return $doctor->id === $clinicMedicine->doctor_id;
    }

    public function delete(Doctor $doctor, ClinicMedicine $clinicMedicine): bool
    {
        return $doctor->id === $clinicMedicine->doctor_id;
    }
}
