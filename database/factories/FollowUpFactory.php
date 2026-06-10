<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class FollowUpFactory extends Factory
{
    protected $model = FollowUp::class;

    public function definition(): array
    {
        return [
            'appointment_id' => Appointment::factory(),
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'scheduled_at' => fake()->dateTimeBetween('now', '+2 weeks'),
            'status' => fake()->randomElement(['pending', 'sent', 'replied']),
            'risk_level' => 'normal',
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function needsReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'replied',
            'patient_reply' => 'أشعر بتحسن الحمد لله',
            'reply_received_at' => now(),
            'requires_doctor_review' => true,
        ]);
    }
}
