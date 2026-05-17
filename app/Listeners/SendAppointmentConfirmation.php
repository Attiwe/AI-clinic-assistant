<?php

namespace App\Listeners;

use App\Events\AppointmentCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendAppointmentConfirmation implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(AppointmentCreated $event): void
    {
        $appointment = $event->appointment;
        
        // Integration with WhatsApp service will happen in Phase 4
        Log::info("Appointment created for patient {$appointment->patient->name} on {$appointment->appointment_date}");
    }
}
