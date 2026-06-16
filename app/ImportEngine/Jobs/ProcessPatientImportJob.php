<?php

namespace App\ImportEngine\Jobs;

use App\ImportEngine\DTOs\ImportConfigDTO;
use App\ImportEngine\Services\PatientImportService;
use App\Models\PatientImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessPatientImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Do not retry — file may no longer exist on ephemeral filesystems.
     */
    public int $tries = 1;

    /**
     * Maximum processing time (seconds).
     */
    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public ImportConfigDTO $config
    ) {}

    /**
     * Execute the job.
     */
    public function handle(PatientImportService $importService): void
    {
        $importService->import($this->config);

        // Cleanup: delete the uploaded file after background processing
        Storage::delete($this->config->filePath);
    }

    /**
     * Handle a job failure — mark import as failed with error details.
     */
    public function failed(?\Throwable $exception): void
    {
        Log::error('ProcessPatientImportJob failed', [
            'batch_uuid' => $this->config->batchUuid,
            'error' => $exception?->getMessage(),
        ]);

        PatientImport::where('batch_uuid', $this->config->batchUuid)
            ->update([
                'status' => 'failed',
                'errors_log' => [['row' => 0, 'errors' => ['فشل معالجة الملف في الخلفية: '.($exception?->getMessage() ?? 'خطأ غير معروف')]]],
                'completed_at' => now(),
            ]);
    }
}
