<?php

namespace App\Repositories;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientRepository implements PatientRepositoryInterface
{
    public function findById(int $id): ?Patient
    {
        return Patient::with(['medicalInfo', 'conditions'])->find($id);
    }

    public function paginateForDoctor(int $doctorId, int $perPage = 9, string $filter = 'all', ?string $appointmentStatus = null): LengthAwarePaginator
    {
        return $this->buildFilteredQuery($doctorId, $filter, $appointmentStatus)
            ->with(['conditions', 'appointments', 'radiologies', 'medicalInfo'])
            ->latest()
            ->paginate($perPage);
    }

    public function searchForDoctor(int $doctorId, string $term, int $perPage = 9, string $filter = 'all', ?string $appointmentStatus = null): LengthAwarePaginator
    {
        return $this->buildFilteredQuery($doctorId, $filter, $appointmentStatus)
            ->with(['conditions', 'appointments', 'radiologies', 'medicalInfo'])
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

    public function restore(int $id, int $doctorId): bool
    {
        $patient = Patient::onlyTrashed()
            ->where('doctor_id', $doctorId)
            ->findOrFail($id);

        return $patient->restore();
    }

    public function forceDelete(int $id, int $doctorId): bool
    {
        $patient = Patient::onlyTrashed()
            ->where('doctor_id', $doctorId)
            ->findOrFail($id);

        return $patient->forceDelete();
    }

    public function getFilteredForDoctor(int $doctorId, string $filter = 'all', ?string $appointmentStatus = null, ?string $search = null): Collection
    {
        $query = $this->buildFilteredQuery($doctorId, $filter, $appointmentStatus);

        if ($search) {
            $query->search($search);
        }

        return $query->with(['conditions', 'medicalInfo'])->latest()->get();
    }

    /**
     * Build the base filtered query for patient listings.
     *
     * Centralizes the filter/appointment-status logic used by
     * paginateForDoctor, searchForDoctor, and getFilteredForDoctor.
     */
    private function buildFilteredQuery(int $doctorId, string $filter = 'all', ?string $appointmentStatus = null): Builder
    {
        $query = match ($filter) {
            'archived' => Patient::onlyTrashed(),
            'all' => Patient::query(),
            'imported' => Patient::whereNotNull('patient_import_id'),
            'today' => Patient::whereDate('created_at', today()),
            default => Patient::query(),
        };

        $query->where('doctor_id', $doctorId);

        if ($appointmentStatus) {
            $query->whereHas('appointments', function ($q) use ($appointmentStatus) {
                if ($appointmentStatus === 'scheduled') {
                    $q->whereIn('status', ['scheduled', 'confirmed']);
                } else {
                    $q->where('status', $appointmentStatus);
                }
            });
        }

        return $query;
    }
}
