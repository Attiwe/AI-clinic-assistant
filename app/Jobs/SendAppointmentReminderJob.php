<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\WhatsApp\TemplateBuilder;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendAppointmentReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Appointment $appointment,
        public string $type // 'day_before' or 'hour_before'
    ) {}

    public function handle(WhatsAppQuotaService $quotaService): void
    {
        $doctor = $this->appointment->doctor;

        if (! $doctor->is_active || ! $doctor->hasActiveSubscription()) {
            return;
        }

        // Check quota before sending
        if (! $quotaService->canSendMessage($doctor)) {
            Log::channel('whatsapp')->warning("Reminder for appointment {$this->appointment->id} skipped — doctor {$doctor->id} quota exhausted.");

            $this->appointment->update(['reminder_sent_at' => now()]);

            return;
        }

        try {
            $waService = WhatsAppDriverFactory::forDoctor($doctor);

            // Sandbox mode auto-fallback
            if ($doctor->isWhatsappSandbox()) {
                $components = [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $this->appointment->patient->name],
                            ['type' => 'text', 'text' => Carbon::parse($this->appointment->appointment_time)->format('h:i A')],
                            ['type' => 'text', 'text' => $doctor->clinic_name],
                        ],
                    ],
                ];

                $waService->sendTemplate(
                    $this->appointment->patient->phone,
                    'jaspers_market_order_confirmation_v1',
                    $components,
                    'en_US'
                );
            } else {
                $components = TemplateBuilder::appointmentReminder(
                    $this->appointment->patient->name,
                    Carbon::parse($this->appointment->appointment_time)->format('h:i A'),
                    $doctor->clinic_name
                );

                $waService->sendTemplate(
                    $this->appointment->patient->phone,
                    'appointment_reminder_v1',
                    $components
                );
            }

            // Record quota usage
            $quotaService->recordMessageSent($doctor);

            if ($this->type === 'day_before') {
                $this->appointment->update([
                    'reminder_sent_day_before' => true,
                    'reminder_sent_at' => now(),
                ]);
            } else {
                $this->appointment->update([
                    'reminder_sent_hour_before' => true,
                    'reminder_sent_at' => now(),
                ]);
            }
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send appointment reminder ID '.$this->appointment->id.': '.$e->getMessage());

            // Always update reminder_sent_at to prevent infinite retry loops in scheduler!
            $this->appointment->update([
                'reminder_sent_at' => now(),
            ]);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::channel('whatsapp')->error("SendAppointmentReminderJob failed for appointment {$this->appointment->id}: ".$exception->getMessage());
    }
}
