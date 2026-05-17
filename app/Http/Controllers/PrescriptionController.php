<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PrescriptionController extends Controller
{
    public function store(Request $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);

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
}
