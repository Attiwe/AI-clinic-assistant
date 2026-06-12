<?php

namespace App\Enums;

enum SpecialtyType: string
{
    case General = 'general';
    case Dental = 'dental';
    case Physiotherapy = 'physiotherapy';
    case Nutrition = 'nutrition';
    case Pediatrics = 'pediatrics';
    case Cardiology = 'cardiology';
    case Dermatology = 'dermatology';
    case Gynecology = 'gynecology';
    case Ophthalmology = 'ophthalmology';
    case Psychiatry = 'psychiatry';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::General => 'عيادة عامة / طب الأسرة',
            self::Dental => 'طب الأسنان',
            self::Physiotherapy => 'العلاج الطبيعي',
            self::Nutrition => 'تغذية علاجية',
            self::Pediatrics => 'طب الأطفال',
            self::Cardiology => 'أمراض القلب',
            self::Dermatology => 'أمراض الجلدية',
            self::Gynecology => 'النساء والتوليد',
            self::Ophthalmology => 'طب العيون',
            self::Psychiatry => 'الطب النفسي',
            self::Other => 'تخصص آخر',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::General => '🏥',
            self::Dental => '🦷',
            self::Physiotherapy => '🏋️',
            self::Nutrition => '🥗',
            self::Pediatrics => '👶',
            self::Cardiology => '❤️',
            self::Dermatology => '🧴',
            self::Gynecology => '🌸',
            self::Ophthalmology => '👁️',
            self::Psychiatry => '🧠',
            self::Other => '⚕️',
        };
    }

    public function isDental(): bool
    {
        return $this === self::Dental;
    }

    public function isPhysio(): bool
    {
        return $this === self::Physiotherapy;
    }

    public function isNutrition(): bool
    {
        return $this === self::Nutrition;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->icon().' '.$case->label()])
            ->all();
    }

    /**
     * Whether this specialty has dedicated sidebar tools.
     */
    public function hasSpecialtyTools(): bool
    {
        return in_array($this, [self::Dental, self::Physiotherapy, self::Nutrition]);
    }

    /**
     * Returns sidebar tool links for this specialty.
     * Each item: ['label', 'route_name', 'route_params', 'icon', 'active_route_pattern'].
     *
     * @return array<int, array<string, mixed>>
     */
    public function sidebarTools(): array
    {
        return match ($this) {
            self::Dental => [
                [
                    'label' => 'خريطة الأسنان',
                    'route_name' => 'patients.index',
                    'route_params' => ['dental' => 1],
                    'icon' => '🦷',
                    'active_route_pattern' => 'dental.*',
                ],
                [
                    'label' => 'تقويم الأسنان',
                    'route_name' => 'ortho.dashboard',
                    'icon' => '😬',
                    'active_route_pattern' => 'ortho.*',
                ],
            ],
            self::Physiotherapy => [
                [
                    'label' => 'جلسات العلاج الطبيعي',
                    'route_name' => 'patients.index',
                    'route_params' => ['physio' => 1],
                    'icon' => '🏋️',
                    'active_route_pattern' => 'physio.*',
                ],
            ],
            self::Nutrition => [
                [
                    'label' => 'جلسات التغذية',
                    'route_name' => 'patients.index',
                    'route_params' => ['nutrition' => 1],
                    'icon' => '🥗',
                    'active_route_pattern' => 'nutrition.*',
                ],
            ],
            default => [],
        };
    }

    /**
     * Returns quick action cards shown in the dashboard specialty banner.
     *
     * @return array<int, array<string, string>>
     */
    public function dashboardQuickActions(): array
    {
        return match ($this) {
            self::Dental => [
                ['label' => 'لوحة تقويم الأسنان', 'route' => 'ortho.dashboard', 'icon' => '😬'],
                ['label' => 'فتح خريطة أسنان مريض', 'route' => 'patients.index', 'icon' => '🦷'],
                ['label' => 'عرض كل المرضى', 'route' => 'patients.index', 'icon' => '👥'],
            ],
            self::Physiotherapy => [
                ['label' => 'بدء جلسة علاج طبيعي', 'route' => 'patients.index', 'icon' => '🏋️'],
                ['label' => 'عرض كل المرضى', 'route' => 'patients.index', 'icon' => '👥'],
            ],
            self::Nutrition => [
                ['label' => 'بدء جلسة تغذية', 'route' => 'patients.index', 'icon' => '🥗'],
                ['label' => 'عرض كل المرضى', 'route' => 'patients.index', 'icon' => '👥'],
            ],
            default => [],
        };
    }
}
