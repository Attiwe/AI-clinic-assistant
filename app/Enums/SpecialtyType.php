<?php

namespace App\Enums;

enum SpecialtyType: string
{
    case General = 'general';
    case Dental = 'dental';
    case Physiotherapy = 'physiotherapy';
    case Nutrition = 'nutrition';
    case Pediatrics = 'pediatrics';
    case Cardiology = 'cardiology';
    case Dermatology = 'dermatology';
    case Gynecology = 'gynecology';
    case Ophthalmology = 'ophthalmology';
    case Psychiatry = 'psychiatry';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::General => 'عيادة عامة / طب الأسرة',
            self::Dental => 'طب الأسنان',
            self::Physiotherapy => 'العلاج الطبيعي',
            self::Nutrition => 'تغذية علاجية',
            self::Pediatrics => 'طب الأطفال',
            self::Cardiology => 'أمراض القلب',
            self::Dermatology => 'أمراض الجلدية',
            self::Gynecology => 'النساء والتوليد',
            self::Ophthalmology => 'طب العيون',
            self::Psychiatry => 'الطب النفسي',
            self::Other => 'تخصص آخر',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::General => '🏥',
            self::Dental => '🦷',
            self::Physiotherapy => '🏋️',
            self::Nutrition => '🥗',
            self::Pediatrics => '👶',
            self::Cardiology => '❤️',
            self::Dermatology => '🧴',
            self::Gynecology => '🌸',
            self::Ophthalmology => '👁️',
            self::Psychiatry => '🧠',
            self::Other => '⚕️',
        };
    }

    public function isDental(): bool
    {
        return $this === self::Dental;
    }

    public function isPhysio(): bool
    {
        return $this === self::Physiotherapy;
    }

    public function isNutrition(): bool
    {
        return $this === self::Nutrition;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->icon().' '.$case->label()])
            ->all();
    }
}
