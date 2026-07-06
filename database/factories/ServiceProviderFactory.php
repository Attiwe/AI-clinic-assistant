<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\ProviderType;
use App\Models\ServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<ServiceProvider>
 */
class ServiceProviderFactory extends Factory
{
    protected $model = ServiceProvider::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'provider_type_id' => ProviderType::inRandomOrder()->first()?->id ?? 1,
            'name' => $this->faker->company().' الطبي',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'license_number' => 'LIC-'.$this->faker->numberBetween(10000, 99999),
            'details' => [],
            'is_active' => true,
        ];
    }
}
