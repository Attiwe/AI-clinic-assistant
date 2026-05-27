<?php

namespace App\Contracts\Repositories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface PatientRepositoryInterface
{
    public function findById(int $id): ?Patient;

    public function paginateForDoctor(int $doctorId, int $perPage = 15, string $filter = 'active', ?string $appointmentStatus = null): LengthAwarePaginator;

    public function searchForDoctor(int $doctorId, string $term, int $perPage = 15, string $filter = 'active', ?string $appointmentStatus = null): LengthAwarePaginator;

    public function getFlaggedForDoctor(int $doctorId): LengthAwarePaginator;

    public function create(array $data): Patient;

    public function update(Patient $patient, array $data): Patient;

    public function delete(Patient $patient): bool;

    public function restore(int $id, int $doctorId): bool;

    public function forceDelete(int $id, int $doctorId): bool;

    public function getFilteredForDoctor(int $doctorId, string $filter = 'active', ?string $appointmentStatus = null, ?string $search = null): Collection;
}
