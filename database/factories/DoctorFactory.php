<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DoctorFactory extends Factory
{
    protected $model = \App\Models\Doctor::class;

    public function definition(): array
    {
        return [
            'name' => 'د. ' . fake('ar_SA')->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '01' . fake()->numberBetween(0, 2) . fake()->numerify('########'),
            'clinic_name' => 'عيادة ' . fake('ar_SA')->lastName() . ' الطبية',
            'clinic_address' => fake('ar_SA')->address(),
            'specialty' => fake()->randomElement(['قلب', 'أسنان', 'باطنة', 'عظام', 'أطفال']),
            'subscription_plan' => 'pro',
            'subscription_ends_at' => now()->addMonths(6),
            'working_hours' => [
                'saturday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'sunday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'monday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'tuesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'wednesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'thursday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'friday' => ['open' => null, 'close' => null, 'is_open' => false],
            ],
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }
}
