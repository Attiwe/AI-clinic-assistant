<?php

namespace App\ImportEngine\Importers;

use App\DTOs\PatientDTO;
use App\ImportEngine\DTOs\ImportConfigDTO;
use App\ImportEngine\DTOs\ImportRowDTO;
use App\Models\Patient;
use App\Models\PatientImport;
use App\Services\PatientService;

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
        $normalizedPhone = $config->normalizePhones ? self::normalizePhone($row->phone) : $row->phone;
        $nationalId = ! empty($row->nationalId) ? preg_replace('/[^0-9]/', '', $row->nationalId) : null;

        $patientImport = PatientImport::where('batch_uuid', $config->batchUuid)->first();
        $importId = $patientImport ? $patientImport->id : null;

        // Extract all unmapped column values to append to notes so no data is lost
        $rowNotes = $row->notes;
        if ($config->saveUnmappedToNotes) {
            $mappedExcelHeaders = array_filter(array_values($config->columnMapping));
            $extraDataText = '';
            foreach ($row->rawData as $header => $val) {
                if ($val !== null && $val !== '' && ! in_array($header, $mappedExcelHeaders)) {
                    $extraDataText .= "\n• {$header}: {$val}";
                }
            }
            if (! empty($extraDataText)) {
                $rowNotes = ($rowNotes ? $rowNotes."\n" : '').'📌 بيانات إضافية من ملف الاستيراد:'.$extraDataText;
            }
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
                    patient_import_id: $importId
                );

                $updatedPatient = $this->patientService->updatePatient($existingPatient, $patientDto);

                return [
                    'status' => 'updated',
                    'patient' => $updatedPatient,
                ];
            } catch (\Exception $e) {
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
                patient_import_id: $importId
            );

            $newPatient = $this->patientService->createPatient($patientDto);

            return [
                'status' => 'imported',
                'patient' => $newPatient,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'failed',
                'patient' => null,
            ];
        }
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
     * Normalize phone numbers to standard Egyptian format.
     */
    public static function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($phone, '002')) {
            $phone = substr($phone, 3);
        } elseif (str_starts_with($phone, '20') && strlen($phone) > 10) {
            $phone = substr($phone, 1);
        }

        if (strlen($phone) === 10 && (
            str_starts_with($phone, '10') ||
            str_starts_with($phone, '11') ||
            str_starts_with($phone, '12') ||
            str_starts_with($phone, '15')
        )) {
            $phone = '0'.$phone;
        }

        return $phone;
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
