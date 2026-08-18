<?php

namespace App\Services;

use App\Enums\DoseFrequencyType;
use App\Enums\DoseStatus;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DoseGeneratorService
{
    /**
     * Generate upcoming doses for all active schedules.
     *
     * @param  int  $horizonHours  Hours into the future to generate doses for
     * @return int Number of newly created dose records
     */
    public function generateUpcomingDoses(int $horizonHours = 24): int
    {
        $createdCount = 0;

        // Use cursor for memory efficiency over large patient/schedule datasets
        $schedules = MedicationSchedule::withoutGlobalScopes()
            ->active()
            ->where('auto_remind', true)
            ->where('frequency_type', '!=', DoseFrequencyType::AsNeeded->value)
            ->cursor();

        foreach ($schedules as $schedule) {
            try {
                $createdCount += $this->generateForSchedule($schedule, $horizonHours);
            } catch (\Throwable $e) {
                Log::channel('single')->error("Failed generating doses for schedule {$schedule->id}: ".$e->getMessage());
            }
        }

        return $createdCount;
    }

    /**
     * Generate doses for a single medication schedule within the specified horizon.
     */
    public function generateForSchedule(MedicationSchedule $schedule, int $horizonHours = 24): int
    {
        if (! $schedule->is_active || ! $schedule->auto_remind || $schedule->frequency_type === DoseFrequencyType::AsNeeded) {
            return 0;
        }

        $timezone = $schedule->timezone ?: 'Africa/Cairo';
        $nowInTz = now($timezone);
        $horizonEndInTz = $nowInTz->copy()->addHours($horizonHours);

        $startsAtInTz = Carbon::parse($schedule->starts_at, $timezone)->startOfDay();
        $endsAtInTz = $schedule->ends_at
            ? Carbon::parse($schedule->ends_at, $timezone)->endOfDay()
            : null;

        // If schedule has already ended, do not generate
        if ($endsAtInTz && $nowInTz->greaterThan($endsAtInTz)) {
            return 0;
        }

        $dueDatesAndTimes = $this->calculateDoseMoments($schedule, $nowInTz, $horizonEndInTz, $startsAtInTz, $endsAtInTz, $timezone);
        $created = 0;

        foreach ($dueDatesAndTimes as $momentInTz) {
            $utcMoment = $momentInTz->copy()->utc();
            $uniqueKey = sprintf('%d_%s', $schedule->id, $utcMoment->format('Y-m-d_H:i'));

            // Check if log already exists with this unique key
            $existing = MedicationDoseLog::where('unique_key', $uniqueKey)->first();

            if (! $existing) {
                MedicationDoseLog::create([
                    'medication_schedule_id' => $schedule->id,
                    'scheduled_at' => $utcMoment,
                    'status' => DoseStatus::Pending,
                    'unique_key' => $uniqueKey,
                ]);
                $created++;
            }
        }

        return $created;
    }

    /**
     * Calculate individual dose moments in the schedule's timezone.
     *
     * @return array<int, Carbon>
     */
    protected function calculateDoseMoments(
        MedicationSchedule $schedule,
        Carbon $fromInTz,
        Carbon $toInTz,
        Carbon $startsAtInTz,
        ?Carbon $endsAtInTz,
        string $timezone
    ): array {
        $moments = [];
        $frequency = $schedule->frequency_type instanceof DoseFrequencyType
            ? $schedule->frequency_type
            : DoseFrequencyType::tryFrom((string) $schedule->frequency_type);

        if (! $frequency) {
            return [];
        }

        // Iterate day by day in the target timezone
        $currentDay = $fromInTz->copy()->startOfDay();
        $endDay = $toInTz->copy()->endOfDay();

        while ($currentDay->lessThanOrEqualTo($endDay)) {
            // Check start and end date bounds
            if ($currentDay->endOfDay()->lessThan($startsAtInTz)) {
                $currentDay->addDay();

                continue;
            }

            if ($endsAtInTz && $currentDay->startOfDay()->greaterThan($endsAtInTz)) {
                break;
            }

            if ($frequency === DoseFrequencyType::Daily) {
                $doseTimes = $schedule->dose_times ?? [];
                foreach ($doseTimes as $timeStr) {
                    $moment = $this->createMoment($currentDay, $timeStr, $timezone);
                    if ($moment && $this->isWithinHorizon($moment, $fromInTz, $toInTz, $startsAtInTz, $endsAtInTz)) {
                        $moments[] = $moment;
                    }
                }
            } elseif ($frequency === DoseFrequencyType::SpecificDays) {
                $specificDays = array_map('strtolower', $schedule->specific_days ?? []);
                $dayOfWeekShort = strtolower($currentDay->format('D')); // e.g. 'sun', 'mon'
                $dayOfWeekName = strtolower($currentDay->format('l')); // e.g. 'sunday'

                if (in_array($dayOfWeekShort, $specificDays, true) || in_array($dayOfWeekName, $specificDays, true)) {
                    $doseTimes = $schedule->dose_times ?? [];
                    foreach ($doseTimes as $timeStr) {
                        $moment = $this->createMoment($currentDay, $timeStr, $timezone);
                        if ($moment && $this->isWithinHorizon($moment, $fromInTz, $toInTz, $startsAtInTz, $endsAtInTz)) {
                            $moments[] = $moment;
                        }
                    }
                }
            } elseif ($frequency === DoseFrequencyType::EveryNHours) {
                $interval = $schedule->interval_hours ?: 8;
                $startTime = ! empty($schedule->dose_times) ? $schedule->dose_times[0] : '08:00';
                $anchor = $this->createMoment($currentDay, $startTime, $timezone);

                if ($anchor) {
                    for ($hourOffset = 0; $hourOffset < 24; $hourOffset += $interval) {
                        $moment = $anchor->copy()->addHours($hourOffset);
                        if ($this->isWithinHorizon($moment, $fromInTz, $toInTz, $startsAtInTz, $endsAtInTz)) {
                            $moments[] = $moment;
                        }
                    }
                }
            }

            $currentDay->addDay();
        }

        return $moments;
    }

    /**
     * Parse a time string onto a day instance in timezone.
     */
    protected function createMoment(Carbon $day, string $timeStr, string $timezone): ?Carbon
    {
        try {
            $parts = explode(':', trim($timeStr));
            $hour = (int) ($parts[0] ?? 8);
            $minute = (int) ($parts[1] ?? 0);

            return Carbon::create(
                $day->year,
                $day->month,
                $day->day,
                $hour,
                $minute,
                0,
                $timezone
            );
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Check whether the dose moment falls in the active horizon and within date bounds.
     */
    protected function isWithinHorizon(
        Carbon $moment,
        Carbon $fromInTz,
        Carbon $toInTz,
        Carbon $startsAtInTz,
        ?Carbon $endsAtInTz
    ): bool {
        // Do not generate for past moments that are older than 2 hours to avoid spamming upon restart
        if ($moment->lessThan($fromInTz->copy()->subHours(2))) {
            return false;
        }

        if ($moment->greaterThan($toInTz)) {
            return false;
        }

        if ($moment->lessThan($startsAtInTz)) {
            return false;
        }

        if ($endsAtInTz && $moment->greaterThan($endsAtInTz)) {
            return false;
        }

        return true;
    }
}
