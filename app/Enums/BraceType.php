<?php

namespace App\Enums;

enum BraceType: string
{
    case Metal = 'metal';
    case Ceramic = 'ceramic';
    case ClearAligners = 'clear_aligners';

    public function label(): string
    {
        return match ($this) {
            self::Metal => 'تقويم معدني تقليدي',
            self::Ceramic => 'تقويم سيراميك / خزفي',
            self::ClearAligners => 'تقويم شفاف / قوالب شفافة',
        };
    }
}
