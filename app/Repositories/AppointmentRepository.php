<?php

namespace App\Repositories;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function findById(int $id): ?Appointment
    {
        return Appointment::with(['patient', 'prescriptions', 'followUp'])->find($id);
    }

    public function getDailySchedule(int $doctorId, Carbon $date): Collection
    {
        return Appointment::with('patient')
            ->where('doctor_id', $doctorId)
            ->forDate($date->toDateString())
            ->active()
            ->orderBy('appointment_time')
            ->get();
    }

    public function getUpcoming(int $doctorId, int $days = 7): Collection
    {
        return Appointment::with('patient')
            ->where('doctor_id', $doctorId)
            ->upcoming($days)
            ->get();
    }

    public function getMissed(int $doctorId): Collection
    {
        return Appointment::with('patient')
            ->where('doctor_id', $doctorId)
            ->missed()
            ->latest('appointment_date')
            ->get();
    }

    public function paginateForDoctor(int $doctorId, int $perPage = 15, string $filter = 'active'): LengthAwarePaginator
    {
        $query = match ($filter) {
            'archived' => Appointment::onlyTrashed(),
            'all' => Appointment::withTrashed(),
            default => Appointment::query(),
        };

        return $query->with('patient')
            ->where('doctor_id', $doctorId)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate($perPage);
    }

    public function create(array $data): Appointment
    {
        return Appointment::create($data);
    }

    public function update(Appointment $appointment, array $data): Appointment
    {
        $appointment->update($data);

        return $appointment->fresh();
    }

    public function delete(Appointment $appointment): bool
    {
        return $appointment->delete();
    }

    public function restore(int $id, int $doctorId): bool
    {
        $appointment = Appointment::onlyTrashed()
            ->where('doctor_id', $doctorId)
            ->findOrFail($id);

        return $appointment->restore();
    }

    public function forceDelete(int $id, int $doctorId): bool
    {
        $appointment = Appointment::onlyTrashed()
            ->where('doctor_id', $doctorId)
            ->findOrFail($id);

        return $appointment->forceDelete();
    }
}
