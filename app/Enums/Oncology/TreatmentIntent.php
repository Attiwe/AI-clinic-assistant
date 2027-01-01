<?php

namespace App\Enums\Oncology;

enum TreatmentIntent: string
{
    case Curative = 'curative';
    case Neoadjuvant = 'neoadjuvant';
    case Adjuvant = 'adjuvant';
    case Palliative = 'palliative';
    case Maintenance = 'maintenance';
    case Surveillance = 'surveillance';

    public function label(): string
    {
        return match ($this) {
            self::Curative => 'شافي',
            self::Neoadjuvant => 'قبل الجراحة (Neoadjuvant)',
            self::Adjuvant => 'مساعد بعد الجراحة (Adjuvant)',
            self::Palliative => 'تلطيفي',
            self::Maintenance => 'علاج محافظ (Maintenance)',
            self::Surveillance => 'مراقبة نشطة',
        };
    }
}
