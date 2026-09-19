<?php

namespace App\Http\Controllers;

use App\Exports\FailedRowsExport;
use App\Exports\PatientImportTemplateExport;
use App\ImportEngine\DTOs\ImportConfigDTO;
use App\ImportEngine\Jobs\ProcessPatientImportJob;
use App\ImportEngine\Mappers\SmartColumnMapper;
use App\ImportEngine\Parsers\SpreadsheetParser;
use App\ImportEngine\Services\PatientImportService;
use App\Models\Patient;
use App\Models\PatientImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PatientImportController extends Controller
{
    public function __construct(
        protected PatientImportService $importService
    ) {}

    /**
     * Show import landing page & history.
     */
    public function index()
    {
        Gate::authorize('create', Patient::class);

        $imports = PatientImport::where('doctor_id', current_actor_doctor_id())
            ->latest()
            ->paginate(10);

        return view('patients.import', compact('imports'));
    }

    /**
     * Download the standard Excel template.
     */
    public function downloadTemplate()
    {
        Gate::authorize('create', Patient::class);

        return Excel::download(new PatientImportTemplateExport, 'patients_import_template.xlsx');
    }

    /**
     * Handle initial file upload and column detection.
     */
    public function upload(Request $request)
    {
        ini_set('memory_limit', '256M');

        Gate::authorize('create', Patient::class);

        $request->validate([
            'file' => [
                'required',
                'file',
                'max:5120', // Max 5MB
                function (string $attribute, mixed $value, \Closure $fail) {
                    $allowed = ['xlsx', 'xls', 'csv'];
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (! in_array($ext, $allowed)) {
                        $fail('يجب أن يكون الملف بصيغة Excel أو CSV (xlsx, xls, csv).');
                    }
                },
            ],
        ], [
            'file.required' => 'يرجى اختيار ملف لرفعه.',
            'file.max' => 'حجم الملف لا يجب أن يتجاوز 5 ميجابايت.',
        ]);

        $file = $request->file('file');
        $originalFilename = $file->getClientOriginalName();
        $fileSize = $file->getSize();

        // Create a unique filepath under local imports storage
        $storedPath = $file->storeAs('imports', Str::uuid().'.'.$file->getClientOriginalExtension());

        $batchUuid = (string) Str::uuid();

        // Create audit record
        $importRecord = PatientImport::create([
            'batch_uuid' => $batchUuid,
            'doctor_id' => current_actor_doctor_id(),
            'original_filename' => $originalFilename,
            'stored_filepath' => $storedPath,
            'file_size_bytes' => $fileSize,
            'total_rows' => 0, // Will be updated during process
            'status' => 'pending',
        ]);

        $absolutePath = null;
        $isTemp = false;
        try {
            // Railway safety: verify file exists on disk after storage
            if (! Storage::exists($storedPath)) {
                $importRecord->delete();

                return response()->json([
                    'success' => false,
                    'message' => 'فشل تخزين الملف المرفوع. يرجى المحاولة مرة أخرى.',
                ], 422);
            }

            [$absolutePath, $isTemp] = $this->importService->getLocalCopy($storedPath);

            $headers = SpreadsheetParser::getHeaders($absolutePath);

            // Detect columns automatically
            $detectedMapping = SmartColumnMapper::detect($headers);

            return response()->json([
                'success' => true,
                'batch_uuid' => $batchUuid,
                'headers' => $headers,
                'detected_mapping' => $detectedMapping,
            ]);
        } catch (\Exception $e) {
            // Cleanup on error
            Storage::delete($storedPath);
            $importRecord->delete();

            Log::error('PatientImport: failed to read uploaded file', [
                'doctor_id' => current_actor_doctor_id(),
                'filename' => $originalFilename,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'فشل قراءة الملف المرفوع. تأكد من أن الملف غير تالف وأنه بصيغة Excel أو CSV صحيحة.',
            ], 422);
        } finally {
            if ($isTemp && $absolutePath && file_exists($absolutePath)) {
                @unlink($absolutePath);
            }
        }
    }

    /**
     * Preview mapped data and validation errors.
     */
    public function preview(Request $request)
    {
        Gate::authorize('create', Patient::class);

        $request->validate([
            'batch_uuid' => 'required|exists:patient_imports,batch_uuid',
            'mapping' => 'required|array',
            'mapping.name' => 'required|string',
            'mapping.phone' => 'required|string',
        ], [
            'mapping.name.required' => 'حقل الاسم مطلوب ويجب تعيينه للعمود المناسب.',
            'mapping.phone.required' => 'حقل رقم الهاتف مطلوب ويجب تعيينه للعمود المناسب.',
        ]);

        $import = PatientImport::where('batch_uuid', $request->batch_uuid)->firstOrFail();

        $config = new ImportConfigDTO(
            doctorId: current_actor_doctor_id(),
            batchUuid: $import->batch_uuid,
            filePath: $import->stored_filepath,
            columnMapping: $request->mapping,
            duplicateStrategy: $request->input('duplicate_strategy', 'skip'),
            normalizePhones: (bool) $request->input('normalize_phones', true),
            saveUnmappedToNotes: (bool) $request->input('save_unmapped_to_notes', true)
        );

        try {
            // Railway safety: verify file still exists on disk
            if (! Storage::exists($import->stored_filepath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'الملف المرفوع لم يعد متاحاً. يرجى إعادة رفع الملف من جديد.',
                ], 422);
            }

            $previewResult = $this->importService->preview($config, 50);

            // Update total rows in audit trail
            $import->update([
                'total_rows' => $previewResult->totalRows,
                'column_mapping' => $request->mapping,
            ]);

            // Format rows for preview display — View expects standard field names
            $formattedValid = array_map(fn ($row) => [
                'rowNumber' => $row->rowNumber,
                'name' => $row->name,
                'phone' => $row->phone,
                'age' => $row->age,
                'birthDate' => $row->birthDate,
                'nationalId' => $row->nationalId,
                'rawData' => $row->rawData,
            ], $previewResult->validRows);
            $formattedDuplicate = array_map(fn ($row) => [
                'rowNumber' => $row->rowNumber,
                'name' => $row->name,
                'phone' => $row->phone,
                'age' => $row->age,
                'birthDate' => $row->birthDate,
                'nationalId' => $row->nationalId,
                'rawData' => $row->rawData,
            ], $previewResult->duplicateRows);

            return response()->json([
                'success' => true,
                'total_rows' => $previewResult->totalRows,
                'valid_count' => count($previewResult->validRows),
                'duplicate_count' => $previewResult->duplicateCount,
                'failed_count' => $previewResult->failedCount,
                'valid_rows' => $formattedValid,
                'duplicate_rows' => $formattedDuplicate,
                'failed_rows' => $previewResult->failedRows,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء معاينة البيانات: '.$e->getMessage(),
            ], 422);
        }
    }

    /**
     * Confirm and trigger actual import execution.
     */
    public function confirm(Request $request)
    {
        Gate::authorize('create', Patient::class);

        $request->validate([
            'batch_uuid' => 'required|exists:patient_imports,batch_uuid',
            'mapping' => 'required|array',
            'duplicate_strategy' => 'required|in:skip,update',
            'normalize_phones' => 'required|boolean',
        ]);

        $import = PatientImport::where('batch_uuid', $request->batch_uuid)->firstOrFail();

        $config = new ImportConfigDTO(
            doctorId: current_actor_doctor_id(),
            batchUuid: $import->batch_uuid,
            filePath: $import->stored_filepath,
            columnMapping: $request->mapping,
            duplicateStrategy: $request->duplicate_strategy,
            normalizePhones: $request->normalize_phones,
            saveUnmappedToNotes: (bool) $request->input('save_unmapped_to_notes', true)
        );

        // Railway safety: verify file still exists on disk
        if (! Storage::exists($import->stored_filepath)) {
            $import->update(['status' => 'failed']);

            return response()->json([
                'success' => false,
                'message' => 'الملف المرفوع لم يعد متاحاً. يرجى إعادة رفع الملف من جديد.',
            ], 422);
        }

        $absolutePath = null;
        $isTemp = false;
        try {
            [$absolutePath, $isTemp] = $this->importService->getLocalCopy($import->stored_filepath);
            $totalRows = SpreadsheetParser::getRowCount($absolutePath);
        } finally {
            if ($isTemp && $absolutePath && file_exists($absolutePath)) {
                @unlink($absolutePath);
            }
        }

        $import->update([
            'total_rows' => $totalRows,
            'column_mapping' => $request->mapping,
        ]);

        // If file is small, process synchronously for instant UX
        if ($totalRows <= 100) {
            try {
                $result = $this->importService->import($config);

                // Cleanup: delete the uploaded file after successful processing
                Storage::delete($import->stored_filepath);

                return response()->json([
                    'success' => true,
                    'async' => false,
                    'summary' => $result->toSummary(),
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'فشل الاستيراد: '.$e->getMessage(),
                ], 500);
            }
        }

        // For larger files, dispatch to queue for background execution
        ProcessPatientImportJob::dispatch($config);

        return response()->json([
            'success' => true,
            'async' => true,
            'message' => 'جاري استيراد البيانات في الخلفية...',
        ]);
    }

    /**
     * Poll import job status.
     */
    public function status($uuid)
    {
        Gate::authorize('create', Patient::class);

        $import = PatientImport::where('doctor_id', current_actor_doctor_id())
            ->where('batch_uuid', $uuid)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'status' => $import->status,
            'total_rows' => $import->total_rows,
            'imported_count' => $import->imported_count,
            'skipped_count' => $import->skipped_count,
            'failed_count' => $import->failed_count,
            'duplicate_count' => $import->duplicate_count,
            'success_rate' => $import->success_rate,
            'completed_at' => $import->completed_at ? $import->completed_at->toDateTimeString() : null,
        ]);
    }

    /**
     * Export failed rows Excel file.
     */
    public function exportFailed($uuid)
    {
        Gate::authorize('create', Patient::class);

        $import = PatientImport::where('doctor_id', current_actor_doctor_id())
            ->where('batch_uuid', $uuid)
            ->firstOrFail();

        if (empty($import->errors_log)) {
            return redirect()->back()->with('error', 'لا توجد أخطاء للتصدير في هذا الاستيراد.');
        }

        return Excel::download(
            new FailedRowsExport($import->errors_log),
            'failed_patients_row_log_'.$import->id.'.xlsx'
        );
    }
}
