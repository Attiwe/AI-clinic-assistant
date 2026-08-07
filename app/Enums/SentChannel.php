<?php

namespace App\Enums;

enum SentChannel: string
{
    case Portal = 'portal';
    case Whatsapp = 'whatsapp';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::Portal => 'البوابة الرقمية للمريض',
            self::Whatsapp => 'تنبيه عبر واتساب',
            self::Both => 'البوابة + واتساب',
        };
    }
}
