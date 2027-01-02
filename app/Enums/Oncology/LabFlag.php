<?php

namespace App\Enums\Oncology;

enum LabFlag: string
{
    case Normal = 'normal';
    case Low = 'low';
    case High = 'high';
    case WarningLow = 'warning_low';
    case WarningHigh = 'warning_high';
    case CriticalLow = 'critical_low';
    case CriticalHigh = 'critical_high';
    case NotEvaluated = 'not_evaluated';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'طبيعي',
            self::Low => 'منخفض',
            self::High => 'مرتفع',
            self::WarningLow => 'منخفض (تنبيه)',
            self::WarningHigh => 'مرتفع (تنبيه)',
            self::CriticalLow => 'منخفض حرج',
            self::CriticalHigh => 'مرتفع حرج',
            self::NotEvaluated => 'لم يتم تقييمه',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Normal => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Low, self::High => 'bg-blue-50 text-blue-700 border-blue-200',
            self::WarningLow, self::WarningHigh, self::NotEvaluated => 'bg-amber-50 text-amber-800 border-amber-200',
            self::CriticalLow, self::CriticalHigh => 'bg-rose-50 text-rose-700 border-rose-200',
        };
    }

    public function isAlert(): bool
    {
        return $this !== self::Normal;
    }

    public function isCritical(): bool
    {
        return in_array($this, [self::CriticalLow, self::CriticalHigh], true);
    }
}
