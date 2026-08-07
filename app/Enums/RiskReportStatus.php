<?php

namespace App\Enums;

enum RiskReportStatus: string
{
    case Draft = 'draft';
    case ReviewedApproved = 'reviewed_approved';
    case ReviewedEdited = 'reviewed_edited';
    case Rejected = 'rejected';
    case Sent = 'sent';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'مسودة (تحتاج مراجعة)',
            self::ReviewedApproved => 'تمت المراجعة (معتمد)',
            self::ReviewedEdited => 'تمت المراجعة (معدل)',
            self::Rejected => 'مرفوض',
            self::Sent => 'تم الإرسال',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'amber',
            self::ReviewedApproved => 'emerald',
            self::ReviewedEdited => 'blue',
            self::Rejected => 'red',
            self::Sent => 'purple',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Draft => '📝',
            self::ReviewedApproved => '✅',
            self::ReviewedEdited => '✏️',
            self::Rejected => '❌',
            self::Sent => '🚀',
        };
    }
}
