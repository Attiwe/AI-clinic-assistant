<?php

namespace App\Http\Controllers;

use App\Models\NutritionSession;
use App\Models\Patient;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Support\CurrentBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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
            ->where('doctor_id', auth()->id())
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

        $nextSessionNumber = $patient->nutritionSessions()
            ->where('doctor_id', auth()->id())
            ->max('session_number') + 1;

        // Fetch last weight and height to pre-populate
        $lastSession = $patient->nutritionSessions()
            ->where('doctor_id', auth()->id())
            ->latest('session_date')
            ->first();

        return view('nutrition.sessions.create', [
            'patient' => $patient,
            'nextSessionNumber' => $nextSessionNumber,
            'lastSession' => $lastSession,
        ]);
    }

    /**
     * Store a new nutrition session.
     */
    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $this->authorizePatient($patient);

        $messages = [
            'session_date.required' => 'تاريخ الزيارة مطلوب.',
            'session_date.date' => 'تاريخ الزيارة يجب أن يكون تاريخاً صحيحاً.',
            'weight.numeric' => 'الوزن يجب أن يكون رقماً.',
            'weight.min' => 'الوزن يجب أن يكون أكبر من 1 كجم.',
            'weight.max' => 'الوزن يجب أن يكون أقل من 500 كجم.',
            'height.numeric' => 'الطول يجب أن يكون رقماً.',
            'height.min' => 'الطول يجب أن يكون أكبر من 1 سم.',
            'height.max' => 'الطول يجب أن يكون أقل من 300 سم.',
            'bmi.numeric' => 'مؤشر كتلة الجسم (BMI) يجب أن يكون رقماً.',
            'bmi.min' => 'مؤشر كتلة الجسم يجب أن يكون أكبر من 1.',
            'bmi.max' => 'مؤشر كتلة الجسم يجب أن يكون أقل من 200.',
            'body_fat_percentage.numeric' => 'نسبة الدهون يجب أن تكون رقماً.',
            'body_fat_percentage.min' => 'نسبة الدهون لا يمكن أن تقل عن 0%.',
            'body_fat_percentage.max' => 'نسبة الدهون لا يمكن أن تزيد عن 100%.',
            'muscle_mass.numeric' => 'الكتلة العضلية يجب أن تكون رقماً.',
            'muscle_mass.min' => 'الكتلة العضلية لا يمكن أن تقل عن 0 كجم.',
            'muscle_mass.max' => 'الكتلة العضلية لا يمكن أن تزيد عن 500 كجم.',
            'water_percentage.numeric' => 'نسبة الماء يجب أن تكون رقماً.',
            'water_percentage.min' => 'نسبة الماء لا يمكن أن تقل عن 0%.',
            'water_percentage.max' => 'نسبة الماء لا يمكن أن تزيد عن 100%.',
            'visceral_fat.integer' => 'مستوى الدهون الحشوية يجب أن يكون رقماً صحيحاً.',
            'visceral_fat.min' => 'مستوى الدهون الحشوية لا يمكن أن يقل عن 1.',
            'visceral_fat.max' => 'مستوى الدهون الحشوية لا يمكن أن يزيد عن 50.',
            'waist_circumference.numeric' => 'محيط الخصر يجب أن يكون رقماً.',
            'waist_circumference.min' => 'محيط الخصر يجب أن يكون أكبر من 10 سم.',
            'waist_circumference.max' => 'محيط الخصر يجب أن يكون أقل من 300 سم.',
            'hip_circumference.numeric' => 'محيط الورك يجب أن يكون رقماً.',
            'hip_circumference.min' => 'محيط الورك يجب أن يكون أكبر من 10 سم.',
            'hip_circumference.max' => 'محيط الورك يجب أن يكون أقل من 300 سم.',
            'calories.integer' => 'السعرات الحرارية يجب أن تكون رقماً صحيحاً.',
            'calories.min' => 'السعرات الحرارية لا يمكن أن تقل عن 0 سعرة.',
            'calories.max' => 'السعرات الحرارية لا يمكن أن تزيد عن 20000 سعرة.',
            'carbs_grams.integer' => 'كمية الكربوهيدرات يجب أن تكون رقماً صحيحاً.',
            'carbs_grams.min' => 'كمية الكربوهيدرات لا يمكن أن تقل عن 0 جرام.',
            'carbs_grams.max' => 'كمية الكربوهيدرات لا يمكن أن تزيد عن 2000 جرام.',
            'protein_grams.integer' => 'كمية البروتين يجب أن تكون رقماً صحيحاً.',
            'protein_grams.min' => 'كمية البروتين لا يمكن أن تقل عن 0 جرام.',
            'protein_grams.max' => 'كمية البروتين لا يمكن أن تزيد عن 2000 جرام.',
            'fat_grams.integer' => 'كمية الدهون يجب أن تكون رقماً صحيحاً.',
            'fat_grams.min' => 'كمية الدهون لا يمكن أن تقل عن 0 جرام.',
            'fat_grams.max' => 'كمية الدهون لا يمكن أن تزيد عن 2000 جرام.',
        ];

        $validated = $request->validate([
            'session_date' => 'required|date',
            'weight' => 'nullable|numeric|min:1|max:500',
            'height' => 'nullable|numeric|min:1|max:300',
            'bmi' => 'nullable|numeric|min:1|max:200',
            'body_fat_percentage' => 'nullable|numeric|min:0|max:100',
            'muscle_mass' => 'nullable|numeric|min:0|max:500',
            'water_percentage' => 'nullable|numeric|min:0|max:100',
            'visceral_fat' => 'nullable|integer|min:1|max:50',
            'waist_circumference' => 'nullable|numeric|min:10|max:300',
            'hip_circumference' => 'nullable|numeric|min:10|max:300',

            'calories' => 'nullable|integer|min:0|max:20000',
            'carbs_grams' => 'nullable|integer|min:0|max:2000',
            'protein_grams' => 'nullable|integer|min:0|max:2000',
            'fat_grams' => 'nullable|integer|min:0|max:2000',

            'meal_breakfast' => 'nullable|string|max:5000',
            'meal_snack1' => 'nullable|string|max:5000',
            'meal_lunch' => 'nullable|string|max:5000',
            'meal_snack2' => 'nullable|string|max:5000',
            'meal_dinner' => 'nullable|string|max:5000',
            'diet_notes' => 'nullable|string|max:5000',

            'progress_notes' => 'nullable|string|max:5000',
            'goals' => 'nullable|string|max:5000',
            'notes' => 'nullable|string|max:5000',
        ], $messages);

        // Automatically calculate BMI if weight and height are provided, but BMI is not
        if (empty($validated['bmi']) && ! empty($validated['weight']) && ! empty($validated['height'])) {
            $calculatedBmi = NutritionSession::calculateBmi((float) $validated['weight'], (float) $validated['height']);
            if ($calculatedBmi !== null) {
                $validated['bmi'] = min($calculatedBmi, 200.00);
            }
        }

        $nextSessionNumber = $patient->nutritionSessions()
            ->where('doctor_id', auth()->id())
            ->max('session_number') + 1;

        $session = NutritionSession::create(array_merge($validated, [
            'patient_id' => $patient->id,
            'doctor_id' => auth()->id(),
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
            ->where('doctor_id', auth()->id())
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
        abort_unless($patient->doctor_id === auth()->id(), 403);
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

        // Write the decoded image to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'nut_wa_');
        file_put_contents($tempFile, $decodedImage);

        try {
            $doctor = auth()->user();
            $waService = WhatsAppDriverFactory::forDoctor($doctor);

            // Upload the temporary file to Meta API
            $mediaId = $waService->uploadMedia($tempFile, $mimeType);

            // Send image via WhatsApp API
            $waService->sendImage($patient->phone, $mediaId, true);

            // Clean up
            @unlink($tempFile);

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال النظام الغذائي التفصيلي للمريض عبر واتساب بنجاح.',
            ]);
        } catch (\Throwable $e) {
            @unlink($tempFile);
            Log::channel('whatsapp')->error('Failed to send nutrition plan image via WhatsApp', [
                'doctor_id' => auth()->id(),
                'patient_id' => $patient->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'فشل الإرسال عبر واتساب: '.$e->getMessage(),
            ], 500);
        }
    }
}
