<?php

namespace App\Enums;

enum RiskType: string
{
    case Safety = 'safety';
    case PreventiveMonitoring = 'preventive_monitoring';

    public function label(): string
    {
        return match ($this) {
            self::Safety => 'تنبيه سلامة سريرية',
            self::PreventiveMonitoring => 'متابعة وقائية ومخاطر محتملة',
        };
    }
}
