<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\WhatsApp\TemplateBuilder;
use App\Services\WhatsApp\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendAppointmentReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Appointment $appointment,
        public string $type // 'day_before' or 'hour_before'
    ) {}

    public function handle(): void
    {
        $doctor = $this->appointment->doctor;

        if (! $doctor->is_active || ! $doctor->hasActiveSubscription()) {
            return;
        }

        $waService = WhatsAppService::forDoctor($doctor->whatsapp_phone_number_id, $doctor->whatsapp_access_token);

        $components = TemplateBuilder::appointmentReminder(
            $this->appointment->patient->name,
            Carbon::parse($this->appointment->appointment_time)->format('h:i A'),
            $doctor->clinic_name
        );

        $waService->sendTemplate(
            $this->appointment->patient->phone,
            'appointment_reminder_v1', // Should match Meta template name
            $components
        );

        if ($this->type === 'day_before') {
            $this->appointment->update(['reminder_sent_day_before' => true]);
        } else {
            $this->appointment->update(['reminder_sent_hour_before' => true]);
        }
    }
}
