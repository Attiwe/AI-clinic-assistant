<?php

namespace App\Enums\Oncology;

enum PathologyReportType: string
{
    case Biopsy = 'biopsy';
    case Histopathology = 'histopathology';
    case Ihc = 'ihc';
    case Molecular = 'molecular';
    case Genetic = 'genetic';
    case Cytology = 'cytology';

    public function label(): string
    {
        return match ($this) {
            self::Biopsy => 'تقرير خزعة (Biopsy)',
            self::Histopathology => 'تشريح نسيجي مرضي (Histopathology)',
            self::Ihc => 'مناعة نسيجية (IHC)',
            self::Molecular => 'فحص جزيئي (Molecular)',
            self::Genetic => 'فحص جيني (Genetic)',
            self::Cytology => 'فحص خلوي (Cytology)',
        };
    }
}
