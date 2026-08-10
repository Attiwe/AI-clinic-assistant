<?php

namespace App\Http\Controllers;

use App\Contracts\Services\HealthRiskEngineInterface;
use App\Enums\RiskReportStatus;
use App\Enums\SentChannel;
use App\Models\Patient;
use App\Models\PatientRiskReport;
use App\Services\HealthRisk\ContentSafetyService;
use App\Services\HealthRisk\RiskReportFormatterService;
use App\Services\HealthRisk\RiskReportSenderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class HealthRiskController extends Controller
{
    public function __construct(
        protected HealthRiskEngineInterface $engineService,
        protected RiskReportFormatterService $formatterService,
        protected ContentSafetyService $contentSafetyService,
        protected RiskReportSenderService $senderService
    ) {}

    /**
     * Run Layer 1 (Rules Engine) & Layer 2 (LLM Formatter) to create a new draft report.
     */
    public function analyze(Request $request, Patient $patient)
    {
        Gate::authorize('view', $patient);

        // 1. Rate Limiting Check: max 1 report per patient per 24 hours unless force parameter passed
        $recentReport = $patient->riskReports()
            ->where('created_at', '>=', now()->subHours(24))
            ->first();

        if ($recentReport && ! $request->boolean('force')) {
            return back()->with('warning', 'تم إجراء تحليل صحي لهذا المريض خلال الـ 24 ساعة الماضية. يمكنك مراجعة النتائج السابقة بالأسفل أو إعادة التحليل بتأكيد إضافي.');
        }

        try {
            $doctor = auth()->user();

            // Layer 1: Rules Engine (Static matching logic - 100% offline)
            $findings = $this->engineService->analyze($patient);
            $hasPatientData = $this->engineService->hasPatientMedicalData($patient);

            $this->auditLog('findings_generated', [
                'patient_id' => $patient->id,
                'user_id' => auth()->id(),
                'findings_count' => $findings->count(),
            ]);

            // Layer 2: LLM Formatter (Strict prompt wording + JSON structure validation)
            $formattedMessage = $this->formatterService->formatFindings($findings, $doctor, $hasPatientData);

            // Content Safety Guardrail
            $safetyCheck = $this->contentSafetyService->checkSafety($formattedMessage);

            // Create Draft Report Record
            $report = PatientRiskReport::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'generated_by_user_id' => auth()->id(),
                'raw_findings' => $findings->map(fn ($f) => $f->toArray())->toArray(),
                'formatted_message_ar' => $formattedMessage,
                'status' => RiskReportStatus::Draft,
                'content_safety_flagged' => ! $safetyCheck['is_safe'],
                'rule_version' => 'v2.0',
                'prompt_version' => RiskReportFormatterService::PROMPT_VERSION,
                'ai_model_used' => $this->formatterService->getModelUsed(),
                'generated_at' => now(),
            ]);

            $this->auditLog('analysis_created', [
                'patient_id' => $patient->id,
                'report_id' => $report->id,
                'user_id' => auth()->id(),
                'status' => RiskReportStatus::Draft->value,
            ]);

            $msg = 'تم إكمال تحليل رصد المخاطر الصحية بنجاح وهو الآن في حالة [مسودة] لمراجعتك.';
            if (! $safetyCheck['is_safe']) {
                $msg .= ' ⚠️ تحذير: تم رصد مصطلحات قد تحتاج صياغة أدق في فحص الأمان الذاتي.';
            }

            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            Log::error('Health Risk Analysis failed', ['patient_id' => $patient->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'حدث خطأ أثناء إجراء تحليل المخاطر الصحية: '.$e->getMessage());
        }
    }

    /**
     * Approve draft report as-is.
     */
    public function approve(Patient $patient, PatientRiskReport $report)
    {
        Gate::authorize('view', $patient);
        $this->ensureReportBelongsToPatient($report, $patient);

        $report->update([
            'status' => RiskReportStatus::ReviewedApproved,
            'reviewed_by_user_id' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $this->auditLog('report_approved', [
            'patient_id' => $patient->id,
            'report_id' => $report->id,
            'user_id' => auth()->id(),
            'action' => 'approved',
        ]);

        return back()->with('success', 'تم اعتماد تقرير المخاطر بنجاح. يمكنك الآن اختيار قناة الإرسال.');
    }

    /**
     * Edit message text and save as reviewed_edited.
     */
    public function edit(Request $request, Patient $patient, PatientRiskReport $report)
    {
        Gate::authorize('view', $patient);
        $this->ensureReportBelongsToPatient($report, $patient);

        $request->validate([
            'edited_message_ar' => 'required|string|min:10',
        ], [
            'edited_message_ar.required' => 'نص التقرير المُعدل مطلوب.',
            'edited_message_ar.min' => 'نص التقرير يجب أن يحتوي على 10 أحرف على الأقل.',
        ]);

        $safetyCheck = $this->contentSafetyService->checkSafety($request->input('edited_message_ar'));

        $report->update([
            'edited_message_ar' => $request->input('edited_message_ar'),
            'status' => RiskReportStatus::ReviewedEdited,
            'reviewed_by_user_id' => auth()->id(),
            'reviewed_at' => now(),
            'content_safety_flagged' => ! $safetyCheck['is_safe'],
        ]);

        $this->auditLog('report_edited', [
            'patient_id' => $patient->id,
            'report_id' => $report->id,
            'user_id' => auth()->id(),
            'action' => 'edited',
        ]);

        return back()->with('success', 'تم حفظ وتحديث نص التقرير المعتمَد بنجاح.');
    }

    /**
     * Reject draft report without sending.
     */
    public function reject(Patient $patient, PatientRiskReport $report)
    {
        Gate::authorize('view', $patient);
        $this->ensureReportBelongsToPatient($report, $patient);

        $report->update([
            'status' => RiskReportStatus::Rejected,
            'reviewed_by_user_id' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $this->auditLog('report_rejected', [
            'patient_id' => $patient->id,
            'report_id' => $report->id,
            'user_id' => auth()->id(),
            'action' => 'rejected',
        ]);

        return back()->with('info', 'تم حفظ التقرير كـ [مرفوض]. لن يتم إرساله.');
    }

    /**
     * Send approved report via chosen channel (portal, whatsapp, or both).
     */
    public function send(Request $request, Patient $patient, PatientRiskReport $report)
    {
        Gate::authorize('view', $patient);
        $this->ensureReportBelongsToPatient($report, $patient);

        $request->validate([
            'sent_channel' => 'required|string|in:portal,whatsapp,both',
        ], [
            'sent_channel.required' => 'يرجى اختيار قناة الإرسال.',
        ]);

        try {
            $channel = SentChannel::from($request->input('sent_channel'));
            $this->senderService->sendReport($report, $channel, auth()->user());

            $this->auditLog('report_sent', [
                'patient_id' => $patient->id,
                'report_id' => $report->id,
                'user_id' => auth()->id(),
                'channel' => $channel->value,
            ]);

            return back()->with('success', 'تم إرسال التقرير بنجاح للمريض عبر: '.$channel->label());
        } catch (\Throwable $e) {
            Log::error('Send Health Risk Report failed', ['report_id' => $report->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'تعذر إرسال التقرير: '.$e->getMessage());
        }
    }

    protected function ensureReportBelongsToPatient(PatientRiskReport $report, Patient $patient): void
    {
        if ($report->patient_id !== $patient->id) {
            abort(404, 'التقرير غير مرتبط بهذا المريض.');
        }
    }

    protected function auditLog(string $action, array $data): void
    {
        Log::info('AUDIT_LOG_HEALTH_RISK', array_merge([
            'action' => $action,
            'timestamp' => now()->toIso8601String(),
        ], $data));
    }
}
