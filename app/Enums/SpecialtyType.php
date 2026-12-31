<?php

namespace App\Enums;

enum SpecialtyType: string
{
    case General = 'general';
    case Dental = 'dental';
    case Physiotherapy = 'physiotherapy';
    case Nutrition = 'nutrition';
    case Pediatrics = 'pediatrics';
    case Oncology = 'oncology';
    case Dermatology = 'dermatology';
    case Gynecology = 'gynecology';
    case Ophthalmology = 'ophthalmology';
    case Psychiatry = 'psychiatry';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::General => 'عيادة عامة',
            self::Oncology => 'الأورام',
            self::Dental => 'طب الأسنان',
            self::Physiotherapy => 'العلاج الطبيعي',
            self::Nutrition => 'تغذية علاجية',
            self::Pediatrics => 'طب الأطفال',
            self::Dermatology => 'أمراض الجلدية',
            self::Gynecology => 'النساء والتوليد',
            self::Ophthalmology => 'طب العيون',
            self::Psychiatry => 'الطب النفسي',
            self::Other => 'تخصص آخر',
        };
    }

    public function icon(string $class = 'w-5 h-5'): string
    {
        $attrs = 'class="'.e($class).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

        return match ($this) {
            self::General => '<svg '.$attrs.'><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M12 7v4m-2-2h4m-4 12v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5" /></svg>',

            self::Dental => '<svg '.$attrs.'><path d="M7 4C5.5 4 4 5.5 4 8c0 3.5 1.5 8 3 12 1 2.5 3 2.5 3.5 0 .5-2.5 1-5 1.5-5s1 2.5 1.5 5c.5 2.5 2.5 2.5 3.5 0 1.5-4 3-8.5 3-12 0-2.5-1.5-4-3-4-2 0-3 1.5-4.5 1.5S9 4 7 4z" /></svg>',

            self::Physiotherapy => '<svg '.$attrs.'><circle cx="12" cy="4.5" r="2" /><path d="m9 21 2-6-3.5-2.5 3-4.5 4 2.5 3.5 1M11 15l-4.5 3.5M14.5 10.5 13 15l4.5 3" /></svg>',

            self::Nutrition => '<svg '.$attrs.'><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" /><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" /></svg>',

            self::Pediatrics => '<svg '.$attrs.'><path d="M9 12h.01M15 12h.01M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5" /><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1" /></svg>',

            self::Oncology => '<svg '.$attrs.'><path d="M12 3a4.2 4.2 0 0 0-3.2 6.9L16.5 21M12 3a4.2 4.2 0 0 1 3.2 6.9L7.5 21" /></svg>',

            self::Dermatology => '<svg '.$attrs.'><path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7Z" /></svg>',

            self::Gynecology => '<svg '.$attrs.'><circle cx="12" cy="8.5" r="5" /><path d="M12 13.5V21M9 18h6" /></svg>',

            self::Ophthalmology => '<svg '.$attrs.'><path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0Z" /><circle cx="12" cy="12" r="3" /></svg>',

            self::Psychiatry => '<svg '.$attrs.'><path d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z" /><path d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z" /><path d="M12 5v13M9.5 11.5a2 2 0 0 0 2.5-1 2 2 0 0 0 2.5 1" /></svg>',

            self::Other => '<svg '.$attrs.'><path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2Z" /></svg>',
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

    public function isOncology(): bool
    {
        return $this === self::Oncology;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }

    /**
     * Whether this specialty has dedicated sidebar tools.
     */
    public function hasSpecialtyTools(): bool
    {
        return in_array($this, [self::Dental, self::Physiotherapy, self::Nutrition, self::Oncology]);
    }

    /**
     * Returns sidebar tool links for this specialty.
     * Each item: ['label', 'route_name', 'route_params', 'icon', 'active_route_pattern'].
     *
     * @return array<int, array<string, mixed>>
     */
    public function sidebarTools(): array
    {
        $orthoIcon = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="8" rx="3" /><path d="M3 12h18M8 8v8M12 8v8M16 8v8" /></svg>';
        $protocolIcon = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4" /></svg>';
        $alertIcon = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" /></svg>';

        return match ($this) {
            self::Dental => [
                [
                    'label' => 'خريطة الأسنان',
                    'route_name' => 'patients.index',
                    'route_params' => ['dental' => 1],
                    'icon' => $this->icon(),
                    'active_route_pattern' => 'dental.*',
                ],
                [
                    'label' => 'تقويم الأسنان',
                    'route_name' => 'ortho.dashboard',
                    'icon' => $orthoIcon,
                    'active_route_pattern' => 'ortho.*',
                ],
            ],
            self::Physiotherapy => [
                [
                    'label' => 'جلسات العلاج الطبيعي',
                    'route_name' => 'patients.index',
                    'route_params' => ['physio' => 1],
                    'icon' => $this->icon(),
                    'active_route_pattern' => 'physio.*',
                ],
            ],
            self::Nutrition => [
                [
                    'label' => 'جلسات التغذية',
                    'route_name' => 'patients.index',
                    'route_params' => ['nutrition' => 1],
                    'icon' => $this->icon(),
                    'active_route_pattern' => 'nutrition.*',
                ],
            ],
            self::Oncology => [
                [
                    'label' => 'لوحة طب الأورام',
                    'route_name' => 'oncology.dashboard',
                    'icon' => $this->icon(),
                    'active_route_pattern' => 'oncology.dashboard',
                ],
                [
                    'label' => 'بروتوكولات العلاج',
                    'route_name' => 'oncology.protocols.index',
                    'icon' => $protocolIcon,
                    'active_route_pattern' => 'oncology.protocols.*',
                ],
                [
                    'label' => 'عتبات التنبيه المخبرية',
                    'route_name' => 'oncology.thresholds.index',
                    'icon' => $alertIcon,
                    'active_route_pattern' => 'oncology.thresholds.*',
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
        $orthoIcon = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="8" rx="3" /><path d="M3 12h18M8 8v8M12 8v8M16 8v8" /></svg>';
        $usersIcon = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" /></svg>';
        $protocolIcon = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4" /></svg>';

        return match ($this) {
            self::Dental => [
                ['label' => 'لوحة تقويم الأسنان', 'route' => 'ortho.dashboard', 'icon' => $orthoIcon],
                ['label' => 'فتح خريطة أسنان مريض', 'route' => 'patients.index', 'icon' => $this->icon()],
                ['label' => 'عرض كل المرضى', 'route' => 'patients.index', 'icon' => $usersIcon],
            ],
            self::Physiotherapy => [
                ['label' => 'بدء جلسة علاج طبيعي', 'route' => 'patients.index', 'icon' => $this->icon()],
                ['label' => 'عرض كل المرضى', 'route' => 'patients.index', 'icon' => $usersIcon],
            ],
            self::Nutrition => [
                ['label' => 'بدء جلسة تغذية', 'route' => 'patients.index', 'icon' => $this->icon()],
                ['label' => 'عرض كل المرضى', 'route' => 'patients.index', 'icon' => $usersIcon],
            ],
            self::Oncology => [
                ['label' => 'لوحة طب الأورام', 'route' => 'oncology.dashboard', 'icon' => $this->icon()],
                ['label' => 'بروتوكولات العلاج', 'route' => 'oncology.protocols.index', 'icon' => $protocolIcon],
                ['label' => 'عرض مرضى العيادة', 'route' => 'patients.index', 'icon' => $usersIcon],
            ],
            default => [],
        };
    }
}
