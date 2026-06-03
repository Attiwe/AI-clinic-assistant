<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExportService
{
    /**
     * Export collection/array to a streamed CSV response.
     */
    public function export(iterable $data, array $headers, callable $rowCallback, string $filename): StreamedResponse
    {
        $responseHeaders = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($data, $headers, $rowCallback) {
            $file = fopen('php://output', 'w');

            // BOM for Excel Arabic support
            fwrite($file, "\xEF\xBB\xBF");

            // CSV Headers
            fputcsv($file, $headers);

            foreach ($data as $item) {
                fputcsv($file, $rowCallback($item));
            }

            fclose($file);
        }, 200, $responseHeaders);
    }
}
