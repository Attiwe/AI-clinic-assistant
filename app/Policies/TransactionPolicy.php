<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Transaction;

class TransactionPolicy
{
    public function viewAny(Doctor $doctor): bool
    {
        return true;
    }

    public function view(Doctor $doctor, Transaction $transaction): bool
    {
        return $transaction->doctor_id === $doctor->id;
    }

    public function create(Doctor $doctor): bool
    {
        return true;
    }

    public function delete(Doctor $doctor, Transaction $transaction): bool
    {
        return $transaction->doctor_id === $doctor->id;
    }
}
