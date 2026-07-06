<?php

namespace App\Http\Requests;

use App\Enums\MedicalRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateMedicalRequestStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Enforced in Controller
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(MedicalRequestStatus::class)],
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
