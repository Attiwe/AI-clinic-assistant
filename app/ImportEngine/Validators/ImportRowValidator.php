<?php

namespace App\ImportEngine\Validators;

use App\ImportEngine\DTOs\ImportRowDTO;

class ImportRowValidator
{
    /**
     * Validate an ImportRowDTO.
     *
     * @return array<string> List of validation error messages in Arabic
     */
    public static function validate(ImportRowDTO $row): array
    {
        $errors = [];

        // 1. Name validation
        if (empty($row->name)) {
            $errors[] = 'الاسم مطلوب ولا يمكن أن يكون فارغاً.';
        } elseif (mb_strlen($row->name) < 3) {
            $errors[] = 'الاسم يجب أن يكون 3 أحرف على الأقل.';
        } elseif (mb_strlen($row->name) > 255) {
            $errors[] = 'الاسم طويل جداً (الحد الأقصى 255 حرف).';
        }

        // 2. Phone validation
        if (empty($row->phone)) {
            $errors[] = 'رقم الهاتف مطلوب.';
        } else {
            // Clean phone for basic check
            $cleanPhone = preg_replace('/[^0-9]/', '', $row->phone);
            if (strlen($cleanPhone) < 7 || strlen($cleanPhone) > 15) {
                $errors[] = 'رقم الهاتف غير صحيح (يجب أن يكون بين 7 إلى 15 رقماً).';
            }
        }

        // 3. Age validation
        if ($row->age !== null) {
            if (! is_numeric($row->age) || $row->age < 0 || $row->age > 120) {
                $errors[] = 'العمر غير صحيح (يجب أن يكون رقماً بين 0 و 120).';
            }
        }

        // 4. Birth Date validation
        if (! empty($row->birthDate)) {
            $timestamp = strtotime(str_replace('/', '-', $row->birthDate));
            if ($timestamp === false) {
                $errors[] = 'تاريخ الميلاد غير صحيح (صيغة تاريخ غير صالحة).';
            } else {
                $year = date('Y', $timestamp);
                $currentYear = date('Y');
                if ($year < 1900 || $year > $currentYear) {
                    $errors[] = 'سنة الميلاد غير منطقية (يجب أن تكون بين 1900 والسنة الحالية).';
                }
            }
        }

        // 5. Gender validation
        if (! empty($row->gender)) {
            $normalizedGender = mb_strtolower(trim($row->gender));
            $allowedGenders = ['male', 'female', 'ذكر', 'أنثى', 'انثى', 'm', 'f'];
            if (! in_array($normalizedGender, $allowedGenders)) {
                $errors[] = 'الجنس غير صحيح (يجب أن يكون: ذكر، أنثى، male، أو female).';
            }
        }

        // 6. Blood Type validation
        if (! empty($row->bloodType)) {
            $normalizedBlood = strtoupper(trim($row->bloodType));
            $allowedBloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
            if (! in_array($normalizedBlood, $allowedBloodTypes)) {
                $errors[] = 'فصيلة الدم غير صحيحة (يجب أن تكون مثل: A+، O-، AB+، إلخ).';
            }
        }

        // 7. National ID validation
        if (! empty($row->nationalId)) {
            $cleanNationalId = preg_replace('/[^0-9]/', '', $row->nationalId);
            if (strlen($cleanNationalId) !== 14) {
                $errors[] = 'الرقم القومي غير صحيح (يجب أن يكون 14 رقماً).';
            }
        }

        return $errors;
    }
}
