<?php

namespace App\Enums;

enum RadiologyStatus: string
{
    case Pending = 'pending';
    case Normal = 'normal';
    case Abnormal = 'abnormal';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'بانتظار النتيجة',
            self::Normal => 'طبيعي',
            self::Abnormal => 'غير طبيعي',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'yellow',
            self::Normal => 'green',
            self::Abnormal => 'red',
        };
    }
}
