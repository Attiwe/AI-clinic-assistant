<?php

namespace App\Jobs;

use App\Contracts\Services\AIServiceInterface;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Services\AI\AIPromptBuilder;
use App\Services\AiContextBuilderService;
use App\Services\PatientPortalTokenService;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendPostVisitFollowUpJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(
        public FollowUp $followUp
    ) {}

    public function handle(AIServiceInterface $aiService): void
    {
        $followUp = $this->followUp;

        if ($followUp->status !== 'pending') {
            return;
        }

        // Prevent immediate execution on 'sync' queue if the follow-up is scheduled for the future.
        // This keeps the follow-up in 'pending' status on local environment so the doctor can edit/reschedule it.
        if (config('queue.default') === 'sync' && $followUp->scheduled_at && $followUp->scheduled_at->isFuture() && ! app()->environment('testing')) {
            Log::info("SendPostVisitFollowUpJob: skipped execution in sync queue because scheduled_at ({$followUp->scheduled_at}) is in the future.");

            return;
        }

        $appointment = $followUp->appointment;

        if (! $appointment) {
            Log::warning("SendPostVisitFollowUpJob: No appointment for follow-up {$followUp->id}");

            return;
        }

        $patient = $followUp->patient;
        $doctor = Doctor::withoutGlobalScopes()->find($followUp->doctor_id);

        if (! $patient || ! $doctor || ! $patient->phone) {
            Log::warning("SendPostVisitFollowUpJob: Missing patient/doctor/phone for follow-up {$followUp->id}");

            return;
        }

        // Ensure patient has portal token
        $tokenService = app(PatientPortalTokenService::class);
        $token = $tokenService->ensureToken($patient);
        $portalUrl = route('patient-portal.show', $token);

        // Build post-visit context
        $contextBuilder = app(AiContextBuilderService::class);
        $context = $contextBuilder->buildPostVisitContext($appointment);

        // Generate AI-powered personalized follow-up message
        try {
            $prompt = AIPromptBuilder::buildPostVisitFollowUpPrompt($context);

            $message = $aiService->chat([
                ['role' => 'user', 'content' => $prompt],
            ], $doctor, 500);

            // Replace the portal_link placeholder
            $message = str_replace('{portal_link}', $portalUrl, $message);
        } catch (\Exception $e) {
            Log::warning("SendPostVisitFollowUpJob: AI generation failed for follow-up {$followUp->id}: {$e->getMessage()}");

            // Fallback to a template message
            $message = "أهلاً يا {$patient->name} 😊\n".
                "عاملين إيه بعد الكشف اللي فات؟ إن شاء الله حسيتوا بتحسن.\n".
                "لو عندك أي استفسار، تقدر تفتح ملفك الطبي وتتواصل معانا من هنا:\n".
                $portalUrl;
        }

        // Send via WhatsApp
        try {
            $driver = WhatsAppDriverFactory::forDoctor($doctor);
            $driver->sendText($patient->phone, $message);

            $followUp->update([
                'status' => 'sent',
                'sent_at' => now(),
                'message_sent' => $message,
            ]);

            Log::info("Post-visit follow-up sent for patient {$patient->id}, follow-up {$followUp->id}");
        } catch (\Exception $e) {
            Log::error("SendPostVisitFollowUpJob: WhatsApp send failed for follow-up {$followUp->id}: {$e->getMessage()}");
            if (! app()->environment('testing')) {
                throw $e;
            }
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("SendPostVisitFollowUpJob failed for follow-up {$this->followUp->id}: ".$exception->getMessage());
    }
}
