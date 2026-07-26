<?php

namespace App\Actions\Patients;

use App\DTOs\PatientDTO;
use App\Models\Patient;
use App\Models\PatientMedicalInfo;
use Illuminate\Support\Facades\DB;

class CreatePatientAction
{
    public function execute(PatientDTO $dto): Patient
    {
        return DB::transaction(function () use ($dto) {
            $patient = Patient::create([
                'doctor_id' => $dto->doctor_id,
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

            if (! empty($dto->medical_info)) {
                $medicalData = PatientMedicalInfo::normalizeData($dto->medical_info);
                $patient->medicalInfo()->create(array_merge($medicalData, [
                    'last_updated_by' => $dto->doctor_id,
                ]));
            }

            return $patient->fresh(['conditions', 'medicalInfo']);
        });
    }
}
