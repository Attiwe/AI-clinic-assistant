<?php

namespace Database\Seeders;

use App\Enums\Oncology\AdverseEventAction;
use App\Enums\Oncology\AdverseEventOutcome;
use App\Enums\Oncology\CycleStatus;
use App\Enums\Oncology\LabFlag;
use App\Enums\Oncology\LabPanelCategory;
use App\Enums\Oncology\RecistResponse;
use App\Enums\Oncology\ResponseAssessmentSystem;
use App\Enums\Oncology\TreatmentIntent;
use App\Enums\Oncology\TreatmentModality;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Models\Doctor;
use App\Models\OncologyAdverseEvent;
use App\Models\OncologyImagingAssessment;
use App\Models\OncologyLabResult;
use App\Models\OncologyProfile;
use App\Models\OncologySymptomReport;
use App\Models\OncologyTreatmentCycle;
use App\Models\OncologyTreatmentPlan;
use App\Models\Patient;
use App\Models\Radiology;
use Illuminate\Database\Seeder;

class OncologyDemoPatientsSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = Doctor::where('email', 'hard@gmail.com')->first()
            ?? Doctor::where('specialty', 'oncology')->has('branches')->first();

        if (! $doctor) {
            $this->command?->warn('No oncology doctor with a branch found.');

            return;
        }

        $branch = $doctor->defaultBranch() ?? $doctor->branches()->first();

        $firstNames = [
            'أحمد', 'محمد', 'محمود', 'يوسف', 'إبراهيم', 'عمر', 'علي', 'خالد', 'طارق', 'حسن',
            'فاطمة', 'مريم', 'نور', 'سارة', 'آية', 'منى', 'هبة', 'ياسمين', 'رنا', 'دينا',
        ];
        $lastNames = [
            'حسن', 'السيد', 'إبراهيم', 'عبدالرحمن', 'الشافعي', 'منصور', 'كامل', 'فؤاد', 'سليم', 'عبدالله',
            'محفوظ', 'المصري', 'صلاح', 'جمال', 'نصر', 'رشوان', 'فاروق', 'الخطيب', 'عامر', 'حجازي',
        ];

        $cancerCatalog = [
            ['type' => 'سرطان الثدي الغازي', 'site' => 'الثدي الأيمن', 'hist' => 'Invasive Ductal Carcinoma', 'grade' => 'Grade 2', 'system' => 'TNM', 't' => 'T2', 'n' => 'N1', 'm' => 'M0', 'stage' => 'Stage IIB', 'plan' => 'AC-T', 'modality' => TreatmentModality::Chemotherapy, 'cycles' => 8],
            ['type' => 'سرطان القولون والمستقيم', 'site' => 'القولون السيني', 'hist' => 'Adenocarcinoma', 'grade' => 'Grade 2', 'system' => 'TNM', 't' => 'T3', 'n' => 'N1', 'm' => 'M0', 'stage' => 'Stage IIIB', 'plan' => 'FOLFOX', 'modality' => TreatmentModality::Chemotherapy, 'cycles' => 12],
            ['type' => 'ليمفوما اللاهودجكين', 'site' => 'العقد اللمفاوية العنقية', 'hist' => 'DLBCL', 'grade' => 'High Grade', 'system' => 'Ann Arbor', 't' => null, 'n' => null, 'm' => null, 'stage' => 'Stage III', 'plan' => 'R-CHOP', 'modality' => TreatmentModality::Combined, 'cycles' => 6],
            ['type' => 'سرطان الرئة ذو الخلايا غير الصغيرة', 'site' => 'الفص العلوي الأيمن', 'hist' => 'Adenocarcinoma', 'grade' => 'Grade 3', 'system' => 'TNM', 't' => 'T3', 'n' => 'N2', 'm' => 'M0', 'stage' => 'Stage IIIA', 'plan' => 'Anti-PD-1 Immunotherapy', 'modality' => TreatmentModality::Immunotherapy, 'cycles' => 6],
            ['type' => 'سرطان البروستاتا', 'site' => 'البروستاتا', 'hist' => 'Acinar Adenocarcinoma', 'grade' => 'Gleason 4+3', 'system' => 'TNM', 't' => 'T2c', 'n' => 'N0', 'm' => 'M0', 'stage' => 'Stage IIC', 'plan' => 'EBRT + Hormonal', 'modality' => TreatmentModality::Radiotherapy, 'cycles' => 5],
            ['type' => 'سرطان المبيض', 'site' => 'المبيض الأيسر', 'hist' => 'High-Grade Serous Carcinoma', 'grade' => 'Grade 3', 'system' => 'FIGO', 't' => null, 'n' => null, 'm' => null, 'stage' => 'FIGO IIIC', 'plan' => 'Carboplatin / Paclitaxel', 'modality' => TreatmentModality::Chemotherapy, 'cycles' => 6],
        ];

        $statuses = ['active', 'active', 'active', 'remission', 'surveillance', 'progression', 'palliative', 'recurrence'];
        $recists = [RecistResponse::Cr, RecistResponse::Pr, RecistResponse::Sd, RecistResponse::Pd];
        $aeTerms = ['Peripheral Neuropathy', 'Nausea & Vomiting', 'Neutropenia', 'Fatigue', 'Skin Rash', 'Mucositis'];
        $delayReasons = ['انخفاض ANC', 'نقص الصفائح الدموية', 'التهاب تنفسي حاد', 'طلب المريض وتأجيل إداري'];

        $created = 0;

        for ($i = 1; $i <= 60; $i++) {
            $phone = '0109'.str_pad((string) $i, 7, '0', STR_PAD_LEFT);
            $exists = Patient::withoutGlobalScopes()
                ->where('doctor_id', $doctor->id)
                ->where('phone', $phone)
                ->exists();

            if ($exists) {
                continue;
            }

            $first = $firstNames[($i - 1) % count($firstNames)];
            $last = $lastNames[(($i - 1) * 3) % count($lastNames)];
            $gender = (($i - 1) % count($firstNames)) >= 10 ? 'female' : 'male';
            $age = 28 + (($i * 7) % 48);

            $patient = Patient::create([
                'doctor_id' => $doctor->id,
                'branch_id' => $branch?->id,
                'name' => "{$first} {$last} ({$i})",
                'phone' => $phone,
                'age' => $age,
                'gender' => $gender,
                'address' => 'القاهرة - مدينة نصر - شارع عباس العقاد',
                'extra_data' => ['demo_seed' => 'oncology_60'],
            ]);

            $created++;

            // Leave every 10th patient without an oncology profile to showcase the "بدون ملف أورام" filter
            if ($i % 10 === 0) {
                continue;
            }

            $cancer = $cancerCatalog[($i - 1) % count($cancerCatalog)];
            $status = $statuses[($i - 1) % count($statuses)];
            $hasMetastasis = in_array($status, ['progression', 'palliative'], true) || ($i % 7 === 0);

            $profile = OncologyProfile::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'branch_id' => $branch?->id,
                'cancer_type' => $cancer['type'],
                'primary_site' => $cancer['site'],
                'histological_type' => $cancer['hist'],
                'tumor_grade' => $cancer['grade'],
                'staging_system' => $cancer['system'],
                'stage_type' => 'clinical',
                'tnm_t' => $cancer['t'],
                'tnm_n' => $cancer['n'],
                'tnm_m' => $hasMetastasis && $cancer['m'] !== null ? 'M1' : $cancer['m'],
                'overall_stage' => $hasMetastasis && $cancer['system'] === 'TNM' ? 'Stage IV' : $cancer['stage'],
                'diagnosis_date' => now()->subDays(30 + ($i * 9))->toDateString(),
                'staging_date' => now()->subDays(25 + ($i * 9))->toDateString(),
                'has_metastasis' => $hasMetastasis,
                'metastasis_sites' => $hasMetastasis ? ['العظام', 'الكبد'] : null,
                'ecog_score' => $i % 4,
                'treatment_intent' => $hasMetastasis ? TreatmentIntent::Palliative : TreatmentIntent::Curative,
                'disease_status' => $status,
                'allergies' => $i % 5 === 0 ? 'بنسلين' : null,
                'comorbidities' => $i % 4 === 0 ? 'السكري، ضغط الدم' : null,
            ]);

            // Create active/planned treatment plan with cycles
            $totalCycles = $cancer['cycles'];
            $plan = OncologyTreatmentPlan::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'branch_id' => $branch?->id,
                'oncology_profile_id' => $profile->id,
                'plan_name' => $cancer['plan'],
                'modality' => $cancer['modality'],
                'intent' => $profile->treatment_intent,
                'status' => $status === 'remission' ? 'completed' : 'active',
                'start_date' => now()->subDays(21 * ($i % 4))->toDateString(),
                'total_cycles' => $totalCycles,
                'cycle_length_days' => 21,
            ]);

            $completedCount = $status === 'remission' ? $totalCycles : ($i % max(2, $totalCycles - 1));
            $isDelayed = ($i % 5 === 0) && $completedCount < $totalCycles;

            for ($c = 1; $c <= $totalCycles; $c++) {
                $cycleStatus = match (true) {
                    $c <= $completedCount => CycleStatus::Completed,
                    $isDelayed && $c === $completedCount + 1 => CycleStatus::Delayed,
                    default => CycleStatus::Scheduled,
                };

                OncologyTreatmentCycle::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'branch_id' => $branch?->id,
                    'treatment_plan_id' => $plan->id,
                    'cycle_number' => $c,
                    'session_number' => 1,
                    'scheduled_date' => now()->addDays(($c - $completedCount - 1) * 21)->toDateString(),
                    'actual_date' => $cycleStatus === CycleStatus::Completed ? now()->subDays(($completedCount - $c + 1) * 21)->toDateString() : null,
                    'status' => $cycleStatus,
                    'delay_days' => $cycleStatus === CycleStatus::Delayed ? 7 : null,
                    'delay_reason' => $cycleStatus === CycleStatus::Delayed ? $delayReasons[$i % count($delayReasons)] : null,
                ]);
            }

            // Add lab alerts on subset of patients
            if ($i % 3 === 0) {
                $isCritical = ($i % 9 === 0);
                OncologyLabResult::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'branch_id' => $branch?->id,
                    'panel_category' => LabPanelCategory::Cbc,
                    'test_code' => $isCritical ? 'ANC' : 'PLT',
                    'test_name' => $isCritical ? 'الخلايا المتعادلة (ANC)' : 'الصفائح الدموية (PLT)',
                    'value_numeric' => $isCritical ? 0.42 : 95,
                    'unit' => '×10³/µL',
                    'test_date' => now()->subDays($i % 6)->toDateString(),
                    'flag' => $isCritical ? LabFlag::CriticalLow : LabFlag::WarningLow,
                    'alert_message' => $isCritical ? 'انخفاض حرج يتطلب مراجعة فورية قبل الدورة القادمة.' : 'نقص متوسط يتطلب متابعة الطبيب.',
                    'threshold_reference' => 'CTCAE v5.0',
                    'requires_doctor_review' => true,
                ]);
            }

            // Add adverse events on subset of patients
            if ($i % 4 === 0) {
                $grade = ($i % 8 === 0) ? 3 : (($i % 3) + 1);
                OncologyAdverseEvent::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'branch_id' => $branch?->id,
                    'treatment_plan_id' => $plan->id,
                    'event_term' => $aeTerms[$i % count($aeTerms)],
                    'ctcae_version' => '5.0',
                    'ctcae_grade' => $grade,
                    'onset_date' => now()->subDays(2 + ($i % 10))->toDateString(),
                    'outcome' => AdverseEventOutcome::Ongoing,
                    'action_taken' => $grade >= 3 ? AdverseEventAction::DoseDelay : AdverseEventAction::SupportiveCare,
                    'is_serious' => $grade >= 4,
                    'progression_history' => [[
                        'date' => now()->subDays(2 + ($i % 10))->toDateString(),
                        'grade' => $grade,
                        'outcome' => 'ongoing',
                        'note' => 'تسجيل أولي للحالة',
                        'recorded_by' => $doctor->name,
                    ]],
                ]);
            }

            // Add imaging response assessment on subset of patients
            if ($i % 3 === 1) {
                $rad = Radiology::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'branch_id' => $branch?->id,
                    'type' => $cancer['system'] === 'Ann Arbor' ? RadiologyType::PetCt : RadiologyType::CtScan,
                    'title' => 'تقييم استجابة بعد الدورات',
                    'radiology_date' => now()->subDays(5 + ($i % 20))->toDateString(),
                    'status' => RadiologyStatus::Normal,
                ]);

                OncologyImagingAssessment::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'branch_id' => $branch?->id,
                    'radiology_id' => $rad->id,
                    'treatment_plan_id' => $plan->id,
                    'assessment_system' => $cancer['system'] === 'Ann Arbor' ? ResponseAssessmentSystem::Deauville : ResponseAssessmentSystem::Recist11,
                    'recist_category' => $cancer['system'] === 'Ann Arbor' ? null : $recists[$i % count($recists)],
                    'deauville_score' => $cancer['system'] === 'Ann Arbor' ? (($i % 5) + 1) : null,
                    'assessed_at' => $rad->radiology_date,
                ]);
            }

            // Add a few symptom reports (some urgent)
            if ($i % 12 === 0 || $i % 15 === 0) {
                $urgent = ($i % 12 === 0);
                OncologySymptomReport::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'temperature' => $urgent ? 38.6 : 37.3,
                    'vomiting_count' => $urgent ? 4 : 1,
                    'warning_signs' => $urgent ? ['chills'] : [],
                    'notes' => $urgent ? 'حرارة مرتفعة ورعشة بعد الجلسة الأخيرة' : 'غثيان خفيف متقطع',
                    'is_urgent' => $urgent,
                ]);
            }
        }

        $this->command?->info("Seeded {$created} demo oncology patients for Dr. {$doctor->name} (branch: {$branch?->name}).");
    }
}
