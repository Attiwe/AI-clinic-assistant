<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'name' => fake('ar_SA')->name(),
            'phone' => '01150629726',
            'age' => fake()->numberBetween(1, 80),
            'gender' => fake()->randomElement(['male', 'female']),
            'blood_type' => fake()->randomElement(['A+', 'A-', 'B+', 'O+', 'O-']),
            'address' => fake('ar_SA')->address(),
            'last_visit_date' => fake()->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'is_flagged' => fake()->boolean(10),
        ];
    }
}
