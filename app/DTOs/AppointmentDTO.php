<?php

namespace App\DTOs;

readonly class AppointmentDTO
{
    public function __construct(
        public int $doctor_id,
        public int $patient_id,
        public string $appointment_date,
        public string $appointment_time,
        public string $type = 'first_visit',
        public ?string $notes = null,
        public ?string $chief_complaint = null,
        public ?int $branch_id = null,
        public bool $allow_override = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            doctor_id: $data['doctor_id'] ?? current_actor_doctor_id(),
            patient_id: $data['patient_id'],
            appointment_date: $data['appointment_date'],
            appointment_time: $data['appointment_time'],
            type: $data['type'] ?? 'first_visit',
            notes: $data['notes'] ?? null,
            chief_complaint: $data['chief_complaint'] ?? null,
            branch_id: $data['branch_id'] ?? current_branch_id(),
            allow_override: (bool) ($data['allow_override'] ?? false),
        );
    }
}
