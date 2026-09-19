<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNutritionSessionRequest;
use App\Jobs\SendNutritionPlanWhatsAppJob;
use App\Models\NutritionSession;
use App\Models\Patient;
use App\Support\CurrentBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NutritionSessionController extends Controller
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    /**
     * List all nutrition sessions for a patient.
     */
    public function index(Patient $patient): View
    {
        $this->authorizePatient($patient);

        $sessions = $patient->nutritionSessions()
            ->where('doctor_id', current_actor_doctor_id())
            ->orderBy('session_number')
            ->get();

        return view('nutrition.sessions.index', [
            'patient' => $patient,
            'sessions' => $sessions,
        ]);
    }

    /**
     * Show the form to create a new nutrition session.
     */
    public function create(Patient $patient): View
    {
        $this->authorizePatient($patient);

        $lastSession = $patient->nutritionSessions()
            ->where('doctor_id', current_actor_doctor_id())
            ->latest('session_date')
            ->first();

        $nextSessionNumber = $lastSession ? $lastSession->session_number + 1 : 1;

        return view('nutrition.sessions.create', [
            'patient' => $patient,
            'nextSessionNumber' => $nextSessionNumber,
            'lastSession' => $lastSession,
        ]);
    }

    /**
     * Store a new nutrition session.
     */
    public function store(StoreNutritionSessionRequest $request, Patient $patient): RedirectResponse
    {
        $this->authorizePatient($patient);

        $validated = $request->validated();

        // Automatically calculate BMI if weight and height are provided, but BMI is not
        if (empty($validated['bmi']) && ! empty($validated['weight']) && ! empty($validated['height'])) {
            $calculatedBmi = NutritionSession::calculateBmi((float) $validated['weight'], (float) $validated['height']);
            if ($calculatedBmi !== null) {
                $validated['bmi'] = min($calculatedBmi, 200.00);
            }
        }

        $lastSession = $patient->nutritionSessions()
            ->where('doctor_id', current_actor_doctor_id())
            ->latest('session_number')
            ->first();

        $nextSessionNumber = $lastSession ? $lastSession->session_number + 1 : 1;

        $session = NutritionSession::create(array_merge($validated, [
            'patient_id' => $patient->id,
            'doctor_id' => current_actor_doctor_id(),
            'branch_id' => $this->currentBranch->id(),
            'session_number' => $nextSessionNumber,
        ]));

        return redirect()
            ->route('nutrition.sessions.show', [$patient, $session])
            ->with('success', "تم تسجيل الجلسة الغذائية رقم {$session->session_number} بنجاح.");
    }

    /**
     * Show a single nutrition session.
     */
    public function show(Patient $patient, NutritionSession $session): View
    {
        $this->authorizePatient($patient);

        abort_unless($session->patient_id === $patient->id, 404);

        // Load all sessions for progress tracking
        $allSessions = $patient->nutritionSessions()
            ->where('doctor_id', current_actor_doctor_id())
            ->orderBy('session_number')
            ->get(['session_number', 'weight', 'bmi', 'session_date']);

        return view('nutrition.sessions.show', [
            'patient' => $patient,
            'session' => $session,
            'allSessions' => $allSessions,
        ]);
    }

    /**
     * Delete a nutrition session.
     */
    public function destroy(Patient $patient, NutritionSession $session): RedirectResponse
    {
        $this->authorizePatient($patient);

        abort_unless($session->patient_id === $patient->id, 404);

        $sessionNum = $session->session_number;
        $session->delete();

        return redirect()
            ->route('nutrition.sessions.index', $patient)
            ->with('success', "تم حذف الجلسة رقم {$sessionNum}.");
    }

    /**
     * Ensure the patient belongs to the authenticated doctor.
     */
    protected function authorizePatient(Patient $patient): void
    {
        abort_unless($patient->doctor_id === current_actor_doctor_id(), 403);
    }

    /**
     * Send nutrition plan details as an image to WhatsApp.
     */
    public function sendWhatsapp(Request $request, Patient $patient)
    {
        $this->authorizePatient($patient);

        $request->validate([
            'image' => 'required|string', // Base64 string of the nutrition plan image
        ]);

        if (empty($patient->phone)) {
            return response()->json([
                'success' => false,
                'message' => 'رقم هاتف المريض غير مسجل.',
            ], 422);
        }

        $base64Image = $request->input('image');
        // Handle base64 format with prefix like "data:image/png;base64,"
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
            $mimeType = 'image/'.strtolower($type[1]);
        } else {
            $mimeType = 'image/png';
        }

        $decodedImage = base64_decode($base64Image);
        if ($decodedImage === false) {
            return response()->json([
                'success' => false,
                'message' => 'ملف الصورة غير صالح.',
            ], 400);
        }

        $tempPath = 'tmp/nut_wa_'.uniqid().'.'.($mimeType === 'image/jpeg' ? 'jpg' : 'png');
        Storage::disk('local')->put($tempPath, $decodedImage);

        SendNutritionPlanWhatsAppJob::dispatch($patient, auth()->user(), $tempPath, $mimeType);

        return response()->json([
            'success' => true,
            'message' => 'جاري إرسال النظام الغذائي للمريض عبر واتساب في الخلفية.',
        ]);
    }
}
