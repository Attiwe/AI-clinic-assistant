<?php

namespace App\Enums;

enum TreatmentStatus: string
{
    case Planned = 'planned';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case OnHold = 'on_hold';

    public function label(): string
    {
        return match ($this) {
            self::Planned => 'مخطط',
            self::InProgress => 'جاري',
            self::Completed => 'مكتمل',
            self::OnHold => 'معلق',
        };
    }

    public function bgClass(): string
    {
        return match ($this) {
            self::Planned => 'bg-blue-100 text-blue-700 border-blue-200',
            self::InProgress => 'bg-amber-100 text-amber-700 border-amber-200',
            self::Completed => 'bg-green-100 text-green-700 border-green-200',
            self::OnHold => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }
}
