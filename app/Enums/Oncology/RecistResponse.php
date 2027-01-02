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

    /**
     * Explicit static Tailwind v4 badge classes.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Cr => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Pr => 'bg-blue-50 text-blue-700 border-blue-200',
            self::Sd => 'bg-amber-50 text-amber-800 border-amber-200',
            self::Pd => 'bg-rose-50 text-rose-700 border-rose-200',
            self::Ne => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }
}
