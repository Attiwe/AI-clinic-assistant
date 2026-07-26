<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\ServiceProvider;
use App\Services\SubscriptionLimitService;

class ServiceProviderPolicy
{
    /**
     * Determine whether the doctor can view any service providers.
     */
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    /**
     * Determine whether the doctor can create a service provider.
     * Enforces the subscription plan's limit.
     */
    public function create(Doctor $doctor): bool
    {
        return app(SubscriptionLimitService::class)->canAddMedicalCenter($doctor);
    }

    /**
     * Determine whether the doctor can delete the service provider.
     */
    public function delete(Doctor $doctor, ServiceProvider $serviceProvider): bool
    {
        return $serviceProvider->doctor_id === $doctor->id;
    }
}
