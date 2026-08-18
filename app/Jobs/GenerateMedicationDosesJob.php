<?php

namespace App\Jobs;

use App\Services\DoseGeneratorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateMedicationDosesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(DoseGeneratorService $generator): void
    {
        try {
            $horizon = (int) config('medication.dose_generation_horizon_hours', 24);
            $generator->generateUpcomingDoses($horizon);
        } catch (\Throwable $e) {
            Log::channel('single')->error('GenerateMedicationDosesJob failed: '.$e->getMessage());
        }
    }
}
