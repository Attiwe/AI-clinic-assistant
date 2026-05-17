<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    /**
     * Webhook Verification (Evolution API does not strictly require Meta's hub challenge,
     * but we can keep it returning 200 OK just in case).
     */
    public function verify(Request $request)
    {
        return response('OK', 200);
    }

    /**
     * Handle incoming webhook payloads from Evolution API.
     */
    public function handle(Request $request)
    {
        $payload = $request->all();

        Log::channel('whatsapp')->info('Evolution API Webhook received', ['payload' => $payload]);

        $event = $payload['event'] ?? '';

        if ($event === 'messages.upsert') {
            $this->handleMessages($payload);
        } elseif ($event === 'messages.update') {
            // Handle message status updates (sent, delivered, read) if needed
            // $this->handleStatuses($payload);
        }

        return response()->json(['status' => 'ok']);
    }

    protected function handleMessages(array $payload): void
    {
        $instance = $payload['instance'] ?? null;
        $data = $payload['data'] ?? [];
        $key = $data['key'] ?? [];

        // Ignore messages sent by the bot itself
        if (isset($key['fromMe']) && $key['fromMe'] === true) {
            return;
        }

        if (! $instance || empty($key['remoteJid'])) {
            return;
        }

        // Identify the doctor by their Evolution instance name (previously whatsapp_phone_number_id)
        $doctor = Doctor::where('whatsapp_phone_number_id', $instance)
            ->where('is_active', true)
            ->first();

        if (! $doctor) {
            Log::channel('whatsapp')->warning('Received message for unknown or inactive doctor instance', ['instance' => $instance]);

            return;
        }

        $waService = WhatsAppService::forDoctor($doctor->whatsapp_phone_number_id, $doctor->whatsapp_access_token);

        // Extract sender phone (remove @s.whatsapp.net)
        $from = str_replace('@s.whatsapp.net', '', $key['remoteJid']);
        $messageId = $key['id'];
        $messageType = $data['messageType'] ?? 'unknown';

        $content = '';
        if (isset($data['message']['conversation'])) {
            $content = $data['message']['conversation'];
        } elseif (isset($data['message']['extendedTextMessage']['text'])) {
            $content = $data['message']['extendedTextMessage']['text'];
        }

        if (empty($content)) {
            Log::channel('whatsapp')->info('Received non-text message, ignoring.', ['type' => $messageType]);

            return;
        }

        // Find patient by phone
        $localPhone = str_starts_with($from, '20') ? '0'.substr($from, 2) : $from;

        $patient = Patient::where('doctor_id', $doctor->id)
            ->where(function ($query) use ($from, $localPhone) {
                $query->where('phone', $from)
                    ->orWhere('phone', $localPhone);
            })
            ->first();

        // Store message in DB
        $dbMessage = WhatsappMessage::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient?->id,
            'direction' => 'inbound',
            'message_type' => 'text',
            'message_id' => $messageId,
            'content' => $content,
            'status' => 'delivered',
        ]);

        // Dispatch job to process the message via AI
        ProcessIncomingWhatsAppMessage::dispatch($dbMessage, $doctor, $patient);
    }
}
