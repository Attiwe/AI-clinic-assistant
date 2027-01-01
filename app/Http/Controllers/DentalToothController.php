<?php

namespace App\Http\Controllers;

use App\Enums\ToothCondition;
use App\Enums\TreatmentStatus;
use App\Models\DentalTooth;
use App\Models\OrthodonticCase;
use App\Models\DentalTooth;
use App\Models\DentalToothHistory;
use App\Models\Patient;
use App\Support\CurrentBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DentalToothController extends Controller
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    /**
     * Show all patients for the dental specialty landing page.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $doctorId = current_actor_doctor_id();

        $patients = Patient::where('doctor_id', $doctorId)
            ->when($search, fn ($q) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->withCount(['dentalTeeth as treated_count' => fn ($q) => $q->where('doctor_id', $doctorId)])
            ->orderByDesc('treated_count')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $teethQuery = DentalTooth::query()->where('doctor_id', $doctorId);

        $stats = [
            'patients' => Patient::where('doctor_id', $doctorId)->count(),
            'teeth' => (clone $teethQuery)->count(),
            'needs_treatment' => (clone $teethQuery)->needsTreatment()->count(),
            'active_orthodontic_cases' => OrthodonticCase::query()
                ->where('doctor_id', $doctorId)
                ->where('status', 'active')
                ->count(),
        ];

        return view('dental.index', [
            'patients' => $patients,
            'search' => $search,
            'stats' => $stats,
        ]);
    }

    /**
     * Show the interactive dental chart for a patient.
     */
    public function chart(Patient $patient): View
    {
        $this->authorizePatient($patient);

        $teeth = $patient->dentalTeeth()
            ->where('doctor_id', current_actor_doctor_id())
            ->get()
            ->keyBy('tooth_number');

        return view('dental.chart', [
            'patient' => $patient,
            'teeth' => $teeth,
            'history' => DentalToothHistory::where('patient_id', $patient->id)->latest('id')->limit(50)->get(),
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
            'tooth_number' => 'required|integer|min:1|max:52',
            'surface' => 'nullable|string|max:100',
            'condition' => ['required', 'string', 'in:'.implode(',', array_column(ToothCondition::cases(), 'value'))],
            'treatment_plan' => 'nullable|string|max:500',
            'treatment_status' => ['nullable', 'string', 'in:'.implode(',', array_column(TreatmentStatus::cases(), 'value'))],
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($patient, $validated) {
            $tooth = DentalTooth::updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => current_actor_doctor_id(),
                    'tooth_number' => $validated['tooth_number'],
                ],
                array_merge($validated, ['branch_id' => $this->currentBranch->id()])
            );

            DentalToothHistory::record($tooth, 'saved');
        });

        return back()->with('success', 'تم تحديث بيانات السن '.DentalTooth::toothCode((int) $validated['tooth_number']).' بنجاح.');
    }

    /**
     * Reset a tooth back to healthy state.
     */
    public function reset(Request $request, Patient $patient): RedirectResponse
    {
        $this->authorizePatient($patient);

        $toothNumber = $request->validate([
            'tooth_number' => 'required|integer|min:1|max:52',
        ])['tooth_number'];

        DB::transaction(function () use ($patient, $toothNumber) {
            $tooth = DentalTooth::where('patient_id', $patient->id)
                ->where('doctor_id', current_actor_doctor_id())
                ->where('tooth_number', $toothNumber)
                ->first();

            if ($tooth) {
                DentalToothHistory::record($tooth, 'reset');
                $tooth->delete();
            }
        });

        return back()->with('success', 'تم إعادة السن '.DentalTooth::toothCode((int) $toothNumber).' إلى الحالة الطبيعية.');
    }

    /**
     * Ensure the patient belongs to the authenticated doctor.
     */
    protected function authorizePatient(Patient $patient): void
    {
        abort_unless($patient->doctor_id === current_actor_doctor_id(), 403);
    }
}
