<?php

namespace App\Enums\Oncology;

enum CycleStatus: string
{
    case Scheduled = 'scheduled';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Delayed = 'delayed';
    case Cancelled = 'cancelled';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'مجدولة',
            self::InProgress => 'قيد التنفيذ',
            self::Completed => 'مكتملة',
            self::Delayed => 'مؤجلة',
            self::Cancelled => 'ملغاة',
            self::Skipped => 'تم تخطيها',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Scheduled => 'blue',
            self::InProgress => 'indigo',
            self::Completed => 'emerald',
            self::Delayed => 'amber',
            self::Cancelled => 'rose',
            self::Skipped => 'slate',
        };
    }
}
