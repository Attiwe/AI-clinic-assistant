<?php

namespace App\Services;

use App\Contracts\Repositories\PatientRepositoryInterface;
use App\DTOs\PatientDTO;
use App\Events\PatientFlagged;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class PatientService
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository
    ) {}

    public function createPatient(PatientDTO $dto): Patient
    {
        return DB::transaction(function () use ($dto) {
            $patient = $this->patientRepository->create([
                'doctor_id' => $dto->doctor_id,
                'name' => $dto->name,
                'phone' => $dto->phone,
                'age' => $dto->age,
                'birth_date' => $dto->birth_date,
                'gender' => $dto->gender,
                'blood_type' => $dto->blood_type,
                'national_id' => $dto->national_id,
                'address' => $dto->address,
                'emergency_contact_name' => $dto->emergency_contact_name,
                'emergency_contact_phone' => $dto->emergency_contact_phone,
                'notes' => $dto->notes,
                'patient_import_id' => $dto->patient_import_id,
            ]);

            // Sync conditions
            if (! empty($dto->conditions)) {
                $conditionsData = array_map(fn ($cond) => [
                    'patient_id' => $patient->id,
                    'type' => $cond['type'],
                    'value' => $cond['value'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $dto->conditions);
                $patient->conditions()->insert($conditionsData);
            }

            // Sync medical info
            if (! empty($dto->medical_info)) {
                $patient->medicalInfo()->create(array_merge($dto->medical_info, [
                    'last_updated_by' => $dto->doctor_id,
                ]));
            }

            return $patient->fresh(['conditions', 'medicalInfo']);
        });
    }

    public function updatePatient(Patient $patient, PatientDTO $dto): Patient
    {
        return DB::transaction(function () use ($patient, $dto) {
            $this->patientRepository->update($patient, [
                'name' => $dto->name,
                'phone' => $dto->phone,
                'age' => $dto->age,
                'birth_date' => $dto->birth_date,
                'gender' => $dto->gender,
                'blood_type' => $dto->blood_type,
                'national_id' => $dto->national_id,
                'address' => $dto->address,
                'emergency_contact_name' => $dto->emergency_contact_name,
                'emergency_contact_phone' => $dto->emergency_contact_phone,
                'notes' => $dto->notes,
                'patient_import_id' => $dto->patient_import_id,
            ]);

            // Sync conditions
            $patient->conditions()->delete();
            if (! empty($dto->conditions)) {
                $conditionsData = array_map(fn ($cond) => [
                    'patient_id' => $patient->id,
                    'type' => $cond['type'],
                    'value' => $cond['value'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $dto->conditions);
                $patient->conditions()->insert($conditionsData);
            }

            // Sync medical info
            if (! empty($dto->medical_info)) {
                $patient->medicalInfo()->updateOrCreate(
                    ['patient_id' => $patient->id],
                    array_merge($dto->medical_info, ['last_updated_by' => $dto->doctor_id])
                );
            }

            return $patient->fresh(['conditions', 'medicalInfo']);
        });
    }

    public function flagPatient(Patient $patient, string $reason): Patient
    {
        $patient = $this->patientRepository->update($patient, [
            'is_flagged' => true,
            'flag_reason' => $reason,
        ]);

        event(new PatientFlagged($patient));

        return $patient;
    }

    public function unflagPatient(Patient $patient): Patient
    {
        return $this->patientRepository->update($patient, [
            'is_flagged' => false,
            'flag_reason' => null,
        ]);
    }
}
