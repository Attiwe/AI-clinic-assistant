<?php

namespace App\Enums\Oncology;

enum AdverseEventOutcome: string
{
    case Ongoing = 'ongoing';
    case Resolving = 'resolving';
    case Resolved = 'resolved';
    case Sequelae = 'sequelae';
    case Fatal = 'fatal';

    public function label(): string
    {
        return match ($this) {
            self::Ongoing => 'مستمر',
            self::Resolving => 'في تحسن',
            self::Resolved => 'تم الشفاء',
            self::Sequelae => 'تعافٍ مع آثار متبقية',
            self::Fatal => 'مميت',
        };
    }
}
