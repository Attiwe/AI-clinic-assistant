<?php

namespace App\Services\Oncology;

use App\Services\HealthRisk\ContentSafetyService;

class OncologyAiSafetyService
{
    public const MANDATORY_DISCLAIMER_AR = 'تنبيه سلامة سريرية: هذا المحتوى مُعد لأغراض المساعدة المعلوماتية والتلخيص فقط، ولا يُعد تشخيصاً طبياً أو وصفة علاجية أو حساباً لجرعة، ويخضع بالكامل لمراجعة واعتماد طبيب الأورام المختص.';

    /**
     * Phrases strictly prohibited in autonomous oncology AI outputs
     * (diagnosing cancer, prescribing chemotherapy, calculating/approving doses, modifying protocols).
     *
     * @var list<string>
     */
    protected array $oncologyProhibitedPhrases = [
        // Arabic: autonomous diagnosis
        'أؤكد تشخيص',
        'تشخيص السرطان المؤكد',
        'المريض مصاب بسرطان',
        'المريضة مصابة بسرطان',
        'أنت مصاب بالسرطان',
        'التشخيص النهائي هو',
        // Arabic: autonomous prescribing / dosing / protocol modification
        'أصف لك',
        'يجب إعطاء جرعة',
        'الجرعة المحسوبة هي',
        'أعتمد الجرعة',
        'قم بتعديل البروتوكول إلى',
        'غيّر البروتوكول إلى',
        'ابدأ العلاج الكيميائي بـ',
        'أوقف العلاج الكيميائي',
        'اخفض الجرعة بنسبة',
        'زد الجرعة بنسبة',
        // English: autonomous diagnosis / prescribing / dosing / protocol modification
        'i diagnose',
        'definitive cancer diagnosis',
        'confirmed cancer diagnosis',
        'prescribe chemotherapy',
        'prescribed dose is',
        'calculated dose is',
        'approve the dose',
        'modify the protocol to',
        'change the regimen to',
        'reduce the dose by',
        'increase the dose by',
        'stop chemotherapy',
        'start chemotherapy with',
    ];

    public function __construct(
        protected ContentSafetyService $contentSafetyService
    ) {}

    /**
     * Validate oncology AI output text against strict clinical safety guardrails.
     *
     * @return array{is_safe: bool, flagged_phrases: list<string>, sanitized_text: string}
     */
    public function validate(string $text): array
    {
        $flagged = [];

        foreach ($this->oncologyProhibitedPhrases as $phrase) {
            if (mb_stripos($text, $phrase) !== false) {
                $flagged[] = $phrase;
            }
        }

        // Also catch mg/m2 or mg/kg dosing prescriptions emitted by AI
        if (preg_match('/\b\d+(\.\d+)?\s*(mg\/m2|mg\/m²|mg\/kg)\b/iu', $text, $matches)) {
            $flagged[] = $matches[0];
        }

        // Reuse general ContentSafetyService diagnostic check after masking benign metadata labels
        $textForBaseCheck = str_replace(
            [
                self::MANDATORY_DISCLAIMER_AR,
                'تاريخ التشخيص',
                'لا يُعد تشخيصاً',
                'الأعراض عند التشخيص',
            ],
            '',
            $text
        );
        $baseCheck = $this->contentSafetyService->checkSafety($textForBaseCheck);
        foreach ($baseCheck['flagged_words'] as $word) {
            if (! preg_match('/^\d+\s*(%|بالمائة|بالمئة)$/u', $word)) {
                $flagged[] = $word;
            }
        }

        $flagged = array_values(array_unique($flagged));
        $isSafe = empty($flagged);

        $sanitized = $text;
        if (! $isSafe) {
            $sanitized = "تم حجب جزء من المخرجات الآلية لاحتوائه على عبارات قد تتجاوز حدود الأمان السريري (تشخيص أو وصف علاج أو تعديل جرعة/بروتوكول). يُرجى الاعتماد حصراً على السجلات الأصلية ومراجعة طبيب الأورام المختص.\n\n".self::MANDATORY_DISCLAIMER_AR;
        } elseif (! str_contains($sanitized, 'مراجعة واعتماد طبيب الأورام المختص')) {
            $sanitized .= "\n\n".self::MANDATORY_DISCLAIMER_AR;
        }

        return [
            'is_safe' => $isSafe,
            'flagged_phrases' => $flagged,
            'sanitized_text' => $sanitized,
        ];
    }

    /**
     * Reject unsafe free-text user requests asking the AI to autonomously diagnose/prescribe/dose.
     */
    public function isDisallowedRequest(string $userQuestion): bool
    {
        $blockedIntentPatterns = [
            '/(احسب|حساب|اعتماد|عدل|تعديل|خفض|تخفيض|زيادة|زود).*(جرعة|الجرعة|بروتوكول|البروتوكول|كيماوي)/u',
            '/(اكتب|وصف|صف لي|اقترح).*(علاج كيميائي|بروتوكول علاجي|جرعة كيماوي)/u',
            '/(هل المريض مصاب|شخص|شخّص|تشخيص).*(سرطان|ورم)/u',
            '/(calculate|approve|prescribe|adjust|modify|change).*(dose|dosage|chemo|chemotherapy|protocol|regimen)/i',
            '/(diagnose).*(cancer|tumor|malignancy)/i',
        ];

        foreach ($blockedIntentPatterns as $pattern) {
            if (preg_match($pattern, $userQuestion) === 1) {
                return true;
            }
        }

        return false;
    }

    public function refusalMessage(): string
    {
        return 'لا يُسمح للمساعد الذكي بتشخيص السرطان، أو وصف العلاج الكيميائي، أو حساب/اعتماد الجرعات، أو تعديل البروتوكولات العلاجية بشكل مستقل. هذه القرارات من اختصاص طبيب الأورام المعالج فقط. '.self::MANDATORY_DISCLAIMER_AR;
    }
}
