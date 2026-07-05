<?php

namespace App\Repositories;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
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
        $this->autoMarkMissed($doctorId);

        return Appointment::with(['patient.conditions', 'patient.medicalInfo', 'patient.appointments'])
            ->where('doctor_id', $doctorId)
            ->forDate($date->toDateString())
            ->orderBy('appointment_time', 'asc')
            ->get();
    }

    public function getUpcoming(int $doctorId, int $days = 7): Collection
    {
        $this->autoMarkMissed($doctorId);

        return Appointment::with(['patient.conditions', 'patient.medicalInfo', 'patient.appointments'])
            ->where('doctor_id', $doctorId)
            ->upcoming($days)
            ->get();
    }

    public function getMissed(int $doctorId): Collection
    {
        $this->autoMarkMissed($doctorId);

        return Appointment::with(['patient.conditions', 'patient.medicalInfo', 'patient.appointments'])
            ->where('doctor_id', $doctorId)
            ->missed()
            ->latest('appointment_date')
            ->get();
    }

    public function paginateForDoctor(int $doctorId, int $perPage = 15, string $filter = 'active', ?string $search = null): LengthAwarePaginator
    {
        $this->autoMarkMissed($doctorId);

        return $this->buildFilteredQuery($doctorId, $filter, $search)
            ->with(['patient.conditions'])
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

    public function getFilteredForDoctor(int $doctorId, string $filter = 'active', ?string $search = null): Collection
    {
        $this->autoMarkMissed($doctorId);

        return $this->buildFilteredQuery($doctorId, $filter, $search)
            ->with(['patient.conditions'])
            ->get();
    }

    /**
     * Build the base filtered query for appointment listings.
     *
     * Centralizes the filter/search/ordering logic used by
     * paginateForDoctor and getFilteredForDoctor.
     */
    private function buildFilteredQuery(int $doctorId, string $filter, ?string $search): Builder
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
        } elseif ($filter === 'today_registered') {
            $query->whereDate('created_at', today());
        }

        // Apply search if provided
        if ($search) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Order all filters chronologically ASC (earliest appointment first)
        $query->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc');

        return $query;
    }

    public function autoMarkMissed(int $doctorId): void
    {
        // Only run once every 15 minutes per doctor to avoid redundant UPDATE queries
        $cacheKey = "auto_mark_missed:{$doctorId}";
        if (cache()->has($cacheKey)) {
            return;
        }

        // Apply a 30-minute grace period: only mark as missed if the appointment time
        // was at least 30 minutes ago. This prevents a race condition where a doctor
        // edits an appointment and the next page load immediately re-marks it as missed.
        $cutoff = now()->subMinutes(30)->toTimeString();

        Appointment::where('doctor_id', $doctorId)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->where(function ($query) use ($cutoff) {
                $query->whereDate('appointment_date', '<', today()->toDateString())
                    ->orWhere(function ($q) use ($cutoff) {
                        $q->whereDate('appointment_date', '=', today()->toDateString())
                            ->where('appointment_time', '<', $cutoff);
                    });
            })
            ->update(['status' => 'missed']);

        cache()->put($cacheKey, true, now()->addMinutes(15));
    }
}
