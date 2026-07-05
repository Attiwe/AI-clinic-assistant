<?php

namespace Database\Factories;

use App\Models\MedicalProvider;
use App\Models\ProviderServiceCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProviderServiceCatalog>
 */
class ProviderServiceCatalogFactory extends Factory
{
    protected $model = ProviderServiceCatalog::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider_id' => MedicalProvider::factory(),
            'code' => fake()->unique()->bothify('SRV-####'),
            'name' => fake()->words(3, true),
            'name_en' => fake()->words(3, true),
            'category' => fake()->randomElement(['تحاليل دم', 'أشعة سينية', 'أشعة رنين', 'سونار']),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 50, 2000),
            'currency' => 'EGP',
            'turnaround_hours' => fake()->randomElement([2, 4, 12, 24, 48]),
            'is_active' => true,
        ];
    }
}
