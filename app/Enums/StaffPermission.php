<?php

namespace App\Enums;

enum StaffPermission: string
{
    // لوحة التحكم
    case DashboardView = 'dashboard.view';

    // المرضى
    case PatientsView = 'patients.view';
    case PatientsCreate = 'patients.create';
    case PatientsEdit = 'patients.edit';
    case PatientsDelete = 'patients.delete';

    // المواعيد
    case AppointmentsView = 'appointments.view';
    case AppointmentsCreate = 'appointments.create';
    case AppointmentsEdit = 'appointments.edit';
    case AppointmentsCancel = 'appointments.cancel';

    // المتابعات
    case FollowUpsView = 'follow_ups.view';
    case FollowUpsManage = 'follow_ups.manage';

    // Patient receptionist inbox
    case ReceptionistInboxView = 'receptionist_inbox.view';
    case ReceptionistInboxManage = 'receptionist_inbox.manage';

    // الروشتات
    case PrescriptionsView = 'prescriptions.view';
    case PrescriptionsManage = 'prescriptions.manage';

    // الأشعة والتحاليل
    case RadiologiesView = 'radiologies.view';
    case RadiologiesManage = 'radiologies.manage';

    // الطلبات الطبية
    case MedicalRequestsView = 'medical_requests.view';
    case MedicalRequestsManage = 'medical_requests.manage';

    // طب الأورام
    case OncologyView = 'oncology.view';
    case OncologyManage = 'oncology.manage';

    // المحاسبة والمالية
    case AccountingView = 'accounting.view';
    case AccountingManage = 'accounting.manage';
    case ExpensesView = 'expenses.view';
    case ExpensesManage = 'expenses.manage';
    case CashRegisterView = 'cash_register.view';
    case CashRegisterManage = 'cash_register.manage';

    // صيدلية العيادة
    case ClinicPharmacyView = 'clinic_pharmacy.view';
    case ClinicPharmacyManage = 'clinic_pharmacy.manage';
    case SalesView = 'sales.view';
    case SalesManage = 'sales.manage';

    // الإعدادات
    case SettingsView = 'settings.view';

    // الإشعارات
    case NotificationsView = 'notifications.view';

    /**
     * Get the Arabic label for this permission.
     */
    public function label(): string
    {
        return match ($this) {
            self::DashboardView => 'عرض لوحة التحكم',
            self::PatientsView => 'عرض المرضى',
            self::PatientsCreate => 'إضافة مرضى',
            self::PatientsEdit => 'تعديل المرضى',
            self::PatientsDelete => 'حذف المرضى',
            self::AppointmentsView => 'عرض المواعيد',
            self::AppointmentsCreate => 'إضافة مواعيد',
            self::AppointmentsEdit => 'تعديل المواعيد',
            self::AppointmentsCancel => 'إلغاء المواعيد',
            self::FollowUpsView => 'عرض المتابعات',
            self::FollowUpsManage => 'إدارة المتابعات',
            self::ReceptionistInboxView => 'عرض محادثات المرضى',
            self::ReceptionistInboxManage => 'الرد على محادثات المرضى',
            self::PrescriptionsView => 'عرض الروشتات',
            self::PrescriptionsManage => 'إدارة الروشتات',
            self::RadiologiesView => 'عرض الأشعة والتحاليل',
            self::RadiologiesManage => 'إدارة الأشعة والتحاليل',
            self::MedicalRequestsView => 'عرض الطلبات الطبية',
            self::MedicalRequestsManage => 'إدارة الطلبات الطبية',
            self::OncologyView => 'عرض ملفات الأورام',
            self::OncologyManage => 'إدارة ملفات وعلاجات الأورام',
            self::AccountingView => 'عرض الحسابات',
            self::AccountingManage => 'إدارة الحسابات',
            self::ExpensesView => 'عرض المصروفات',
            self::ExpensesManage => 'إدارة المصروفات',
            self::CashRegisterView => 'عرض الخزينة',
            self::CashRegisterManage => 'إدارة الخزينة',
            self::ClinicPharmacyView => 'عرض صيدلية العيادة',
            self::ClinicPharmacyManage => 'إدارة صيدلية العيادة',
            self::SalesView => 'عرض المبيعات',
            self::SalesManage => 'إدارة المبيعات',
            self::SettingsView => 'عرض الإعدادات',
            self::NotificationsView => 'عرض الإشعارات',
        };
    }

