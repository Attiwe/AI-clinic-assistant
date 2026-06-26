<?php

namespace App\Jobs;

use App\Contracts\Services\AIServiceInterface;
use App\Models\AiSummary;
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

        if (! $doctor->is_active) {
            return;
        }

        try {
            $responseText = $aiService->generatePatientSummary($this->patient, $doctor);

            // Parse the structured JSON response (handles raw JSON + markdown-wrapped JSON)
            $parsed = json_decode($responseText, true);

            if (! is_array($parsed)) {
                // Claude may wrap JSON in ```json ... ``` blocks
                if (preg_match('/```(?:json)?\s*\n?([\s\S]*?)\n?\s*```/', $responseText, $matches)) {
                    $parsed = json_decode(trim($matches[1]), true);
                } elseif (preg_match('/\{[\s\S]*\}/', $responseText, $matches)) {
                    $parsed = json_decode($matches[0], true);
                }
            }

            if (is_array($parsed) && isset($parsed['summary'])) {
                AiSummary::create([
                    'patient_id' => $this->patient->id,
                    'doctor_id' => $doctor->id,
                    'summary' => $parsed['summary'],
                    'risk_factors' => $parsed['risk_factors'] ?? [],
                    'contraindicated_medications' => $parsed['contraindicated_medications'] ?? [],
                    'warnings' => $parsed['warnings'] ?? [],
                    'recommendations' => $parsed['recommendations'] ?? null,
                    'generated_at' => now(),
                    'model_used' => config('services.ai.model'),
                ]);
            } else {
                // Fallback: store raw text if JSON parsing fails
                AiSummary::create([
                    'patient_id' => $this->patient->id,
                    'doctor_id' => $doctor->id,
                    'summary' => $responseText,
                    'generated_at' => now(),
                    'model_used' => config('services.ai.model'),
                ]);
            }

            Log::info("AI Summary generated successfully for patient {$this->patient->name}");
        } catch (\Exception $e) {
            Log::error("Failed to generate AI Summary for patient {$this->patient->name}: ".$e->getMessage());
            if (! app()->environment('testing')) {
                throw $e;
            }
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("GenerateAISummaryJob failed for patient {$this->patient->id}: ".$exception->getMessage());
    }
}
