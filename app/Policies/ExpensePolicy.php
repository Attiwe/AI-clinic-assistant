<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Expense;

class ExpensePolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, Expense $expense): bool
    {
        return $expense->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function update(Doctor $doctor, Expense $expense): bool
    {
        return $expense->doctor_id === $doctor->id;
    }

    public function delete(Doctor $doctor, Expense $expense): bool
    {
        return $expense->doctor_id === $doctor->id;
    }
}
