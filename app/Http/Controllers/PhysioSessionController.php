<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PhysioSession;
use App\Support\CurrentBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhysioSessionController extends Controller
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    /**
     * List all physiotherapy sessions globally.
     */
    public function globalIndex(Request $request): View
    {
        $searchTerm = $request->query('search');

        $query = PhysioSession::with('patient')
            ->where('doctor_id', current_actor_doctor_id())
            ->where('branch_id', $this->currentBranch->id());

        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('patient', function ($pq) use ($searchTerm) {
                    $pq->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('phone', 'like', "%{$searchTerm}%");
                })->orWhere('notes', 'like', "%{$searchTerm}%")
                    ->orWhere('patient_progress', 'like', "%{$searchTerm}%")
                    ->orWhere('goals', 'like', "%{$searchTerm}%");
            });
        }

        $sessions = $query->orderByDesc('session_date')
            ->orderByDesc('session_number')
            ->paginate(10);

        return view('physio.sessions.global_index', [
            'sessions' => $sessions,
            'searchTerm' => $searchTerm,
        ]);
    }

    /**
     * List all sessions for a patient.
     */
    public function index(Patient $patient): View
    {
        $this->authorizePatient($patient);

        $sessions = $patient->physioSessions()
            ->where('doctor_id', current_actor_doctor_id())
            ->orderBy('session_number')
            ->get();

        return view('physio.sessions.index', [
            'patient' => $patient,
            'sessions' => $sessions,
        ]);
    }

    /**
     * Show the form to create a new session.
     */
    public function create(Patient $patient): View
    {
        $this->authorizePatient($patient);

        $nextSessionNumber = $patient->physioSessions()
            ->where('doctor_id', current_actor_doctor_id())
            ->max('session_number') + 1;

        return view('physio.sessions.create', [
            'patient' => $patient,
            'nextSessionNumber' => $nextSessionNumber,
        ]);
    }

    /**
     * Store a new physio session.
     */
    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $this->authorizePatient($patient);

        $validated = $request->validate([
            'session_number' => 'required|integer|min:1',
            'session_date' => 'required|date',
            'pain_scale' => 'nullable|integer|min:0|max:10',
            'techniques_used' => 'nullable|array',
            'techniques_used.*' => 'string|max:100',
            'exercises_prescribed' => 'nullable|array',
            'exercises_prescribed.*.name' => 'required|string|max:200',
            'exercises_prescribed.*.reps' => 'nullable|integer|min:1',
            'exercises_prescribed.*.sets' => 'nullable|integer|min:1',
            'range_of_motion' => 'nullable|array',
            'patient_progress' => 'nullable|string|max:2000',
            'goals' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:2000',
        ]);

        $session = PhysioSession::create(array_merge($validated, [
            'patient_id' => $patient->id,
            'doctor_id' => current_actor_doctor_id(),
            'branch_id' => $this->currentBranch->id(),
        ]));

        return redirect()
            ->route('physio.sessions.show', [$patient, $session])
            ->with('success', "تم تسجيل الجلسة رقم {$session->session_number} بنجاح.");
    }

    /**
     * Show a single session.
     */
    public function show(Patient $patient, PhysioSession $session): View
    {
        $this->authorizePatient($patient);

        abort_unless($session->patient_id === $patient->id, 404);

        // Load all sessions for the progress chart
        $allSessions = $patient->physioSessions()
            ->where('doctor_id', current_actor_doctor_id())
            ->orderBy('session_number')
            ->get(['session_number', 'pain_scale', 'session_date']);

        return view('physio.sessions.show', [
            'patient' => $patient,
            'session' => $session,
            'allSessions' => $allSessions,
        ]);
    }

    /**
     * Show the form to edit an existing session.
     */
    public function edit(Patient $patient, PhysioSession $session): View
    {
        $this->authorizePatient($patient);

        abort_unless($session->patient_id === $patient->id, 404);

        return view('physio.sessions.edit', [
            'patient' => $patient,
            'session' => $session,
        ]);
    }

    /**
     * Update an existing physio session.
     */
    public function update(Request $request, Patient $patient, PhysioSession $session): RedirectResponse
    {
        $this->authorizePatient($patient);

        abort_unless($session->patient_id === $patient->id, 404);

        $validated = $request->validate([
            'session_number' => 'required|integer|min:1',
            'session_date' => 'required|date',
            'pain_scale' => 'nullable|integer|min:0|max:10',
            'techniques_used' => 'nullable|array',
            'techniques_used.*' => 'string|max:100',
            'exercises_prescribed' => 'nullable|array',
            'exercises_prescribed.*.name' => 'required|string|max:200',
            'exercises_prescribed.*.reps' => 'nullable|integer|min:1',
            'exercises_prescribed.*.sets' => 'nullable|integer|min:1',
            'range_of_motion' => 'nullable|array',
            'patient_progress' => 'nullable|string|max:2000',
            'goals' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:2000',
        ]);

        if (! isset($validated['techniques_used'])) {
            $validated['techniques_used'] = [];
        }
        if (! isset($validated['exercises_prescribed'])) {
            $validated['exercises_prescribed'] = [];
        }

        $session->update($validated);

        return redirect()
            ->route('physio.sessions.show', [$patient, $session])
            ->with('success', "تم تحديث الجلسة رقم {$session->session_number} بنجاح.");
    }

    /**
     * Delete a physio session.
     */
    public function destroy(Patient $patient, PhysioSession $session): RedirectResponse
    {
        $this->authorizePatient($patient);

        abort_unless($session->patient_id === $patient->id, 404);

        $sessionNum = $session->session_number;
        $session->delete();

        return back()
            ->with('success', "تم حذف الجلسة رقم {$sessionNum}.");
    }

    /**
     * Ensure the patient belongs to the authenticated doctor.
     */
    protected function authorizePatient(Patient $patient): void
    {
        abort_unless($patient->doctor_id === current_actor_doctor_id(), 403);
    }
}
