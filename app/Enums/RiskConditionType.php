<?php

namespace App\Enums;

enum RiskConditionType: string
{
    case DrugInteraction = 'drug_interaction';
    case AgeConditionFlag = 'age_condition_flag';
    case ChronicConditionFlag = 'chronic_condition_flag';
    case DrugChronicInteraction = 'drug_chronic_interaction';

    case PreventiveMonitoring = 'preventive_monitoring';

    public function label(): string
    {
        return match ($this) {
            self::DrugInteraction => 'تفاعل دوائي دار',
            self::AgeConditionFlag => 'تنبيه مرتبطة بالعمر والحالة الصحية',
            self::ChronicConditionFlag => 'تفاعل حالات مزمنة متعددة',
            self::DrugChronicInteraction => 'تفاعل الدواء مع الحالة المزمنة',
            self::PreventiveMonitoring => 'مخاطر صحية محتملة ومتابعة وقائية',
        };
    }
}
