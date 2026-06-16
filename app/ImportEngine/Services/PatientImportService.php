<?php

namespace App\ImportEngine\Services;

use App\ImportEngine\DTOs\ImportConfigDTO;
use App\ImportEngine\DTOs\ImportResultDTO;
use App\ImportEngine\Importers\PatientImporter;
use App\ImportEngine\Parsers\SpreadsheetParser;
use App\ImportEngine\Validators\ImportRowValidator;
use App\Models\PatientImport;
use Illuminate\Support\Facades\Storage;

class PatientImportService
{
    public function __construct(
        public PatientImporter $importer
    ) {}

    /**
     * Parse and validate spreadsheet rows for preview.
     */
    public function preview(ImportConfigDTO $config, int $limit = 50): ImportResultDTO
    {
        $filePath = Storage::path($config->filePath);

        if (! file_exists($filePath)) {
            throw new \RuntimeException('الملف المرفوع لم يعد متاحاً على الخادم. يرجى إعادة رفع الملف.');
        }

        $totalRows = SpreadsheetParser::getRowCount($filePath);
        $rows = SpreadsheetParser::parse($filePath, $config->columnMapping, $limit);

        $validRows = [];
        $duplicateRows = [];
        $failedRows = [];

        foreach ($rows as $row) {
            $errors = ImportRowValidator::validate($row);

            if (! empty($errors)) {
                $failedRows[] = [
                    'row' => $row->rowNumber,
                    'name' => $row->name,
                    'phone' => $row->phone,
                    'raw_data' => $row->rawData,
                    'errors' => $errors,
                ];

                continue;
            }

            // Check duplicate
            $normalizedPhone = $config->normalizePhones ? PatientImporter::normalizePhone($row->phone) : $row->phone;
            $nationalId = ! empty($row->nationalId) ? preg_replace('/[^0-9]/', '', $row->nationalId) : null;
            $isDuplicate = PatientImporter::findDuplicate($config->doctorId, $normalizedPhone, $nationalId) !== null;

            if ($isDuplicate) {
                $duplicateRows[] = $row;
            } else {
                $validRows[] = $row;
            }
        }

        return new ImportResultDTO(
            totalRows: $totalRows,
            importedCount: 0,
            skippedCount: 0,
            failedCount: count($failedRows),
            duplicateCount: count($duplicateRows),
            validRows: $validRows,
            duplicateRows: $duplicateRows,
            failedRows: $failedRows
        );
    }

    /**
     * Run the full import process.
     */
    public function import(ImportConfigDTO $config): ImportResultDTO
    {
        $patientImport = PatientImport::where('batch_uuid', $config->batchUuid)->firstOrFail();

        $patientImport->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        try {
            $filePath = Storage::path($config->filePath);

            if (! file_exists($filePath)) {
                throw new \RuntimeException('الملف المرفوع لم يعد متاحاً على الخادم. يرجى إعادة رفع الملف.');
            }

            $rows = SpreadsheetParser::parse($filePath, $config->columnMapping);

            $importedCount = 0;
            $skippedCount = 0;
            $failedCount = 0;
            $duplicateCount = 0;

            $validRows = [];
            $duplicateRows = [];
            $failedRows = [];

            foreach ($rows as $row) {
                // Validate
                $errors = ImportRowValidator::validate($row);

                if (! empty($errors)) {
                    $failedRows[] = [
                        'row' => $row->rowNumber,
                        'name' => $row->name,
                        'phone' => $row->phone,
                        'raw_data' => $row->rawData,
                        'errors' => $errors,
                    ];
                    $failedCount++;

                    continue;
                }

                // Import/update row
                $result = $this->importer->importRow($row, $config);

                switch ($result['status']) {
                    case 'imported':
                        $importedCount++;
                        $validRows[] = $row;
                        break;

                    case 'updated':
                        $importedCount++;
                        $duplicateCount++; // Mark it as duplicate updated
                        $duplicateRows[] = $row;
                        break;

                    case 'skipped_duplicate':
                        $skippedCount++;
                        $duplicateCount++;
                        $duplicateRows[] = $row;
                        break;

                    case 'failed':
                    default:
                        $failedRows[] = [
                            'row' => $row->rowNumber,
                            'name' => $row->name,
                            'phone' => $row->phone,
                            'raw_data' => $row->rawData,
                            'errors' => ['فشل حفظ السجل في قاعدة البيانات.'],
                        ];
                        $failedCount++;
                        break;
                }
            }

            $resultDto = new ImportResultDTO(
                totalRows: count($rows),
                importedCount: $importedCount,
                skippedCount: $skippedCount,
                failedCount: $failedCount,
                duplicateCount: $duplicateCount,
                validRows: $validRows,
                duplicateRows: $duplicateRows,
                failedRows: $failedRows
            );

            $patientImport->update([
                'status' => 'completed',
                'imported_count' => $importedCount,
                'skipped_count' => $skippedCount,
                'failed_count' => $failedCount,
                'duplicate_count' => $duplicateCount,
                'errors_log' => $failedRows,
                'summary' => $resultDto->toSummary(),
                'completed_at' => now(),
            ]);

            // Cleanup: delete the uploaded file after successful processing
            Storage::delete($config->filePath);

            return $resultDto;

        } catch (\Exception $e) {
            $patientImport->update([
                'status' => 'failed',
                'errors_log' => [['row' => 0, 'errors' => ['حدث خطأ غير متوقع أثناء معالجة الملف: '.$e->getMessage()]]],
                'completed_at' => now(),
            ]);

            throw $e;
        }
    }
}
