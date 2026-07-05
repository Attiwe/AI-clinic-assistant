<?php

namespace Database\Factories;

use App\Enums\ServiceRequestStatus;
use App\Enums\ServiceRequestUrgency;
use App\Models\Doctor;
use App\Models\MedicalProvider;
use App\Models\Patient;
use App\Models\ProviderServiceCatalog;
use App\Models\ServiceRequest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ServiceRequest>
 */
class ServiceRequestFactory extends Factory
{
    protected $model = ServiceRequest::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'request_number' => ServiceRequest::generateRequestNumber(),
            'doctor_id' => Doctor::factory(),
            'patient_id' => Patient::factory(),
            'provider_id' => MedicalProvider::factory(),
            'catalog_item_id' => ProviderServiceCatalog::factory(),
            'type' => fake()->randomElement(['أشعة', 'تحليل']),
            'category' => fake()->word(),
            'title' => fake()->sentence(3),
            'clinical_indication' => fake()->paragraph(),
            'diagnosis' => fake()->paragraph(),
            'notes' => fake()->paragraph(),
            'urgency' => fake()->randomElement(ServiceRequestUrgency::cases()),
            'status' => fake()->randomElement(ServiceRequestStatus::cases()),
            'priority' => 0,
            'scheduled_at' => null,
            'sample_collected_at' => null,
            'started_at' => null,
            'completed_at' => null,
            'rejected_at' => null,
            'cancelled_at' => null,
            'expires_at' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => ServiceRequestStatus::Draft,
        ]);
    }

    public function sent(): static
    {
        return $this->state(fn () => [
            'status' => ServiceRequestStatus::PendingAcceptance,
            'expires_at' => now()->addHours(48),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => ServiceRequestStatus::Completed,
            'completed_at' => now(),
            'provider_report' => fake()->paragraph(),
            'result_summary' => fake()->sentence(),
        ]);
    }
}
