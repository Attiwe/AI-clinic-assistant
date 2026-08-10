<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case Draft = 'draft';
    case Reviewed = 'reviewed';
    case Approved = 'approved';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'مسودة (PLACEHOLDER)',
            self::Reviewed => 'تحت المراجعة الطبية',
            self::Approved => 'معتمد سريرياً (Production Approved)',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-500/20 text-slate-300 border-slate-500/40',
            self::Reviewed => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
            self::Approved => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
        };
    }
}
