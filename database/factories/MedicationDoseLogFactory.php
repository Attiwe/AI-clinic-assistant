<?php

namespace Database\Factories;

use App\Enums\DoseStatus;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicationDoseLogFactory extends Factory
{
    protected $model = MedicationDoseLog::class;

    public function definition(): array
    {
        $scheduledAt = now()->addHours(fake()->numberBetween(1, 48));

        return [
            'medication_schedule_id' => MedicationSchedule::factory(),
            'scheduled_at' => $scheduledAt,
            'status' => DoseStatus::Pending,
            'actioned_at' => null,
            'snooze_until' => null,
            'skip_reason' => null,
            'notification_channel' => null,
            'unique_key' => fake()->uuid(),
        ];
    }
}
