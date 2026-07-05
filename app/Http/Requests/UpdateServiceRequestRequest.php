<?php

namespace App\Http\Requests;

use App\Enums\ServiceRequestUrgency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequestRequest extends FormRequest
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
            'provider_id' => ['sometimes', 'integer', 'exists:medical_providers,id'],
            'type' => ['sometimes', 'string', 'max:50'],
            'title' => ['sometimes', 'string', 'max:255'],
            'catalog_item_id' => ['nullable', 'integer', 'exists:provider_service_catalog,id'],
            'category' => ['nullable', 'string', 'max:50'],
            'clinical_indication' => ['nullable', 'string', 'max:2000'],
            'diagnosis' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'urgency' => ['sometimes', Rule::enum(ServiceRequestUrgency::class)],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['file', 'max:20480'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'يجب إدخال عنوان الطلب.',
            'files.max' => 'لا يمكن إرفاق أكثر من 10 ملفات.',
            'files.*.max' => 'حجم الملف يجب ألا يتجاوز 20 ميجابايت.',
        ];
    }
}
