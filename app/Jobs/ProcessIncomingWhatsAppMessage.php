<?php

namespace App\Jobs;

use App\Contracts\Services\AIServiceInterface;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use App\Models\FollowUp;
use App\Services\WhatsApp\WhatsAppService;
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
        if (!$this->patient) {
            Log::info("Received message from unknown patient: " . $this->message->content);
            return;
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
                    event(new \App\Events\PatientFlagged($this->patient));
                }
            } catch (\Exception $e) {
                Log::error("AI Follow-up analysis failed: " . $e->getMessage());
            }

            return; // Done processing follow-up reply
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

                // Send reply via WhatsApp
                $waService = WhatsAppService::forDoctor($this->doctor->whatsapp_phone_number_id, $this->doctor->whatsapp_access_token);
                $waService->sendText($this->patient->phone, $aiReply);

                // Log outbound AI message
                WhatsappMessage::create([
                    'doctor_id' => $this->doctor->id,
                    'patient_id' => $this->patient->id,
                    'direction' => 'outbound',
                    'message_type' => 'text',
                    'content' => $aiReply,
                    'status' => 'sent',
                    'is_ai_reply' => true,
                    'ai_model_used' => config('services.ai.model'),
                ]);

            } catch (\Exception $e) {
                Log::error("AI Chat failed: " . $e->getMessage());
            }
        }
    }
}
