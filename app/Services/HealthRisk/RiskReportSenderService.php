<?php

namespace App\Services\HealthRisk;

use App\Enums\RiskReportStatus;
use App\Enums\SentChannel;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientPortalMessage;
use App\Models\PatientRiskReport;
use App\Services\PatientPortalTokenService;
use App\Services\WhatsApp\CloudApiWhatsAppService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RiskReportSenderService
{
    /**
     * Send approved risk report via specified channel.
     *
     * @throws \InvalidArgumentException|\RuntimeException
     */
    public function sendReport(PatientRiskReport $report, SentChannel $channel, Doctor $doctor): PatientRiskReport
    {
        if (empty($report->reviewed_by_user_id)) {
            throw new \InvalidArgumentException('لا يمكن إرسال التقرير قبل مراجعته واعتماده من الدكتور.');
        }

        if (! in_array($report->status, [RiskReportStatus::ReviewedApproved, RiskReportStatus::ReviewedEdited, RiskReportStatus::Sent])) {
            throw new \InvalidArgumentException('التقرير يجب أن يكون معتمداً أو معدلاً من الدكتور للإرسال.');
        }

        $messageContent = $report->edited_message_ar ?? $report->formatted_message_ar;
        if (empty($messageContent)) {
            throw new \InvalidArgumentException('محتوى الرسالة فارغ، تعذر الإرسال.');
        }

        $patient = $report->patient;

        DB::transaction(function () use ($report, $channel, $doctor, $patient, $messageContent) {
            // 1. Send via Patient Portal
            if (in_array($channel, [SentChannel::Portal, SentChannel::Both])) {
                PatientPortalMessage::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'risk_report_id' => $report->id,
                    'title' => 'ملاحظات وتنبيهات رعاية صحية من الطبيب المعالج',
                    'message' => $messageContent,
                    'is_read' => false,
                ]);
            }

            // 2. Send via WhatsApp (Concise Notification Only - No full medical details)
            if (in_array($channel, [SentChannel::Whatsapp, SentChannel::Both])) {
                $this->sendConciseWhatsappNotification($patient, $doctor);
            }

            // 3. Update report status
            $report->update([
                'status' => RiskReportStatus::Sent,
                'sent_at' => now(),
                'sent_channel' => $channel,
            ]);
        });

        return $report->fresh();
    }

    /**
     * Send concise privacy-compliant notification over WhatsApp.
     */
    protected function sendConciseWhatsappNotification(Patient $patient, Doctor $doctor): void
    {
        if (empty($patient->phone)) {
            Log::channel('whatsapp')->warning('Skip WhatsApp risk notification: missing patient phone', ['patient_id' => $patient->id]);

            return;
        }

        // Ensure token exists
        $tokenService = app(PatientPortalTokenService::class);
        $token = $tokenService->ensureToken($patient);
        $portalUrl = route('patient-portal.show', $token);

        $waText = "مرحباً يا {$patient->name}،\n\n".
            "قام د. {$doctor->name} بإضافة ملاحظة وتحديث صحي هام على ملفك الطبي بخصوص رعايتك المباشرة.\n\n".
            "يرجى فتح البوابة الرقمية لمراجعتها عبر الرابط الآمن:\n{$portalUrl}\n\n".
            'مع تمنياتنا لك بالصحة والعافية! 🌸';

        try {
            if ($doctor->whatsapp_phone_number_id && $doctor->whatsapp_access_token) {
                $waService = CloudApiWhatsAppService::forDoctor(
                    $doctor->whatsapp_phone_number_id,
                    $doctor->whatsapp_access_token
                );
                $waService->sendText($patient->phone, $waText);
            } else {
                Log::channel('whatsapp')->info('WhatsApp credentials missing for doctor, skipped direct sending.', [
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                ]);
            }
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send WhatsApp risk notification: '.$e->getMessage());
        }
    }
}
