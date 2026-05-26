<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\FollowUp;

class FollowUpPolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, FollowUp $followUp): bool
    {
        return $followUp->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function markReviewed(Doctor $doctor, FollowUp $followUp): bool
    {
        return $followUp->doctor_id === $doctor->id;
    }

    public function update(Doctor $doctor, FollowUp $followUp): bool
    {
        return $followUp->doctor_id === $doctor->id;
    }

    public function delete(Doctor $doctor, FollowUp $followUp): bool
    {
        return $followUp->doctor_id === $doctor->id;
    }
}
