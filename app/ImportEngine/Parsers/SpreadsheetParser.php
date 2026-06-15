<?php

namespace App\ImportEngine\Parsers;

use App\ImportEngine\DTOs\ImportRowDTO;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class SpreadsheetParser
{
    /**
     * Count non-empty data rows in spreadsheet efficiently.
     * Uses the worksheet's highest row as base, then skips empty trailing rows.
     */
    public static function getRowCount(string $filePath): int
    {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();

        // getHighestRow() includes header row (row 1), so subtract 1 for data rows
        $highestRow = $worksheet->getHighestRow();

        if ($highestRow <= 1) {
            return 0;
        }

        // Walk from the bottom to skip trailing empty rows
        $count = 0;
        foreach ($worksheet->getRowIterator(2) as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(true);

            $hasValue = false;
            foreach ($cellIterator as $cell) {
                if ($cell->getValue() !== null && $cell->getValue() !== '') {
                    $hasValue = true;
                    break;
                }
            }

            if ($hasValue) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get headers from spreadsheet file.
     *
     * @return array<string>
     */
    public static function getHeaders(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();

        $headers = [];
        $row = $worksheet->getRowIterator(1, 1)->current();

        if ($row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            foreach ($cellIterator as $cell) {
                $value = $cell->getValue();
                if ($value !== null) {
                    $headers[] = trim((string) $value);
                } else {
                    $headers[] = '';
                }
            }
        }

        // Remove trailing empty headers
        while (! empty($headers) && end($headers) === '') {
            array_pop($headers);
        }

        return $headers;
    }

    /**
     * Parse spreadsheet rows to ImportRowDTOs using column mapping.
     *
     * @param  array<string, string>  $columnMapping
     * @param  int  $limit  Only parse up to this limit (0 for unlimited)
     * @param  int  $offset  Start parsing from this row index (0-based)
     * @return array<ImportRowDTO>
     */
    public static function parse(string $filePath, array $columnMapping, int $limit = 0, int $offset = 0): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();

        $headers = self::getHeaders($filePath);
        $rows = [];

        $rowIterator = $worksheet->getRowIterator(2); // Start from row 2 (data rows)

        $count = 0;
        foreach ($rowIterator as $row) {
            $rowNumber = $row->getRowIndex();

            // Handle offset (0-based offset, so offset = 5 means start from the 5th data row, which is row index 7)
            if ($offset > 0 && ($rowNumber - 2) < $offset) {
                continue;
            }

            // Handle limit
            if ($limit > 0 && $count >= $limit) {
                break;
            }

            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            $rawRow = [];
            $colIndex = 0;
            foreach ($cellIterator as $cell) {
                // Stop if we exceed the header count
                if ($colIndex >= count($headers)) {
                    break;
                }

                $header = $headers[$colIndex] ?? '';
                if ($header !== '') {
                    $rawRow[$header] = self::getCellValue($cell);
                }
                $colIndex++;
            }

            // If the row is completely empty, skip it
            if (empty(array_filter($rawRow))) {
                continue;
            }

            // Map raw fields to system fields using columnMapping
            $name = self::getMappedValue($rawRow, $columnMapping, 'name', '');
            $phone = self::getMappedValue($rawRow, $columnMapping, 'phone', '');
            $age = self::getMappedValue($rawRow, $columnMapping, 'age', null);
            $birthDate = self::getMappedValue($rawRow, $columnMapping, 'birth_date', null);
            $gender = self::getMappedValue($rawRow, $columnMapping, 'gender', null);
            $bloodType = self::getMappedValue($rawRow, $columnMapping, 'blood_type', null);
            $nationalId = self::getMappedValue($rawRow, $columnMapping, 'national_id', null);
            $address = self::getMappedValue($rawRow, $columnMapping, 'address', null);
            $notes = self::getMappedValue($rawRow, $columnMapping, 'notes', null);

            // Parse conditions (chronic diseases & allergies)
            $conditions = [];

            $chronicDiseasesVal = self::getMappedValue($rawRow, $columnMapping, 'chronic_diseases', null);
            if ($chronicDiseasesVal !== null) {
                $diseases = self::splitList($chronicDiseasesVal);
                foreach ($diseases as $disease) {
                    $conditions[] = ['type' => 'chronic_disease', 'value' => $disease];
                }
            }

            $allergiesVal = self::getMappedValue($rawRow, $columnMapping, 'allergies', null);
            if ($allergiesVal !== null) {
                $allergies = self::splitList($allergiesVal);
                foreach ($allergies as $allergy) {
                    $conditions[] = ['type' => 'allergy', 'value' => $allergy];
                }
            }

            // Create the ImportRowDTO
            $rows[] = new ImportRowDTO(
                rowNumber: $rowNumber,
                name: (string) $name,
                phone: (string) $phone,
                age: $age !== null && is_numeric($age) ? (int) $age : null,
                birthDate: $birthDate !== null ? (string) $birthDate : null,
                gender: $gender !== null ? (string) $gender : null,
                bloodType: $bloodType !== null ? (string) $bloodType : null,
                nationalId: $nationalId !== null ? (string) $nationalId : null,
                address: $address !== null ? (string) $address : null,
                notes: $notes !== null ? (string) $notes : null,
                conditions: $conditions,
                rawData: $rawRow
            );

            $count++;
        }

        return $rows;
    }

    /**
     * Get cell value, formatted correctly (handles serial Excel dates too).
     */
    protected static function getCellValue(Cell $cell): ?string
    {
        $value = $cell->getValue();
        if ($value === null) {
            return null;
        }

        if (Date::isDateTime($cell)) {
            try {
                $date = Date::excelToDateTimeObject($value);

                return $date->format('Y-m-d');
            } catch (\Exception $e) {
                // Fallback to formatted value
            }
        }

        return trim((string) $cell->getFormattedValue());
    }

    /**
     * Get mapped value from raw row.
     */
    protected static function getMappedValue(array $rawRow, array $columnMapping, string $systemField, mixed $default): mixed
    {
        $mappedHeader = $columnMapping[$systemField] ?? null;
        if ($mappedHeader && isset($rawRow[$mappedHeader])) {
            $val = $rawRow[$mappedHeader];

            return $val !== null ? trim((string) $val) : $default;
        }

        return $default;
    }

    /**
     * Split string list by common delimiters (comma, semicolon, Arabic comma, pipe).
     */
    protected static function splitList(string $value): array
    {
        if (empty(trim($value))) {
            return [];
        }

        $items = preg_split('/[,;؛|]/u', $value);

        return array_values(array_filter(array_map('trim', $items)));
    }
}
