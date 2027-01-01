<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CloudApiWebhookController extends Controller
{
    /**
     * Webhook Verification for Meta's WhatsApp Cloud API.
     * Meta sends a GET request with hub.mode, hub.verify_token, hub.challenge.
     */
    public function verify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        $verifyToken = config('services.whatsapp_cloud.verify_token');

        if ($mode === 'subscribe' && $token === $verifyToken) {
            Log::channel('whatsapp')->info('Cloud API webhook verified successfully.');

            return response($challenge, 200);
        }

        return response('Forbidden', 403);
    }

    /**
     * Handle incoming webhook payloads from Meta's WhatsApp Cloud API.
     */
    public function handle(Request $request)
    {
        $appSecret = config('services.whatsapp_cloud.app_secret');

        if (! $appSecret && app()->environment('production')) {
            Log::channel('whatsapp')->error('WhatsApp webhook rejected because WHATSAPP_CLOUD_APP_SECRET is not configured.');
            return response('Webhook signature verification is not configured.', 503);
        }

        if ($appSecret) {
            $signature = $request->header('X-Hub-Signature-256');

            if (! $signature) {
                Log::channel('whatsapp')->warning('Cloud API Webhook: Missing X-Hub-Signature-256 header');

                return response('Unauthorized', 401);
            }

            $rawBody = $request->getContent();
            $expectedSignature = 'sha256='.hash_hmac('sha256', $rawBody, $appSecret);

            if (! hash_equals($expectedSignature, $signature)) {
                Log::channel('whatsapp')->warning('Cloud API Webhook: Signature verification failed', [
                ]);

                return response('Forbidden', 403);
            }
        }

        $payload = $request->all();

        Log::channel('whatsapp')->info('Cloud API webhook received.', ['entry_count' => count($payload['entry'] ?? [])]);

        $entries = $payload['entry'] ?? [];

        foreach ($entries as $entry) {
            $changes = $entry['changes'] ?? [];

            foreach ($changes as $change) {
                if (($change['field'] ?? '') !== 'messages') {
                    continue;
                }

                $value = $change['value'] ?? [];
                $this->handleMessages($value);
            }
        }

        return response()->json(['status' => 'ok']);
    }

    protected function handleMessages(array $value): void
    {
        $metadata = $value['metadata'] ?? [];
        $phoneNumberId = $metadata['phone_number_id'] ?? null;
        $messages = $value['messages'] ?? [];
        $contacts = $value['contacts'] ?? [];

        if (! $phoneNumberId || empty($messages)) {
            return;
        }

        // Identify the doctor by their Cloud API phone_number_id
        $doctor = Doctor::where('whatsapp_phone_number_id', $phoneNumberId)
            ->where('is_active', true)
            ->first();

        if (! $doctor) {
            Log::channel('whatsapp')->warning('Cloud API: message for unknown doctor', [
                'phone_number_id' => $phoneNumberId,
            ]);

            return;
        }

        foreach ($messages as $message) {
            $this->processMessage($message, $doctor, $contacts);
        }
    }

    protected function processMessage(array $message, Doctor $doctor, array $contacts = []): void
    {
        $messageType = $message['type'] ?? 'unknown';
        $from = $message['from'] ?? '';
        $messageId = $message['id'] ?? '';

        // Provider message IDs are required for reliable deduplication.
        if (empty($messageId) || ! Cache::add('wa_msg_dedup:'.$messageId, true, now()->addDay())) {
            return;
        }

        // Only handle text messages for now
        $content = '';
        if ($messageType === 'text') {
            $content = $message['text']['body'] ?? '';
        } elseif ($messageType === 'interactive') {
            // Handle button replies
            $content = $message['interactive']['button_reply']['title']
                ?? $message['interactive']['list_reply']['title']
                ?? '';
        }

        if (empty($content)) {
            Log::channel('whatsapp')->info('Cloud API: non-text message, ignoring.', ['type' => $messageType]);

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

        // Auto-create patient if not found
        if (! $patient) {
            // Try to get the display name from contacts metadata
            $pushName = '';
            foreach ($contacts as $contact) {
                if (($contact['wa_id'] ?? '') === $from) {
                    $pushName = $contact['profile']['name'] ?? '';
                    break;
                }
            }

            $patient = Patient::create([
                'doctor_id' => $doctor->id,
                'branch_id' => $doctor->defaultBranch()?->id,
                'name' => ! empty($pushName) ? $pushName : 'مريض جديد',
                'phone' => $from,
                'address' => '',
            ]);

            Log::channel('whatsapp')->info('Cloud API: Auto-created patient from WhatsApp', [
                'patient_id' => $patient->id,
                'phone' => $from,
            ]);
        }

        // Store message in DB
        $dbMessage = WhatsappMessage::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $patient->branch_id,
            'patient_id' => $patient->id,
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
