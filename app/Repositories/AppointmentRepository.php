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
            ->orderBy('appointment_time', 'asc')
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

    public function paginateForDoctor(int $doctorId, int $perPage = 15, string $filter = 'active', ?string $search = null): LengthAwarePaginator
    {
        $query = match ($filter) {
            'archived' => Appointment::onlyTrashed(),
            'all', 'cancelled_missed' => Appointment::withTrashed(),
            default => Appointment::query(),
        };

        $query->where('doctor_id', $doctorId);

        // Apply specific filters
        if ($filter === 'today_waiting') {
            $query->whereDate('appointment_date', today()->toDateString())
                ->whereIn('status', ['scheduled', 'confirmed']);
        } elseif ($filter === 'today_completed') {
            $query->whereDate('appointment_date', today()->toDateString())
                ->where('status', 'completed');
        } elseif ($filter === 'cancelled_missed') {
            $query->whereIn('status', ['cancelled', 'missed']);
        }

        // Apply search if provided
        if ($search) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Order today's filters chronologically ASC, others DESC
        if (in_array($filter, ['today_waiting', 'today_completed'])) {
            $query->orderBy('appointment_date', 'asc')
                ->orderBy('appointment_time', 'asc');
        } else {
            $query->orderBy('appointment_date', 'desc')
                ->orderBy('appointment_time', 'desc');
        }

        return $query->with('patient')->paginate($perPage);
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

    public function getFilteredForDoctor(int $doctorId, string $filter = 'active', ?string $search = null): Collection
    {
        $query = match ($filter) {
            'archived' => Appointment::onlyTrashed(),
            'all', 'cancelled_missed' => Appointment::withTrashed(),
            default => Appointment::query(),
        };

        $query->where('doctor_id', $doctorId);

        // Apply specific filters
        if ($filter === 'today_waiting') {
            $query->whereDate('appointment_date', today()->toDateString())
                ->whereIn('status', ['scheduled', 'confirmed']);
        } elseif ($filter === 'today_completed') {
            $query->whereDate('appointment_date', today()->toDateString())
                ->where('status', 'completed');
        } elseif ($filter === 'cancelled_missed') {
            $query->whereIn('status', ['cancelled', 'missed']);
        }

        // Apply search if provided
        if ($search) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Order today's filters chronologically ASC, others DESC
        if (in_array($filter, ['today_waiting', 'today_completed'])) {
            $query->orderBy('appointment_date', 'asc')
                ->orderBy('appointment_time', 'asc');
        } else {
            $query->orderBy('appointment_date', 'desc')
                ->orderBy('appointment_time', 'desc');
        }

        return $query->with('patient')->get();
    }
}
