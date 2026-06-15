<?php

namespace App\ImportEngine\Validators;

use App\ImportEngine\DTOs\ImportRowDTO;

class ImportRowValidator
{
    /**
     * Hard validation — only blocks import for truly unusable rows.
     * Currently only requires a non-empty name (min 1 char).
     * Everything else (phone, age, national ID…) is imported as-is
     * and sanitized in PatientImporter.
     *
     * @return array<string> List of blocking error messages
     */
    public static function validate(ImportRowDTO $row): array
    {
        $errors = [];

        // Name is the ONLY hard requirement — without it we cannot create a patient record
        if (empty(trim((string) $row->name))) {
            $errors[] = 'الاسم مطلوب ولا يمكن أن يكون فارغاً.';
        } elseif (mb_strlen(trim($row->name)) > 255) {
            $errors[] = 'الاسم طويل جداً (الحد الأقصى 255 حرف).';
        }

        // Phone is required for duplicate detection — but accept any non-empty string.
        // Invalid formats (international, weird separators…) are normalised later.
        if (empty(trim((string) $row->phone))) {
            $errors[] = 'رقم الهاتف مطلوب (يُستخدم للتحقق من التكرار).';
        }

        return $errors;
    }

    /**
     * Soft validation — informational warnings that do NOT block import.
     * Invalid values are silently sanitised (set to null) in PatientImporter.
     *
     * @return array<string>
     */
    public static function warnings(ImportRowDTO $row): array
    {
        $warnings = [];

        // Age
        if ($row->age !== null && (! is_numeric($row->age) || $row->age < 0 || $row->age > 150)) {
            $warnings[] = 'العمر خارج النطاق المتوقع — سيُتجاهل.';
        }

        // Birth date
        if (! empty($row->birthDate)) {
            $timestamp = strtotime(str_replace('/', '-', $row->birthDate));
            if ($timestamp === false) {
                $warnings[] = 'تاريخ الميلاد بصيغة غير معروفة — سيُتجاهل.';
            }
        }

        // Gender (soft)
        if (! empty($row->gender)) {
            $normalizedGender = mb_strtolower(trim($row->gender));
            $allowedGenders = ['male', 'female', 'ذكر', 'أنثى', 'انثى', 'م', 'ذ', 'أ', 'm', 'f'];
            if (! in_array($normalizedGender, $allowedGenders)) {
                $warnings[] = 'قيمة الجنس غير معروفة — سيُحاول التحويل أو يُتجاهل.';
            }
        }

        // Blood type (soft)
        if (! empty($row->bloodType)) {
            $normalizedBlood = strtoupper(trim($row->bloodType));
            $allowedBloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
            if (! in_array($normalizedBlood, $allowedBloodTypes)) {
                $warnings[] = 'فصيلة الدم غير معروفة — ستُخزَّن كما هي.';
            }
        }

        // National ID — not 14 digits means non-Egyptian; stored in extra_data automatically
        if (! empty($row->nationalId)) {
            $cleanId = preg_replace('/[^0-9]/', '', $row->nationalId);
            if (strlen($cleanId) !== 14) {
                $warnings[] = 'الرقم القومي لا يطابق الصيغة المصرية (14 رقم) — سيُخزَّن في البيانات الإضافية.';
            }
        }

        return $warnings;
    }
}
