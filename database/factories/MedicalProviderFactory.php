<?php

namespace Database\Factories;

use App\Enums\ProviderType;
use App\Models\MedicalProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MedicalProvider>
 */
class MedicalProviderFactory extends Factory
{
    protected $model = MedicalProvider::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),
            'name' => fake()->company().' الطبية',
            'name_en' => fake()->company().' Medical',
            'type' => fake()->randomElement(ProviderType::cases()),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'license_number' => 'LIC-'.fake()->numerify('######'),
            'description' => fake()->sentence(10),
            'is_active' => true,
            'is_verified' => true,
            'verified_at' => now(),
            'contact_person' => fake()->name(),
            'contact_phone' => fake()->phoneNumber(),
        ];
    }

    public function radiology(): static
    {
        return $this->state(fn () => ['type' => ProviderType::RadiologyCenter]);
    }

    public function laboratory(): static
    {
        return $this->state(fn () => ['type' => ProviderType::Laboratory]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'is_verified' => false,
            'verified_at' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
