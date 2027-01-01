<?php

namespace App\Http\Requests;

use App\Enums\BraceType;
use App\Enums\OrthodonticCaseStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOrthodonticCaseRequest extends FormRequest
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
            'brace_type' => 'required|string|in:'.implode(',', array_column(BraceType::cases(), 'value')),
            'status' => 'required|string|in:'.implode(',', array_column(OrthodonticCaseStatus::cases(), 'value')),
            'start_date' => 'required|date',
            'estimated_duration_months' => 'required|integer|min:1|max:120',
            // Never below what has already been collected.
            'total_amount' => 'required|numeric|min:'.(float) $this->route('case')->payments()->paid()->sum('amount'),
            'notes' => 'nullable|string|max:2000',
        ];
    }
}
