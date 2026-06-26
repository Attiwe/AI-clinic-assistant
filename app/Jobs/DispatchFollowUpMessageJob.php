<?php

namespace App\Jobs;

use App\Models\FollowUp;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\FollowUpMessageBuilder;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DispatchFollowUpMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public FollowUp $followUp
    ) {}

    public function handle(WhatsAppQuotaService $quotaService): void
    {
        $doctor = $this->followUp->doctor;
        $patient = $this->followUp->patient;

        if (! $doctor->is_active || ! $doctor->hasActiveSubscription() || $this->followUp->status !== 'pending') {
            return;
        }

        // Check quota before sending
        if (! $quotaService->canSendMessage($doctor)) {
            Log::channel('whatsapp')->warning("Follow-up ID {$this->followUp->id} skipped — doctor {$doctor->id} quota exhausted.");

            $this->followUp->update([
                'status' => 'missed',
                'message_sent' => 'تم تجاوز حصة الرسائل المجانية الشهرية. لم يتم الإرسال.',
            ]);

            return;
        }

        try {
            $waService = WhatsAppDriverFactory::forDoctor($doctor);

            // Sandbox mode auto-fallback (templates only)
            if ($doctor->isWhatsappSandbox()) {
                $components = [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $patient->name],
                            ['type' => 'text', 'text' => $doctor->name],
                            ['type' => 'text', 'text' => 'متابعة دورية'],
                        ],
                    ],
                ];

                $waService->sendTemplate(
                    $patient->phone,
                    'jaspers_market_order_confirmation_v1',
                    $components,
                    'en_US'
                );

                $messageContent = "رسالة متابعة (Sandbox Template) — {$patient->name}";
            } else {
                // Production: personalized text message with next appointment
                $nextAppointment = FollowUpMessageBuilder::findNextAppointment(
                    $patient->id,
                    $doctor->id
                );

                $messageContent = FollowUpMessageBuilder::buildMessage(
                    $patient,
                    $doctor,
                    $nextAppointment
                );

                $waService->sendText($patient->phone, $messageContent);
            }

            // Log the outbound message
            WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => 'text',
                'content' => $messageContent,
                'status' => 'sent',
            ]);

            // Record quota usage
            $quotaService->recordMessageSent($doctor);

            $this->followUp->update([
                'status' => 'sent',
                'sent_at' => now(),
                'message_sent' => $messageContent,
            ]);

            Log::channel('whatsapp')->info("Follow-up sent to patient {$patient->name} (ID: {$patient->id})");
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send follow-up ID '.$this->followUp->id.': '.$e->getMessage());

            // Log the failed message attempt
            WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => 'text',
                'content' => 'فشل إرسال رسالة المتابعة: '.$e->getMessage(),
                'status' => 'failed',
            ]);

            $this->followUp->update([
                'status' => 'missed',
                'message_sent' => 'فشل الإرسال: '.$e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::channel('whatsapp')->error("DispatchFollowUpMessageJob failed for follow-up {$this->followUp->id}: ".$exception->getMessage());
    }
}
