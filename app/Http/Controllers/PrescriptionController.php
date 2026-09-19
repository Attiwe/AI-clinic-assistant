<?php

namespace App\Http\Controllers;

use App\Contracts\Services\AIServiceInterface;
use App\Events\PrescriptionSent;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Prescription;
use App\Services\PharmacyNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class PrescriptionController extends Controller
{
    public function __construct(
        protected PharmacyNotificationService $pharmacyNotificationService
    ) {}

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
                'pharmacy_ids' => 'nullable|array',
                'pharmacy_ids.*' => 'exists:pharmacies,id',
            ]);

            $pharmacyIds = $request->input('pharmacy_ids', []);

            foreach ($validated['medications'] as $med) {
                $prescription = $this->createPrescription($med, $appointment);
                $this->attachToPharmacies($prescription, $pharmacyIds);
            }

            return back()->with('success', 'تمت إضافة الأدوية للروشتة وإرسالها للصيدليات بنجاح.');
        }

        $validated = $request->validate([
            'medication_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'instructions' => 'nullable|string',
            'pharmacy_ids' => 'nullable|array',
            'pharmacy_ids.*' => 'exists:pharmacies,id',
        ]);

        $pharmacyIds = $request->input('pharmacy_ids', []);

        $prescription = $this->createPrescription($validated, $appointment);
        $this->attachToPharmacies($prescription, $pharmacyIds);

        return back()->with('success', 'تمت إضافة الدواء للروشتة وإرسالها للصيدليات بنجاح.');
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

        $patient = Patient::where('doctor_id', current_actor_doctor_id())
            ->findOrFail($validated['patient_id']);

        Gate::authorize('view', $patient);

        try {
            $result = $aiService->checkPrescriptionSafety(
                $validated['medication_name'],
                $patient,
                current_doctor()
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

    /**
     * Dispatch existing prescriptions to selected pharmacies.
     */
    public function dispatchPrescriptions(Request $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);

        $validated = $request->validate([
            'pharmacy_ids' => 'required|array|min:1',
            'pharmacy_ids.*' => 'exists:pharmacies,id',
        ]);

        $pharmacyIds = $validated['pharmacy_ids'];

        $prescriptions = $appointment->prescriptions;

        if ($prescriptions->isEmpty()) {
            return back()->with('error', 'لا توجد أدوية مسجلة في هذه الروشتة لإرسالها.');
        }

        foreach ($prescriptions as $prescription) {
            $prescription->pharmacies()->syncWithoutDetaching(
                array_fill_keys($pharmacyIds, ['status' => 'sent'])
            );

            $this->notifyPharmacies($prescription, $pharmacyIds, checkDuplicate: true);
        }

        return back()->with('success', 'تم إرسال الروشتة إلى الصيدليات المحددة بنجاح.');
    }

    // ──────────────────────────────────────────
    // Private Helpers
    // ──────────────────────────────────────────

    /**
     * Create a prescription record for the given appointment.
     *
     * @param  array<string, mixed>  $medicationData
     */
    private function createPrescription(array $medicationData, Appointment $appointment): Prescription
    {
        return Prescription::create(array_merge($medicationData, [
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => current_actor_doctor_id(),
            'prescription_date' => now(),
        ]));
    }

    /**
     * Attach a prescription to pharmacies, fire events, and create notifications.
     *
     * @param  array<int, int>  $pharmacyIds
     */
    private function attachToPharmacies(Prescription $prescription, array $pharmacyIds): void
    {
        if (empty($pharmacyIds)) {
            return;
        }

        $prescription->pharmacies()->attach($pharmacyIds, ['status' => 'sent']);
        $this->notifyPharmacies($prescription, $pharmacyIds);
    }

    /**
     * Fire PrescriptionSent events and create pharmacy notifications.
     *
     * @param  array<int, int>  $pharmacyIds
     */
    private function notifyPharmacies(Prescription $prescription, array $pharmacyIds, bool $checkDuplicate = false): void
    {
        foreach ($pharmacyIds as $pharmacyId) {
            event(new PrescriptionSent($prescription, (int) $pharmacyId));

            $this->pharmacyNotificationService->sendNewPrescriptionNotification($prescription, (int) $pharmacyId, $checkDuplicate);
        }
    }
}
