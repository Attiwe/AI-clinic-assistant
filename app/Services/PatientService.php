<?php

namespace App\Services;

use App\Actions\Patients\CreatePatientAction;
use App\Contracts\Repositories\PatientRepositoryInterface;
use App\DTOs\PatientDTO;
use App\Models\Patient;
use App\Models\PatientMedicalInfo;
use Illuminate\Support\Facades\DB;

class PatientService
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository,
        protected CreatePatientAction $createPatientAction
    ) {}

    public function createPatient(PatientDTO $dto): Patient
    {
        return $this->createPatientAction->execute($dto);
    }

    public function updatePatient(Patient $patient, PatientDTO $dto): Patient
    {
        return DB::transaction(function () use ($patient, $dto) {
            $patient = $this->patientRepository->update($patient, [
                'name' => $dto->name,
                'phone' => $dto->phone,
                'age' => $dto->age,
                'gender' => $dto->gender,
                'blood_type' => $dto->blood_type,
                'national_id' => $dto->national_id,
                'address' => $dto->address,
                'emergency_contact_name' => $dto->emergency_contact_name,
                'emergency_contact_phone' => $dto->emergency_contact_phone,
                'notes' => $dto->notes,
                'referred_by_doctor' => $dto->referred_by_doctor,
                'extra_data' => $dto->extra_data,
            ]);

            // Sync conditions: delete old and insert new
            if (isset($dto->conditions)) {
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
            }

            // Sync medical info
            if (! empty($dto->medical_info)) {
                $medicalData = PatientMedicalInfo::normalizeData($dto->medical_info);

                $patient->medicalInfo()->updateOrCreate(
                    ['patient_id' => $patient->id],
                    array_merge($medicalData, ['last_updated_by' => $dto->doctor_id])
                );
            }

            return $patient->fresh(['conditions', 'medicalInfo']);
        });
    }
}
