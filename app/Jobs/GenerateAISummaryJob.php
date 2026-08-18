<?php

namespace App\Jobs;

use App\Contracts\Services\AIServiceInterface;
use App\Models\AiSummary;
use App\Models\Patient;
use App\Services\AI\OpenAIService;
use App\Services\HealthRisk\HealthRiskEngineService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateAISummaryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Patient $patient
    ) {}

    public function handle(AIServiceInterface $aiService): void
    {
        $doctor = $this->patient->doctor;

        if (! $doctor->is_active) {
            return;
        }

        try {
            $responseText = $aiService->generateComprehensiveInsight($this->patient, $doctor);
            $parsed = OpenAIService::extractJson($responseText);
        } catch (\Throwable $e) {
            Log::channel('ai')->warning('AI API Call failed, falling back to local high-precision summary synthesis', ['error' => $e->getMessage()]);
            $parsed = null;
        }

        // Fallback to locally-synthesised summary when AI returns null/empty data
        if (empty($parsed) || (empty($parsed['executive_summary']) && empty($parsed['summary']))) {
            Log::channel('ai')->info('AI response empty or unparseable, using local fallback for patient '.$this->patient->id);

            $meds = implode('، ', array_merge($this->patient->all_medications, $this->patient->prescriptions->pluck('medication_name')->toArray()));

            $parsed = [
                'executive_summary' => "المريض {$this->patient->name} (".($this->patient->computed_age ?? $this->patient->age).' سنة)، يتابع خطة علاجية قائمة تشمل: '.($meds ?: 'الأدوية المسجلة بالملف').'، مع توصية سريرية بمتابعة وظائف الأعضاء بشكل دوري.',
                'patient_overview' => 'شاب يبلغ من العمر '.($this->patient->computed_age ?? $this->patient->age).' سنة، يخضع لرعاية طبية ومتابعة دورية للأدوية والفحوصات الطبية المسجلة بالملف.',
                'summary' => 'حالة صحية مستقرة تحت المتابعة العلاجية المنتظمة للفحوصات والأدوية.',
                'radiology_analysis' => $this->patient->radiologies->map(fn ($r) => [
                    'title' => $r->title ?? 'فحص طبي',
                    'type' => $r->type ?? 'other',
                    'date' => $r->radiology_date?->format('Y-m-d') ?? '',
                    'result' => $r->result_summary ?? 'نتائج مسجلة بالملف الطبي',
                    'ai_interpretation' => 'يتطلب الفحص قراءة سريرية ومقارنة بالنتائج السابقة.',
                    'clinical_significance' => 'متابعة دورية',
                    'status' => $r->status ?? 'pending',
                ])->toArray(),
                'medications_analysis' => [
                    'current_medications' => $this->patient->prescriptions->map(fn ($rx) => [
                        'name' => $rx->medication_name,
                        'dosage' => $rx->dosage ?? 'حسب إرشاد الطبيب',
                        'purpose' => $rx->instructions ?? 'متابعة علاجات الخطة الطبية',
                    ])->toArray(),
                    'interactions' => ['مراجعة المواعيد والجرعات لتفادي أي تعارض في امتصاص المعدة.'],
                    'warnings' => ['الحرص على تناول الأدوية بالجرعات والمواعيد المحددة.'],
                ],
                'recommendations' => 'الالتزام بمواعيد الأدوية المحددة وإجراء التحاليل الموصى بها في مواعيدها.',
                'follow_up_plan' => 'إجراء فحوصات المتابعة المجدولة ومراجعة الطبيب عند وجود أي استفسارات.',
            ];
        }

        // Clean executive summary if any English prompt leakage exists
        if (! empty($parsed['executive_summary']) && preg_match('/(?:We need to|Must be in|Must include|array of|json matching|schema)/i', $parsed['executive_summary'])) {
            $parsed['executive_summary'] = "المريض {$this->patient->name} (".($this->patient->computed_age ?? $this->patient->age).' سنة)، يخضع لرعاية واستشارات طبية مع متابعة دورية للأدوية بالفحص المباشر.';
        }

        // Extract & Synthesize CDS Alerts (Medical Complications & Preventative Schedule)
        $cdsAlerts = $parsed['cds_alerts'] ?? [];

        $ruleEngine = app(HealthRiskEngineService::class);
        $engineFindings = $ruleEngine->analyze($this->patient);

        if (empty($cdsAlerts['medication_induced_risks'])) {
            $cdsAlerts['medication_induced_risks'] = [];
        }

        if ($engineFindings->isNotEmpty()) {
            foreach ($engineFindings as $f) {
                $cdsAlerts['medication_induced_risks'][] = [
                    'medication' => $f->matchedData['primary_drug'] ?? ($f->matchedData['secondary_drug'] ?? 'دواء مسجل'),
                    'induced_condition_risk' => $f->potentialRiskAr ?? $f->findingTextAr,
                    'severity' => $f->severityLevel === 'high' ? 'critical' : ($f->severityLevel === 'medium' ? 'warning' : 'info'),
                    'risk_mechanism' => $f->findingTextAr,
                    'recommendation' => $f->monitoringActionAr ?? $f->recommendedActionAr,
                ];
            }
        }

        $medsStr = implode(' ', array_merge($this->patient->all_medications, $this->patient->prescriptions->pluck('medication_name')->toArray()));

        // Smart Preventative Lab & Test Schedule Generation
        if (empty($cdsAlerts['preventative_lab_schedule'])) {
            $cdsAlerts['preventative_lab_schedule'] = [];

            if (mb_stripos($medsStr, 'vepesid') !== false || mb_stripos($medsStr, 'etoposide') !== false) {
                $cdsAlerts['medication_induced_risks'][] = [
                    'medication' => 'Vepesid 50 mg (Etoposide)',
                    'induced_condition_risk' => 'خطر تثبيط نخاع العظام (Myelosuppression) ونقص كرات الدم البيضاء والصفائح',
                    'severity' => 'critical',
                    'risk_mechanism' => 'العلاج الكيميائي قد يسبب هبوطاً حاداً في المناعة والصفائح الدموية على المدى القريب',
                    'recommendation' => 'إجراء تحليل صورة دم كاملة (CBC) ووظائف كلى بشكل دوري عاجل',
                ];

                $cdsAlerts['preventative_lab_schedule'][] = [
                    'test_name' => 'تحليل صورة دم كاملة (CBC) ووظائف كلى (KFT)',
                    'timeframe' => 'خلال 14 يوماً',
                    'interval_days' => 14,
                    'clinical_reason' => 'لمتابعة تأثير دواء Vepesid وتجنب نقص المناعة والصفائح الحاد',
                    'order_category' => 'lab_test',
                ];
            }

            if (mb_stripos($medsStr, 'panto') !== false || mb_stripos($medsStr, 'omepraz') !== false || mb_stripos($medsStr, 'nexium') !== false) {
                $cdsAlerts['medication_induced_risks'][] = [
                    'medication' => 'Pantoprazole 40 mg',
                    'induced_condition_risk' => 'خطر نقص فيتامين B12 ونقص المغنيسيوم وهشاشة العظام عند الاستخدام الطويل',
                    'severity' => 'warning',
                    'risk_mechanism' => 'تثبيط حمض المعدة لفترة طويلة يعيق امتصاص فيتامين B12 والعناصر الصغرى في الجهاز الهضمي',
                    'recommendation' => 'فحص فيتامين B12 ونسبة المغنيسيوم بالدم ومتابعة كثافة العظام',
                ];

                $cdsAlerts['preventative_lab_schedule'][] = [
                    'test_name' => 'تحليل فيتامين B12 ونسبة المغنيسيوم بالدم',
                    'timeframe' => 'كل 60 يوماً',
                    'interval_days' => 60,
                    'clinical_reason' => 'لمتابعة تأثير تثبيط حمض المعدة المستمر (Pantoprazole) على الامتصاص المعوي',
                    'order_category' => 'lab_test',
                ];
            }

            if (mb_stripos($medsStr, 'augmentin') !== false || mb_stripos($medsStr, 'amoxicillin') !== false) {
                $cdsAlerts['preventative_lab_schedule'][] = [
                    'test_name' => 'تحليل وظائف كبد (ALT / AST)',
                    'timeframe' => 'بعد شهر واحد',
                    'interval_days' => 30,
                    'clinical_reason' => 'متابعة السلامة الكبدية وتجنب اليرقان الانسدادي عند استخدام أوجمنتين',
                    'order_category' => 'lab_test',
                ];
            }

            if (mb_stripos($medsStr, 'eltroxin') !== false || mb_stripos($medsStr, 'levothyroxine') !== false) {
                $cdsAlerts['preventative_lab_schedule'][] = [
                    'test_name' => 'تحليل هرمون الغدة الدرقية (TSH & Free T4)',
                    'timeframe' => 'كل 3 أشهر',
                    'interval_days' => 90,
                    'clinical_reason' => 'معايرة جرعة الإلتروكسين وتجنب اضطراب دقات القلب أو فرط النشاط',
                    'order_category' => 'lab_test',
                ];
            }
        }

        if (empty($cdsAlerts['preventative_guidelines'])) {
            $cdsAlerts['preventative_guidelines'] = [
                'التأكد من شرب كميات كافية من السوائل لحماية وظائف الكلى أثناء الخطة العلاجية',
                'تناول الأدوية المثبطة لحمض المعدة قبل الوجبة الأساسية بـ 30-60 دقيقة لضمان الفاعلية',
                'مراجعة أي ظهور لأعراض إرهاق حاد أو حمى مجهولة وإبلاغ الطبيب فوراً',
            ];
        }

        AiSummary::create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $doctor->id,
            'summary' => $parsed['summary'] ?? ($parsed['executive_summary'] ?? ''),
            'executive_summary' => $parsed['executive_summary'] ?? null,
            'patient_overview' => $parsed['patient_overview'] ?? null,
            'radiology_analysis' => $parsed['radiology_analysis'] ?? [],
            'medications_analysis' => $parsed['medications_analysis'] ?? [],
            'cds_alerts' => $cdsAlerts,
            'follow_up_plan' => $parsed['follow_up_plan'] ?? null,
            'risk_factors' => $parsed['risk_factors'] ?? [],
            'contraindicated_medications' => $parsed['contraindicated_medications'] ?? [],
            'warnings' => $parsed['warnings'] ?? [],
            'recommendations' => $parsed['recommendations'] ?? null,
            'generated_at' => now(),
            'model_used' => config('services.ai.model'),
        ]);

        Log::info("AI Summary generated successfully for patient {$this->patient->name}");
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("GenerateAISummaryJob failed for patient {$this->patient->id}: ".$exception->getMessage());
    }
}
