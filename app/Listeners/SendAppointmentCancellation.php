<?php

namespace App\Listeners;

use App\Events\AppointmentCancelled;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendAppointmentCancellation implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(AppointmentCancelled $event): void
    {
        $appointment = $event->appointment;

        // Integration with WhatsApp service will happen in Phase 4
        Log::info("Appointment cancelled for patient {$appointment->patient->name}");
    }
}
