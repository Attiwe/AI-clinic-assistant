<?php

namespace App\Policies;

use App\Enums\ServiceRequestStatus;
use App\Models\Doctor;
use App\Models\ServiceRequest;

class ServiceRequestPolicy
{
    /**
     * Doctor can view any of their own service requests.
     */
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    /**
     * Doctor can view a specific service request if they own it.
     */
    public function view(Doctor $doctor, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->doctor_id === $doctor->id;
    }

    /**
     * Doctor can create service requests.
     */
    public function create(Doctor $doctor): bool
    {
        return true;
    }

    /**
     * Doctor can update only draft service requests they own.
     */
    public function update(Doctor $doctor, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->doctor_id === $doctor->id
            && $serviceRequest->status === ServiceRequestStatus::Draft;
    }

    /**
     * Doctor can delete only draft service requests they own.
     */
    public function delete(Doctor $doctor, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->doctor_id === $doctor->id
            && $serviceRequest->status === ServiceRequestStatus::Draft;
    }

    /**
     * Doctor can send draft requests they own.
     */
    public function send(Doctor $doctor, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->doctor_id === $doctor->id
            && $serviceRequest->status === ServiceRequestStatus::Draft;
    }

    /**
     * Doctor can cancel non-terminal requests they own.
     */
    public function cancel(Doctor $doctor, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->doctor_id === $doctor->id
            && ! $serviceRequest->status->isTerminal()
            && $serviceRequest->status !== ServiceRequestStatus::InProgress;
    }

    /**
     * Doctor can upload files to their own active requests.
     */
    public function uploadFiles(Doctor $doctor, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->doctor_id === $doctor->id
            && ! $serviceRequest->status->isTerminal();
    }

    /**
     * Doctor can download files from their own requests.
     */
    public function downloadFiles(Doctor $doctor, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->doctor_id === $doctor->id;
    }
}
