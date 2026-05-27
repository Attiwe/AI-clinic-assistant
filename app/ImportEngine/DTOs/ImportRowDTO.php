<?php

namespace App\ImportEngine\DTOs;

readonly class ImportRowDTO
{
    /**
     * @param  array<string, mixed>  $rawData  Original row data from spreadsheet
     * @param  array<array{type: string, value: string}>  $conditions  Diseases and allergies
     */
    public function __construct(
        public int $rowNumber,
        public string $name,
        public string $phone,
        public ?int $age = null,
        public ?string $birthDate = null,
        public ?string $gender = null,
        public ?string $bloodType = null,
        public ?string $nationalId = null,
        public ?string $address = null,
        public ?string $notes = null,
        public array $conditions = [],
        public array $rawData = [],
    ) {}

    /**
     * Convert to PatientDTO-compatible array for creating patients.
     *
     * @return array<string, mixed>
     */
    public function toPatientArray(int $doctorId): array
    {
        return [
            'doctor_id' => $doctorId,
            'name' => $this->name,
            'phone' => $this->phone,
            'age' => $this->age,
            'birth_date' => $this->birthDate,
            'gender' => $this->gender,
            'blood_type' => $this->bloodType,
            'national_id' => $this->nationalId,
            'address' => $this->address,
            'notes' => $this->notes,
            'conditions' => $this->conditions,
        ];
    }
}
