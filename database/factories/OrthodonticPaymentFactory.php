<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrthodonticPaymentFactory extends Factory
{
    protected $model = OrthodonticPayment::class;

    public function definition(): array
    {
        return [
            'orthodontic_case_id' => OrthodonticCase::factory(),
            'doctor_id' => Doctor::factory(),
            'branch_id' => Branch::factory(),
            'amount' => 1000.00,
            'payment_date' => fake()->optional(0.8)->dateTimeBetween('-1 month', 'now')?->format('Y-m-d'),
            'due_date' => fake()->dateTimeBetween('-2 months', '+2 months')->format('Y-m-d'),
            'payment_method' => fake()->randomElement(['cash', 'card', 'bank_transfer']),
            'status' => fake()->randomElement(['paid', 'pending']),
            'notes' => fake()->sentence(),
        ];
    }
}
