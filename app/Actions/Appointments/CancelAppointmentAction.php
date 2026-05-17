<?php

namespace App\Actions\Appointments;

use App\Events\AppointmentCancelled;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;

class CancelAppointmentAction
{
    public function execute(Appointment $appointment, string $reason): void
    {
        DB::transaction(function () use ($appointment, $reason) {
            $appointment->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            event(new AppointmentCancelled($appointment));
        });
    }
}
