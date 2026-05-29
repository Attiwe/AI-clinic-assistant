<?php

namespace App\Actions\FollowUps;

use App\Models\FollowUp;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\FollowUpMessageBuilder;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Support\Facades\Log;

class SendFollowUpAction
{
    public function __construct(
        protected WhatsAppQuotaService $quotaService
    ) {}

    public function execute(FollowUp $followUp): void
    {
        $doctor = $followUp->doctor;
        $patient = $followUp->patient;

        if (! $doctor->is_active || ! $doctor->hasActiveSubscription()) {
            return;
        }

        $phoneNumberId = $doctor->whatsapp_phone_number_id;
        $accessToken = $doctor->whatsapp_access_token;

        if (empty($phoneNumberId) || empty($accessToken)) {
            Log::channel('whatsapp')->warning("WhatsApp not configured for follow-up dispatch on doctor {$doctor->id}");

            return;
        }

        // Check quota before sending
        if (! $this->quotaService->canSendMessage($doctor)) {
            Log::channel('whatsapp')->warning("Follow-up ID {$followUp->id} skipped — doctor {$doctor->id} quota exhausted.");

            $followUp->update([
                'status' => 'missed',
                'message_sent' => 'تم تجاوز حصة الرسائل المجانية الشهرية. لم يتم الإرسال.',
            ]);

            return;
        }

        try {
            $waService = WhatsAppDriverFactory::forDoctor($doctor);

            // Find next appointment for this patient
            $nextAppointment = FollowUpMessageBuilder::findNextAppointment(
                $patient->id,
                $doctor->id
            );

            // Build personalized message in Egyptian Arabic
            $message = FollowUpMessageBuilder::buildMessage(
                $patient,
                $doctor,
                $nextAppointment
            );

            $waService->sendText($patient->phone, $message);

            // Log the outbound message
            WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => 'text',
                'content' => $message,
                'status' => 'sent',
            ]);

            // Record quota usage
            $this->quotaService->recordMessageSent($doctor);

            $followUp->update([
                'status' => 'sent',
                'sent_at' => now(),
                'message_sent' => $message,
            ]);

            Log::channel('whatsapp')->info("Follow-up sent to patient {$patient->name} (ID: {$patient->id})");
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send follow-up: '.$e->getMessage());

            WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => 'text',
                'content' => 'فشل إرسال رسالة المتابعة: '.$e->getMessage(),
                'status' => 'failed',
            ]);

            $followUp->update([
                'status' => 'missed',
            ]);
        }
    }
}
