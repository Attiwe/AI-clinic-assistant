<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        // Strip out condition rows with no value so optional medical fields don't trigger required_with
        $conditions = collect($this->input('conditions', []))
            ->filter(fn ($c) => ! empty($c['value']))
            ->values()
            ->toArray();

        // Strip out medical_info sub-arrays that are entirely empty
        $medicalInfo = collect($this->input('medical_info', []))
            ->map(fn ($v) => is_array($v) ? array_filter($v) : $v)
            ->filter()
            ->toArray();

        $this->merge([
            'conditions' => $conditions,
            'medical_info' => empty($medicalInfo) ? null : $medicalInfo,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'gender' => ['nullable', 'in:male,female'],
            'blood_type' => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'national_id' => ['nullable', 'string', 'max:14'],
            'address' => ['required', 'string', 'max:255'],

            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
            'referred_by_doctor' => ['nullable', 'string', 'max:255'],
            'conditions' => ['nullable', 'array'],
            'conditions.*.type' => ['required_with:conditions', 'in:chronic_disease,allergy,medication,surgery'],
            'conditions.*.value' => ['required_with:conditions', 'string', 'max:255'],
            'medical_info' => ['nullable', 'array'],
            'medical_info.allergies' => ['nullable', 'array'],
            'medical_info.allergies.*' => ['nullable', 'string', 'max:255'],
            'medical_info.current_medications' => ['nullable', 'array'],
            'medical_info.current_medications.*' => ['nullable', 'string', 'max:255'],
            'medical_info.previous_surgeries' => ['nullable', 'array'],
            'medical_info.previous_surgeries.*' => ['nullable', 'string', 'max:255'],

            // General lifestyle
            'medical_info.smoking_status' => ['nullable', 'in:never,former,current'],
            'medical_info.exercise_frequency' => ['nullable', 'in:none,light,moderate,active'],
            'medical_info.alcohol_use' => ['nullable', 'boolean'],

            // 🦷 Dental
            'medical_info.dental_history' => ['nullable', 'array'],

            // 🏋️ Physiotherapy
            'medical_info.physio_chief_complaint' => ['nullable', 'string', 'max:1000'],
            'medical_info.physio_injury_date' => ['nullable', 'date'],
            'medical_info.physio_previous_treatments' => ['nullable', 'string', 'max:1000'],

            // 🥗 Nutrition
            'medical_info.nutrition_goal' => ['nullable', 'in:lose_weight,gain_muscle,maintain,therapeutic,other'],
            'medical_info.nutrition_dietary_restrictions' => ['nullable', 'array'],
            'medical_info.nutrition_food_allergies' => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المريض مطلوب.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'address.required' => 'العنوان بالتفصيل مطلوب.',

        ];
    }
}
