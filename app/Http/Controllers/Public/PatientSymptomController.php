<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\OncologyProfile;
use App\Models\OncologySymptomReport;
use App\Models\Patient;
use App\Notifications\DoctorAlertNotification;
use App\Services\PatientPortalTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientSymptomController extends Controller
{
    public function __construct(protected PatientPortalTokenService $tokens) {}

    public function create(string $token): View
    {
        $this->oncologyPatient($token);

        return view('public.portal.symptoms', ['token' => $token, 'signs' => OncologySymptomReport::SIGNS]);
    }

    public function store(Request $request, string $token): RedirectResponse
    {
        $patient = $this->oncologyPatient($token);

        $data = $request->validate([
            'temperature' => ['nullable', 'numeric', 'between:34,43'],
            'vomiting_count' => ['nullable', 'integer', 'between:0,100'],
            'diarrhea_count' => ['nullable', 'integer', 'between:0,100'],
            'warning_signs' => ['nullable', 'array'],
            'warning_signs.*' => [Rule::in(array_keys(OncologySymptomReport::SIGNS))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['vomiting_count'] = $data['vomiting_count'] ?? 0;
        $data['diarrhea_count'] = $data['diarrhea_count'] ?? 0;

        $urgent = ($data['temperature'] ?? 0) >= config('oncology.urgent_temperature_c')
            || $data['vomiting_count'] >= config('oncology.urgent_vomiting_per_day')
            || $data['diarrhea_count'] >= config('oncology.urgent_diarrhea_per_day')
            || ! empty($data['warning_signs']);

        $report = OncologySymptomReport::create($data + [
            'doctor_id' => $patient->doctor_id,
            'patient_id' => $patient->id,
            'is_urgent' => $urgent,
        ]);

        if ($urgent) {
            // The report is already saved; a failed notification must not hide the advice from the patient.
            rescue(fn () => Doctor::withoutGlobalScopes()->findOrFail($patient->doctor_id)->notify(new DoctorAlertNotification(
                'عرض طارئ من مريض أورام',
                "{$patient->name}: {$report->summary()}",
                'high',
                ['patient_id' => $patient->id]
            )));
        }

        return back()->with($urgent ? 'urgent' : 'saved', true);
    }

    protected function oncologyPatient(string $token): Patient
    {
        $patient = $this->tokens->resolveToken($token);
        abort_unless($patient && OncologyProfile::withoutGlobalScopes()->where('patient_id', $patient->id)->exists(), 404);

        return $patient;
    }
}
