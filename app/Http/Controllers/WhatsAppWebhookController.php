<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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
        $event = $payload['event'] ?? '';

        // Only process new messages — ignore status updates (read receipts, etc.)
        if ($event === 'messages.upsert') {
            Log::channel('whatsapp')->info('Evolution API Webhook received', ['payload' => $payload]);
            $this->handleMessages($payload);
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

        // Deduplicate — Evolution API sometimes sends the same message multiple times
        $messageId = $key['id'] ?? '';
        if (! empty($messageId) && Cache::has('wa_msg_dedup:'.$messageId)) {
            return;
        }
        Cache::put('wa_msg_dedup:'.$messageId, true, now()->addMinutes(5));

        // Identify the doctor by their Evolution instance name (previously whatsapp_phone_number_id)
        $doctor = Doctor::where('whatsapp_phone_number_id', $instance)
            ->where('is_active', true)
            ->first();

        // Fallback: if no doctor matched but the instance is the default .env one,
        // find the first active doctor (single-doctor setup without explicit credentials)
        if (! $doctor && $instance === config('services.evolution.instance')) {
            $doctor = Doctor::where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('whatsapp_phone_number_id')
                        ->orWhere('whatsapp_phone_number_id', '');
                })
                ->first();
        }

        if (! $doctor) {
            Log::channel('whatsapp')->warning('Received message for unknown or inactive doctor instance', ['instance' => $instance]);

            return;
        }

        // Extract sender phone — handle both @s.whatsapp.net and @lid (Linked ID) formats
        $remoteJid = $key['remoteJid'];
        $messageId = $key['id'];
        $messageType = $data['messageType'] ?? 'unknown';
        $pushName = $data['pushName'] ?? '';
        $isLid = str_contains($remoteJid, '@lid');

        // Resolve the actual phone number (only for @s.whatsapp.net — fast path)
        $from = '';
        if (str_contains($remoteJid, '@s.whatsapp.net')) {
            $from = str_replace('@s.whatsapp.net', '', $remoteJid);
        }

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

        $localPhone = ! empty($from) && str_starts_with($from, '20') ? '0'.substr($from, 2) : $from;

        // Find patient — 1) Try real phone number first
        $patient = null;
        if (! empty($from)) {
            $patient = Patient::where('doctor_id', $doctor->id)
                ->where(function ($q) use ($from, $localPhone) {
                    $q->where('phone', $from)->orWhere('phone', $localPhone);
                })
                ->first();
        }

        // Find patient — 2) Fallback to LID if not found by phone
        if (! $patient && $isLid) {
            $patient = Patient::where('doctor_id', $doctor->id)
                ->where('whatsapp_lid', $remoteJid)
                ->first();
        }

        // If not found and it's a LID, try resolving phone via Evolution API (slow path)
        if (! $patient && $isLid) {
            $resolvedPhone = $this->resolveLidToPhone($remoteJid, $instance);
            if (! empty($resolvedPhone)) {
                $from = $resolvedPhone;
                $localPhone = str_starts_with($from, '20') ? '0'.substr($from, 2) : $from;

                $patient = Patient::where('doctor_id', $doctor->id)
                    ->where(function ($q) use ($from, $localPhone) {
                        $q->where('phone', $from)->orWhere('phone', $localPhone);
                    })
                    ->first();

                if ($patient) {
                    $patient->update(['whatsapp_lid' => $remoteJid]);
                }
            }
        }

        // Auto-create patient if still not found
        if (! $patient) {
            $phoneToStore = ! empty($from) ? $from : $remoteJid;
            $patient = Patient::create([
                'doctor_id' => $doctor->id,
                'name' => ! empty($pushName) ? $pushName : 'مريض جديد',
                'phone' => $phoneToStore,
                'whatsapp_lid' => $isLid ? $remoteJid : null,
            ]);

            Log::channel('whatsapp')->info('Auto-created patient from WhatsApp', [
                'patient_id' => $patient->id,
                'phone' => $phoneToStore,
            ]);
        } else {
            // Auto-repair: If patient exists but has empty LID, store it
            if ($isLid && empty($patient->whatsapp_lid)) {
                $patient->update(['whatsapp_lid' => $remoteJid]);
            }

            // Auto-repair: If patient exists but their phone is stored in LID format, and we have resolved a real phone number, update it
            if (str_contains($patient->phone, '@lid') && ! empty($from)) {
                $patient->update(['phone' => $from]);
                Log::channel('whatsapp')->info('Auto-repaired patient phone from LID to real number', [
                    'patient_id' => $patient->id,
                    'old_phone' => $patient->getOriginal('phone'),
                    'new_phone' => $from,
                ]);
            }
        }

        // Store message in DB
        $dbMessage = WhatsappMessage::create([
            'doctor_id' => $doctor->id,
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

    /**
     * Resolve a WhatsApp LID (Linked ID) to a real phone number
     * by querying Evolution API's contacts database.
     */
    protected function resolveLidToPhone(string $lid, string $instance): string
    {
        try {
            $apiUrl = rtrim((string) config('services.evolution.api_url'), '/');
            $apiKey = (string) config('services.evolution.api_key');

            $response = Http::withHeaders(['apikey' => $apiKey])
                ->timeout(5)
                ->post($apiUrl.'/chat/findContacts/'.$instance, [
                    'where' => ['id' => $lid],
                ]);

            $contacts = $response->json();

            // The contact with this LID may have a linked phone JID
            // Search all contacts to find one that shares a recent chat with this LID
            if (is_array($contacts) && ! empty($contacts)) {
                foreach ($contacts as $contact) {
                    $jid = $contact['remoteJid'] ?? '';
                    if (str_contains($jid, '@s.whatsapp.net')) {
                        return str_replace('@s.whatsapp.net', '', $jid);
                    }
                }
            }

            // Fallback: fetch all contacts and find phone contacts that share the same pushName
            $lidNumber = str_replace('@lid', '', $lid);
            $response2 = Http::withHeaders(['apikey' => $apiKey])
                ->timeout(5)
                ->post($apiUrl.'/chat/findContacts/'.$instance, [
                    'where' => [],
                ]);

            $allContacts = $response2->json();
            if (! is_array($allContacts)) {
                return '';
            }

            // Build a map of LID pushNames → phone contacts
            $lidPushName = '';
            foreach ($allContacts as $c) {
                if (($c['remoteJid'] ?? '') === $lid) {
                    $lidPushName = $c['pushName'] ?? '';
                    break;
                }
            }

            // Find phone contact with same pushName
            if (! empty($lidPushName)) {
                foreach ($allContacts as $c) {
                    $jid = $c['remoteJid'] ?? '';
                    if (str_contains($jid, '@s.whatsapp.net') && ($c['pushName'] ?? '') === $lidPushName) {
                        $phone = str_replace('@s.whatsapp.net', '', $jid);
                        Log::channel('whatsapp')->info('LID resolved via pushName match', [
                            'lid' => $lid,
                            'pushName' => $lidPushName,
                            'phone' => $phone,
                        ]);

                        return $phone;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::channel('whatsapp')->warning('LID resolution failed: '.$e->getMessage());
        }

        return '';
    }
}
