<?php

namespace App\Contracts\Repositories;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface AppointmentRepositoryInterface
{
    public function findById(int $id): ?Appointment;

    public function getDailySchedule(int $doctorId, Carbon $date): Collection;

    public function getUpcoming(int $doctorId, int $days = 7): Collection;

    public function getMissed(int $doctorId): Collection;

    public function paginateForDoctor(int $doctorId, int $perPage = 15): LengthAwarePaginator;

    public function create(array $data): Appointment;

    public function update(Appointment $appointment, array $data): Appointment;

    public function delete(Appointment $appointment): bool;
}
