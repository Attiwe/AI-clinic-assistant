<?php

namespace App\Http\Requests;

use App\Models\Appointment;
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
