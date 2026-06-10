<?php

namespace App\Enums;

enum ToothCondition: string
{
    case Healthy = 'healthy';
    case Caries = 'caries';
    case Filled = 'filled';
    case Crown = 'crown';
    case Missing = 'missing';
    case Implant = 'implant';
    case RootCanal = 'root_canal';
    case Fractured = 'fractured';
    case Extraction = 'extraction';

    public function label(): string
    {
        return match ($this) {
            self::Healthy => 'سليم',
            self::Caries => 'تسوس',
            self::Filled => 'حشو',
            self::Crown => 'تلبيس / تاج',
            self::Missing => 'مفقود',
            self::Implant => 'زرع / إمبلانت',
            self::RootCanal => 'علاج عصب (RCT)',
            self::Fractured => 'مكسور',
            self::Extraction => 'مقرر خلعه',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Healthy => '#22c55e',
            self::Caries => '#ef4444',
            self::Filled => '#3b82f6',
            self::Crown => '#f59e0b',
            self::Missing => '#6b7280',
            self::Implant => '#8b5cf6',
            self::RootCanal => '#f97316',
            self::Fractured => '#dc2626',
            self::Extraction => '#9ca3af',
        };
    }

    public function bgClass(): string
    {
        return match ($this) {
            self::Healthy => 'bg-green-100 text-green-800 border-green-200',
            self::Caries => 'bg-red-100 text-red-800 border-red-200',
            self::Filled => 'bg-blue-100 text-blue-800 border-blue-200',
            self::Crown => 'bg-amber-100 text-amber-800 border-amber-200',
            self::Missing => 'bg-gray-100 text-gray-600 border-gray-200',
            self::Implant => 'bg-violet-100 text-violet-800 border-violet-200',
            self::RootCanal => 'bg-orange-100 text-orange-800 border-orange-200',
            self::Fractured => 'bg-red-200 text-red-900 border-red-300',
            self::Extraction => 'bg-gray-200 text-gray-600 border-gray-300',
        };
    }
}
