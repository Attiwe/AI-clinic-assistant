<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Pharmacy;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PharmacyFactory extends Factory
{
    protected $model = Pharmacy::class;

    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'name' => 'صيدلية '.fake('ar_SA')->company(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'address' => fake('ar_SA')->address(),
            'phone' => '01'.fake()->numberBetween(0, 2).fake()->numerify('########'),
            'details' => [],
            'remember_token' => Str::random(10),
        ];
    }
}
