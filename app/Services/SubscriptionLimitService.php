<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\Pharmacy;
use App\Models\ServiceProvider;

class SubscriptionLimitService
{
    /**
     * Get the maximum number of pharmacies allowed for the doctor's plan.
     */
    public function maxPharmacies(Doctor $doctor): ?int
    {
        $plan = $doctor->subscription_plan ?? 'trial';

        return config("subscriptions.plans.{$plan}.max_pharmacies");
    }

    /**
     * Get the maximum number of medical centers (radiology, laboratory, physiotherapy, other) allowed.
     */
    public function maxMedicalCenters(Doctor $doctor): ?int
    {
        $plan = $doctor->subscription_plan ?? 'trial';

        return config("subscriptions.plans.{$plan}.max_medical_centers");
    }

    /**
     * Count the currently connected pharmacies for the doctor.
     */
    public function connectedPharmaciesCount(Doctor $doctor): int
    {
        return Pharmacy::withoutGlobalScopes()
            ->where('doctor_id', $doctor->id)
            ->count();
    }

    /**
     * Count the currently connected medical centers for the doctor.
     */
    public function connectedMedicalCentersCount(Doctor $doctor): int
    {
        return ServiceProvider::withoutGlobalScopes()
            ->where('doctor_id', $doctor->id)
            ->count();
    }

    /**
     * Determine if the doctor can add another pharmacy.
     */
    public function canAddPharmacy(Doctor $doctor): bool
    {
        $max = $this->maxPharmacies($doctor);

        if ($max === null) {
            return true;
        }

        return $this->connectedPharmaciesCount($doctor) < $max;
    }

    /**
     * Determine if the doctor can add another medical center.
     */
    public function canAddMedicalCenter(Doctor $doctor): bool
    {
        $max = $this->maxMedicalCenters($doctor);

        if ($max === null) {
            return true;
        }

        return $this->connectedMedicalCentersCount($doctor) < $max;
    }
}
