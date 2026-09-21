<?php

namespace App\Console\Commands;

use App\Actions\GeneratePatientRiskAnalysis;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Radiology;
use Illuminate\Console\Command;

class CreatePredictiveRiskTestPatientCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clinic:test-prediction {--patient= : رقم مريض موجود لفحصه، أو اتركها فارغة لإنشاء مريض تجريبي كامل}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'إنشاء مريض تجريبي ببيانات وفحوصات تراكمية لاختبار محرك الاستشراف والتنبؤ السريري';

    /**
     * Execute the console command.
     */
    public function handle(GeneratePatientRiskAnalysis $action): int
    {
        $patientId = $this->option('patient');

        if ($patientId) {
            $patient = Patient::find($patientId);
            if (! $patient) {
                $this->error("المريض برقم {$patientId} غير موجود.");

                return Command::FAILURE;
            }
            $doctor = $patient->doctor ?? Doctor::first();
        } else {
            $doctor = Doctor::first();
            if (! $doctor) {
                $this->error('لم يتم العثور على أي طبيب في النظام. يرجى إنشاء طبيب أولاً.');

                return Command::FAILURE;
            }

            $this->info("جاري إنشاء مريض تجريبي متكامل تحت إشراف د. {$doctor->name}...");

            $patient = Patient::create([
                'doctor_id' => $doctor->id,
                'name' => 'عمر سالم الشمري (مريض اختبار الاستشراف التنبؤي)',
                'phone' => '05'.rand(10000000, 99999999),
                'gender' => 'male',
                'age' => 52,
                'birth_date' => now()->subYears(52)->format('Y-m-d'),
                'address' => 'الرياض - حي الملز',
                'blood_type' => 'O+',
                'is_active' => true,
            ]);

            $patient->medicalInfo()->create([
                'weight' => 98,
                'height' => 172,
                'chronic_diseases' => ['السمنة المفرطة', 'ارتفاع طفيف في ضغط الدم'],
                'family_history' => ['السكري النوع الثاني للأب', 'اعتلال كلوي للأم'],
                'allergies' => ['البنسلين'],
            ]);

            $appointment = Appointment::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'appointment_date' => now()->format('Y-m-d'),
                'appointment_time' => '10:00:00',
                'status' => 'completed',
                'notes' => 'زيارة متابعة دورية ومراجعة نتائج الفحوصات المخبرية الأخيرة.',
            ]);

            // 1. HbA1c Longitudinal Trend (3 points: 5.5% -> 6.1% -> 6.8%)
            Radiology::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'type' => RadiologyType::LabTest,
                'title' => 'فحص السكر التراكمي (HbA1c)',
                'result' => '5.5%',
                'radiology_date' => now()->subMonths(6),
                'status' => RadiologyStatus::Normal,
            ]);

            Radiology::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'type' => RadiologyType::LabTest,
                'title' => 'فحص السكر التراكمي (HbA1c)',
                'result' => '6.1%',
                'radiology_date' => now()->subMonths(3),
                'status' => RadiologyStatus::Abnormal,
            ]);

            Radiology::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'type' => RadiologyType::LabTest,
                'title' => 'فحص السكر التراكمي (HbA1c)',
                'result' => '6.8%',
                'radiology_date' => now()->subDays(5),
                'status' => RadiologyStatus::Abnormal,
            ]);

            // 2. Fasting Plasma Glucose
            Radiology::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'type' => RadiologyType::LabTest,
                'title' => 'سكر الصائم Fasting Blood Sugar',
                'result' => '134 mg/dL',
                'radiology_date' => now()->subDays(5),
                'status' => RadiologyStatus::Abnormal,
            ]);

            // 3. Renal Markers (Creatinine + eGFR)
            Radiology::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'type' => RadiologyType::LabTest,
                'title' => 'وظائف كلى - الكرياتينين Serum Creatinine',
                'result' => '0.9 mg/dL',
                'radiology_date' => now()->subMonths(5),
                'status' => RadiologyStatus::Normal,
            ]);

            Radiology::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'type' => RadiologyType::LabTest,
                'title' => 'وظائف كلى - الكرياتينين Serum Creatinine',
                'result' => '1.6 mg/dL',
                'radiology_date' => now()->subDays(7),
                'status' => RadiologyStatus::Abnormal,
            ]);

            Radiology::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'type' => RadiologyType::LabTest,
                'title' => 'معدل الترشيح الكبيبي eGFR',
                'result' => '49 mL/min/1.73m²',
                'radiology_date' => now()->subDays(7),
                'status' => RadiologyStatus::Abnormal,
            ]);

            // 4. Prescriptions
            Prescription::create([
                'appointment_id' => $appointment->id,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'medication_name' => 'Prednisone 20mg (كورتيزون)',
                'dosage' => '20mg',
                'frequency' => 'مرة يومياً صباحاً',
                'duration' => '30 يوماً',
                'prescription_date' => now()->subDays(15),
            ]);

            Prescription::create([
                'appointment_id' => $appointment->id,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'medication_name' => 'Ibuprofen 400mg (مسكن NSAID)',
                'dosage' => '400mg',
                'frequency' => 'عند اللزوم',
                'duration' => '14 يوماً',
                'prescription_date' => now()->subDays(10),
            ]);
        }

        $this->info("جاري تشغيل محرك الاستشراف والتنبؤ السريري للمريض: {$patient->name} (ID: {$patient->id})...");

        $assessment = $action->execute($patient, $doctor);

        $this->newLine();
        $this->info('════════════════════════════════════════════════════════════════════════════════');
        $this->info('  نتائج محرك الاستشراف والتنبؤ السريري (Predictive Clinical Risk Engine)  ');
        $this->info('════════════════════════════════════════════════════════════════════════════════');
        $this->newLine();

        $findings = $assessment->risk_findings ?? [];

        if (empty($findings)) {
            $this->warn('لم يتم اكتشاف مخاطر وشيكة أو أن البيانات غير كافية.');
        } else {
            foreach ($findings as $idx => $finding) {
                $num = $idx + 1;
                $level = strtoupper($finding['risk_level'] ?? 'LOW');
                $levelColor = match ($finding['risk_level'] ?? '') {
                    'high' => 'error',
                    'moderate' => 'warn',
                    default => 'info',
                };

                $this->line("<{$levelColor}>[{$num}] {$finding['potential_condition']} (مستوى الخطر: {$level})</{$levelColor}>");
                $this->line("   - التصنيف الطبي: {$finding['category']}");
                $this->line("   - قوة الأدلة: {$finding['evidence_strength']}");
                $this->line("   - الأفق الزمني المتوقع: {$finding['timeframe_horizon']}");
                if (! empty($finding['icd10_hint'])) {
                    $this->line("   - رمز ICD-10 المقترح: {$finding['icd10_hint']}");
                }
                $this->line("   - الاستدلال السريري: {$finding['clinical_rationale']}");

                if (! empty($finding['supporting_evidence'])) {
                    $this->line('   - الأدلة السريرية المساندة:');
                    foreach ($finding['supporting_evidence'] as $ev) {
                        $trend = $ev['trend_direction'] ? " [اتجاه: {$ev['trend_direction']}]" : '';
                        $prev = ! empty($ev['previous_value']) ? " (سابقاً: {$ev['previous_value']})" : '';
                        $this->line("     * {$ev['factor_name']}: {$ev['current_value']}{$prev}{$trend} - المصدر: {$ev['source_type']} #{$ev['source_id']}");
                    }
                }

                if (! empty($finding['actionable_recommendations'])) {
                    $this->line('   - التوصيات السريرية المقترحة:');
                    foreach ($finding['actionable_recommendations'] as $rec) {
                        $this->line("     • {$rec}");
                    }
                }

                $this->newLine();
            }
        }

        $url = url("/doctor/patients/{$patient->id}");
        $this->info('════════════════════════════════════════════════════════════════════════════════');
        $this->info('✅ رابط معاينة ملف المريض في المتصفح:');
        $this->line("<href={$url}>{$url}</>");
        $this->info('════════════════════════════════════════════════════════════════════════════════');

        return Command::SUCCESS;
    }
}
