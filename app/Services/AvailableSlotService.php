<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use Carbon\Carbon;

class AvailableSlotService
{
    /**
     * Get formatted slot status for a doctor on a specific date (used in Admin dashboard).
     *
     * @return array{closed: bool, no_working_hours?: bool, slots: array<int, array{time: string, formatted_time: string, is_available: bool}>}
     */
    public function getAvailableSlotsForDoctorAndDate(Doctor $doctor, string $date, ?int $excludeId = null, ?int $branchId = null): array
    {
        $workingHours = $doctor->working_hours;

        if (! $workingHours) {
            return [
                'closed' => false,
                'no_working_hours' => true,
                'slots' => [],
            ];
        }

        $dayName = strtolower(date('l', strtotime($date)));
        $dayConfig = $workingHours[$dayName] ?? null;

        if (! $dayConfig || ! ($dayConfig['is_open'] ?? false)) {
            return [
                'closed' => true,
                'slots' => [],
            ];
        }

        $openStr = $dayConfig['open'] ?? '09:00';
        $closeStr = $dayConfig['close'] ?? '17:00';

        $openTime = Carbon::parse($date.' '.$openStr);
        $closeTime = Carbon::parse($date.' '.$closeStr);

        $slots = [];
        $current = $openTime->copy();

        $isToday = ($date === today()->toDateString());
        $nowTimeStr = now()->format('H:i');

        while ($current->lt($closeTime)) {
            $timeStr = $current->format('H:i');
            $hasConflict = Appointment::hasConflict($doctor->id, $date, $timeStr, $excludeId, $branchId);
            $isPastTime = $isToday && ($timeStr < $nowTimeStr);

            $timeFormatted = $current->format('h:i');
            $ampm = $current->format('A') === 'AM' ? 'ص' : 'م';
            $formattedTime = "{$timeFormatted} {$ampm}";

            $slots[] = [
                'time' => $timeStr,
                'formatted_time' => $formattedTime,
                'is_available' => ! $hasConflict && ! $isPastTime,
            ];

            $current->addMinutes($doctor->appointmentDurationMinutes());
        }

        return [
            'closed' => false,
            'slots' => $slots,
        ];
    }

    /**
     * Get available slots for the next X days for a branch (used in Public booking).
     *
     * @return array<string, array<int, string>>
     */
    public function getAvailableSlotsForBranch(Doctor $doctor, Branch $branch, int $daysAhead = 7): array
    {
        $slots = [];
        $workingHours = $branch->working_hours ?? $doctor->working_hours;

        if (! $workingHours) {
            return [];
        }

        $slotDurationMinutes = $doctor->appointment_duration_minutes ?: 30;

        for ($d = 0; $d < $daysAhead; $d++) {
            $date = Carbon::now('Africa/Cairo')->addDays($d);

            $dayName = strtolower($date->format('l'));
            $dayConfig = $workingHours[$dayName] ?? null;

            if (! $dayConfig || ! ($dayConfig['is_open'] ?? false)) {
                continue;
            }

            $openTime = Carbon::parse($date->format('Y-m-d').' '.$dayConfig['open'], 'Africa/Cairo');
            $closeTime = Carbon::parse($date->format('Y-m-d').' '.$dayConfig['close'], 'Africa/Cairo');

            $daySlots = [];
            $current = $openTime->copy();

            $minTime = Carbon::now('Africa/Cairo');
            if ($d === 0) {
                $minTime->addMinutes(15);
            }

            while ($current->lt($closeTime)) {
                $timeStr = $current->format('H:i:s');

                // Only allow slots that are in the future (at least 15 mins from now if today)
                $isPastOrTooClose = ($d === 0) && $current->lte($minTime);

                if (! $isPastOrTooClose && ! Appointment::hasConflict($doctor->id, $date->toDateString(), $timeStr, null, $branch->id)) {
                    $daySlots[] = $timeStr;
                }

                $current->addMinutes($slotDurationMinutes);
            }

            if (! empty($daySlots)) {
                $slots[$date->toDateString()] = $daySlots;
            }
        }

        return $slots;
    }
}
