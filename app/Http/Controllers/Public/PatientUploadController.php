<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateAISummaryJob;
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\Radiology;
use App\Models\RadiologyFile;
use App\Services\PatientPortalTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientUploadController extends Controller
{
    public function __construct(
        protected PatientPortalTokenService $tokenService
    ) {}

    /**
     * POST /patient-portal/{token}/upload
     * Handle patient file upload (radiology/lab results).
     */
    public function store(Request $request, string $token): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);

        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح.'], 404);
        }

        $request->validate([
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,dicom',
            'type' => 'required|string|in:xray,ct_scan,mri,ultrasound,lab_test,other',
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Enforce upload limits: max 5 images OR 1 PDF (no mixing)
        $files = $request->file('files');
        $pdfFiles = collect($files)->filter(fn ($f) => strtolower($f->getClientOriginalExtension()) === 'pdf');
        $imageFiles = collect($files)->filter(fn ($f) => strtolower($f->getClientOriginalExtension()) !== 'pdf');

        if ($pdfFiles->isNotEmpty() && $imageFiles->isNotEmpty()) {
            return response()->json([
                'message' => 'لا يمكن رفع صور و PDF معاً. ارفع إما صور (حتى 5) أو ملف PDF واحد فقط.',
            ], 422);
        }

        if ($pdfFiles->count() > 1) {
            return response()->json([
                'message' => 'يمكنك رفع ملف PDF واحد فقط.',
            ], 422);
        }

        if ($imageFiles->count() > 5) {
            return response()->json([
                'message' => 'الحد الأقصى للصور هو 5 صور.',
            ], 422);
        }

        $doctor = Doctor::withoutGlobalScopes()->findOrFail($patient->doctor_id);

        $radiology = DB::transaction(function () use ($request, $patient, $doctor) {
            // Create radiology record marked as patient-uploaded
            $radiology = Radiology::withoutGlobalScopes()->create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $patient->branch_id,
                'type' => $request->input('type'),
                'title' => $request->input('title'),
                'radiology_date' => now()->toDateString(),
                'notes' => $request->input('notes'),
                'status' => 'pending',
                'uploaded_by' => 'patient',
            ]);

            // Store uploaded files
            $directory = "radiology/{$doctor->id}/{$patient->id}";

            foreach ($request->file('files') as $file) {
                $path = $file->store($directory, 'local');

                RadiologyFile::create([
                    'radiology_id' => $radiology->id,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }

            return $radiology;
        });

        // Notify doctor
        DoctorNotification::withoutGlobalScopes()->create([
            'doctor_id' => $doctor->id,
            'type' => 'patient_uploaded_file',
            'title' => 'المريض رفع ملف جديد',
            'body' => "قام {$patient->name} برفع {$radiology->type_label} — {$radiology->title}",
            'data' => [
                'radiology_id' => $radiology->id,
                'patient_id' => $patient->id,
                'file_type' => $radiology->type,
            ],
            'priority' => 'normal',
        ]);

        // Dispatch AI summary update in background
        GenerateAISummaryJob::dispatch($patient);

        return response()->json([
            'success' => true,
            'message' => 'تم رفع الملف بنجاح وإشعاره الطبيب.',
            'radiology_id' => $radiology->id,
        ]);
    }
}
