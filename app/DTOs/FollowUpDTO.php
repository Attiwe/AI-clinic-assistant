<?php

namespace App\DTOs;

use Carbon\Carbon;

readonly class FollowUpDTO
{
    public function __construct(
        public int $appointment_id,
        public int $patient_id,
        public int $doctor_id,
        public Carbon $scheduled_at
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            appointment_id: $data['appointment_id'],
            patient_id: $data['patient_id'],
            doctor_id: $data['doctor_id'] ?? current_actor_doctor_id(),
            scheduled_at: $data['scheduled_at'] instanceof Carbon ? $data['scheduled_at'] : Carbon::parse($data['scheduled_at'])
        );
    }
}
