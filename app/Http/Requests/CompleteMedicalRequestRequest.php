<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteMedicalRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'result_summary' => 'required|string|max:5000',
            'center_notes' => 'nullable|string|max:2000',
            'is_abnormal' => 'nullable|boolean',
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB limit per file
        ];
    }

    public function messages(): array
    {
        return [
            'files.required' => 'يجب إرفاق ملف تقرير أو صور الأشعة/التحليل لإنهاء الطلب.',
            'files.*.mimes' => 'صيغ الملفات المسموح بها هي PDF, JPG, JPEG, PNG فقط.',
            'files.*.max' => 'الحد الأقصى لحجم الملف الواحد هو 10 ميجابايت.',
        ];
    }
}
