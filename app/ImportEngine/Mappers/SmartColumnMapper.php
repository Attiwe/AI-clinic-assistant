<?php

namespace App\ImportEngine\Mappers;

class SmartColumnMapper
{
    /**
     * Predefined mapping rules.
     * Maps system field names to common Arabic/English column headers.
     *
     * @var array<string, array<string>>
     */
    protected static array $mappings = [
        'name' => [
            'الاسم', 'اسم المريض', 'الاسم بالكامل', 'اسم', 'الاسم الثلاثي',
            'name', 'patient name', 'full name', 'full_name', 'patient_name',
        ],
        'phone' => [
            'رقم الهاتف', 'الهاتف', 'رقم الموبايل', 'الموبايل', 'تليفون', 'رقم التليفون', 'الجوال', 'رقم الجوال',
            'phone', 'phone number', 'mobile', 'mobile number', 'phone_number', 'mobile_number', 'tel', 'telephone',
        ],
        'age' => [
            'العمر', 'السن', 'عمر المريض',
            'age', 'patient age', 'patient_age',
        ],
        'birth_date' => [
            'تاريخ الميلاد', 'تاريخ ميلاد', 'ميلاد',
            'birth date', 'birth_date', 'date of birth', 'dob', 'date_of_birth',
        ],
        'gender' => [
            'الجنس', 'النوع', 'ذكر/أنثى', 'ذكر ام انثى',
            'gender', 'sex', 'male/female',
        ],
        'blood_type' => [
            'فصيلة الدم', 'فصيلة دم', 'فصيلة', 'الدم',
            'blood type', 'blood_type', 'blood group', 'blood_group',
        ],
        'national_id' => [
            'الرقم القومي', 'رقم البطاقة', 'الهوية', 'رقم الهوية', 'الرقم الوطني',
            'national id', 'national_id', 'national number', 'national_number', 'ssn', 'id number',
        ],
        'address' => [
            'العنوان', 'عنوان المريض', 'السكن', 'محل الإقامة',
            'address', 'patient address', 'residence',
        ],
        'chronic_diseases' => [
            'الأمراض المزمنة', 'امراض مزمنة', 'الأمراض', 'مرض مزمن', 'تاريخ مرضي',
            'chronic diseases', 'chronic_diseases', 'diseases', 'chronic illness', 'chronic_illness',
        ],
        'allergies' => [
            'الحساسية', 'حساسية', 'أنواع الحساسية',
            'allergies', 'allergy',
        ],
        'notes' => [
            'ملاحظات', 'ملاحظة', 'تفاصيل إضافية', 'الشكوى', 'التفاصيل',
            'notes', 'note', 'remarks', 'details', 'complaint',
        ],
    ];

    /**
     * Map spreadsheet headers to system columns.
     *
     * @param  array<string>  $headers
     * @return array<string, string> Key is system column, value is spreadsheet header
     */
    public static function detect(array $headers): array
    {
        $detected = [];

        foreach (self::$mappings as $systemField => $aliases) {
            foreach ($headers as $header) {
                if (empty($header)) {
                    continue;
                }
                $normalizedHeader = self::normalize($header);

                foreach ($aliases as $alias) {
                    $normalizedAlias = self::normalize($alias);

                    if ($normalizedHeader === $normalizedAlias ||
                        str_contains($normalizedHeader, $normalizedAlias) ||
                        str_contains($normalizedAlias, $normalizedHeader)) {
                        $detected[$systemField] = $header;
                        break 2; // Move to next system field once matched
                    }
                }
            }
        }

        return $detected;
    }

    /**
     * Normalize a string for fuzzy comparison.
     */
    protected static function normalize(string $value): string
    {
        $value = trim($value);
        $value = mb_strtolower($value, 'UTF-8');

        // Remove Arabic diacritics and normalize characters
        $arabicCharacters = ['أ', 'إ', 'آ', 'ة', 'ى'];
        $normalizedCharacters = ['ا', 'ا', 'ا', 'ه', 'ي'];
        $value = str_replace($arabicCharacters, $normalizedCharacters, $value);

        // Remove special characters
        $value = preg_replace('/[_\-\s\(\)\/]+/', '', $value);

        return $value;
    }
}
