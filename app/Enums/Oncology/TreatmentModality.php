<?php

namespace App\Enums\Oncology;

enum TreatmentModality: string
{
    case Chemotherapy = 'chemotherapy';
    case Immunotherapy = 'immunotherapy';
    case TargetedTherapy = 'targeted_therapy';
    case Radiotherapy = 'radiotherapy';
    case Hormonal = 'hormonal';
    case Combined = 'combined';
    case Supportive = 'supportive';

    public function label(): string
    {
        return match ($this) {
            self::Chemotherapy => 'علاج كيميائي',
            self::Immunotherapy => 'علاج مناعي',
            self::TargetedTherapy => 'علاج موجه',
            self::Radiotherapy => 'علاج إشعاعي',
            self::Hormonal => 'علاج هرموني',
            self::Combined => 'علاج مشترك',
            self::Supportive => 'رعاية داعمة',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Chemotherapy => 'blue',
            self::Immunotherapy => 'indigo',
            self::TargetedTherapy => 'purple',
            self::Radiotherapy => 'amber',
            self::Hormonal => 'emerald',
            self::Combined => 'rose',
            self::Supportive => 'slate',
        };
    }
}
