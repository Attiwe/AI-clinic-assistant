<?php

namespace App\Enums\Oncology;

enum AdverseEventAction: string
{
    case None = 'none';
    case SupportiveCare = 'supportive_care';
    case DoseDelay = 'dose_delay';
    case DoseReduction = 'dose_reduction';
    case Discontinued = 'discontinued';
    case Hospitalized = 'hospitalized';

    public function label(): string
    {
        return match ($this) {
            self::None => 'مراقبة فقط',
            self::SupportiveCare => 'علاج داعم',
            self::DoseDelay => 'تأجيل الجرعة/الدورة',
            self::DoseReduction => 'تخفيض الجرعة (قرار الطبيب)',
            self::Discontinued => 'إيقاف العلاج',
            self::Hospitalized => 'دخول المستشفى',
        };
    }
}
