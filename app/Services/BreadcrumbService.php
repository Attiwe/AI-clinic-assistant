<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\ClinicMedicine;
use App\Models\ClinicSale;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Radiology;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class BreadcrumbService
{
    /**
     * Generate the breadcrumb items for the current request or custom items.
     */
    public function generate(?array $customItems = null): array
    {
        // 1. If explicit custom items were provided, format and return them
        if (! empty($customItems)) {
            return $this->formatItems($customItems);
        }

        $routeName = Route::currentRouteName();

        // 2. On dashboard or missing route name, return empty (dashboard is root)
        if (! $routeName || $routeName === 'dashboard') {
            return [];
        }

        // 3. Base Dashboard root item
        $items = [
            [
                'label' => 'لوحة التحكم',
                'url' => route('dashboard'),
                'icon' => 'home',
            ],
        ];

        // 4. Resolve module breadcrumbs
        $moduleItems = $this->resolveModuleBreadcrumbs($routeName);

        if (! empty($moduleItems)) {
            $items = array_merge($items, $moduleItems);
        } else {
            // Intelligent fallback based on route naming conventions
            $items = array_merge($items, $this->resolveFallbackBreadcrumbs($routeName));
        }

        return $this->formatItems($items);
    }

    /**
     * Resolve module-specific breadcrumbs for known application routes.
     */
    protected function resolveModuleBreadcrumbs(string $routeName): array
    {
        // ── Patients (المرضى) ──
        if (str_starts_with($routeName, 'patients.')) {
            $items = [
                ['label' => 'المرضى', 'url' => route('patients.index')],
            ];

            if ($routeName === 'patients.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'patients.create') {
                $items[] = ['label' => 'إضافة مريض جديد', 'url' => null];

                return $items;
            }

            if (str_starts_with($routeName, 'patients.import')) {
                $items[] = ['label' => 'استيراد سجلات المرضى', 'url' => null];

                return $items;
            }

            if ($routeName === 'patients.export-csv' || $routeName === 'patients.export-pdf') {
                $items[] = ['label' => 'تصدير البيانات', 'url' => null];

                return $items;
            }

            $patient = $this->resolveModel('patient', Patient::class);
            $patientName = $patient?->name ?? 'ملف المريض';

            if ($routeName === 'patients.show') {
                $items[] = ['label' => $patientName, 'url' => null];

                return $items;
            }

            if ($routeName === 'patients.edit') {
                $items[] = ['label' => $patientName, 'url' => $patient ? route('patients.show', $patient) : null];
                $items[] = ['label' => 'تعديل البيانات', 'url' => null];

                return $items;
            }

            if (str_starts_with($routeName, 'patients.predictive-risk.')) {
                $items[] = ['label' => $patientName, 'url' => $patient ? route('patients.show', $patient) : null];
                $items[] = ['label' => 'الاستشراف والتحليل الطبي', 'url' => null];

                return $items;
            }

            $items[] = ['label' => $patientName, 'url' => null];

            return $items;
        }

        // ── Appointments (المواعيد) ──
        if (str_starts_with($routeName, 'appointments.')) {
            $items = [
                ['label' => 'المواعيد والكشوفات', 'url' => route('appointments.index')],
            ];

            if ($routeName === 'appointments.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'appointments.create') {
                $items[] = ['label' => 'حجز موعد جديد', 'url' => null];

                return $items;
            }

            if ($routeName === 'appointments.available-slots') {
                $items[] = ['label' => 'الأوقات المتاحة', 'url' => null];

                return $items;
            }

            if ($routeName === 'appointments.show') {
                $appointment = $this->resolveModel('appointment', Appointment::class);
                $patient = $appointment?->patient;
                $label = $patient ? 'كشف: '.$patient->name : 'تفاصيل الموعد والروشتة';
                $items[] = ['label' => $label, 'url' => null];

                return $items;
            }

            if ($routeName === 'appointments.edit') {
                $appointment = $this->resolveModel('appointment', Appointment::class);
                if ($appointment) {
                    $items[] = ['label' => 'تفاصيل الموعد', 'url' => route('appointments.show', $appointment)];
                }
                $items[] = ['label' => 'تعديل الموعد', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Follow-ups (المتابعات) ──
        if (str_starts_with($routeName, 'follow-ups.')) {
            $items = [
                ['label' => 'المتابعات الذكية', 'url' => route('follow-ups.index')],
            ];

            if ($routeName === 'follow-ups.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'follow-ups.show') {
                $followUp = $this->resolveModel('follow_up', FollowUp::class);
                $patient = $followUp?->patient;
                $items[] = ['label' => $patient ? 'متابعة: '.$patient->name : 'تفاصيل المتابعة', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Radiologies (الأشعة والتحاليل) ──
        if (str_starts_with($routeName, 'radiologies.')) {
            // Patient-specific radiology index or create
            $patient = $this->resolveModel('patient', Patient::class);
            if ($patient) {
                $items = [
                    ['label' => 'المرضى', 'url' => route('patients.index')],
                    ['label' => $patient->name, 'url' => route('patients.show', $patient)],
                ];

                if ($routeName === 'radiologies.create') {
                    $items[] = ['label' => 'إضافة فحص طبي جديد', 'url' => null];

                    return $items;
                }

                $items[] = ['label' => 'الفحوصات والتقارير الطبية', 'url' => null];

                return $items;
            }

            $items = [
                ['label' => 'التحاليل والأشعة الطبية', 'url' => route('radiologies.global-index')],
            ];

            if ($routeName === 'radiologies.global-index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'radiologies.show') {
                $rad = $this->resolveModel('radiology', Radiology::class);
                $items[] = ['label' => $rad?->title ?? 'تفاصيل الفحص', 'url' => null];

                return $items;
            }

            if ($routeName === 'radiologies.edit') {
                $rad = $this->resolveModel('radiology', Radiology::class);
                if ($rad) {
                    $items[] = ['label' => $rad->title, 'url' => route('radiologies.show', $rad)];
                }
                $items[] = ['label' => 'تعديل الفحص', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Physiotherapy Sessions (العلاج الطبيعي) ──
        if (str_starts_with($routeName, 'physio.sessions.')) {
            $patient = $this->resolveModel('patient', Patient::class);

            if ($patient && $routeName === 'physio.sessions.index') {
                return [
                    ['label' => 'المرضى', 'url' => route('patients.index')],
                    ['label' => $patient->name, 'url' => route('patients.show', $patient)],
                    ['label' => 'تاريخ جلسات العلاج الطبيعي', 'url' => null],
                ];
            }

            $items = [
                ['label' => 'جلسات العلاج الطبيعي', 'url' => route('physio.sessions.global-index')],
            ];

            if ($routeName === 'physio.sessions.global-index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'physio.sessions.create') {
                $items[] = ['label' => 'بدء جلسة جديدة', 'url' => null];

                return $items;
            }

            if ($routeName === 'physio.sessions.show') {
                $items[] = ['label' => 'تفاصيل الجلسة', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Nutrition Sessions (جلسات التغذية) ──
        if (str_starts_with($routeName, 'nutrition.sessions.')) {
            $patient = $this->resolveModel('patient', Patient::class);
            $items = [
                ['label' => 'المرضى', 'url' => route('patients.index')],
            ];

            if ($patient) {
                $items[] = ['label' => $patient->name, 'url' => route('patients.show', $patient)];
            }

            if ($routeName === 'nutrition.sessions.create') {
                $items[] = ['label' => 'بدء جلسة تغذية جديدة', 'url' => null];

                return $items;
            }

            if ($routeName === 'nutrition.sessions.show') {
                $items[] = ['label' => 'تفاصيل جلسة التغذية', 'url' => null];

                return $items;
            }

            $items[] = ['label' => 'جلسات التغذية العلاجية', 'url' => null];

            return $items;
        }

        // ── Dental Chart (خريطة الأسنان) ──
        if ($routeName === 'dental.chart') {
            $patient = $this->resolveModel('patient', Patient::class);
            $items = [
                ['label' => 'المرضى', 'url' => route('patients.index')],
            ];
            if ($patient) {
                $items[] = ['label' => $patient->name, 'url' => route('patients.show', $patient)];
            }
            $items[] = ['label' => 'خريطة الأسنان التفاعلية', 'url' => null];

            return $items;
        }

        // ── Oncology (طب الأورام) ──
        if (str_starts_with($routeName, 'oncology.')) {
            $items = [
                ['label' => 'طب الأورام', 'url' => route('oncology.dashboard')],
            ];

            if ($routeName === 'oncology.dashboard') {
                $items[0]['url'] = null;

                return $items;
            }

            if (str_starts_with($routeName, 'oncology.protocols.')) {
                $items[] = ['label' => 'بروتوكولات العلاج', 'url' => null];

                return $items;
            }

            if (str_starts_with($routeName, 'oncology.thresholds.')) {
                $items[] = ['label' => 'عتبات التنبيه المخبرية', 'url' => null];

                return $items;
            }

            $patient = $this->resolveModel('patient', Patient::class);
            if ($patient) {
                $items[] = [
                    'label' => $patient->name,
                    'url' => $routeName === 'oncology.patients.show' ? null : route('oncology.patients.show', $patient),
                ];
            }

            if ($routeName === 'oncology.patients.report') {
                $items[] = ['label' => 'تقرير لجنة الأورام', 'url' => null];
            } elseif ($routeName === 'oncology.treatments.cycles.readiness') {
                $items[] = ['label' => 'جاهزية الدورة العلاجية', 'url' => null];
            }

            return $items;
        }

        // ── Orthodontics (تقويم الأسنان) ──
        if (str_starts_with($routeName, 'ortho.')) {
            $items = [
                ['label' => 'تقويم الأسنان', 'url' => route('ortho.dashboard')],
            ];

            if ($routeName === 'ortho.dashboard') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'ortho.cases.create') {
                $items[] = ['label' => 'بدء حالة تقويم جديدة', 'url' => null];

                return $items;
            }

            if ($routeName === 'ortho.cases.show') {
                $items[] = ['label' => 'متابعة حالة التقويم', 'url' => null];

                return $items;
            }

            if (str_starts_with($routeName, 'ortho.sessions.')) {
                $items[] = ['label' => 'جلسات التقويم', 'url' => null];

                return $items;
            }

            if (str_starts_with($routeName, 'ortho.photos.')) {
                $items[] = ['label' => 'صور وسجلات الحالة', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Medication Schedules (جداول الأدوية) ──
        if (str_starts_with($routeName, 'medication-schedules.')) {
            $patient = $this->resolveModel('patient', Patient::class);
            $items = [
                ['label' => 'المرضى', 'url' => route('patients.index')],
            ];
            if ($patient) {
                $items[] = ['label' => $patient->name, 'url' => route('patients.show', $patient)];
            }
            $items[] = ['label' => 'جداول الأدوية والتذكيرات', 'url' => null];

            return $items;
        }

        // ── Clinic Medicines (أدوية ومخزون العيادة) ──
        if (str_starts_with($routeName, 'clinic-medicines.')) {
            $items = [
                ['label' => 'أدوية ومخزون العيادة', 'url' => route('clinic-medicines.index')],
            ];

            if ($routeName === 'clinic-medicines.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'clinic-medicines.create') {
                $items[] = ['label' => 'إضافة دواء جديد', 'url' => null];

                return $items;
            }

            if ($routeName === 'clinic-medicines.edit') {
                $med = $this->resolveModel('clinic_medicine', ClinicMedicine::class);
                $items[] = ['label' => $med?->name ? 'تعديل: '.$med->name : 'تعديل بيانات دواء', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Clinic Sales (مبيعات العيادة) ──
        if (str_starts_with($routeName, 'clinic-sales.')) {
            $items = [
                ['label' => 'مبيعات وفواتير العيادة', 'url' => route('clinic-sales.index')],
            ];

            if ($routeName === 'clinic-sales.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'clinic-sales.create') {
                $items[] = ['label' => 'تسجيل عملية بيع جديدة', 'url' => null];

                return $items;
            }

            if ($routeName === 'clinic-sales.show') {
                $sale = $this->resolveModel('clinic_sale', ClinicSale::class);
                $items[] = ['label' => $sale ? 'فاتورة رقم #'.$sale->id : 'تفاصيل الفاتورة', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Staff Management (الموظفين) ──
        if (str_starts_with($routeName, 'staff.')) {
            $items = [
                ['label' => 'فريق العمل والموظفين', 'url' => route('staff.index')],
            ];

            if ($routeName === 'staff.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'staff.create') {
                $items[] = ['label' => 'إضافة موظف جديد', 'url' => null];

                return $items;
            }

            if ($routeName === 'staff.edit') {
                $staff = $this->resolveModel('staff', Staff::class);
                $items[] = ['label' => $staff?->name ? 'تعديل: '.$staff->name : 'تعديل بيانات الموظف', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Branches (الفروع) ──
        if (str_starts_with($routeName, 'branches.')) {
            $items = [
                ['label' => 'الفروع والعيادات', 'url' => route('branches.index')],
            ];

            if ($routeName === 'branches.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'branches.create') {
                $items[] = ['label' => 'إضافة فرع جديد', 'url' => null];

                return $items;
            }

            if ($routeName === 'branches.edit') {
                $branch = $this->resolveModel('branch', Branch::class);
                $items[] = ['label' => $branch?->name ? 'تعديل: '.$branch->name : 'تعديل بيانات الفرع', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Settings (الإعدادات) ──
        if (str_starts_with($routeName, 'settings.')) {
            $items = [
                ['label' => 'الإعدادات العامة', 'url' => route('settings.edit')],
            ];

            if ($routeName === 'settings.edit') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'settings.password.edit') {
                $items[] = ['label' => 'تغيير كلمة المرور والأمان', 'url' => null];

                return $items;
            }

            if (str_starts_with($routeName, 'settings.pharmacies.')) {
                $items[] = ['label' => 'الصيدليات المرتبطة', 'url' => null];

                return $items;
            }

            if (str_starts_with($routeName, 'settings.service-providers.')) {
                $items[] = ['label' => 'مراكز التحاليل والخدمات المرتبطة', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Subscription (الاشتراك) ──
        if (str_starts_with($routeName, 'subscription.')) {
            return [
                ['label' => 'باقة الاشتراك والترقية', 'url' => null],
            ];
        }

        // ── Accounting & Finance (الحسابات والمالية) ──
        if (str_starts_with($routeName, 'accounting.')) {
            $items = [
                ['label' => 'الحسابات والمالية', 'url' => route('accounting.dashboard')],
            ];

            if ($routeName === 'accounting.dashboard') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'accounting.transactions') {
                $items[] = ['label' => 'سجل المعاملات والقيود', 'url' => null];

                return $items;
            }

            if ($routeName === 'accounting.report-pdf') {
                $items[] = ['label' => 'التقرير المالي المفصل', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Expenses (المصروفات) ──
        if (str_starts_with($routeName, 'expenses.')) {
            $items = [
                ['label' => 'المصروفات والنفقات', 'url' => route('expenses.index')],
            ];

            if ($routeName === 'expenses.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'expenses.create') {
                $items[] = ['label' => 'تسجيل مصروف جديد', 'url' => null];

                return $items;
            }

            if ($routeName === 'expenses.edit') {
                $items[] = ['label' => 'تعديل بيانات المصروف', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Cash Register (الخزينة) ──
        if (str_starts_with($routeName, 'cash-register.')) {
            $items = [
                ['label' => 'الخزينة والعهدة', 'url' => route('cash-register.index')],
            ];

            if ($routeName === 'cash-register.index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'cash-register.today') {
                $items[] = ['label' => 'إقفال وتقرير خزينة اليوم', 'url' => null];

                return $items;
            }

            return $items;
        }

        // ── Notifications (الإشعارات) ──
        if (str_starts_with($routeName, 'notifications.')) {
            return [
                ['label' => 'مركز الإشعارات والتنبيهات', 'url' => null],
            ];
        }

        // ── Medical Requests (الطلبات الطبية) ──
        if (str_starts_with($routeName, 'medical-requests.')) {
            $items = [
                ['label' => 'الطلبات الطبية المشتركة', 'url' => route('medical-requests.global-index')],
            ];

            if ($routeName === 'medical-requests.global-index') {
                $items[0]['url'] = null;

                return $items;
            }

            if ($routeName === 'medical-requests.create-global') {
                $items[] = ['label' => 'طلب طبي جديد', 'url' => null];

                return $items;
            }

            return $items;
        }

        return [];
    }

    /**
     * Intelligent fallback for routes not explicitly covered in mapping.
     */
    protected function resolveFallbackBreadcrumbs(string $routeName): array
    {
        $parts = explode('.', $routeName);
        $items = [];

        $dictionary = [
            'index' => 'القائمة الرئيسية',
            'create' => 'إضافة جديد',
            'edit' => 'تعديل',
            'show' => 'عرض التفاصيل',
            'patients' => 'المرضى',
            'appointments' => 'المواعيد',
            'settings' => 'الإعدادات',
            'reports' => 'التقارير',
            'branches' => 'الفروع',
            'staff' => 'الموظفين',
            'subscriptions' => 'الاشتراكات',
            'notifications' => 'الإشعارات',
            'accounting' => 'الحسابات',
        ];

        $currentPrefix = '';
        $count = count($parts);

        foreach ($parts as $index => $part) {
            $currentPrefix = $currentPrefix ? "{$currentPrefix}.{$part}" : $part;
            $isLast = ($index === $count - 1);

            $label = $dictionary[$part] ?? ucfirst(str_replace(['-', '_'], ' ', $part));
            $url = null;

            if (! $isLast && Route::has("{$currentPrefix}.index")) {
                $url = route("{$currentPrefix}.index");
            }

            $items[] = [
                'label' => $label,
                'url' => $url,
            ];
        }

        return $items;
    }

    /**
     * Safely resolve an Eloquent model or model ID from the current route parameters.
     *
     * @template T of Model
     *
     * @param  class-string<T>|null  $modelClass
     * @return T|null
     */
    protected function resolveModel(string $parameterName, ?string $modelClass = null): ?Model
    {
        $param = request()->route($parameterName);

        if ($param instanceof Model) {
            return $param;
        }

        if (is_numeric($param) && $modelClass && class_exists($modelClass)) {
            return $modelClass::find($param);
        }

        return null;
    }

    /**
     * Standardize breadcrumb items into consistent format.
     */
    protected function formatItems(array $items): array
    {
        $formatted = [];
        $total = count($items);

        foreach ($items as $index => $item) {
            if (is_string($item)) {
                $formatted[] = [
                    'label' => $item,
                    'url' => null,
                    'icon' => null,
                    'is_current' => ($index === $total - 1),
                ];

                continue;
            }

            $isCurrent = ($index === $total - 1) || empty($item['url']);

            $formatted[] = [
                'label' => $item['label'] ?? '',
                'url' => $isCurrent ? null : ($item['url'] ?? null),
                'icon' => $item['icon'] ?? null,
                'is_current' => $isCurrent,
            ];
        }

        return $formatted;
    }
}
