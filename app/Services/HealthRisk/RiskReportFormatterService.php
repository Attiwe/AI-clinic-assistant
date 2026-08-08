<?php

namespace App\Services\HealthRisk;

use App\DTOs\RiskFinding;
use App\Exceptions\AIServiceException;
use App\Models\Doctor;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RiskReportFormatterService
{
    public const MANDATORY_DISCLAIMER = 'هذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر.';

    protected string $baseUrl;

    protected string $model;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.ai.base_url', 'https://openrouter.ai/api/v1');
        $this->model = (string) config('services.ai.model', 'google/gemini-2.5-flash');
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
            // Fallback: format findings locally without LLM call if API key missing
            return $this->localFallbackFormat($findings);
        }

        $prompt = $this->buildPrompt($findings);

        $systemPrompt = <<<'EOT'
أنت أداة صياغة نصوص طبية مساعدة. مهمتك الوحيدة هي إعادة صياغة نتائج جاهزة (findings) بشكل واضح ومنظم ومترابط للدكتور، دون إضافة أي معلومة أو استنتاج جديد.

قواعد صارمة غير قابلة للتفاوض:
- لا تُشخّص أي حالة مرضية إطلاقاً
- لا تستخدم نسب احتمالية أو تأكيدات مطلقة
- استخدم فقط المعلومات الممررة إليك في findings
- الصيغة: "بناءً على البيانات المسجلة، يُلاحظ..." وليس "المريض مصاب بـ..."
- أضف دائمًا في نهاية الرسالة السطر التالي نصاً:
"هذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر."
EOT;

        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.2,
            'max_tokens' => 800,
        ];

        try {
            $formatted = $this->sendRequest($apiKey, $payload);
            $formatted = trim($formatted);

            // Ensure mandatory disclaimer is present
            if (! str_contains($formatted, self::MANDATORY_DISCLAIMER)) {
                $formatted .= "\n\n".self::MANDATORY_DISCLAIMER;
            }

            return $formatted;
        } catch (\Exception $e) {
            Log::channel('ai')->error('RiskReportFormatterService LLM call failed: '.$e->getMessage());

            return $this->localFallbackFormat($findings);
        }
    }

    /**
     * Local deterministic fallback formatting when LLM is unavailable.
     *
     * @param  Collection<int, RiskFinding>  $findings
     */
    public function localFallbackFormat(Collection $findings): string
    {
        $lines = ["بناءً على البيانات الصحية والأدوية المسجلة للمريض، يتبين الملاحظات التالية:\n"];

        foreach ($findings as $index => $finding) {
            $num = $index + 1;
            $lines[] = "{$num}. [درجة الخطورة: {$finding->severityLevel->label()}] {$finding->findingTextAr}";
            $lines[] = "   • الإجراء الاحترازي: {$finding->recommendedActionAr}";
            $lines[] = "   • مرجع القاعدة: {$finding->sourceReference}\n";
        }

        $lines[] = self::MANDATORY_DISCLAIMER;

        return implode("\n", $lines);
    }

    protected function buildPrompt(Collection $findings): string
    {
        $findingsArray = $findings->map(fn (RiskFinding $f) => $f->toArray())->toArray();

        return "قم بصياغة نتائج رصد المخاطر التالية بلغة عربية طبية رصينة ومفهومة للدكتور:\n\n".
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
