<?php

namespace App\Http\Controllers;

use App\Models\OrthodonticCase;
use App\Models\OrthodonticSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrthodonticSessionController extends Controller
{
    /**
     * Store a newly created orthodontic session.
     */
    public function store(Request $request, OrthodonticCase $case): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);

        $validated = $request->validate([
            'session_date' => 'required|date',
            'adjustments_made' => 'nullable|string|max:2000',
            'doctor_notes' => 'nullable|string|max:2000',
            'next_appointment_date' => 'nullable|date|after_or_equal:session_date',
        ]);

        $nextSessionNumber = $case->sessions()->max('session_number') + 1;

        OrthodonticSession::create(array_merge($validated, [
            'orthodontic_case_id' => $case->id,
            'doctor_id' => current_actor_doctor_id(),
            'branch_id' => $case->branch_id,
            'session_number' => $nextSessionNumber,
        ]));

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', "تم تسجيل الجلسة رقم {$nextSessionNumber} بنجاح.");
    }

    /**
     * Remove the specified orthodontic session.
     */
    public function destroy(OrthodonticCase $case, OrthodonticSession $session): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);
        abort_unless($session->orthodontic_case_id === $case->id, 404);

        $sessionNum = $session->session_number;
        $session->delete();

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', "تم حذف الجلسة رقم {$sessionNum}.");
    }
}
