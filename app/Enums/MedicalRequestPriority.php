<?php

namespace App\Enums;

enum MedicalRequestPriority: string
{
    case Normal = 'normal';
    case Urgent = 'urgent';
    case Emergency = 'emergency';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'عادي',
            self::Urgent => 'عاجل',
            self::Emergency => 'طوارئ',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Normal => 'gray',
            self::Urgent => 'orange',
            self::Emergency => 'red',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Normal => 'bg-gray-100 text-gray-800',
            self::Urgent => 'bg-orange-100 text-orange-800',
            self::Emergency => 'bg-red-100 text-red-800 animate-pulse',
        };
    }
}
