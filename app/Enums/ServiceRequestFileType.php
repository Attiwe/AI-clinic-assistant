<?php

namespace App\Enums;

enum ServiceRequestFileType: string
{
    case Attachment = 'attachment';
    case ReportPdf = 'report_pdf';
    case Dicom = 'dicom';
    case Image = 'image';
    case LabResult = 'lab_result';

    public function label(): string
    {
        return match ($this) {
            self::Attachment => 'مرفق',
            self::ReportPdf => 'تقرير PDF',
            self::Dicom => 'ملف DICOM',
            self::Image => 'صورة',
            self::LabResult => 'نتيجة تحليل',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Attachment => '📎',
            self::ReportPdf => '📄',
            self::Dicom => '🏥',
            self::Image => '🖼️',
            self::LabResult => '🧪',
        };
    }
}
