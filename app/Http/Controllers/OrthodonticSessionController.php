<?php

namespace App\Http\Controllers;

use App\Actions\Appointments\CreateAppointmentAction;
use App\DTOs\AppointmentDTO;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrthodonticSessionController extends Controller
{
    /**
     * Store a newly created orthodontic session.
     */
    public function store(Request $request, OrthodonticCase $case, CreateAppointmentAction $createAppointment): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);

        $validated = $request->validate([
            'session_date' => 'required|date',
            'adjustments_made' => 'nullable|string|max:2000',
            'doctor_notes' => 'nullable|string|max:2000',
            'next_appointment_date' => 'nullable|required_with:next_appointment_time|date|after_or_equal:session_date',
            'next_appointment_time' => 'nullable|date_format:H:i',
        ]);

        $time = $validated['next_appointment_time'] ?? null;
        unset($validated['next_appointment_time']);

        if ($time) {
            $staff = auth('staff')->user();
            abort_if($staff && ! $staff->hasPermission('appointments.create'), 403);
        }

        $nextSessionNumber = DB::transaction(function () use ($case, $validated, $time, $createAppointment) {
            $number = $case->sessions()->max('session_number') + 1;

            if ($time) {
                $createAppointment->execute(new AppointmentDTO(
                    doctor_id: $case->doctor_id,
                    patient_id: $case->patient_id,
                    appointment_date: $validated['next_appointment_date'],
                    appointment_time: $time,
                    type: 'follow_up',
                    notes: 'جلسة متابعة تقويم',
                    branch_id: $case->branch_id,
                ));
            }

            OrthodonticSession::create(array_merge($validated, [
                'orthodontic_case_id' => $case->id,
                'doctor_id' => current_actor_doctor_id(),
                'branch_id' => $case->branch_id,
                'session_number' => $number,
            ]));

            return $number;
        });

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
