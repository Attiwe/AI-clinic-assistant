<?php

namespace App\Enums;

enum DoseFrequencyType: string
{
    case Daily = 'daily';
    case SpecificDays = 'specific_days';
    case EveryNHours = 'every_n_hours';
    case AsNeeded = 'as_needed';

    /**
     * Get Arabic label for frequency type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Daily => 'يومياً',
            self::SpecificDays => 'أيام محددة في الأسبوع',
            self::EveryNHours => 'كل عدد ساعات محدد',
            self::AsNeeded => 'عند اللزوم / الحاجة',
        };
    }
}
