<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\Doctor;

class AppointmentPolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, Appointment $appointment): bool
    {
        return $appointment->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function update(Doctor $doctor, Appointment $appointment): bool
    {
        return $appointment->doctor_id === $doctor->id;
    }

    public function delete(Doctor $doctor, Appointment $appointment): bool
    {
        return $appointment->doctor_id === $doctor->id;
    }

    public function cancel(Doctor $doctor, Appointment $appointment): bool
    {
        return $appointment->doctor_id === $doctor->id;
    }

    public function complete(Doctor $doctor, Appointment $appointment): bool
    {
        return $appointment->doctor_id === $doctor->id;
    }
}
