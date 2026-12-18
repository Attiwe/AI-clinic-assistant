<?php

namespace App\Http\Requests;

use App\Models\Patient;
use App\Models\ServiceProvider;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $hasPatient = $this->route('patient') !== null;

        return [
            'patient_id' => [
                $hasPatient ? 'nullable' : 'required',
                'exists:patients,id',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $patient = Patient::where('id', $value)
                            ->where('doctor_id', current_actor_doctor_id())
                            ->exists();
                        if (! $patient) {
                            $fail('المريض المحدد غير صالح أو غير مرتبط بحسابك.');
                        }
                    }
                },
            ],
            'service_provider_id' => [
                'required',
                'exists:service_providers,id',
                function ($attribute, $value, $fail) {
                    // Ensure the service provider belongs to the authenticated doctor
                    $exists = ServiceProvider::where('id', $value)
                        ->where('doctor_id', current_actor_doctor_id())
                        ->exists();
                    if (! $exists) {
                        $fail('مقدم الخدمة المحدد غير صالح أو غير مرتبط بحسابك.');
                    }
                },
            ],
            'request_type' => 'required|string|in:radiology,lab_test',
            'title' => 'required|string|max:255',
            'priority' => 'required|string|in:normal,urgent,emergency',
            'body_part' => 'nullable|string|max:100',
            'clinical_info' => 'nullable|string',
            'description' => 'nullable|string',
            'appointment_id' => 'nullable|exists:appointments,id',
            'radiology_modality' => 'nullable|string|in:xray,ct_scan,mri,ultrasound,other',
            'contrast_required' => 'nullable|string|in:without_contrast,with_contrast',
            'sample_type' => 'nullable|string|in:blood,urine,stool,swab,sputum,other',
            'fasting_required' => 'nullable|string|in:none,6_hours,8_12_hours',
        ];
    }
}
