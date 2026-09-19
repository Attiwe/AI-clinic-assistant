<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'type' => ['required', 'in:first_visit,follow_up,emergency,routine_check'],
            'notes' => ['nullable', 'string'],
            'chief_complaint' => ['nullable', 'string', 'max:255'],
            'allow_override' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $date = $this->input('appointment_date');
            $time = $this->input('appointment_time');
            $allowOverride = (bool) $this->input('allow_override');

            if ($date && $time && ! $allowOverride) {
                if (Appointment::hasConflict(current_actor_doctor_id(), $date, $time, $this->route('appointment')?->id, current_branch_id())) {
                    $validator->errors()->add('appointment_time', 'هذا الميعاد محجوز بالفعل في هذا الفرع، اختر وقتاً آخر.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'يجب اختيار مريض.',
            'appointment_date.required' => 'تاريخ الموعد مطلوب.',
            'appointment_date.after_or_equal' => 'تاريخ الموعد لا يمكن أن يكون في الماضي.',
            'appointment_time.required' => 'وقت الموعد مطلوب.',
        ];
    }
}
