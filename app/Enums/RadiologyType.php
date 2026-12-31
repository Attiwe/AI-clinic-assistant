<?php

namespace App\Enums;

enum RadiologyType: string
{
    case Xray = 'xray';
    case CtScan = 'ct_scan';
    case PetCt = 'pet_ct';
    case Mri = 'mri';
    case Ultrasound = 'ultrasound';
    case Mammography = 'mammography';
    case BoneScan = 'bone_scan';
    case LabTest = 'lab_test';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Xray => 'أشعة عادية (X-Ray)',
            self::CtScan => 'أشعة مقطعية (CT)',
            self::PetCt => 'مسح بوزيتروني مقطعي (PET-CT)',
            self::Mri => 'رنين مغناطيسي (MRI)',
            self::Ultrasound => 'موجات صوتية (سونار)',
            self::Mammography => 'ماموجرام (Mammography)',
            self::BoneScan => 'مسح عظام ذري (Bone Scan)',
            self::LabTest => 'تحليل مخبري',
            self::Other => 'أخرى',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Xray => '☢️',
            self::CtScan => '🔬',
            self::PetCt => '🧬',
            self::Mri => '🧲',
            self::Ultrasound => '📡',
            self::Mammography => '🩻',
            self::BoneScan => '🦴',
            self::LabTest => '🧪',
            self::Other => '📋',
        };
    }
}
