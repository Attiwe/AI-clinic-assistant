<?php

namespace App\Enums\Oncology;

enum LabPanelCategory: string
{
    case Cbc = 'cbc';
    case Liver = 'liver';
    case Renal = 'renal';
    case Electrolytes = 'electrolytes';
    case TumorMarkers = 'tumor_markers';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Cbc => 'تعداد الدم الكامل (CBC)',
            self::Liver => 'وظائف الكبد',
            self::Renal => 'وظائف الكلى',
            self::Electrolytes => 'الكهارل (Electrolytes)',
            self::TumorMarkers => 'مؤشرات الأورام',
            self::Other => 'تحاليل أخرى',
        };
    }
}
