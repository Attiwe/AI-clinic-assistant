<?php

namespace App\Jobs;

use App\Models\Doctor;
use App\Models\Patient;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SendNutritionPlanWhatsAppJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Patient $patient,
        public Doctor $doctor,
        public string $tempPath,
        public string $mimeType
    ) {}

    public function handle(): void
    {
        $absolutePath = Storage::disk('local')->path($this->tempPath);

        try {
            if (! Storage::disk('local')->exists($this->tempPath)) {
                Log::error('SendNutritionPlanWhatsAppJob: Temp file not found', ['path' => $this->tempPath]);

                return;
            }

            $waService = WhatsAppDriverFactory::forDoctor($this->doctor);

            // Upload the temporary file to Meta API
            $mediaId = $waService->uploadMedia($absolutePath, $this->mimeType);

            // Send image via WhatsApp API
            $waService->sendImage($this->patient->phone, $mediaId, true);
        } catch (\Throwable $e) {
            Log::channel('whatsapp')->error('Failed to send nutrition plan image via WhatsApp in Job', [
                'doctor_id' => $this->doctor->id,
                'patient_id' => $this->patient->id,
                'error' => $e->getMessage(),
            ]);

            if (! app()->environment('testing')) {
                throw $e;
            }
        } finally {
            // Clean up the temporary file in local storage
            if (Storage::disk('local')->exists($this->tempPath)) {
                Storage::disk('local')->delete($this->tempPath);
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::channel('whatsapp')->error("SendNutritionPlanWhatsAppJob failed for patient {$this->patient->id}: ".$exception->getMessage());

        if (Storage::disk('local')->exists($this->tempPath)) {
            Storage::disk('local')->delete($this->tempPath);
        }
    }
}
