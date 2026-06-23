<?php

namespace App\Http\Requests;

use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRadiologyRequest extends FormRequest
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
            'type' => ['required', 'string', Rule::enum(RadiologyType::class)],
            'title' => ['required', 'string', 'max:255'],
            'body_part' => ['nullable', 'string', 'max:255'],
            'radiology_date' => ['required', 'date', 'before_or_equal:today'],
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'result' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'string', Rule::enum(RadiologyStatus::class)],
            'doctor_note' => ['nullable', 'string', 'max:2000'],
            'new_files' => ['nullable', 'array', 'max:10'],
            'new_files.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp,pdf,dicom,dcm', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'نوع الأشعة مطلوب.',
            'title.required' => 'عنوان الأشعة مطلوب.',
            'radiology_date.required' => 'تاريخ الأشعة مطلوب.',
            'radiology_date.before_or_equal' => 'تاريخ الأشعة لا يمكن أن يكون في المستقبل.',
            'new_files.max' => 'الحد الأقصى 10 ملفات لكل أشعة.',
            'new_files.*.max' => 'الحد الأقصى لحجم الملف 10 ميجابايت.',
            'new_files.*.mimes' => 'أنواع الملفات المسموحة: JPG, PNG, GIF, WebP, PDF.',
        ];
    }
}
