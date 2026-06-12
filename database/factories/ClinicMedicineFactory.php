<?php

namespace Database\Factories;

use App\Models\ClinicMedicine;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClinicMedicine>
 */
class ClinicMedicineFactory extends Factory
{
    protected $model = ClinicMedicine::class;

    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'name' => fake()->randomElement(['باراسيتامول', 'أموكسيسيلين', 'إيبوبروفين', 'أوميبرازول', 'ميتفورمين']).' '.fake()->numberBetween(250, 1000).'مجم',
            'barcode' => fake()->optional()->ean13(),
            'description' => fake()->optional()->sentence(),
            'unit' => fake()->randomElement(['علبة', 'شيشة', 'حبة', 'كبسولة', 'أمبول']),
            'purchase_price' => fake()->randomFloat(2, 5, 100),
            'selling_price' => fake()->randomFloat(2, 10, 200),
            'stock_quantity' => fake()->numberBetween(0, 500),
            'low_stock_threshold' => 10,
            'is_active' => true,
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn () => [
            'stock_quantity' => fake()->numberBetween(0, 10),
            'low_stock_threshold' => 10,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock_quantity' => 0]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
