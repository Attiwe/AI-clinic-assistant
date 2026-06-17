<?php

namespace Database\Factories;

use App\Enums\ApprovalStatus;
use App\Enums\SpecialtyType;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        return [
            'name' => 'د. '.fake('ar_SA')->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '01'.fake()->numberBetween(0, 2).fake()->numerify('########'),
            'clinic_name' => 'عيادة '.fake('ar_SA')->lastName().' الطبية',
            'clinic_address' => fake('ar_SA')->address(),
            'specialty' => fake()->randomElement(array_column(SpecialtyType::cases(), 'value')),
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
            'pharmacy_enabled' => true,
            'pharmacy_requested' => false,
            'approval_status' => ApprovalStatus::Approved,
            'appointment_duration_minutes' => 25,
            'approved_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the doctor is pending approval.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'approval_status' => ApprovalStatus::Pending,
            'approved_at' => null,
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the doctor is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'approval_status' => ApprovalStatus::Rejected,
            'rejected_at' => now(),
            'rejection_reason' => 'بيانات غير مكتملة',
            'is_active' => false,
        ]);
    }

    /**
     * Set a specific specialty for the doctor.
     */
    public function withSpecialty(SpecialtyType $specialty): static
    {
        return $this->state(fn (array $attributes) => [
            'specialty' => $specialty->value,
        ]);
    }
}
