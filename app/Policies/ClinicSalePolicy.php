<?php

namespace App\Policies;

use App\Models\ClinicSale;
use App\Models\Doctor;

class ClinicSalePolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, ClinicSale $clinicSale): bool
    {
        return $doctor->id === $clinicSale->doctor_id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function update(Doctor $doctor, ClinicSale $clinicSale): bool
    {
        return $doctor->id === $clinicSale->doctor_id;
    }

    public function delete(Doctor $doctor, ClinicSale $clinicSale): bool
    {
        return $doctor->id === $clinicSale->doctor_id;
    }
}
