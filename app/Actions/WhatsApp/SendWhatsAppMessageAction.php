<?php

namespace App\Actions\WhatsApp;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Support\Facades\Log;

class SendWhatsAppMessageAction
{
    public function execute(Doctor $doctor, Patient $patient, string $content, ?string $messageType = 'text', ?string $aiModel = null): WhatsappMessage
    {
        $instance = $doctor->whatsapp_phone_number_id;
        $apiKey = $doctor->whatsapp_access_token;

        if (empty($instance) || empty($apiKey)) {
            Log::channel('whatsapp')->warning("WhatsApp not configured for doctor {$doctor->id}");

            return WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => $messageType,
                'content' => $content,
                'status' => 'failed',
                'is_ai_reply' => !is_null($aiModel),
                'ai_model_used' => $aiModel,
            ]);
        }

        try {
            $waService = WhatsAppService::forDoctor($instance, $apiKey);
            $waService->sendText($patient->phone, $content);

            return WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => $messageType,
                'content' => $content,
                'status' => 'sent',
                'is_ai_reply' => !is_null($aiModel),
                'ai_model_used' => $aiModel,
            ]);
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error("WhatsApp send failed: " . $e->getMessage());

            return WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => $messageType,
                'content' => $content,
                'status' => 'failed',
                'is_ai_reply' => !is_null($aiModel),
                'ai_model_used' => $aiModel,
            ]);
        }
    }
}
