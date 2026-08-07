<?php

namespace App\Services\HealthRisk;

class ContentSafetyService
{
    /**
     * Prohibited medical diagnostic & probabilistic phrases.
     */
    protected array $prohibitedPhrases = [
        'مصاب بـ',
        'مصابة بـ',
        'مصابين بـ',
        'تشخيص',
        'التشخيص',
        'سيصاب المريض',
        'ستُصاب المريضة',
        'احتمالية الإصابة',
        'احتمالية الاصابة',
        'توقع بنسبة',
        'نسبة %',
        'بنسبة مئوية',
    ];

    /**
     * Check formatted text for prohibited diagnostic/probabilistic language.
     *
     * @return array{is_safe: bool, flagged_words: array<int, string>}
     */
    public function checkSafety(string $text): array
    {
        $flagged = [];

        foreach ($this->prohibitedPhrases as $phrase) {
            if (mb_stripos($text, $phrase) !== false) {
                $flagged[] = $phrase;
            }
        }

        // Regex check for percentage patterns like 80% or 50 بالمائة or 90 %
        if (preg_match('/\d+\s*(%|بالمائة|بالمئة)/u', $text, $matches)) {
            $flagged[] = $matches[0];
        }

        return [
            'is_safe' => empty($flagged),
            'flagged_words' => array_unique($flagged),
        ];
    }
}
