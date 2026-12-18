<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompletedMedicalRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'result_summary' => 'nullable|string|max:5000',
            'center_notes' => 'nullable|string|max:2000',
            'is_abnormal' => 'nullable|boolean',
            'files' => 'nullable|array',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'files.*.mimes' => 'صيغ الملفات المسموح بها هي PDF, JPG, JPEG, PNG فقط.',
            'files.*.max' => 'الحد الأقصى لحجم الملف الواحد هو 10 ميجابايت.',
        ];
    }
}
