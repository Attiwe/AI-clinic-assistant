<?php

namespace App\Http\Controllers;

use App\Contracts\Services\AIServiceInterface;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class PrescriptionController extends Controller
{
    public function store(Request $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);

        if ($request->has('medications')) {
            $validated = $request->validate([
                'medications' => 'required|array|min:1',
                'medications.*.medication_name' => 'required|string|max:255',
                'medications.*.dosage' => 'required|string|max:255',
                'medications.*.frequency' => 'required|string|max:255',
                'medications.*.duration' => 'nullable|string|max:255',
                'medications.*.instructions' => 'nullable|string',
            ]);

            foreach ($validated['medications'] as $med) {
                Prescription::create(array_merge($med, [
                    'appointment_id' => $appointment->id,
                    'patient_id' => $appointment->patient_id,
                    'doctor_id' => auth()->id(),
                    'prescription_date' => now(),
                ]));
            }

            return back()->with('success', 'تمت إضافة الأدوية للروشتة بنجاح.');
        }

        $validated = $request->validate([
            'medication_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'instructions' => 'nullable|string',
        ]);

        Prescription::create(array_merge($validated, [
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => auth()->id(),
            'prescription_date' => now(),
        ]));

        return back()->with('success', 'تمت إضافة الدواء للروشتة بنجاح.');
    }

    public function destroy(Prescription $prescription)
    {
        Gate::authorize('delete', $prescription);

        $prescription->delete();

        return back()->with('success', 'تم حذف الدواء من الروشتة.');
    }

    public function update(Request $request, Prescription $prescription)
    {
        Gate::authorize('update', $prescription);

        $validated = $request->validate([
            'medication_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'instructions' => 'nullable|string',
        ]);

        $prescription->update($validated);

        return back()->with('success', 'تمت مراجعة وتحديث الدواء بنجاح.');
    }

    /**
     * Check medication safety against patient's allergies, diseases, and current medications.
     */
    public function checkSafety(Request $request, AIServiceInterface $aiService)
    {
        $validated = $request->validate([
            'medication_name' => 'required|string|max:255',
            'patient_id' => 'required|exists:patients,id',
        ]);

        $patient = Patient::where('doctor_id', auth()->id())
            ->findOrFail($validated['patient_id']);

        Gate::authorize('view', $patient);

        try {
            $result = $aiService->checkPrescriptionSafety(
                $validated['medication_name'],
                $patient,
                auth()->user()
            );

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Prescription Safety Check Error: '.$e->getMessage());

            return response()->json([
                'is_safe' => true,
                'risk_level' => 'safe',
                'alerts' => [],
                'alternatives' => [],
                'notes' => 'فشل الفحص الآلي — يرجى المراجعة يدوياً',
            ]);
        }
    }

    /**
     * Share the digital prescription securely with the patient.
     */
    public function share(Appointment $appointment, string $token)
    {
        if ($token !== $appointment->share_token) {
            abort(403, 'رابط غير صالح أو منتهي الصلاحية.');
        }

        // Load prescriptions relationship to avoid N+1 queries
        $appointment->load(['prescriptions', 'patient', 'doctor']);

        return view('prescriptions.share', compact('appointment'));
    }
}
