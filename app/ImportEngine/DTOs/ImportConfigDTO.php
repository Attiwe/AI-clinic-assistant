<?php

namespace App\ImportEngine\DTOs;

readonly class ImportConfigDTO
{
    /**
     * @param  array<string, string>  $columnMapping  Maps system fields to spreadsheet column headers
     */
    public function __construct(
        public int $doctorId,
        public string $batchUuid,
        public string $filePath,
        public array $columnMapping = [],
        public string $duplicateStrategy = 'skip',
        public bool $normalizePhones = true,
        public bool $saveUnmappedToNotes = true,
    ) {}
}
