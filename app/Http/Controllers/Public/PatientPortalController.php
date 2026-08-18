<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Models\AiSummary;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\MedicationSchedule;
use App\Models\Prescription;
use App\Models\Radiology;
use App\Models\RadiologyFile;
use App\Services\PatientPortalTokenService;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PatientPortalController extends Controller
{
    public function __construct(
        protected PatientPortalTokenService $tokenService
    ) {}

    /**
     * GET /patient-portal/{token}
     * Display the patient's digital medical file.
     */
    public function show(string $token): View
    {
        $patient = $this->tokenService->resolveToken($token);

        if (! $patient) {
            abort(404, 'رابط غير صالح أو منتهي الصلاحية.');
        }

        $patient->load(['medicalInfo', 'conditions']);

        $doctorId = $patient->doctor_id;

        // Load doctor info (bypass global scopes since this is public)
        $doctor = Doctor::withoutGlobalScopes()->findOrFail($doctorId);

        // Load appointments for this patient under this doctor
        $appointments = Appointment::withoutGlobalScopes(['doctor', 'branch'])
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->take(20)
            ->get();

        // Load prescriptions
        $prescriptions = Prescription::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->orderBy('prescription_date', 'desc')
            ->take(30)
            ->get();

        // Load radiologies with files
        $radiologies = Radiology::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->with('files')
            ->orderBy('radiology_date', 'desc')
            ->take(20)
            ->get();

        // Load AI summaries (if shared)
        $aiSummaries = AiSummary::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->orderBy('generated_at', 'desc')
            ->take(3)
            ->get();

        // Check if chat is available (active follow-up with portal_chat_enabled)
        $activeFollowUp = FollowUp::withoutGlobalScopes(['doctor', 'branch'])
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->activeForPortal()
            ->latest('scheduled_at')
            ->first();

        // If the active follow‑up is expired we no longer archive it automatically.
        // The follow‑up will remain visible in the portal until it is manually completed or
        // a background job handles archiving.
        // if ($activeFollowUp && $activeFollowUp->isExpired()) {
        //     $activeFollowUp->delete();
        //     $activeFollowUp = null;
        // }

        $chatEnabled = $activeFollowUp !== null;
        $chatClosed = $activeFollowUp && $activeFollowUp->isExpired();

        // Load doctor replies from portal AI conversations
        $doctorDirectives = AiConversation::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->where('context', 'patient_portal')
            ->where('doctor_replied', true)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->flatMap(function ($conversation) {
                return collect($conversation->messages ?? [])
                    ->filter(fn ($msg) => ($msg['role'] ?? '') === 'doctor');
            });

        return view('public.portal.show', compact(
            'patient',
            'doctor',
            'appointments',
            'prescriptions',
            'radiologies',
            'aiSummaries',
            'chatEnabled',
            'chatClosed',
            'activeFollowUp',
            'doctorDirectives',
            'token'
        ));
    }

    /**
     * Download a radiology/lab file securely from the patient portal.
     */
    public function downloadFile(string $token, int $fileId)
    {
        $patient = $this->tokenService->resolveToken($token);

        if (! $patient) {
            abort(404, 'رابط غير صالح أو منتهي الصلاحية.');
        }

        $file = RadiologyFile::findOrFail($fileId);

        // Safety check: ensure file belongs to the token owner patient
        if ($file->radiology->patient_id !== $patient->id) {
            abort(403, 'غير مصرح لك بتحميل هذا الملف.');
        }

        // Try local disk first
        if (Storage::disk('local')->exists($file->file_path)) {
            return Storage::disk('local')->download($file->file_path, $file->original_name);
        }

        // Try public disk fallback
        if (Storage::disk('public')->exists($file->file_path)) {
            return Storage::disk('public')->download($file->file_path, $file->original_name);
        }

        abort(404, 'الملف غير موجود على الخادم.');
    }

    /**
     * GET /patient-portal/{token}/print-pdf
     * Display a printable complete medical report / PDF for the patient.
     */
    public function printPdf(string $token): View
    {
        $patient = $this->tokenService->resolveToken($token);

        if (! $patient) {
            abort(404, 'رابط غير صالح أو منتهي الصلاحية.');
        }

        $patient->load(['medicalInfo', 'conditions']);

        $doctorId = $patient->doctor_id;
        $doctor = Doctor::withoutGlobalScopes()->findOrFail($doctorId);

        $appointments = Appointment::withoutGlobalScopes(['doctor', 'branch'])
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        $prescriptions = Prescription::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->orderBy('prescription_date', 'desc')
            ->get();

        $radiologies = Radiology::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->with('files')
            ->orderBy('radiology_date', 'desc')
            ->get();

        $medicationSchedules = MedicationSchedule::where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->where('is_active', true)
            ->get();

        $doctorDirectives = AiConversation::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->where('context', 'patient_portal')
            ->where('doctor_replied', true)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->flatMap(function ($conversation) {
                return collect($conversation->messages ?? [])
                    ->filter(fn ($msg) => ($msg['role'] ?? '') === 'doctor');
            });

        return view('public.portal.print-pdf', compact(
            'patient',
            'doctor',
            'appointments',
            'prescriptions',
            'radiologies',
            'medicationSchedules',
            'doctorDirectives',
            'token'
        ));
    }
}
