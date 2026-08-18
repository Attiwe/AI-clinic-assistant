<?php

namespace App\Jobs;

use App\Models\MedicationDoseLog;
use App\Services\WebPushService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMedicationReminderPushJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public MedicationDoseLog $doseLog
    ) {}

    public function handle(WebPushService $webPushService): void
    {
        $schedule = $this->doseLog->medicationSchedule;
        if (! $schedule) {
            return;
        }

        $patient = $schedule->patient;
        if (! $patient) {
            return;
        }

        try {
            // Privacy first: Generic notification title so medical details are not exposed on lock screen
            $payload = [
                'title' => 'تذكير بموعد دواء 💊',
                'body' => 'حان موعد جرعتك الدوائية المحددة. اضغط هنا لتأكيد الجرعة في ملفك الطبي.',
                'data' => [
                    'dose_id' => $this->doseLog->id,
                    'schedule_id' => $schedule->id,
                ],
            ];

            $webPushService->sendToPatient($patient, $payload);
        } catch (\Throwable $e) {
            Log::channel('single')->error("SendMedicationReminderPushJob failed for dose {$this->doseLog->id}: ".$e->getMessage());
        }
    }
}
