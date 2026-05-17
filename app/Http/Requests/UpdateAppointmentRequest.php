<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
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
            'chief_complaint' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'يجب اختيار المريض.',
            'patient_id.exists' => 'المريض المختار غير موجود.',
            'appointment_date.required' => 'تاريخ الموعد مطلوب.',
            'appointment_date.after_or_equal' => 'يجب أن يكون التاريخ اليوم أو في المستقبل.',
            'appointment_time.required' => 'وقت الموعد مطلوب.',
            'type.required' => 'نوع الزيارة مطلوب.',
            'type.in' => 'نوع الزيارة غير صالح.',
        ];
    }
}
