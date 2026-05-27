<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PatientImportTemplateExport implements FromArray, WithHeadings, WithStyles
{
    /**
     * @return array<array<string>>
     */
    public function array(): array
    {
        return [
            [
                'أحمد محمد علي',
                '01012345678',
                '35',
                '1991-05-15',
                'ذكر',
                'A+',
                '29105150102345',
                'القاهرة، مصر',
                'السكري, ضغط الدم',
                'البنسلين',
                'مريض يحتاج للمتابعة الأسبوعية',
            ],
        ];
    }

    /**
     * @return array<string>
     */
    public function headings(): array
    {
        return [
            'الاسم بالكامل (مطلوب)',
            'رقم الهاتف (مطلوب)',
            'العمر (سنوات)',
            'تاريخ الميلاد (السنة-الشهر-اليوم)',
            'الجنس (ذكر/أنثى)',
            'فصيلة الدم',
            'الرقم القومي (14 رقم)',
            'العنوان',
            'الأمراض المزمنة (مفصولة بـ فاصلة)',
            'الحساسية (مفصولة بـ فاصلة)',
            'ملاحظات',
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        $sheet->getStyle('A1:K1')->getFont()->setBold(true);
        $sheet->getStyle('A1:K1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE6F0FA'); // Soft clinic blue

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}
