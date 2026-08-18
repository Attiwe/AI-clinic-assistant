<?php

namespace App\Http\Controllers;

use App\Enums\DoseFrequencyType;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use App\Services\MedicationAdherenceService;
use App\Services\MedicationScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicationScheduleController extends Controller
{
    public function __construct(
        protected MedicationScheduleService $scheduleService,
        protected MedicationAdherenceService $adherenceService
    ) {}

    /**
     * Show form to create a new medication schedule for a patient.
     */
    public function create(Patient $patient): View
    {
        $patient->load(['prescriptions' => function ($q) {
            $q->latest('prescription_date');
        }]);

        $frequencyTypes = DoseFrequencyType::cases();

        return view('patients.medication-schedules.create', compact('patient', 'frequencyTypes'));
    }

    /**
     * Store a newly created medication schedule.
     */
    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $validated = $request->validate([
            'prescription_id' => 'nullable|exists:prescriptions,id',
            'medication_name' => 'required|string|max:255',
            'dosage' => 'nullable|string|max:255',
            'instructions' => 'nullable|string|max:1000',
            'frequency_type' => ['required', Rule::enum(DoseFrequencyType::class)],
            'dose_times' => 'nullable|array',
            'dose_times.*' => 'string|date_format:H:i',
            'specific_days' => 'nullable|array',
            'specific_days.*' => 'string|in:sun,mon,tue,wed,thu,fri,sat',
            'interval_hours' => 'nullable|integer|min:1|max:24',
            'timezone' => 'nullable|string|max:64',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'auto_remind' => 'nullable|boolean',
        ]);

        $validated['auto_remind'] = $request->has('auto_remind') ? (bool) $request->input('auto_remind') : true;

        $doctor = current_doctor();
        if (! $doctor) {
            abort(403, 'غير مصرح.');
        }

        $this->scheduleService->createSchedule($patient, $doctor, $validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'تم إنشاء جدول مواعيد الدواء والتذكيرات بنجاح.');
    }

    /**
     * Show form to edit an existing medication schedule.
     */
    public function edit(Patient $patient, MedicationSchedule $schedule): View
    {
        if ($schedule->patient_id !== $patient->id) {
            abort(404);
        }

        $patient->load(['prescriptions']);
        $frequencyTypes = DoseFrequencyType::cases();

        return view('patients.medication-schedules.edit', compact('patient', 'schedule', 'frequencyTypes'));
    }

    /**
     * Update an existing medication schedule.
     */
    public function update(Request $request, Patient $patient, MedicationSchedule $schedule): RedirectResponse
    {
        if ($schedule->patient_id !== $patient->id) {
            abort(404);
        }

        $validated = $request->validate([
            'medication_name' => 'required|string|max:255',
            'dosage' => 'nullable|string|max:255',
            'instructions' => 'nullable|string|max:1000',
            'frequency_type' => ['required', Rule::enum(DoseFrequencyType::class)],
            'dose_times' => 'nullable|array',
            'dose_times.*' => 'string|date_format:H:i',
            'specific_days' => 'nullable|array',
            'specific_days.*' => 'string|in:sun,mon,tue,wed,thu,fri,sat',
            'interval_hours' => 'nullable|integer|min:1|max:24',
            'timezone' => 'nullable|string|max:64',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
            'auto_remind' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? (bool) $request->input('is_active') : true;
        $validated['auto_remind'] = $request->has('auto_remind') ? (bool) $request->input('auto_remind') : true;

        $this->scheduleService->updateSchedule($schedule, $validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'تم تحديث جدول مواعيد الدواء بنجاح.');
    }

    /**
     * Deactivate / Delete a medication schedule.
     */
    public function destroy(Patient $patient, MedicationSchedule $schedule): RedirectResponse
    {
        if ($schedule->patient_id !== $patient->id) {
            abort(404);
        }

        $this->scheduleService->deactivateSchedule($schedule);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'تم إيقاف جدول مواعيد الدواء وحذف التذكيرات القادمة.');
    }

    /**
     * Get patient adherence summary as JSON.
     */
    public function adherenceSummary(Patient $patient): JsonResponse
    {
        $summary = $this->adherenceService->getSummaryForPatient($patient);

        return response()->json($summary);
    }
}
