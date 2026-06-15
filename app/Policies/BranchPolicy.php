<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\Doctor;

class BranchPolicy
{
    /**
     * Doctor can always list their own branches.
     */
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    /**
     * Doctor can view a branch only if they own it.
     */
    public function view(Doctor $doctor, Branch $branch): bool
    {
        return $branch->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        $max = $doctor->maxBranches();

        if ($max !== null && $doctor->branches()->count() >= $max) {
            return false;
        }

        return true;
    }

    /**
     * Doctor can update only their own branch.
     */
    public function update(Doctor $doctor, Branch $branch): bool
    {
        return $branch->doctor_id === $doctor->id;
    }

    /**
     * Doctor can delete a branch only if it is not the last one.
     */
    public function delete(Doctor $doctor, Branch $branch): bool
    {
        if ($branch->doctor_id !== $doctor->id) {
            return false;
        }

        // Prevent deleting the last branch
        return $doctor->branches()->count() > 1;
    }

    /**
     * Doctor can switch to a branch only if they own it and it's active.
     */
    public function switch(Doctor $doctor, Branch $branch): bool
    {
        return $branch->doctor_id === $doctor->id && $branch->is_active;
    }
}
