<?php

namespace App\Http\Requests;

use App\Enums\ServiceRequestUrgency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequestRequest extends FormRequest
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
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'provider_id' => ['required', 'integer', 'exists:medical_providers,id'],
            'type' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'catalog_item_id' => ['nullable', 'integer', 'exists:provider_service_catalog,id'],
            'category' => ['nullable', 'string', 'max:50'],
            'clinical_indication' => ['nullable', 'string', 'max:2000'],
            'diagnosis' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'urgency' => ['required', Rule::enum(ServiceRequestUrgency::class)],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['file', 'max:20480'],
            'send_immediately' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'patient_id.required' => 'يجب تحديد المريض.',
            'patient_id.exists' => 'المريض المحدد غير موجود.',
            'provider_id.required' => 'يجب تحديد مزود الخدمة.',
            'provider_id.exists' => 'مزود الخدمة المحدد غير موجود.',
            'type.required' => 'يجب تحديد نوع الخدمة.',
            'title.required' => 'يجب إدخال عنوان الطلب.',
            'urgency.required' => 'يجب تحديد درجة الاستعجال.',
            'files.max' => 'لا يمكن إرفاق أكثر من 10 ملفات.',
            'files.*.max' => 'حجم الملف يجب ألا يتجاوز 20 ميجابايت.',
        ];
    }
}
