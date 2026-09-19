<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\MedicalRequest;

class MedicalRequestPolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, MedicalRequest $request): bool
    {
        return $request->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function cancel(Doctor $doctor, MedicalRequest $request): bool
    {
        return $request->doctor_id === $doctor->id && in_array($request->status->value, ['pending', 'received']);
    }

    public function downloadAttachment(Doctor $doctor, MedicalRequest $request): bool
    {
        return $request->doctor_id === $doctor->id;
    }

    public function delete(Doctor $doctor, MedicalRequest $request): bool
    {
        return $request->doctor_id === $doctor->id && $request->status->value === 'cancelled';
    }

    public function restore(Doctor $doctor, MedicalRequest $request): bool
    {
        return $request->doctor_id === $doctor->id;
    }

    public function forceDelete(Doctor $doctor, MedicalRequest $request): bool
    {
        return $request->doctor_id === $doctor->id && $request->status->value === 'cancelled';
    }
}
