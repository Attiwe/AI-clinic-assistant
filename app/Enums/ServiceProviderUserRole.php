<?php

namespace App\Enums;

enum ServiceProviderUserRole: string
{
    case Manager = 'manager';
    case Employee = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::Manager => 'مدير المركز',
            self::Employee => 'موظف',
        };
    }
}
