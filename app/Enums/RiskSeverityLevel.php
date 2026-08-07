<?php

namespace App\Enums;

enum RiskSeverityLevel: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'منخفض',
            self::Medium => 'متوسط',
            self::High => 'مرتفع جداً',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Low => 'emerald',
            self::Medium => 'amber',
            self::High => 'red',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Low => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Medium => 'bg-amber-50 text-amber-700 border-amber-200',
            self::High => 'bg-red-50 text-red-700 border-red-200',
        };
    }
}
