<?php

namespace App\Jobs;

use App\Enums\ApprovalStatus;
use App\Models\AutoFollowUpReminder;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientPortalMessage;
use App\Models\WhatsappMessage;
use App\Services\PatientPortalTokenService;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ScanAndSendAutoFollowUpRemindersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $cooldownDays;

    public function __construct(int $cooldownDays = 14)
    {
        $this->cooldownDays = $cooldownDays;
    }

    public function handle(WhatsAppQuotaService $quotaService, PatientPortalTokenService $tokenService): void
    {
        Log::info('ScanAndSendAutoFollowUpRemindersJob: Starting scan for patients needing follow-up.');

        $doctors = Doctor::where('is_active', true)
            ->where('approval_status', ApprovalStatus::Approved)
            ->get();

        $remindersCount = 0;

        foreach ($doctors as $doctor) {
            if (! $doctor->hasActiveSubscription()) {
                continue;
            }

            $patients = $doctor->patients()
                ->with(['appointments', 'medicalInfo', 'conditions', 'prescriptions'])
                ->get();

            foreach ($patients as $patient) {
                $triggerReason = $patient->determineFollowUpNeed();

                if (! $triggerReason) {
                    continue;
                }

                // Check cooldown window to prevent spamming
                $hasRecentReminder = AutoFollowUpReminder::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctor->id)
                    ->where(function ($query) {
                        $query->where('next_eligible_at', '>', now())
                            ->orWhere('created_at', '>=', now()->subDays($this->cooldownDays));
                    })
                    ->exists();

                if ($hasRecentReminder) {
                    continue;
                }

                $this->sendReminderToPatient($patient, $doctor, $triggerReason, $quotaService, $tokenService);
                $remindersCount++;
            }
        }

        Log::info("ScanAndSendAutoFollowUpRemindersJob: Scan finished. Dispatched {$remindersCount} reminders.");
    }

    protected function sendReminderToPatient(
        Patient $patient,
        Doctor $doctor,
        string $triggerReason,
        WhatsAppQuotaService $quotaService,
        PatientPortalTokenService $tokenService
    ): void {
        $token = $tokenService->ensureToken($patient);
        $portalUrl = route('patient-portal.show', $token);
        $clinicName = $doctor->clinic_name ?: 'العيادة';

        // 1. Create Patient Portal Message
        $portalTitle = 'تذكير بمتابعة حالتك الصحية 🩺';
        $portalMessage = "أهلاً بك يا {$patient->name}،\n\n".
            "نود الاطمئنان على صحتك وسلامتك من عيادة {$clinicName} (د. {$doctor->name}) 🩺\n".
            "لاحظنا أنه لم يتم حجز موعد متابعة منذ فترة للاطمئنان على خطتك العلاجية.\n\n".
            "يمكنك الاطلاع على ملفك الطبي والتواصل معنا عبر بوابة المريض، أو حجز موعدك القادم.\n\n".
            'نتمنى لك دوام الصحة والعافية ✨';

        $portalMsg = PatientPortalMessage::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'source' => 'auto_followup',
            'title' => $portalTitle,
            'message' => $portalMessage,
            'is_read' => false,
        ]);

        // 2. Send WhatsApp Message if eligible
        $whatsappSent = false;
        $whatsappMsgId = null;

        if (! empty($patient->phone)) {
            $whatsappContent = "السلام عليكم {$patient->name} 👋\n\n".
                "دي رسالة متابعة للاطمئنان على صحتك من عيادة {$clinicName} (د. {$doctor->name}) 🩺\n\n".
                "لاحظنا إنك محتاج متابعة ومحجزتش ميعاد من فترة.\n".
                "تقدر تتابع ملفك الطبي وتتواصل معانا من خلال بوابة المريض:\n".
                "🔗 {$portalUrl}\n\n".
                "أو لو حابب تحجز ميعاد كشف أو استشارة، ابعتلنا هنا في أي وقت وهنرتبلك أقرب ميعاد 💙\n\n".
                "مع تحيات د. {$doctor->name}\n".
                "عيادة {$clinicName} 🏥";

            if ($quotaService->canSendMessage($doctor)) {
                try {
                    $waDriver = WhatsAppDriverFactory::forDoctor($doctor);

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

                        $waDriver->sendTemplate(
                            $patient->phone,
                            'jaspers_market_order_confirmation_v1',
                            $components,
                            'en_US'
                        );
                    } else {
                        $waDriver->sendText($patient->phone, $whatsappContent);
                    }

                    $waRecord = WhatsappMessage::create([
                        'doctor_id' => $doctor->id,
                        'patient_id' => $patient->id,
                        'direction' => 'outbound',
                        'message_type' => 'text',
                        'content' => $whatsappContent,
                        'status' => 'sent',
                    ]);

                    $whatsappSent = true;
                    $whatsappMsgId = $waRecord->id;
                    $quotaService->recordMessageSent($doctor);

                    Log::channel('whatsapp')->info("Auto follow-up WhatsApp sent to patient {$patient->name} (ID: {$patient->id})");
                } catch (\Exception $e) {
                    Log::channel('whatsapp')->warning("Auto follow-up WhatsApp failed for patient {$patient->id}: ".$e->getMessage());

                    WhatsappMessage::create([
                        'doctor_id' => $doctor->id,
                        'patient_id' => $patient->id,
                        'direction' => 'outbound',
                        'message_type' => 'text',
                        'content' => 'فشل إرسال رسالة المتابعة التلقائية: '.$e->getMessage(),
                        'status' => 'failed',
                    ]);
                }
            } else {
                Log::channel('whatsapp')->warning("Auto follow-up WhatsApp skipped for doctor {$doctor->id} — monthly quota exhausted.");
            }
        }

        // 3. Record the Auto Follow-Up Reminder
        AutoFollowUpReminder::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'trigger_reason' => $triggerReason,
            'portal_message_id' => $portalMsg->id,
            'whatsapp_sent' => $whatsappSent,
            'whatsapp_message_id' => $whatsappMsgId,
            'next_eligible_at' => now()->addDays($this->cooldownDays),
        ]);
    }
}
