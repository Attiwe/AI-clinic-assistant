<?php

namespace App\Repositories;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\Models\Patient;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientRepository implements PatientRepositoryInterface
{
    public function findById(int $id): ?Patient
    {
        return Patient::with(['medicalInfo', 'conditions'])->find($id);
    }

    public function paginateForDoctor(int $doctorId, int $perPage = 15): LengthAwarePaginator
    {
        return Patient::with('conditions')
            ->where('doctor_id', $doctorId)
            ->latest()
            ->paginate($perPage);
    }

    public function searchForDoctor(int $doctorId, string $term, int $perPage = 15): LengthAwarePaginator
    {
        return Patient::with('conditions')
            ->where('doctor_id', $doctorId)
            ->search($term)
            ->latest()
            ->paginate($perPage);
    }

    public function getFlaggedForDoctor(int $doctorId): LengthAwarePaginator
    {
        return Patient::with('conditions')
            ->where('doctor_id', $doctorId)
            ->flagged()
            ->latest()
            ->paginate(15);
    }

    public function create(array $data): Patient
    {
        return Patient::create($data);
    }

    public function update(Patient $patient, array $data): Patient
    {
        $patient->update($data);
        return $patient->fresh();
    }

    public function delete(Patient $patient): bool
    {
        return $patient->delete();
    }
}
