<?php

namespace App\ImportEngine\DTOs;

readonly class ImportResultDTO
{
    /**
     * @param  array<int, ImportRowDTO>  $validRows
     * @param  array<int, ImportRowDTO>  $duplicateRows
     * @param  array<int, array{row: int, errors: array<string>}>  $failedRows
     */
    public function __construct(
        public int $totalRows,
        public int $importedCount = 0,
        public int $skippedCount = 0,
        public int $failedCount = 0,
        public int $duplicateCount = 0,
        public array $validRows = [],
        public array $duplicateRows = [],
        public array $failedRows = [],
    ) {}

    /**
     * Create a summary array for storage.
     *
     * @return array<string, mixed>
     */
    public function toSummary(): array
    {
        return [
            'total_rows' => $this->totalRows,
            'imported_count' => $this->importedCount,
            'skipped_count' => $this->skippedCount,
            'failed_count' => $this->failedCount,
            'duplicate_count' => $this->duplicateCount,
        ];
    }
}
