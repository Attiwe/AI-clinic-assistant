<?php

namespace App\Enums;

enum MedicalRequestStatus: string
{
    case Pending = 'pending';
    case Received = 'received';
    case UnderReview = 'under_review';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'بانتظار الاستلام',
            self::Received => 'تم الاستلام',
            self::UnderReview => 'قيد المراجعة',
            self::InProgress => 'جاري التنفيذ',
            self::Completed => 'مكتمل',
            self::Rejected => 'مرفوض',
            self::Cancelled => 'ملغي',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'yellow',
            self::Received => 'blue',
            self::UnderReview => 'indigo',
            self::InProgress => 'orange',
            self::Completed => 'green',
            self::Rejected => 'red',
            self::Cancelled => 'gray',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Pending => '⏳',
            self::Received => '📥',
            self::UnderReview => '🔍',
            self::InProgress => '⚙️',
            self::Completed => '✅',
            self::Rejected => '❌',
            self::Cancelled => '🚫',
        };
    }
}
