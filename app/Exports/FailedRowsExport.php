<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FailedRowsExport implements FromArray, WithHeadings, WithStyles
{
    /**
     * @param  array<array{row: int, name: ?string, phone: ?string, raw_data?: array<string, mixed>, errors: array<string>}>  $failedRows
     */
    public function __construct(
        protected array $failedRows
    ) {}

    /**
     * @return array<array<mixed>>
     */
    public function array(): array
    {
        if (empty($this->failedRows)) {
            return [];
        }

        $data = [];
        $firstRow = $this->failedRows[0];

        // If raw_data is available, use the complete original column mapping
        if (isset($firstRow['raw_data']) && is_array($firstRow['raw_data'])) {
            foreach ($this->failedRows as $row) {
                $rowData = [];
                $raw = $row['raw_data'] ?? [];
                foreach ($raw as $val) {
                    $rowData[] = $val;
                }
                $rowData[] = implode(' | ', $row['errors'] ?? []);
                $data[] = $rowData;
            }

            return $data;
        }

        // Fallback for legacy logs
        foreach ($this->failedRows as $row) {
            $data[] = [
                $row['row'] ?? 0,
                $row['name'] ?? '',
                $row['phone'] ?? '',
                implode(' | ', $row['errors'] ?? []),
            ];
        }

        return $data;
    }

    /**
     * @return array<string>
     */
    public function headings(): array
    {
        if (empty($this->failedRows)) {
            return [];
        }

        $firstRow = $this->failedRows[0];
        if (isset($firstRow['raw_data']) && is_array($firstRow['raw_data'])) {
            $headings = array_keys($firstRow['raw_data']);
            $headings[] = 'سبب الفشل (تنبيه من النظام - قم بإصلاح الأخطاء في هذا الملف ثم أعد رفعه)';

            return $headings;
        }

        return [
            'رقم الصف الأصلي',
            'الاسم',
            'رقم الهاتف',
            'تفاصيل الأخطاء والعيوب',
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        if (empty($this->failedRows)) {
            return;
        }

        $colCount = count($this->headings());
        $highestColLetter = Coordinate::stringFromColumnIndex($colCount);

        $headingRange = "A1:{$highestColLetter}1";

        $sheet->getStyle($headingRange)->getFont()->setBold(true);
        $sheet->getStyle($headingRange)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFFCE8E6'); // Soft clinic rose (error theme)

        // Style the error column header specifically (last column) to stand out more!
        $sheet->getStyle("{$highestColLetter}1")->getFont()->getColor()->setARGB('FFFF0000');

        for ($colIdx = 1; $colIdx <= $colCount; $colIdx++) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }
    }
}
