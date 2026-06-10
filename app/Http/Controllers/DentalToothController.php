<?php

namespace App\Http\Controllers;

use App\Enums\ToothCondition;
use App\Enums\TreatmentStatus;
use App\Models\DentalTooth;
use App\Models\Patient;
use App\Support\CurrentBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DentalToothController extends Controller
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    /**
     * Show the interactive dental chart for a patient.
     */
    public function chart(Patient $patient): View
    {
        $this->authorizePatient($patient);

        $teeth = $patient->dentalTeeth()
            ->where('doctor_id', auth()->id())
            ->get()
            ->keyBy('tooth_number');

        return view('dental.chart', [
            'patient' => $patient,
            'teeth' => $teeth,
            'conditions' => ToothCondition::cases(),
            'statuses' => TreatmentStatus::cases(),
        ]);
    }

    /**
     * Save or update a single tooth record.
     */
    public function upsert(Request $request, Patient $patient): RedirectResponse
    {
        $this->authorizePatient($patient);

        $validated = $request->validate([
            'tooth_number' => 'required|integer|min:1|max:32',
            'surface' => 'nullable|string|max:100',
            'condition' => ['required', 'string', 'in:'.implode(',', array_column(ToothCondition::cases(), 'value'))],
            'treatment_plan' => 'nullable|string|max:500',
            'treatment_status' => ['nullable', 'string', 'in:'.implode(',', array_column(TreatmentStatus::cases(), 'value'))],
            'notes' => 'nullable|string|max:1000',
        ]);

        DentalTooth::updateOrCreate(
            [
                'patient_id' => $patient->id,
                'doctor_id' => auth()->id(),
                'tooth_number' => $validated['tooth_number'],
            ],
            array_merge($validated, [
                'branch_id' => $this->currentBranch->id(),
            ])
        );

        return back()->with('success', "تم تحديث بيانات السن {$validated['tooth_number']} بنجاح.");
    }

    /**
     * Reset a tooth back to healthy state.
     */
    public function reset(Request $request, Patient $patient): RedirectResponse
    {
        $this->authorizePatient($patient);

        $toothNumber = $request->validate([
            'tooth_number' => 'required|integer|min:1|max:32',
        ])['tooth_number'];

        DentalTooth::where('patient_id', $patient->id)
            ->where('doctor_id', auth()->id())
            ->where('tooth_number', $toothNumber)
            ->delete();

        return back()->with('success', "تم إعادة السن {$toothNumber} إلى الحالة الطبيعية.");
    }

    /**
     * Ensure the patient belongs to the authenticated doctor.
     */
    protected function authorizePatient(Patient $patient): void
    {
        abort_unless($patient->doctor_id === auth()->id(), 403);
    }
}
