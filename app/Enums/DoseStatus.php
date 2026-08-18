<?php

namespace App\Enums;

enum DoseStatus: string
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Taken = 'taken';
    case Snoozed = 'snoozed';
    case Skipped = 'skipped';

    /**
     * Get Arabic label for dose status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'في الانتظار',
            self::Sent => 'تم إرسال التنبيه',
            self::Taken => 'تم التناول',
            self::Snoozed => 'مؤجلة',
            self::Skipped => 'تم التخطي',
        };
    }

    /**
     * Get badge CSS color/classes.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800 border-amber-200',
            self::Sent => 'bg-blue-100 text-blue-800 border-blue-200',
            self::Taken => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::Snoozed => 'bg-purple-100 text-purple-800 border-purple-200',
            self::Skipped => 'bg-rose-100 text-rose-800 border-rose-200',
        };
    }
}