    /**
     * Get the permission group name in Arabic.
     */
    public function group(): string
    {
        return match (true) {
            str_starts_with($this->value, 'dashboard.') => 'لوحة التحكم',
            str_starts_with($this->value, 'patients.') => 'المرضى',
            str_starts_with($this->value, 'appointments.') => 'المواعيد',
            str_starts_with($this->value, 'follow_ups.') => 'المتابعات',
            str_starts_with($this->value, 'receptionist_inbox.') => 'محادثات المرضى',
            str_starts_with($this->value, 'prescriptions.') => 'الروشتات',
            str_starts_with($this->value, 'radiologies.') => 'الأشعة والتحاليل',
            str_starts_with($this->value, 'medical_requests.') => 'الطلبات الطبية',
            str_starts_with($this->value, 'oncology.') => 'طب الأورام',
            str_starts_with($this->value, 'accounting.') => 'المحاسبة',
            str_starts_with($this->value, 'expenses.') => 'المصروفات',
            str_starts_with($this->value, 'cash_register.') => 'الخزينة',
            str_starts_with($this->value, 'clinic_pharmacy.') => 'صيدلية العيادة',
            str_starts_with($this->value, 'sales.') => 'المبيعات',
            str_starts_with($this->value, 'settings.') => 'الإعدادات',
            str_starts_with($this->value, 'notifications.') => 'الإشعارات',
            default => 'أخرى',
        };
    }

    /**
     * Get the group icon emoji.
     */
    public function groupIcon(): string
    {
        return match (true) {
            str_starts_with($this->value, 'dashboard.') => '🏠',
            str_starts_with($this->value, 'patients.') => '👥',
            str_starts_with($this->value, 'appointments.') => '📅',
            str_starts_with($this->value, 'follow_ups.') => '📋',
            str_starts_with($this->value, 'receptionist_inbox.') => '💬',
            str_starts_with($this->value, 'prescriptions.') => '💊',
            str_starts_with($this->value, 'radiologies.') => '🔬',
            str_starts_with($this->value, 'medical_requests.') => '📝',
            str_starts_with($this->value, 'oncology.') => '🎗️',
            str_starts_with($this->value, 'accounting.') => '💰',
            str_starts_with($this->value, 'expenses.') => '💸',
            str_starts_with($this->value, 'cash_register.') => '🏦',
            str_starts_with($this->value, 'clinic_pharmacy.') => '🏥',
            str_starts_with($this->value, 'sales.') => '🛒',
            str_starts_with($this->value, 'settings.') => '⚙️',
            str_starts_with($this->value, 'notifications.') => '🔔',
            default => '📌',
        };
    }

    /**
     * Get all permissions grouped by their category.
     *
     * @return array<string, array{icon: string, permissions: list<StaffPermission>}>
     */
    public static function grouped(): array
    {
        $groups = [];

        foreach (self::cases() as $permission) {
            $group = $permission->group();
            if (! isset($groups[$group])) {
                $groups[$group] = [
                    'icon' => $permission->groupIcon(),
                    'permissions' => [],
                ];
            }
            $groups[$group]['permissions'][] = $permission;
        }

        return $groups;
    }

    /**
     * Get the permissions for a predefined role template.
     *
     * @return list<string>
     */
    public static function roleTemplate(string $role): array
    {
        return [];
    }

    /**
     * Get available role template names with Arabic labels.
     *
     * @return array<string, string>
     */
    public static function roleTemplates(): array
    {
        return [
            'custom' => '⚙️ مخصص',
        ];
    }
}
