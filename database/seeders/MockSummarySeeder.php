<?php

namespace Database\Seeders;

use App\Models\AiSummary;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class MockSummarySeeder extends Seeder
{
    public function run(): void
    {
        $patient = Patient::find(3);
        if ($patient) {
            AiSummary::create([
                'patient_id' => $patient->id,
                'doctor_id' => $patient->doctor_id,
                'summary' => 'المريض يعاني من السكري من النوع الثاني مع استقرار في الحالة العامة. تم ملاحظة التهاب بسيط في الزيارة الأخيرة ووصف العلاج المناسب. يحتاج لمتابعة مستوى السكر الصائم الأسبوع القادم.',
                'risk_factors' => ['ارتفاع سكر محتمل', 'متابعة الالتهاب'],
                'generated_at' => now(),
            ]);
        }
    }
}
