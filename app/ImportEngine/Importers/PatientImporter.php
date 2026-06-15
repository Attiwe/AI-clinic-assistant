<?php

namespace App\ImportEngine\Importers;

use App\DTOs\PatientDTO;
use App\ImportEngine\DTOs\ImportConfigDTO;
use App\ImportEngine\DTOs\ImportRowDTO;
use App\Models\Patient;
use App\Models\PatientImport;
use App\Services\PatientService;
use Illuminate\Support\Facades\Log;

class PatientImporter
{
    public function __construct(
        public PatientService $patientService
    ) {}

    /**
     * Import a single row DTO.
     *
     * @return array{status: string, patient: ?Patient} Status can be: 'imported', 'updated', 'skipped_duplicate', 'failed'
     */
    public function importRow(ImportRowDTO $row, ImportConfigDTO $config): array
    {
        // Sanitize field values — invalid values are nulled out (not rejected)
        [$row, $sanitizedToExtra] = self::sanitizeRow($row);

        $normalizedPhone = $config->normalizePhones ? self::normalizePhone($row->phone) : $row->phone;
        $nationalId = ! empty($row->nationalId) ? preg_replace('/[^0-9]/', '', $row->nationalId) : null;
        // Only store 14-digit Egyptian national IDs in the dedicated column
        if ($nationalId && strlen($nationalId) !== 14) {
            $sanitizedToExtra['رقم الهوية / القومي (أصلي)'] = $row->nationalId;
            $nationalId = null;
        }

        $patientImport = PatientImport::where('batch_uuid', $config->batchUuid)->first();
        $importId = $patientImport ? $patientImport->id : null;

        // ─────────────────────────────────────────────────────────────────
        // Collect ALL unmapped columns → extra_data (JSON) so NOTHING is lost
        // ─────────────────────────────────────────────────────────────────
        $mappedExcelHeaders = array_filter(array_values($config->columnMapping));
        $unmappedData = [];
        foreach ($row->rawData as $header => $val) {
            if ($val !== null && $val !== '' && ! in_array($header, $mappedExcelHeaders)) {
                $unmappedData[$header] = $val;
            }
        }

        // Merge sanitized-out fields with unmapped columns into extra_data
        $allExtraData = array_merge($sanitizedToExtra, $unmappedData);
        $extraData = ! empty($allExtraData) ? $allExtraData : null;

        // Optionally also append unmapped data to notes (for human readability)
        $rowNotes = $row->notes;
        if ($config->saveUnmappedToNotes && ! empty($unmappedData)) {
            $extraDataText = '';
            foreach ($unmappedData as $header => $val) {
                $extraDataText .= "\n• {$header}: {$val}";
            }
            $rowNotes = ($rowNotes ? $rowNotes."\n" : '').'📌 بيانات إضافية من ملف الاستيراد:'.$extraDataText;
        }

        // Check for duplicates
        $existingPatient = self::findDuplicate($config->doctorId, $normalizedPhone, $nationalId);

        if ($existingPatient) {
            if ($config->duplicateStrategy === 'skip') {
                return [
                    'status' => 'skipped_duplicate',
                    'patient' => $existingPatient,
                ];
            }

            // Otherwise, we update the existing patient
            try {
                // Merge extra_data: preserve old + add new unmapped columns
                $mergedExtraData = array_merge(
                    $existingPatient->extra_data ?? [],
                    $extraData ?? []
                ) ?: null;

                $patientDto = new PatientDTO(
                    doctor_id: $config->doctorId,
                    name: $row->name,
                    phone: $normalizedPhone,
                    age: $row->age,
                    birth_date: $row->birthDate,
                    gender: self::normalizeGender($row->gender),
                    blood_type: $row->bloodType ? strtoupper(trim($row->bloodType)) : null,
                    national_id: $nationalId,
                    address: $row->address ?? '',
                    emergency_contact_name: $existingPatient->emergency_contact_name,
                    emergency_contact_phone: $existingPatient->emergency_contact_phone,
                    notes: $rowNotes ? ($existingPatient->notes ? $existingPatient->notes."\n".$rowNotes : $rowNotes) : $existingPatient->notes,
                    conditions: $row->conditions,
                    medical_info: [],
                    patient_import_id: $importId,
                    extra_data: $mergedExtraData,
                );

                $updatedPatient = $this->patientService->updatePatient($existingPatient, $patientDto);

                return [
                    'status' => 'updated',
                    'patient' => $updatedPatient,
                ];
            } catch (\Exception $e) {
                Log::warning('PatientImporter: failed to update duplicate patient', [
                    'row' => $row->rowNumber,
                    'phone' => $normalizedPhone,
                    'error' => $e->getMessage(),
                ]);

                return [
                    'status' => 'failed',
                    'patient' => null,
                ];
            }
        }

        // Create new patient
        try {
            $patientDto = new PatientDTO(
                doctor_id: $config->doctorId,
                name: $row->name,
                phone: $normalizedPhone,
                age: $row->age,
                birth_date: $row->birthDate,
                gender: self::normalizeGender($row->gender),
                blood_type: $row->bloodType ? strtoupper(trim($row->bloodType)) : null,
                national_id: $nationalId,
                address: $row->address ?? '',
                notes: $rowNotes,
                conditions: $row->conditions,
                medical_info: [],
                patient_import_id: $importId,
                extra_data: $extraData,
            );

            $newPatient = $this->patientService->createPatient($patientDto);

            return [
                'status' => 'imported',
                'patient' => $newPatient,
            ];
        } catch (\Exception $e) {
            Log::warning('PatientImporter: failed to create new patient', [
                'row' => $row->rowNumber,
                'phone' => $normalizedPhone,
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'patient' => null,
            ];
        }
    }

    /**
     * Sanitize a row's field values.
     * Invalid values (bad age, unrecognized blood type, etc.) are nulled out
     * and returned in a separate array to be stored in extra_data.
     *
     * @return array{0: ImportRowDTO, 1: array<string, mixed>}
     */
    public static function sanitizeRow(ImportRowDTO $row): array
    {
        $extra = [];

        // Sanitize age: if not numeric or out of realistic range, null it and keep original
        $age = $row->age;
        if ($age !== null && (! is_numeric($age) || (int) $age < 0 || (int) $age > 150)) {
            $extra['العمر (أصلي)'] = $age;
            $age = null;
        } elseif ($age !== null) {
            $age = (int) $age;
        }

        // Sanitize blood type: keep only recognized values
        $bloodType = $row->bloodType;
        if (! empty($bloodType)) {
            $allowedBloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
            if (! in_array(strtoupper(trim($bloodType)), $allowedBloodTypes)) {
                $extra['فصيلة الدم (أصلية)'] = $bloodType;
                $bloodType = null; // will be stored in extra_data
            }
        }

        // Sanitize birth date: if unrecognizable, null it
        $birthDate = $row->birthDate;
        if (! empty($birthDate)) {
            $timestamp = strtotime(str_replace('/', '-', $birthDate));
            if ($timestamp === false || date('Y', $timestamp) < 1900) {
                $extra['تاريخ الميلاد (أصلي)'] = $birthDate;
                $birthDate = null;
            }
        }

        // Sanitize name: trim whitespace
        $name = trim((string) $row->name);

        // Rebuild the DTO with sanitized values
        $sanitized = new ImportRowDTO(
            rowNumber: $row->rowNumber,
            name: $name,
            phone: $row->phone,
            age: $age,
            birthDate: $birthDate,
            gender: $row->gender,
            bloodType: $bloodType,
            nationalId: $row->nationalId,
            address: $row->address,
            notes: $row->notes,
            conditions: $row->conditions,
            rawData: $row->rawData,
        );

        return [$sanitized, $extra];
    }

    /**
     * Find existing patient with matching phone or national ID.
     */
    public static function findDuplicate(int $doctorId, string $phone, ?string $nationalId = null): ?Patient
    {
        return Patient::where('doctor_id', $doctorId)
            ->where(function ($q) use ($phone, $nationalId) {
                $q->where('phone', $phone);

                if (! empty($nationalId)) {
                    $q->orWhere('national_id', $nationalId);
                }
            })
            ->first();
    }

    /**
     * Normalize phone numbers.
     * For Egyptian numbers: converts to standard 01X format.
     * For international numbers: strips non-digit chars and keeps as-is.
     */
    public static function normalizePhone(string $phone): string
    {
        // Remove all non-digit characters
        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (empty($digits)) {
            return $phone; // Return original if nothing left after cleaning
        }

        // Egyptian: strip country code prefix 002 or 20
        if (str_starts_with($digits, '002') && strlen($digits) >= 12) {
            $digits = substr($digits, 3);
        } elseif (str_starts_with($digits, '20') && strlen($digits) === 12) {
            $digits = substr($digits, 2);
        }

        // Egyptian: add leading 0 if starts with Egyptian carrier codes (10/11/12/15)
        if (strlen($digits) === 10 && (
            str_starts_with($digits, '10') ||
            str_starts_with($digits, '11') ||
            str_starts_with($digits, '12') ||
            str_starts_with($digits, '15')
        )) {
            $digits = '0'.$digits;
        }

        // If still a valid digit string, use it; otherwise fallback to original
        return ! empty($digits) ? $digits : $phone;
    }

    /**
     * Normalize gender text to 'male' or 'female'.
     */
    public static function normalizeGender(?string $gender): ?string
    {
        if (empty($gender)) {
            return null;
        }

        $gender = mb_strtolower(trim($gender));

        if (in_array($gender, ['male', 'ذكر', 'm'])) {
            return 'male';
        }

        if (in_array($gender, ['female', 'أنثى', 'انثى', 'f'])) {
            return 'female';
        }

        return null;
    }
}
