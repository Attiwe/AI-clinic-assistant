<?php

namespace App\Services\Oncology;

use App\Enums\Oncology\CycleStatus;
use App\Models\Doctor;
use App\Models\OncologyAiInsight;
use App\Models\Patient;
use App\Services\AI\ClaudeService;
use App\Services\AI\OpenAIService;
use Illuminate\Support\Facades\Log;

class OncologyAiAssistantService
{
    public function __construct(
        protected OncologyLabEvaluationService $labEvaluationService,
        protected OncologyTimelineService $timelineService,
        protected OncologyAiSafetyService $safetyService,
        protected OncologyAuditService $auditService,
    ) {}

    /**
     * Generate a traceable, safety-validated oncology insight strictly from the patient's real records.
     *
     * Supported types:
     * - history_summary
     * - lab_trends
     * - treatment_timeline
     * - imaging_comparison
     * - full_review
     */
    public function generateInsight(
        Patient $patient,
        Doctor $doctor,
        string $insightType = 'full_review',
        ?string $doctorQuestion = null,
    ): OncologyAiInsight {
        $validTypes = ['history_summary', 'lab_trends', 'treatment_timeline', 'imaging_comparison', 'full_review'];
        if (! in_array($insightType, $validTypes, true)) {
            $insightType = 'full_review';
        }

        // Hard refusal if user explicitly asks AI to diagnose, prescribe, dose, or alter protocols
        if ($doctorQuestion && $this->safetyService->isDisallowedRequest($doctorQuestion)) {
            $insight = OncologyAiInsight::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'branch_id' => $patient->branch_id ?? current_branch_id(),
                'insight_type' => $insightType,
                'content' => $this->safetyService->refusalMessage(),
                'clinical_alerts' => [],
                'missing_information' => [],
                'sources' => [],
                'safety_passed' => false,
                'safety_flags' => ['disallowed_autonomous_clinical_request'],
                'requires_physician_review' => true,
                'generation_mode' => 'safety_guardrail',
                'model_used' => 'policy-guardrail',
            ]);

            $this->auditService->log('ai_blocked', $insight, $patient->id, null, [
                'insight_type' => $insightType,
                'reason' => 'disallowed_autonomous_clinical_request',
            ]);

