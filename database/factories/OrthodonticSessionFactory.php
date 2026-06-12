<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrthodonticSessionFactory extends Factory
{
    protected $model = OrthodonticSession::class;

    public function definition(): array
    {
        return [
            'orthodontic_case_id' => OrthodonticCase::factory(),
            'doctor_id' => Doctor::factory(),
            'branch_id' => Branch::factory(),
            'appointment_id' => null,
            'session_date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'session_number' => fake()->numberBetween(1, 10),
            'adjustments_made' => fake()->sentence(),
            'doctor_notes' => fake()->paragraph(),
            'next_appointment_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
        ];
    }
}
