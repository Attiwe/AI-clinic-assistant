<?php

namespace App\Enums;

enum ProviderType: string
{
    case RadiologyCenter = 'radiology_center';
    case Laboratory = 'laboratory';
    case BloodBank = 'blood_bank';
    case HomeCare = 'home_care';
    case Physiotherapy = 'physiotherapy';
    case Pharmacy = 'pharmacy';
    case Insurance = 'insurance';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::RadiologyCenter => 'مركز أشعة',
            self::Laboratory => 'معمل تحاليل',
            self::BloodBank => 'بنك دم',
            self::HomeCare => 'رعاية منزلية',
            self::Physiotherapy => 'علاج طبيعي',
            self::Pharmacy => 'صيدلية',
            self::Insurance => 'شركة تأمين',
            self::Other => 'أخرى',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::RadiologyCenter => '🏥',
            self::Laboratory => '🧪',
            self::BloodBank => '🩸',
            self::HomeCare => '🏠',
            self::Physiotherapy => '💪',
            self::Pharmacy => '💊',
            self::Insurance => '🛡️',
            self::Other => '🏢',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::RadiologyCenter => 'blue',
            self::Laboratory => 'purple',
            self::BloodBank => 'red',
            self::HomeCare => 'green',
            self::Physiotherapy => 'orange',
            self::Pharmacy => 'emerald',
            self::Insurance => 'gray',
            self::Other => 'slate',
        };
    }
}
