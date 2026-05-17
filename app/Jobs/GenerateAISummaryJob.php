<?php

namespace App\Jobs;

use App\Contracts\Services\AIServiceInterface;
use App\Models\AiSummary;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateAISummaryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Patient $patient
    ) {}

    public function handle(AIServiceInterface $aiService): void
    {
        $doctor = $this->patient->doctor;

        if (!$doctor->is_active) {
            return;
        }

        try {
            $summaryText = $aiService->generatePatientSummary($this->patient, $doctor);

            AiSummary::create([
                'patient_id' => $this->patient->id,
                'doctor_id' => $doctor->id,
                'summary' => $summaryText,
                'generated_at' => now(),
                'model_used' => config('services.ai.model'),
            ]);

            Log::info("AI Summary generated successfully for patient {$this->patient->name}");
        } catch (\Exception $e) {
            Log::error("Failed to generate AI Summary for patient {$this->patient->name}: " . $e->getMessage());
        }
    }
}
