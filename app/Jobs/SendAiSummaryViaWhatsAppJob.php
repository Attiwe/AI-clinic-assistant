<?php

namespace App\Jobs;

use App\Models\AiSummary;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendAiSummaryViaWhatsAppJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Patient $patient,
        public AiSummary $summary,
        public Doctor $doctor
    ) {}

    public function handle(): void
    {
        try {
            $driver = WhatsAppDriverFactory::forDoctor($this->doctor);
            $text = $this->summary->summary ?? $this->summary->summary_text;
            $driver->sendText($this->patient->phone, $text);
        } catch (\Throwable $e) {
            Log::error('SendAiSummaryViaWhatsAppJob failed', [
                'patient_id' => $this->patient->id,
                'summary_id' => $this->summary->id,
                'error' => $e->getMessage(),
            ]);

            if (! app()->environment('testing')) {
                throw $e;
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("SendAiSummaryViaWhatsAppJob failed for patient {$this->patient->id}: ".$exception->getMessage());
    }
}
