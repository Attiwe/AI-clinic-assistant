<?php

namespace App\Enums;

enum RadiologyType: string
{
    case Xray = 'xray';
    case CtScan = 'ct_scan';
    case Mri = 'mri';
    case Ultrasound = 'ultrasound';
    case LabTest = 'lab_test';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Xray => 'أشعة عادية (X-Ray)',
            self::CtScan => 'أشعة مقطعية (CT)',
            self::Mri => 'رنين مغناطيسي (MRI)',
            self::Ultrasound => 'موجات صوتية (سونار)',
            self::LabTest => 'تحليل مخبري',
            self::Other => 'أخرى',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Xray => '☢️',
            self::CtScan => '🔬',
            self::Mri => '🧲',
            self::Ultrasound => '📡',
            self::LabTest => '🧪',
            self::Other => '📋',
        };
    }
}
