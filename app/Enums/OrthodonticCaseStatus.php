<?php

namespace App\Enums;

enum OrthodonticCaseStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Paused = 'paused';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'نشط',
            self::Completed => 'مكتمل',
            self::Paused => 'متوقف مؤقتاً',
            self::Cancelled => 'ملغي',
        };
    }

    public function bgClass(): string
    {
        return match ($this) {
            self::Active => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            self::Completed => 'bg-blue-100 text-blue-700 border-blue-200',
            self::Paused => 'bg-amber-100 text-amber-700 border-amber-200',
            self::Cancelled => 'bg-red-100 text-red-700 border-red-200',
        };
    }
}
