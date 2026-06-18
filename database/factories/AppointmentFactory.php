<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'patient_id' => Patient::factory(),
            'appointment_date' => fake()->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            'appointment_time' => fake()->randomElement(['09:00:00', '10:30:00', '11:00:00', '13:00:00', '14:30:00', '16:00:00']),
            'status' => fake()->randomElement(['scheduled', 'completed', 'cancelled']),
            'type' => fake()->randomElement(['first_visit', 'follow_up', 'routine_check']),
            'chief_complaint' => fake()->optional(0.7)->word(),
            'booking_source' => 'dashboard',
        ];
    }
}
