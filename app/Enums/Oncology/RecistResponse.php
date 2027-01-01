<?php

namespace App\Enums\Oncology;

enum RecistResponse: string
{
    case Cr = 'CR';
    case Pr = 'PR';
    case Sd = 'SD';
    case Pd = 'PD';
    case Ne = 'NE';

    public function label(): string
    {
        return match ($this) {
            self::Cr => 'استجابة كاملة (CR)',
            self::Pr => 'استجابة جزئية (PR)',
            self::Sd => 'مرض مستقر (SD)',
            self::Pd => 'تقدم المرض (PD)',
            self::Ne => 'غير قابل للتقييم (NE)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Cr => 'emerald',
            self::Pr => 'blue',
            self::Sd => 'amber',
            self::Pd => 'rose',
            self::Ne => 'slate',
        };
    }
}
