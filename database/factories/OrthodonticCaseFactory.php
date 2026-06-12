<?php

namespace Database\Factories;

use App\Enums\BraceType;
use App\Enums\OrthodonticCaseStatus;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\OrthodonticCase;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrthodonticCaseFactory extends Factory
{
    protected $model = OrthodonticCase::class;

    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'patient_id' => Patient::factory(),
            'branch_id' => Branch::factory(),
            'brace_type' => fake()->randomElement(BraceType::cases()),
            'status' => fake()->randomElement(OrthodonticCaseStatus::cases()),
            'start_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'estimated_duration_months' => fake()->numberBetween(6, 24),
            'total_amount' => 12000.00,
            'paid_amount' => 2000.00,
            'notes' => fake()->sentence(),
        ];
    }
}
