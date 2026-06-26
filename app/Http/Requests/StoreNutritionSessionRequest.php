<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreNutritionSessionRequest extends FormRequest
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
            'session_date' => 'required|date',
            'weight' => 'nullable|numeric|min:1|max:500',
            'height' => 'nullable|numeric|min:1|max:300',
            'bmi' => 'nullable|numeric|min:1|max:200',
            'body_fat_percentage' => 'nullable|numeric|min:0|max:100',
            'muscle_mass' => 'nullable|numeric|min:0|max:500',
            'water_percentage' => 'nullable|numeric|min:0|max:100',
            'visceral_fat' => 'nullable|integer|min:1|max:50',
            'waist_circumference' => 'nullable|numeric|min:10|max:300',
            'hip_circumference' => 'nullable|numeric|min:10|max:300',

            'calories' => 'nullable|integer|min:0|max:20000',
            'carbs_grams' => 'nullable|integer|min:0|max:2000',
            'protein_grams' => 'nullable|integer|min:0|max:2000',
            'fat_grams' => 'nullable|integer|min:0|max:2000',

            'meal_breakfast' => 'nullable|string|max:5000',
            'meal_snack1' => 'nullable|string|max:5000',
            'meal_lunch' => 'nullable|string|max:5000',
            'meal_snack2' => 'nullable|string|max:5000',
            'meal_dinner' => 'nullable|string|max:5000',
            'diet_notes' => 'nullable|string|max:5000',

            'progress_notes' => 'nullable|string|max:5000',
            'goals' => 'nullable|string|max:5000',
            'notes' => 'nullable|string|max:5000',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'session_date.required' => 'تاريخ الزيارة مطلوب.',
            'session_date.date' => 'تاريخ الزيارة يجب أن يكون تاريخاً صحيحاً.',
            'weight.numeric' => 'الوزن يجب أن يكون رقماً.',
            'weight.min' => 'الوزن يجب أن يكون أكبر من 1 كجم.',
            'weight.max' => 'الوزن يجب أن يكون أقل من 500 كجم.',
            'height.numeric' => 'الطول يجب أن يكون رقماً.',
            'height.min' => 'الطول يجب أن يكون أكبر من 1 سم.',
            'height.max' => 'الطول يجب أن يكون أقل من 300 سم.',
            'bmi.numeric' => 'مؤشر كتلة الجسم (BMI) يجب أن يكون رقماً.',
            'bmi.min' => 'مؤشر كتلة الجسم يجب أن يكون أكبر من 1.',
            'bmi.max' => 'مؤشر كتلة الجسم يجب أن يكون أقل من 200.',
            'body_fat_percentage.numeric' => 'نسبة الدهون يجب أن تكون رقماً.',
            'body_fat_percentage.min' => 'نسبة الدهون لا يمكن أن تقل عن 0%.',
            'body_fat_percentage.max' => 'نسبة الدهون لا يمكن أن تزيد عن 100%.',
            'muscle_mass.numeric' => 'الكتلة العضلية يجب أن تكون رقماً.',
            'muscle_mass.min' => 'الكتلة العضلية لا يمكن أن تقل عن 0 كجم.',
            'muscle_mass.max' => 'الكتلة العضلية لا يمكن أن تزيد عن 500 كجم.',
            'water_percentage.numeric' => 'نسبة الماء يجب أن تكون رقماً.',
            'water_percentage.min' => 'نسبة الماء لا يمكن أن تقل عن 0%.',
            'water_percentage.max' => 'نسبة الماء لا يمكن أن تزيد عن 100%.',
            'visceral_fat.integer' => 'مستوى الدهون الحشوية يجب أن يكون رقماً صحيحاً.',
            'visceral_fat.min' => 'مستوى الدهون الحشوية لا يمكن أن يقل عن 1.',
            'visceral_fat.max' => 'مستوى الدهون الحشوية لا يمكن أن يزيد عن 50.',
            'waist_circumference.numeric' => 'محيط الخصر يجب أن يكون رقماً.',
            'waist_circumference.min' => 'محيط الخصر يجب أن يكون أكبر من 10 سم.',
            'waist_circumference.max' => 'محيط الخصر يجب أن يكون أقل من 300 سم.',
            'hip_circumference.numeric' => 'محيط الورك يجب أن يكون رقماً.',
            'hip_circumference.min' => 'محيط الورك يجب أن يكون أكبر من 10 سم.',
            'hip_circumference.max' => 'محيط الورك يجب أن يكون أقل من 300 سم.',
            'calories.integer' => 'السعرات الحرارية يجب أن تكون رقماً صحيحاً.',
            'calories.min' => 'السعرات الحرارية لا يمكن أن تقل عن 0 سعرة.',
            'calories.max' => 'السعرات الحرارية لا يمكن أن تزيد عن 20000 سعرة.',
            'carbs_grams.integer' => 'كمية الكربوهيدرات يجب أن تكون رقماً صحيحاً.',
            'carbs_grams.min' => 'كمية الكربوهيدرات لا يمكن أن تقل عن 0 جرام.',
            'carbs_grams.max' => 'كمية الكربوهيدرات لا يمكن أن تزيد عن 2000 جرام.',
            'protein_grams.integer' => 'كمية البروتين يجب أن تكون رقماً صحيحاً.',
            'protein_grams.min' => 'كمية البروتين لا يمكن أن تقل عن 0 جرام.',
            'protein_grams.max' => 'كمية البروتين لا يمكن أن تزيد عن 2000 جرام.',
            'fat_grams.integer' => 'كمية الدهون يجب أن تكون رقماً صحيحاً.',
            'fat_grams.min' => 'كمية الدهون لا يمكن أن تقل عن 0 جرام.',
            'fat_grams.max' => 'كمية الدهون لا يمكن أن تزيد عن 2000 جرام.',
        ];
    }
}
