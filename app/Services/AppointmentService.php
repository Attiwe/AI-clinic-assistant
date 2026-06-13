<?php

namespace App\Services;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\DTOs\AppointmentDTO;
use App\Events\AppointmentCancelled;
use App\Events\AppointmentCompleted;
use App\Events\AppointmentCreated;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentService
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository
    ) {}

    public function createAppointment(AppointmentDTO $dto): Appointment
    {
        // Double-booking prevention
        if (! $dto->allow_override && Appointment::hasConflict($dto->doctor_id, $dto->appointment_date, $dto->appointment_time)) {
            throw ValidationException::withMessages([
                'appointment_time' => 'هذا الميعاد محجوز بالفعل، اختر وقتاً آخر',
            ]);
        }

        return DB::transaction(function () use ($dto) {
            $appointment = $this->appointmentRepository->create([
                'doctor_id' => $dto->doctor_id,
                'patient_id' => $dto->patient_id,
                'appointment_date' => $dto->appointment_date,
                'appointment_time' => $dto->appointment_time,
                'type' => $dto->type,
                'notes' => $dto->notes,
                'chief_complaint' => $dto->chief_complaint,
            ]);

            event(new AppointmentCreated($appointment));

            return $appointment;
        });
    }

    public function cancelAppointment(Appointment $appointment, string $reason): void
    {
        DB::transaction(function () use ($appointment, $reason) {
            $this->appointmentRepository->update($appointment, [
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            event(new AppointmentCancelled($appointment));
        });
    }

    public function markCompleted(Appointment $appointment, string $diagnosis, string $notes): void
    {
        DB::transaction(function () use ($appointment, $diagnosis, $notes) {
            $this->appointmentRepository->update($appointment, [
                'status' => 'completed',
                'diagnosis' => $diagnosis,
                'doctor_notes' => $notes,
            ]);

            $appointment->patient->update([
                'last_visit_date' => now(),
            ]);

            event(new AppointmentCompleted($appointment));
        });
    }

    public function rescheduleAppointment(Appointment $oldAppointment, AppointmentDTO $newDto): Appointment
    {
        return DB::transaction(function () use ($oldAppointment, $newDto) {
            $this->appointmentRepository->update($oldAppointment, [
                'status' => 'rescheduled',
            ]);

            $newAppointment = $this->appointmentRepository->create([
                'doctor_id' => $newDto->doctor_id,
                'patient_id' => $newDto->patient_id,
                'appointment_date' => $newDto->appointment_date,
                'appointment_time' => $newDto->appointment_time,
                'type' => $newDto->type,
                'notes' => $newDto->notes,
                'chief_complaint' => $newDto->chief_complaint,
                'rescheduled_from' => $oldAppointment->id,
            ]);

            event(new AppointmentCreated($newAppointment));

            return $newAppointment;
        });
    }

    public function getDailySchedule(int $doctorId, Carbon $date)
    {
        return $this->appointmentRepository->getDailySchedule($doctorId, $date);
    }
}
