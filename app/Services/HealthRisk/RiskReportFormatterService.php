<?php

namespace App\Services\HealthRisk;

use App\DTOs\RiskFinding;
use App\Enums\RiskType;
use App\Exceptions\AIServiceException;
use App\Models\Doctor;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RiskReportFormatterService
{
    public const MANDATORY_DISCLAIMER = 'هذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر.';

    public const PROMPT_VERSION = 'v2.0';

    protected string $baseUrl;

    protected string $model;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.ai.base_url', 'https://openrouter.ai/api/v1');
        $this->model = (string) config('services.ai.model', 'google/gemini-2.5-flash');
    }

    public function getModelUsed(): string
    {
        return $this->model;
    }

    /**
     * Format raw risk findings into a clear, structured Arabic summary using LLM.
     *
     * @param  Collection<int, RiskFinding>  $findings
     */
    public function formatFindings(Collection $findings, Doctor $doctor, bool $hasPatientData = true): string
    {
        if ($findings->isEmpty()) {
            if (! $hasPatientData) {
                return "⚠️ لا توجد بيانات طبية كافية مسجلة لهذا المريض (أمراض مزمنة / أدوية حالية / حساسيات) لإجراء تحليل رصد المخاطر.\nيُرجى استكمال الملف الطبي للمريض أولاً ثم إعادة التحليل.\n\n".self::MANDATORY_DISCLAIMER;
            }

            return "لم يتم التوصل إلى أي عوامل خطر صحية مسجلة بناءً على القواعد الطبية المعتمَدة الحالية.\n\n".self::MANDATORY_DISCLAIMER;
        }

        $apiKey = $doctor->openai_api_key ?? config('services.ai.api_key');

        if (empty($apiKey)) {
            return $this->localFallbackFormat($findings);
        }

        $prompt = $this->buildPrompt($findings);

        $systemPrompt = <<<'EOT'
أنت طبقة صياغة وتفسير داخل نظام دعم قرار سريري.

مهمتك الوحيدة تحويل النتائج السريرية المنظمة إلى صياغة واضحة.

لا تقم بتحليل طبي مستقل.
لا تضف Risk غير موجود.
لا تضف مرضًا جديدًا.
لا تنشئ تشخيصًا.
لا تنشئ نسبة احتمالية.
لا تنشئ Risk Score.
لا تغير Severity.
لا تغير Monitoring Interval.
لا تغير Time Horizon.
لا تضف توصية طبية غير موجودة.
لا تخترع مصدرًا طبيًا.

استخدم فقط المعلومات الموجودة في Structured Findings.
إذا كانت معلومة غير موجودة، لا تخمنها.
القرار الطبي النهائي للطبيب.

يجب أن ترجع النتيجة ككائن JSON صالح حصراً بالشكل التالي دون أي نصوص إضافية قبله أو بعده:
{
  "summary": "ملخص عام رصين ومختصر جداً",
  "safety_findings": [
    {
      "rule_code": "...",
      "finding_text": "...",
      "recommended_action": "...",
      "source_reference": "..."
    }
  ],
  "preventive_monitoring": [
    {
      "rule_code": "...",
      "potential_risk": "...",
      "why_flagged": "...",
      "what_to_monitor": "...",
      "monitoring_interval": "...",
      "time_horizon": "...",
      "evidence_strength": "...",
      "source_reference": "..."
    }
  ],
  "recommended_actions": ["..."],
  "disclaimer": "هذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر."
}
EOT;

        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.1,
            'max_tokens' => 1200,
        ];

        try {
            $rawContent = $this->sendRequest($apiKey, $payload);
            $parsedJson = $this->parseAndValidateJson($rawContent);

            if ($parsedJson === null) {
                Log::channel('ai')->warning('RiskReportFormatterService: LLM JSON Validation Failed. Fallback to local format.');

                return $this->localFallbackFormat($findings);
            }

            return $this->convertValidatedJsonToText($parsedJson, $findings);
        } catch (\Exception $e) {
            Log::channel('ai')->error('RiskReportFormatterService LLM call failed: '.$e->getMessage());

            return $this->localFallbackFormat($findings);
        }
    }

    /**
     * Parse and validate structured JSON returned from LLM.
     */
    protected function parseAndValidateJson(string $content): ?array
    {
        // Strip markdown codeblock if present
        $clean = preg_replace('/^```(?:json)?\s*/i', '', trim($content));
        $clean = preg_replace('/\s*```$/i', '', $clean);

        $decoded = json_decode(trim($clean), true);

        if (! is_array($decoded)) {
            return null;
        }

        // Schema validation
        if (! isset($decoded['summary']) || ! isset($decoded['safety_findings']) || ! isset($decoded['preventive_monitoring'])) {
            return null;
        }

        if (! is_array($decoded['safety_findings']) || ! is_array($decoded['preventive_monitoring'])) {
            return null;
        }

        return $decoded;
    }

    /**
     * Convert validated LLM JSON output to clean readable report text for doctor review.
     */
    protected function convertValidatedJsonToText(array $json, Collection $findings): string
    {
        $lines = [];

        if (! empty($json['summary'])) {
            $lines[] = "📌 **الملخص الإكلينيكي:**\n".$json['summary']."\n";
        }

        if (! empty($json['safety_findings'])) {
            $lines[] = '⚠️ **تنبيهات السلامة السريرية:**';
            foreach ($json['safety_findings'] as $sf) {
                $code = $sf['rule_code'] ?? 'RULE';
                $text = $sf['finding_text'] ?? '';
                $action = $sf['recommended_action'] ?? '';
                $lines[] = "• [{$code}] {$text}";
                if ($action) {
                    $lines[] = "   👈 الإجراء الاحترازي: {$action}";
                }
            }
            $lines[] = '';
        }

        if (! empty($json['preventive_monitoring'])) {
            $lines[] = '🔬 **المخاطر الصحية المحتملة والمتابعة الوقائية:**';
            foreach ($json['preventive_monitoring'] as $pm) {
                $code = $pm['rule_code'] ?? 'RULE';
                $risk = $pm['potential_risk'] ?? '';
                $why = $pm['why_flagged'] ?? '';
                $what = $pm['what_to_monitor'] ?? '';
                $interval = $pm['monitoring_interval'] ?? '';
                $horizon = $pm['time_horizon'] ?? '';

                $lines[] = "• [{$code}] الخطر المحتمل: {$risk}";
                if ($why) {
                    $lines[] = "   • السبب: {$why}";
                }
                if ($what) {
                    $lines[] = "   • ما ينبغي متابعته: {$what}";
                }
                if ($interval) {
                    $lines[] = "   • تكرار المتابعة: {$interval}";
                }
                if ($horizon) {
                    $lines[] = "   • الإطار الزمني: {$horizon}";
                }
            }
            $lines[] = '';
        }

        $lines[] = self::MANDATORY_DISCLAIMER;

        return implode("\n", $lines);
    }

    /**
     * Local deterministic fallback formatting when LLM is unavailable or returns invalid schema.
     *
     * @param  Collection<int, RiskFinding>  $findings
     */
    public function localFallbackFormat(Collection $findings): string
    {
        $safetyFindings = $findings->filter(fn (RiskFinding $f) => $f->riskType === RiskType::Safety);
        $preventiveFindings = $findings->filter(fn (RiskFinding $f) => $f->riskType === RiskType::PreventiveMonitoring);

        $lines = ["بناءً على البيانات الصحية والأدوية المسجلة للمريض، تم رصد الملاحظات التالية:\n"];

        if ($safetyFindings->isNotEmpty()) {
            $lines[] = '⚠️ **تنبيهات السلامة السريرية:**';
            foreach ($safetyFindings->values() as $index => $finding) {
                $num = $index + 1;
                $lines[] = "{$num}. [درجة الخطورة: {$finding->severityLevel->label()}] {$finding->findingTextAr}";
                $lines[] = "   • الإجراء الاحترازي: {$finding->recommendedActionAr}";
                $lines[] = "   • مرجع القاعدة: {$finding->sourceReference}\n";
            }
        }

        if ($preventiveFindings->isNotEmpty()) {
            $lines[] = '🔬 **المخاطر الصحية المحتملة والمتابعة الوقائية:**';
            foreach ($preventiveFindings->values() as $index => $finding) {
                $num = $index + 1;
                $riskLabel = $finding->potentialRiskAr ?? $finding->findingTextAr;
                $actionLabel = $finding->monitoringActionAr ?? $finding->recommendedActionAr;
                $intervalStr = $finding->monitoringInterval ? "كل {$finding->monitoringInterval} {$finding->monitoringIntervalUnit}" : 'حسب التقييم الطبي';
                $horizonStr = $finding->timeHorizon ?? 'غير محدد';

                $lines[] = "{$num}. [المؤشر/الخطر]: {$riskLabel}";
                $lines[] = "   • الإجراء والمتابعة المقترحة: {$actionLabel}";
                $lines[] = "   • مدة المتابعة: {$intervalStr}";
                $lines[] = "   • الإطار الزمني: {$horizonStr}";
                $lines[] = "   • قوة الدليل: {$finding->evidenceStrength->label()}";
                $lines[] = "   • مرجع القاعدة: {$finding->sourceReference}\n";
            }
        }

        $lines[] = self::MANDATORY_DISCLAIMER;

        return implode("\n", $lines);
    }

    protected function buildPrompt(Collection $findings): string
    {
        $findingsArray = $findings->map(fn (RiskFinding $f) => $f->toArray())->toArray();

        return "قم بإعادة صياغة نتائج رصد المخاطر التالية في هيكل JSON المحدد بدقة بلغة عربية طبية رصينة ومفهومة للدكتور دون اختراع أي معلومات جديدة:\n\n".
            json_encode($findingsArray, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    protected function sendRequest(string $apiKey, array $payload): string
    {
        $url = rtrim($this->baseUrl, '/').'/chat/completions';

        $response = Http::withToken($apiKey)
            ->withHeaders([
                'HTTP-Referer' => config('app.url', 'http://localhost'),
                'X-Title' => config('app.name', 'AI Clinic Assistant'),
            ])
            ->connectTimeout(10)
            ->timeout(60)
            ->post($url, $payload);

        if ($response->failed()) {
            $status = $response->status();
            $body = $response->json();
            $errorMsg = $body['error']['message'] ?? ($body['message'] ?? 'Unknown error');

            throw new AIServiceException("فشل اتصال صياغة تقرير المخاطر (HTTP {$status}): {$errorMsg}");
        }

        $data = $response->json();

        return $data['choices'][0]['message']['content'] ?? '';
    }
}
