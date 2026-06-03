<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Radiology;

class RadiologyPolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, Radiology $radiology): bool
    {
        return $radiology->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function update(Doctor $doctor, Radiology $radiology): bool
    {
        return $radiology->doctor_id === $doctor->id;
    }

    public function delete(Doctor $doctor, Radiology $radiology): bool
    {
        return $radiology->doctor_id === $doctor->id;
    }
}
