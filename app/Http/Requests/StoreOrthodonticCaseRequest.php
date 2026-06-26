<?php

namespace App\Http\Requests;

use App\Enums\BraceType;
use App\Enums\OrthodonticCaseStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrthodonticCaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'brace_type' => 'required|string|in:'.implode(',', array_column(BraceType::cases(), 'value')),
            'status' => 'required|string|in:'.implode(',', array_column(OrthodonticCaseStatus::cases(), 'value')),
            'start_date' => 'required|date',
            'estimated_duration_months' => 'required|integer|min:1|max:120',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
        ];
    }
}
