<?php

namespace Database\Factories;

use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Radiology;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Radiology>
 */
class RadiologyFactory extends Factory
{
    protected $model = Radiology::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'type' => fake()->randomElement(RadiologyType::cases()),
            'title' => fake()->randomElement([
                'أشعة صدر أمامية',
                'رنين مغناطيسي للركبة',
                'أشعة مقطعية على المخ',
                'سونار بطن',
                'تحليل صورة دم كاملة',
                'تحليل وظائف كبد',
            ]),
            'body_part' => fake()->randomElement(['الصدر', 'الركبة', 'المخ', 'البطن', null]),
            'radiology_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'result' => fake()->optional(0.7)->paragraph(),
            'notes' => fake()->optional(0.3)->sentence(),
            'status' => fake()->randomElement(RadiologyStatus::cases()),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RadiologyStatus::Pending,
            'result' => null,
        ]);
    }

    public function normal(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RadiologyStatus::Normal,
            'result' => 'النتائج طبيعية ولا توجد أي ملاحظات.',
        ]);
    }

    public function abnormal(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RadiologyStatus::Abnormal,
            'result' => 'تم ملاحظة نتائج غير طبيعية تستلزم متابعة.',
        ]);
    }

    public function forAppointment(Appointment $appointment): static
    {
        return $this->state(fn (array $attributes) => [
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
        ]);
    }
}
