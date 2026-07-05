<?php

namespace App\Http\Requests\Provider;

use Illuminate\Foundation\Http\FormRequest;

class CompleteServiceRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'provider_report' => ['nullable', 'string', 'max:5000'],
            'result_summary' => ['nullable', 'string', 'max:1000'],
            'provider_notes' => ['nullable', 'string', 'max:2000'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['file', 'max:51200'],
            'file_types' => ['nullable', 'array'],
            'file_types.*' => ['string', 'in:report_pdf,dicom,image,lab_result,attachment'],
            'is_final_report' => ['nullable', 'array'],
            'is_final_report.*' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'files.*.max' => 'حجم الملف يجب ألا يتجاوز 50 ميجابايت.',
            'files.max' => 'لا يمكن إرفاق أكثر من 10 ملفات.',
        ];
    }
}
