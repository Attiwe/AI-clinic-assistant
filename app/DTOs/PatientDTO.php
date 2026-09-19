<?php

namespace App\DTOs;

readonly class PatientDTO
{
    public function __construct(
        public int $doctor_id,
        public string $name,
        public string $phone,
        public ?int $age = null,
        public ?string $birth_date = null,
        public ?string $gender = null,
        public ?string $blood_type = null,
        public ?string $national_id = null,
        public string $address = '',

        public ?string $emergency_contact_name = null,
        public ?string $emergency_contact_phone = null,
        public ?string $notes = null,
        public ?string $referred_by_doctor = null,
        public array $conditions = [],
        public ?array $medical_info = [],
        public ?int $patient_import_id = null,
        public ?array $extra_data = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            doctor_id: $data['doctor_id'] ?? current_actor_doctor_id(),
            name: $data['name'],
            phone: $data['phone'],
            age: $data['age'] ?? null,
            birth_date: $data['birth_date'] ?? null,
            gender: $data['gender'] ?? null,
            blood_type: $data['blood_type'] ?? null,
            national_id: $data['national_id'] ?? null,
            address: $data['address'] ?? '',

            emergency_contact_name: $data['emergency_contact_name'] ?? null,
            emergency_contact_phone: $data['emergency_contact_phone'] ?? null,
            notes: $data['notes'] ?? null,
            referred_by_doctor: $data['referred_by_doctor'] ?? null,
            conditions: $data['conditions'] ?? [],
            medical_info: $data['medical_info'] ?? [],
            patient_import_id: $data['patient_import_id'] ?? null,
            extra_data: $data['extra_data'] ?? null,
        );
    }
}
