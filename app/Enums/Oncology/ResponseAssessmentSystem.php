<?php

namespace App\Enums\Oncology;

enum ResponseAssessmentSystem: string
{
    case Recist11 = 'recist_1_1';
    case Deauville = 'deauville';
    case Irecist = 'irecist';
    case Lugano = 'lugano';
    case Clinical = 'clinical';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Recist11 => 'RECIST 1.1',
            self::Deauville => 'معيار دوفيل (Deauville)',
            self::Irecist => 'iRECIST',
            self::Lugano => 'Lugano',
            self::Clinical => 'تقييم سريري',
            self::Other => 'نظام آخر',
        };
    }
}
