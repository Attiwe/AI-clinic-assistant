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

    /**
     * Explicit static Tailwind v4 badge classes (avoids dynamic class interpolation purge issues).
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Scheduled => 'bg-blue-50 text-blue-700 border-blue-200',
            self::InProgress => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::Completed => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Delayed => 'bg-amber-50 text-amber-800 border-amber-200',
            self::Cancelled => 'bg-rose-50 text-rose-700 border-rose-200',
            self::Skipped => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }
}