            return $insight;
        }

        $context = $this->assembleClinicalContext($patient);
        $missingInfo = $this->detectMissingInformation($patient);
        $clinicalAlerts = $this->extractClinicalAlerts($patient);
        $sources = $this->buildSources($patient);

        $generationMode = 'structured_deterministic';
        $modelUsed = 'deterministic-evidence-summarizer';
        $rawText = null;

        // Optionally enrich narrative using existing LLM infrastructure when configured
        if ($this->hasConfiguredAiKey($doctor)) {
            try {
                $rawText = $this->callExistingAiProvider($doctor, $insightType, $context, $doctorQuestion);
                if (! empty(trim($rawText))) {
                    $generationMode = 'llm_assisted';
                    $modelUsed = config('services.ai.driver', 'claude') === 'claude'
                        ? (string) config('services.ai.anthropic_model', 'claude')
                        : (string) config('services.ai.model', 'openai');
                }
            } catch (\Throwable $e) {
                Log::warning('Oncology AI provider unavailable, falling back to deterministic evidence summary: '.$e->getMessage());
                $rawText = null;
            }
        }

        if (empty(trim((string) $rawText))) {
            $rawText = $this->buildDeterministicSummary($patient, $insightType, $context, $clinicalAlerts, $missingInfo);
        }

        $safetyCheck = $this->safetyService->validate($rawText);

        $insight = OncologyAiInsight::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'branch_id' => $patient->branch_id ?? current_branch_id(),
            'insight_type' => $insightType,
            'content' => $safetyCheck['sanitized_text'],
            'clinical_alerts' => $clinicalAlerts,
            'missing_information' => $missingInfo,
            'sources' => $sources,
            'safety_passed' => $safetyCheck['is_safe'],
            'safety_flags' => $safetyCheck['flagged_phrases'],
            'requires_physician_review' => true,
            'generation_mode' => $generationMode,
            'model_used' => $modelUsed,
        ]);

        $this->auditService->log('ai_generated', $insight, $patient->id, null, [
            'insight_type' => $insightType,
            'generation_mode' => $generationMode,
            'safety_passed' => $safetyCheck['is_safe'],
        ]);

        return $insight;
    }

    /**
     * Detect clinically important missing oncology information for physician review.
     *
     * @return list<array{field: string, message: string, severity: string}>
     */
    public function detectMissingInformation(Patient $patient): array
    {
        $missing = [];
        $profile = $patient->oncologyProfile;

        if (! $profile) {
            $missing[] = [
                'field' => 'oncology_profile',
                'message' => 'لا يوجد ملف أورام أساسي مسجل للمريض (نوع السرطان، الموقع الأساسي، وتاريخ التشخيص).',
                'severity' => 'high',
            ];

            return $missing;
        }

        if (empty($profile->histological_type)) {
            $missing[] = [
                'field' => 'histological_type',
                'message' => 'النوع النسيجي للورم غير موثق في الملف.',
                'severity' => 'medium',
            ];
        }

        if (empty($profile->overall_stage) && empty($profile->tnm_summary)) {
            $missing[] = [
                'field' => 'staging',
                'message' => 'مرحلة السرطان (TNM أو النظام المرجعي المناسب) غير مكتملة.',
                'severity' => 'high',
            ];
        }

        if (empty($profile->diagnosis_date)) {
            $missing[] = [
                'field' => 'diagnosis_date',
                'message' => 'تاريخ التشخيص غير مسجل.',
                'severity' => 'medium',
            ];
        }

        if (! $patient->oncologyPathologyReports()->exists()) {
            $missing[] = [
                'field' => 'pathology_report',
                'message' => 'لا توجد تقارير خزعة أو تشريح نسيجي مرضي مرفوعة أو مسجلة.',
                'severity' => 'high',
            ];
        }

        $hasMolecularOrIhc = $patient->oncologyPathologyReports()
            ->whereIn('report_type', ['ihc', 'molecular', 'genetic'])
            ->exists();

        if (! $hasMolecularOrIhc) {
            $missing[] = [
                'field' => 'ihc_molecular',
                'message' => 'لا توجد فحوصات مناعية نسيجية (IHC) أو مؤشرات جزيئية/جينية مسجلة.',
                'severity' => 'medium',
            ];
        }

        if (! $patient->oncologyLabResults()->exists()) {
            $missing[] = [
                'field' => 'labs',
                'message' => 'لا توجد نتائج مخبرية مسجلة في وحدة الأورام (مثل CBC / وظائف الكبد والكلى).',
                'severity' => 'medium',
            ];
        }

        if (! $patient->radiologies()->exists()) {
            $missing[] = [
                'field' => 'imaging',
                'message' => 'لا توجد سجلات تصوير طبي مرتبطة بالمريض للمقارنة وتقييم الاستجابة.',
                'severity' => 'low',
            ];
        }

        return $missing;
    }

    /**
     * Collect real clinical alerts requiring physician review from stored data.
     *
     * @return list<array{type: string, severity: string, message: string, source_model: string, source_id: int}>
     */
    public function extractClinicalAlerts(Patient $patient): array
    {
        $alerts = [];

        $unreviewedLabs = $patient->oncologyLabResults()
            ->where('requires_doctor_review', true)
            ->whereNull('reviewed_at')
            ->latest('test_date')
            ->take(10)
            ->get();

        foreach ($unreviewedLabs as $lab) {
            $alerts[] = [
                'type' => 'lab_alert',
                'severity' => $lab->flag->isCritical() ? 'critical' : 'warning',
                'message' => "{$lab->test_name}: {$lab->value_numeric} {$lab->unit} ({$lab->test_date->format('Y-m-d')}) — {$lab->flag->label()}. ".($lab->alert_message ?? ''),
                'source_model' => 'OncologyLabResult',
                'source_id' => $lab->id,
            ];
        }

        $severeEvents = $patient->oncologyAdverseEvents()
            ->where('ctcae_grade', '>=', 3)
            ->whereIn('outcome', ['ongoing', 'resolving'])
            ->get();

        foreach ($severeEvents as $ae) {
            $alerts[] = [
                'type' => 'adverse_event',
                'severity' => $ae->ctcae_grade >= 4 ? 'critical' : 'warning',
                'message' => "أثر جانبي نشط: {$ae->event_term} — {$ae->ctcae_grade_label} ({$ae->onset_date->format('Y-m-d')}).",
                'source_model' => 'OncologyAdverseEvent',
                'source_id' => $ae->id,
            ];
        }

        $delayedCycles = $patient->oncologyTreatmentCycles()
            ->where('status', 'delayed')
            ->with('treatmentPlan')
            ->get();

        foreach ($delayedCycles as $cycle) {
            $alerts[] = [
                'type' => 'delayed_cycle',
                'severity' => 'warning',
                'message' => "دورة مؤجلة: {$cycle->treatmentPlan?->plan_name} (دورة {$cycle->cycle_number}) بتاريخ {$cycle->scheduled_date->format('Y-m-d')}".($cycle->delay_reason ? " — السبب: {$cycle->delay_reason}" : ''),
                'source_model' => 'OncologyTreatmentCycle',
                'source_id' => $cycle->id,
            ];
        }

        return $alerts;
    }

    /**
     * Build verifiable source citations pointing to exact database records.
     *
     * @return list<array{type: string, id: int, date: ?string, label: string}>
     */
    public function buildSources(Patient $patient): array
    {
        $sources = [];

        if ($patient->oncologyProfile) {
            $p = $patient->oncologyProfile;
            $sources[] = [
                'type' => 'OncologyProfile',
                'id' => $p->id,
                'date' => $p->diagnosis_date?->format('Y-m-d'),
                'label' => "ملف الأورام: {$p->cancer_type} ({$p->primary_site})",
            ];
        }

        foreach ($patient->oncologyPathologyReports()->take(10)->get() as $r) {
            $sources[] = [
                'type' => 'OncologyPathologyReport',
                'id' => $r->id,
                'date' => $r->report_date->format('Y-m-d'),
                'label' => "{$r->report_type->label()}: {$r->title}",
            ];
        }

        foreach ($patient->oncologyTreatmentPlans()->take(10)->get() as $plan) {
            $sources[] = [
                'type' => 'OncologyTreatmentPlan',
                'id' => $plan->id,
                'date' => $plan->start_date?->format('Y-m-d'),
                'label' => "خطة علاج: {$plan->plan_name} ({$plan->status_label})",
            ];
        }

        foreach ($patient->oncologyLabResults()->take(15)->get() as $lab) {
            $sources[] = [
                'type' => 'OncologyLabResult',
                'id' => $lab->id,
                'date' => $lab->test_date->format('Y-m-d'),
                'label' => "{$lab->test_name}: {$lab->value_numeric} {$lab->unit}",
            ];
        }

        foreach ($patient->radiologies()->with('oncologyAssessment')->latest('radiology_date')->take(10)->get() as $rad) {
            $sources[] = [
                'type' => 'Radiology',
                'id' => $rad->id,
                'date' => $rad->radiology_date->format('Y-m-d'),
                'label' => "{$rad->type->label()}: {$rad->title}",
            ];
        }

        foreach ($patient->oncologyAdverseEvents()->take(10)->get() as $ae) {
            $sources[] = [
                'type' => 'OncologyAdverseEvent',
                'id' => $ae->id,
                'date' => $ae->onset_date->format('Y-m-d'),
                'label' => "CTCAE: {$ae->event_term} (Grade {$ae->ctcae_grade})",
            ];
        }

        return $sources;
    }

    /**
     * @return array<string, mixed>
     */
    protected function assembleClinicalContext(Patient $patient): array
    {
        $profile = $patient->oncologyProfile;

        return [
            'patient_age' => $patient->computed_age,
            'gender' => $patient->gender,
            'profile' => $profile ? [
                'cancer_type' => $profile->cancer_type,
                'primary_site' => $profile->primary_site,
                'histological_type' => $profile->histological_type,
                'tumor_grade' => $profile->tumor_grade,
                'staging_system' => $profile->staging_system,
                'tnm' => $profile->tnm_summary,
                'overall_stage' => $profile->overall_stage,
                'diagnosis_date' => $profile->diagnosis_date?->format('Y-m-d'),
                'has_metastasis' => $profile->has_metastasis,
                'metastasis_sites' => $profile->metastasis_sites,
                'disease_status' => $profile->disease_status_label,
                'clinical_history' => $profile->clinical_history,
            ] : null,
            'pathology_reports' => $patient->oncologyPathologyReports()->take(10)->get()->map(fn ($r) => [
                'id' => $r->id,
                'type' => $r->report_type->value,
                'date' => $r->report_date->format('Y-m-d'),
                'title' => $r->title,
                'summary' => $r->summary,
                'ihc_markers' => $r->ihc_markers,
                'molecular_markers' => $r->molecular_markers,
            ])->all(),
            'treatment_plans' => $patient->oncologyTreatmentPlans()->with('cycles')->take(10)->get()->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->plan_name,
                'modality' => $p->modality->value,
                'status' => $p->status,
                'start_date' => $p->start_date?->format('Y-m-d'),
                'total_cycles' => $p->total_cycles,
                'completed_cycles' => $p->cycles->where('status', CycleStatus::Completed)->count(),
                'delayed_cycles' => $p->cycles->where('status', CycleStatus::Delayed)->count(),
                'response_status' => $p->response_status?->value,
            ])->all(),
            'lab_trends' => $this->labEvaluationService->computeTrends($patient),
            'imaging' => $patient->radiologies()->with('oncologyAssessment')->latest('radiology_date')->take(10)->get()->map(fn ($rad) => [
                'id' => $rad->id,
                'type' => $rad->type->label(),
                'title' => $rad->title,
                'date' => $rad->radiology_date->format('Y-m-d'),
                'result' => $rad->result,
                'assessment_system' => $rad->oncologyAssessment?->assessment_system?->label(),
                'recist' => $rad->oncologyAssessment?->recist_category?->value,
                'deauville' => $rad->oncologyAssessment?->deauville_score,
                'percent_change' => $rad->oncologyAssessment?->percent_change,
                'new_lesions' => $rad->oncologyAssessment?->new_lesions_detected,
            ])->all(),
            'adverse_events' => $patient->oncologyAdverseEvents()->take(15)->get()->map(fn ($ae) => [
                'id' => $ae->id,
                'term' => $ae->event_term,
                'grade' => $ae->ctcae_grade,
                'onset_date' => $ae->onset_date->format('Y-m-d'),
                'outcome' => $ae->outcome->label(),
                'action_taken' => $ae->action_taken->label(),
            ])->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $context
     * @param  list<array<string, mixed>>  $clinicalAlerts
     * @param  list<array<string, mixed>>  $missingInfo
     */
    protected function buildDeterministicSummary(
        Patient $patient,
        string $insightType,
        array $context,
        array $clinicalAlerts,
        array $missingInfo,
    ): string {
        $lines = [];
        $profile = $context['profile'];

        if (in_array($insightType, ['history_summary', 'full_review'], true)) {
            $lines[] = '### ملخص الملف الطبي للأورام';
            if ($profile) {
                $lines[] = "- نوع الورم: {$profile['cancer_type']} (الموقع الأساسي: {$profile['primary_site']}).";
                if ($profile['histological_type']) {
                    $lines[] = "- النوع النسيجي: {$profile['histological_type']}".($profile['tumor_grade'] ? " | الدرجة: {$profile['tumor_grade']}" : '').'.';
                }
                if ($profile['tnm'] || $profile['overall_stage']) {
                    $lines[] = "- المرحلة المسجلة ({$profile['staging_system']}): ".trim(($profile['overall_stage'] ?? '').' '.($profile['tnm'] ?? '')).'.';
                }
                $lines[] = "- حالة المرض المسجلة: {$profile['disease_status']} | نقائل: ".($profile['has_metastasis'] ? 'نعم ('.implode('، ', $profile['metastasis_sites'] ?? ['موثقة']).')' : 'لا توجد موثقة').'.';
                $lines[] = '- عدد تقارير الباثولوجي/الجزيئية المسجلة: '.count($context['pathology_reports']).'.';
            } else {
                $lines[] = '- لا يوجد ملف أورام أساسي مسجل لهذا المريض حتى الآن.';
            }
            $lines[] = '';
        }

        if (in_array($insightType, ['lab_trends', 'full_review'], true)) {
            $lines[] = '### تحليل اتجاهات التحاليل المخبرية';
            $trends = $context['lab_trends'];
            if (empty($trends)) {
                $lines[] = '- لا توجد نتائج مخبرية مسجلة في وحدة الأورام.';
            } else {
                foreach ($trends as $trend) {
                    $dirLabel = match ($trend['direction']) {
                        'up' => 'تصاعدي',
                        'down' => 'تنازلي',
                        'stable' => 'مستقر',
                        default => 'قراءة مفردة',
                    };
                    $delta = $trend['change_percent'] !== null ? " (تغير {$trend['change_percent']}%)" : '';
                    $lines[] = "- {$trend['test_name']}: آخر قيمة {$trend['latest_value']} {$trend['unit']} بتاريخ {$trend['latest_date']} — الاتجاه: {$dirLabel}{$delta}.";
                }
            }
            $lines[] = '';
        }

        if (in_array($insightType, ['treatment_timeline', 'full_review'], true)) {
            $lines[] = '### ملخص الجدول الزمني للعلاج';
            $plans = $context['treatment_plans'];
            if (empty($plans)) {
                $lines[] = '- لا توجد خطط علاجية مسجلة حتى الآن.';
            } else {
                foreach ($plans as $plan) {
                    $resp = $plan['response_status'] ? " | استجابة موثقة: {$plan['response_status']}" : '';
                    $lines[] = "- {$plan['name']} — مكتمل: {$plan['completed_cycles']}/".($plan['total_cycles'] ?? '?')." | مؤجل: {$plan['delayed_cycles']}{$resp}.";
                }
            }
            $lines[] = '';
        }

        if (in_array($insightType, ['imaging_comparison', 'full_review'], true)) {
            $lines[] = '### ملخص ومقارنة التصوير الطبي';
            $imaging = $context['imaging'];
            if (empty($imaging)) {
                $lines[] = '- لا توجد تقارير تصوير طبي مسجلة.';
            } else {
                foreach ($imaging as $img) {
                    $eval = '';
                    if ($img['recist']) {
                        $eval .= " | RECIST: {$img['recist']}";
                    }
                    if ($img['deauville'] !== null) {
                        $eval .= " | Deauville: {$img['deauville']}/5";
                    }
                    if ($img['percent_change'] !== null) {
                        $eval .= " | التغير: {$img['percent_change']}%";
                    }
                    $lines[] = "- [{$img['date']}] {$img['type']} — {$img['title']}{$eval}";
                }
            }
            $lines[] = '';
        }

        if (! empty($clinicalAlerts)) {
            $lines[] = '### تنبيهات سريرية تتطلب مراجعة الطبيب';
            foreach ($clinicalAlerts as $alert) {
                $lines[] = "- {$alert['message']}";
            }
            $lines[] = '';
        }

        if (! empty($missingInfo)) {
            $lines[] = '### معلومات مفقودة مقترح استكمالها';
            foreach ($missingInfo as $item) {
                $lines[] = "- {$item['message']}";
            }
            $lines[] = '';
        }

        return trim(implode("\n", $lines));
    }

    protected function hasConfiguredAiKey(Doctor $doctor): bool
    {
        $driver = config('services.ai.driver', 'claude');

        if ($driver === 'claude') {
            return ! empty(config('services.ai.anthropic_key')) || ! empty($doctor->openai_api_key) || ! empty(config('services.ai.api_key'));
        }

        return ! empty($doctor->openai_api_key) || ! empty(config('services.ai.api_key'));
    }

    /**
     * @param  array<string, mixed>  $context
     */
    protected function callExistingAiProvider(Doctor $doctor, string $insightType, array $context, ?string $doctorQuestion): string
    {
        $driver = config('services.ai.driver', 'claude');
        $service = $driver === 'claude' ? app(ClaudeService::class) : app(OpenAIService::class);

        $json = json_encode($context, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $questionLine = $doctorQuestion ? "\nسؤال الطبيب (للتلخيص فقط): {$doctorQuestion}" : '';

        $prompt = <<<PROMPT
أنت مساعد توثيق وتلخيص طبي مساند لطبيب الأورام (Arabic RTL).
نوع الملخص المطلوب: {$insightType}

قيود السلامة الإلزامية:
- يُمنع منعاً باتاً تشخيص السرطان بشكل مستقل أو وصف علاج كيميائي أو حساب/اعتماد جرعات أو تعديل بروتوكولات علاجية.
- لخّص فقط البيانات الفعلية المرفقة أدناه مع الإشارة إلى التواريخ والمصادر.
- وضّح أي معلومات ناقصة أو تنبيهات سريرية تتطلب مراجعة الطبيب.
- أجب باللغة العربية بأسلوب طبي واضح وموجز.{$questionLine}

البيانات السريرية الموثقة:
{$json}
PROMPT;

        return $service->chat([
            ['role' => 'user', 'content' => $prompt],
        ], $doctor, 900);
    }
}
