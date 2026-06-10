<?php

namespace Database\Factories;

use App\Enums\SpecialtyType;
use App\Models\Branch;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'name' => fake()->company().' عيادة',
            'address' => fake()->address(),
            'phone' => '01'.fake()->numerify('#########'),
            'logo' => null,
            'specialty' => fake()->randomElement(array_column(SpecialtyType::cases(), 'value')),
            'working_hours' => null,
            'is_active' => true,
            'is_default' => false,
        ];
    }

    /**
     * Mark this branch as the default branch.
     */
    public function default(): static
    {
        return $this->state(['is_default' => true]);
    }

    /**
     * Mark this branch as inactive.
     */
    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }

    /**
     * Mark this branch as a dental specialty branch.
     */
    public function dental(): static
    {
        return $this->state(['specialty' => SpecialtyType::Dental->value]);
    }

    /**
     * Mark this branch as a physiotherapy specialty branch.
     */
    public function physio(): static
    {
        return $this->state(['specialty' => SpecialtyType::Physiotherapy->value]);
    }
}
