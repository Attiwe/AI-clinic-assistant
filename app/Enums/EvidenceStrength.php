<?php

namespace App\Enums;

enum EvidenceStrength: string
{
    case Weak = 'weak';
    case Moderate = 'moderate';
    case Strong = 'strong';

    public function label(): string
    {
        return match ($this) {
            self::Weak => 'ضعيف / رأي خبراء',
            self::Moderate => 'متوسط / دراسات ملاحظة',
            self::Strong => 'قوي / إرشادات سريرية معتمدة',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Weak => 'slate',
            self::Moderate => 'amber',
            self::Strong => 'emerald',
        };
    }
}
