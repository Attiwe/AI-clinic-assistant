<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Prescription;

class PrescriptionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Doctor $doctor, Prescription $prescription): bool
    {
        return $prescription->doctor_id === $doctor->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Doctor $doctor): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Doctor $doctor, Prescription $prescription): bool
    {
        return $prescription->doctor_id === $doctor->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Doctor $doctor, Prescription $prescription): bool
    {
        return $prescription->doctor_id === $doctor->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Doctor $doctor, Prescription $prescription): bool
    {
        return $prescription->doctor_id === $doctor->id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Doctor $doctor, Prescription $prescription): bool
    {
        return $prescription->doctor_id === $doctor->id;
    }
}
