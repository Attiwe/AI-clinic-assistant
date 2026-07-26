<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublicBookingRequest extends FormRequest
{
    /**
     * Public booking — no authentication required.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'max:20'],
            'name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['nullable', 'date_format:H:i:s'],
            'type' => ['nullable', 'in:first_visit,follow_up'],
            'notes' => ['nullable', 'string', 'max:500'],
            'referred_by_doctor' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'رقم الهاتف مطلوب.',
            'appointment_date.required' => 'يجب اختيار يوم الموعد.',
            'appointment_date.after_or_equal' => 'لا يمكن الحجز في تاريخ ماضٍ.',
            'appointment_time.required' => 'يجب اختيار وقت الموعد.',
            'appointment_time.date_format' => 'صيغة الوقت غير صحيحة.',
            'gender.in' => 'يجب اختيار النوع بشكل صحيح (ذكر أو أنثى).',
        ];
    }
}
