<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Pharmacy;

class PharmacyPolicy
{
    /**
     * Determine whether the doctor can view any pharmacies.
     */
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    /**
     * Determine whether the doctor can create a pharmacy.
     * Enforces the subscription plan's pharmacy limit.
     */
    public function create(Doctor $doctor): bool
    {
        $max = $doctor->maxPharmacies();

        if ($max !== null && Pharmacy::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count() >= $max) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the doctor can delete the pharmacy.
     */
    public function delete(Doctor $doctor, Pharmacy $pharmacy): bool
    {
        return $pharmacy->doctor_id === $doctor->id;
    }
}
