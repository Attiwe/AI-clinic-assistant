<?php

namespace Database\Factories;

use App\Enums\ServiceRequestFileType;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ServiceRequestFile>
 */
class ServiceRequestFileFactory extends Factory
{
    protected $model = ServiceRequestFile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'service_request_id' => ServiceRequest::factory(),
            'uploaded_by_type' => fake()->randomElement(['doctor', 'provider']),
            'uploaded_by_id' => 1,
            'file_path' => 'service-requests/test.pdf',
            'original_name' => 'test.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(1024, 10485760),
            'file_type' => fake()->randomElement(ServiceRequestFileType::cases()),
            'description' => fake()->sentence(),
            'is_final_report' => false,
        ];
    }
}
