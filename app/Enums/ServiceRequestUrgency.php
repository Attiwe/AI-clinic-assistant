<?php

namespace App\Enums;

enum ServiceRequestUrgency: string
{
    case Routine = 'routine';
    case Urgent = 'urgent';
    case Stat = 'stat';

    public function label(): string
    {
        return match ($this) {
            self::Routine => 'عادي',
            self::Urgent => 'مستعجل',
            self::Stat => 'طوارئ',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Routine => 'green',
            self::Urgent => 'yellow',
            self::Stat => 'red',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Routine => '🟢',
            self::Urgent => '🟡',
            self::Stat => '🔴',
        };
    }

    public function priority(): int
    {
        return match ($this) {
            self::Routine => 0,
            self::Urgent => 5,
            self::Stat => 10,
        };
    }
}
