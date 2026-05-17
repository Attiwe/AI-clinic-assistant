<?php

namespace App\Actions\FollowUps;

use App\Models\FollowUp;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Support\Facades\Log;

class SendFollowUpAction
{
    public function execute(FollowUp $followUp): void
    {
        $doctor = $followUp->doctor;
        $patient = $followUp->patient;

        if (! $doctor->is_active || ! $doctor->hasActiveSubscription()) {
            return;
        }

        $instance = $doctor->whatsapp_phone_number_id;
        $apiKey = $doctor->whatsapp_access_token;

        if (empty($instance) || empty($apiKey)) {
            Log::channel('whatsapp')->warning("WhatsApp not configured for follow-up dispatch on doctor {$doctor->id}");

            return;
        }

        try {
            $waService = WhatsAppService::forDoctor($instance, $apiKey);

            $message = "السلام عليكم {$patient->name}،\n\n";
            $message .= "هذه رسالة متابعة من عيادة {$doctor->clinic_name} للاطمئنان على صحتك 🩺\n\n";
            $message .= "كيف تشعر اليوم؟ هل تعاني من أي أعراض؟\n\n";
            $message .= "يرجى الرد على هذه الرسالة وسيقوم فريقنا الطبي بمتابعتك.\n\n";
            $message .= "مع تحيات الدكتور {$doctor->name} 🏥";

            $waService->sendText($patient->phone, $message);

            $followUp->update([
                'status' => 'sent',
                'sent_at' => now(),
                'message_sent' => $message,
            ]);

            Log::channel('whatsapp')->info("Follow-up sent to patient {$patient->name}");
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send follow-up: '.$e->getMessage());

            $followUp->update([
                'status' => 'missed',
            ]);
        }
    }
}
