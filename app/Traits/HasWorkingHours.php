<?php

namespace App\Traits;

use Carbon\Carbon;

trait HasWorkingHours
{
    /**
     * Check if the entity is currently open based on working_hours JSON.
     */
    public function isOpenNow(): bool
    {
        $todayHours = $this->getTodayHours();

        if (! $todayHours || ! ($todayHours['is_open'] ?? false)) {
            return false;
        }

        $now = Carbon::now();
        $open = Carbon::parse($todayHours['open']);
        $close = Carbon::parse($todayHours['close']);

        return $now->between($open, $close);
    }

    /**
     * Get today's working hours.
     *
     * @return array{open: string|null, close: string|null, is_open: bool}|null
     */
    public function getTodayHours(): ?array
    {
        if (! $this->working_hours) {
            return null;
        }

        $dayName = strtolower(Carbon::now()->format('l'));

        return $this->working_hours[$dayName] ?? null;
    }

    /**
     * Transform working hours checkboxes to booleans.
     */
    public static function transformWorkingHours(array $workingHours): array
    {
        foreach ($workingHours as $day => &$hours) {
            $hours['is_open'] = isset($hours['is_open']);
            $hours['open'] = $hours['open'] ?? null;
            $hours['close'] = $hours['close'] ?? null;
        }

        return $workingHours;
    }
}
