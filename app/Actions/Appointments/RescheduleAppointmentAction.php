<?php

namespace App\Actions\Appointments;

use App\DTOs\AppointmentDTO;
use App\Events\AppointmentCreated;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RescheduleAppointmentAction
{
    public function execute(Appointment $oldAppointment, AppointmentDTO $dto): Appointment
    {
        if (! $dto->allow_override && Appointment::hasConflict($dto->doctor_id, $dto->appointment_date, $dto->appointment_time, $oldAppointment->id, $dto->branch_id)) {
            throw ValidationException::withMessages([
                'appointment_time' => 'هذا الميعاد محجوز بالفعل في هذا الفرع، اختر وقتاً آخر',
            ]);
        }

        return DB::transaction(function () use ($oldAppointment, $dto) {
            $oldAppointment->update(['status' => 'rescheduled']);

            $newAppointment = Appointment::create([
                'doctor_id' => $dto->doctor_id,
                'patient_id' => $dto->patient_id,
                'appointment_date' => $dto->appointment_date,
                'appointment_time' => $dto->appointment_time,
                'type' => $dto->type,
                'notes' => $dto->notes,
                'chief_complaint' => $dto->chief_complaint,
                'rescheduled_from' => $oldAppointment->id,
                'branch_id' => $dto->branch_id,
            ]);

            event(new AppointmentCreated($newAppointment));

            return $newAppointment;
        });
    }
}
