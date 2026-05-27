<?php

namespace App\Repositories;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientRepository implements PatientRepositoryInterface
{
    public function findById(int $id): ?Patient
    {
        return Patient::with(['medicalInfo', 'conditions'])->find($id);
    }

    public function paginateForDoctor(int $doctorId, int $perPage = 15, string $filter = 'active', ?string $appointmentStatus = null): LengthAwarePaginator
    {
        $query = match ($filter) {
            'archived' => Patient::onlyTrashed(),
            'all' => Patient::withTrashed(),
            'imported' => Patient::whereNotNull('patient_import_id'),
            default => Patient::query(),
        };

        if ($appointmentStatus) {
            $query->whereHas('appointments', function ($q) use ($appointmentStatus) {
                if ($appointmentStatus === 'scheduled') {
                    $q->whereIn('status', ['scheduled', 'confirmed']);
                } else {
                    $q->where('status', $appointmentStatus);
                }
            });
        }

        return $query->with(['conditions', 'appointments'])
            ->where('doctor_id', $doctorId)
            ->latest()
            ->paginate($perPage);
    }

    public function searchForDoctor(int $doctorId, string $term, int $perPage = 15, string $filter = 'active', ?string $appointmentStatus = null): LengthAwarePaginator
    {
        $query = match ($filter) {
            'archived' => Patient::onlyTrashed(),
            'all' => Patient::withTrashed(),
            'imported' => Patient::whereNotNull('patient_import_id'),
            default => Patient::query(),
        };

        if ($appointmentStatus) {
            $query->whereHas('appointments', function ($q) use ($appointmentStatus) {
                if ($appointmentStatus === 'scheduled') {
                    $q->whereIn('status', ['scheduled', 'confirmed']);
                } else {
                    $q->where('status', $appointmentStatus);
                }
            });
        }

        return $query->with(['conditions', 'appointments'])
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

    public function getFilteredForDoctor(int $doctorId, string $filter = 'active', ?string $appointmentStatus = null, ?string $search = null): Collection
    {
        $query = match ($filter) {
            'archived' => Patient::onlyTrashed(),
            'all' => Patient::withTrashed(),
            'imported' => Patient::whereNotNull('patient_import_id'),
            default => Patient::query(),
        };

        if ($appointmentStatus) {
            $query->whereHas('appointments', function ($q) use ($appointmentStatus) {
                if ($appointmentStatus === 'scheduled') {
                    $q->whereIn('status', ['scheduled', 'confirmed']);
                } else {
                    $q->where('status', $appointmentStatus);
                }
            });
        }

        $query->where('doctor_id', $doctorId);

        if ($search) {
            $query->search($search);
        }

        return $query->with(['conditions', 'medicalInfo'])->latest()->get();
    }
}
