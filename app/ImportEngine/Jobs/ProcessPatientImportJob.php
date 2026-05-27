<?php

namespace App\ImportEngine\Jobs;

use App\ImportEngine\DTOs\ImportConfigDTO;
use App\ImportEngine\Services\PatientImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessPatientImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
    }
}
