<?php

namespace App\Enums;

enum ProviderType: string
{
    case Radiology = 'radiology';
    case Laboratory = 'laboratory';
    case Physiotherapy = 'physiotherapy';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Radiology => 'مركز أشعة',
            self::Laboratory => 'معمل تحاليل',
            self::Physiotherapy => 'مركز علاج طبيعي',
            self::Other => 'مقدم خدمة آخر',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::Radiology => 'Radiology Center',
            self::Laboratory => 'Laboratory Center',
            self::Physiotherapy => 'Physiotherapy Center',
            self::Other => 'Other Provider',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Radiology => 'fa-radiation',
            self::Laboratory => 'fa-flask',
            self::Physiotherapy => 'fa-walking',
            self::Other => 'fa-hand-holding-medical',
        };
    }
}
