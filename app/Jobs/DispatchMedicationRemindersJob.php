<?php

namespace App\Jobs;

use App\Services\DoseNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DispatchMedicationRemindersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(DoseNotificationService $dispatcher): void
    {
        try {
            $dispatcher->dispatchDueNotifications();
        } catch (\Throwable $e) {
            Log::channel('single')->error('DispatchMedicationRemindersJob failed: '.$e->getMessage());
        }
    }
}
