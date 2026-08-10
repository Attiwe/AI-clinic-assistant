<?php

namespace App\Services\HealthRisk;

class ContentSafetyService
{
    /**
     * Prohibited medical diagnostic & probabilistic phrases (Arabic & English).
     */
    protected array $prohibitedPhrases = [
        // Arabic prohibited terms
        'مصاب بـ',
        'مصابة بـ',
        'مصابين بـ',
        'المريض مصاب',
        'المريضة مصابة',
        'تشخيص',
        'التشخيص',
        'سيصاب المريض',
        'ستُصاب المريضة',
        'المريض سيصاب',
        'احتمالية الإصابة',
        'احتمالية الاصابة',
        'احتمال الإصابة',
        'توقع بنسبة',
        'توقع الإصابة',
        'نسبة الإصابة',
        'نسبة %',
        'بنسبة مئوية',

        // English prohibited terms
        'disease prediction',
        'the patient will develop',
        'the patient will get',
        'probability of disease',
        'diagnosis',
        'prediction',
        'risk score',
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
            'flagged_words' => array_values(array_unique($flagged)),
        ];
    }
}
