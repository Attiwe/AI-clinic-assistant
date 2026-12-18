<?php

namespace App\Jobs;

use App\Contracts\Services\AIServiceInterface;
use App\Events\PatientFlagged;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppBookingService;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessIncomingWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public WhatsappMessage $message,
        public Doctor $doctor,
        public ?Patient $patient
    ) {}

    public function handle(AIServiceInterface $aiService): void
    {
        // For non-patients, we just log for now or AI handles general queries.
        if (! $this->patient) {
            Log::info('Received message from unknown patient: '.$this->message->content);

            return;
        }

        // A human-owned conversation pauses all automated replies until clinic staff closes it.
        $humanOwnedConversation = \\App\\Models\\AiConversation::query()
            ->where('doctor_id', $this->doctor->id)
            ->where('patient_id', $this->patient->id)
            ->where('resolved', false)
            ->where('escalated_to_human', true)
            ->exists();

        if ($humanOwnedConversation) {
            return;
        }

        // Forward to n8n when explicitly enabled. On transport failure, keep the existing Laravel flow.
        $webhookUrl = config('services.receptionist.webhook_url');
        if (config('services.receptionist.forward_inbound') && filled($webhookUrl)) {
            try {
                $response = \\Illuminate\\Support\\Facades\\Http::timeout(8)
                    ->withHeaders([
                        'X-Receptionist-Secret' => config('services.receptionist.webhook_secret', ''),
                    ])
                    ->post($webhookUrl, [
                        'event' => 'whatsapp.message.received',
                        'doctor_id' => $this->doctor->id,
                        'patient' => [
                            'id' => $this->patient->id,
                            'name' => $this->patient->name,
                            'phone' => $this->patient->phone,
                        ],
                        'message' => [
                            'id' => $this->message->message_id,
                            'content' => $this->message->content,
                            'received_at' => $this->message->created_at?->toIso8601String(),
                        ],
                    ]);

                if ($response->successful()) {
                    return;
                }

                Log::channel('whatsapp')->warning('Receptionist workflow returned a non-success response.', [
                    'doctor_id' => $this->doctor->id,
                    'status' => $response->status(),
                ]);
            } catch (\\Throwable $exception) {
                Log::channel('whatsapp')->warning('Receptionist workflow forwarding failed; using Laravel fallback.', [
                    'doctor_id' => $this->doctor->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        // Check if this is a reply to an active follow-up
        $activeFollowUp = FollowUp::where('patient_id', $this->patient->id)
            ->where('doctor_id', $this->doctor->id)
            ->where('status', 'sent') // Expecting a reply
            ->latest('sent_at')
            ->first();

        if ($activeFollowUp) {
            // It's a follow-up reply
            $activeFollowUp->update([
                'status' => 'replied',
                'patient_reply' => $this->message->content,
                'reply_received_at' => now(),
                'requires_doctor_review' => true,
            ]);

            // Phase 4: AI will analyze this reply and determine risk_level
            try {
                // Fetch medical info for context
                $medicalSummary = $this->patient->medicalInfo ? json_encode($this->patient->medicalInfo->toArray()) : 'لا يوجد تاريخ مرضي';

                $analysis = $aiService->analyzeFollowUp($this->message->content, $medicalSummary, $this->doctor);

                $activeFollowUp->update([
                    'ai_analysis' => json_encode($analysis),
                    'risk_level' => $analysis['risk_level'] ?? 'normal',
                ]);

                // If critical, escalate to human via notification
                if (($analysis['risk_level'] ?? 'normal') === 'critical') {
                    event(new PatientFlagged($this->patient));
                }
            } catch (\Exception $e) {
                Log::error('AI Follow-up analysis failed: '.$e->getMessage());
            }

            return; // Done processing follow-up reply
        }

        // Check for booking flow
        $bookingService = app(WhatsAppBookingService::class);

        // Check if there's an active booking session
        if ($bookingService->hasActiveSession($this->doctor->id, $this->patient->id)) {
            $reply = $bookingService->handleBookingResponse($this->doctor, $this->patient, $this->message->content);

            if (! empty($reply)) {
                $this->sendWhatsAppReply($reply);

                return;
            }
        }

        // Check if it's a new booking request
        if ($bookingService->isBookingRequest($this->message->content)) {
            $reply = $bookingService->startBookingFlow($this->doctor, $this->patient);
            $this->sendWhatsAppReply($reply);

            return;
        }

        // It's a general message, pass to AI Assistant (Phase 4)
        if ($this->doctor->subscription_plan !== 'basic') {
            try {
                // Fetch recent conversation history
                $recentMessages = WhatsappMessage::where('patient_id', $this->patient->id)
                    ->where('doctor_id', $this->doctor->id)
                    ->latest()
                    ->take(5)
                    ->get()
                    ->reverse()
                    ->map(function ($msg) {
                        return [
                            'role' => $msg->direction === 'inbound' ? 'user' : 'assistant',
                            'content' => $msg->content,
                        ];
                    })->values()->toArray();

                $aiReply = $aiService->chat($recentMessages, $this->doctor);

                $this->sendWhatsAppReply($aiReply, true);

            } catch (\Exception $e) {
                Log::error('AI Chat failed: '.$e->getMessage());
            }
        }
    }

    /**
     * Send a WhatsApp reply and log it.
     */
    protected function sendWhatsAppReply(string $content, bool $isAiReply = false): void
    {
        try {
            $waService = WhatsAppDriverFactory::forDoctor($this->doctor);
            $waService->sendText($this->patient->phone, $content);
        } catch (\Exception $e) {
            Log::channel('whatsapp')->warning('WhatsApp send skipped/failed (possibly Simulator or unconfigured): '.$e->getMessage());
        }

        WhatsappMessage::create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'direction' => 'outbound',
            'message_type' => 'text',
            'content' => $content,
            'status' => 'sent',
            'is_ai_reply' => $isAiReply,
            'ai_model_used' => $isAiReply ? config('services.ai.model') : null,
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::channel('whatsapp')->error("ProcessIncomingWhatsAppMessage failed for message {$this->message->id}: ".$exception->getMessage());
    }
}
