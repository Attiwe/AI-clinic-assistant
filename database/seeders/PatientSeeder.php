<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PatientSeeder extends Seeder
{
    /**
     * Number of patients to seed.
     */
    public int $count = 600;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure at least one primary doctor exists
        $doctor = Doctor::first() ?? Doctor::create([
            'email' => 'admin@gmail.com',
            'name' => 'د. إبراهيم سامي',
            'phone' => '01150629726',
            'doctor_phone' => '01207391561',
            'clinic_name' => 'عيادة الشفاء الطبية',
            'specialty' => 'باطنة عامة',
            'subscription_plan' => 'pro',
            'subscription_ends_at' => now()->addYear(),
            'approval_status' => 'approved',
            'approved_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $doctors = Doctor::pluck('id')->toArray();
        if (empty($doctors)) {
            $doctors = [$doctor->id];
        }

        $branches = Branch::pluck('id')->toArray();

        $chronicDiseasesPool = [
            'السكري من النوع الثاني',
            'ارتفاع ضغط الدم',
            'قصور الشرايين التاجية',
            'الربو الشعبي',
            'ارتفاع نسبة الكوليسترول',
            'قصور نشاط الغدة الدرقية',
            'التهاب المفاصل العظمي',
            'حساسية الصدر المزمنة',
        ];

        $allergiesPool = [
            'بنسلين (Penicillin)',
            'أسبرين (Aspirin)',
            'أدوية السولفا (Sulfa)',
            'إيبوبروفين (Ibuprofen)',
            'حليب ولاكتوز',
            'مكسرات',
        ];

        $medicationsPool = [
            'سيدوفاج 850 مجم',
            'كونكور 5 مجم',
            'أملور 5 مجم',
            'فنتولين بخاخ',
            'إلتروكسين 50 ميكروجرام',
            'أوميبرازول 20 مجم',
            'أسبرين أطفال 81 مجم',
        ];

        $surgeriesPool = [
            'استئصال الزائدة الدودية (2018)',
            'استئصال المرارة بالمنظار (2020)',
            'جراحة انزلاق غضروفي (2021)',
            'استئصال اللوزتين (2015)',
            'قسطرة استكشافية للقلب (2022)',
        ];

        // Seed patients in chunks of 100 for optimal memory and speed
        $chunkSize = 100;
        $totalChunks = (int) ceil($this->count / $chunkSize);

        $this->command?->info("بدء إنشاء {$this->count} مريض بحسابات وبيانات طبية شائعة...");

        DB::transaction(function () use ($totalChunks, $chunkSize, $doctors, $branches, $chronicDiseasesPool, $allergiesPool, $medicationsPool, $surgeriesPool) {
            for ($c = 0; $c < $totalChunks; $c++) {
                $currentBatchSize = min($chunkSize, $this->count - ($c * $chunkSize));

                $patients = Patient::factory()->count($currentBatchSize)->make()->each(function ($patient) use ($doctors, $branches) {
                    $patient->doctor_id = fake()->randomElement($doctors);
                    if (! empty($branches) && fake()->boolean(60)) {
                        $patient->branch_id = fake()->randomElement($branches);
                    }
                    $patient->save();
                });

                foreach ($patients as $index => $patient) {
                    // Seed medical info for ~50% of patients
                    if (fake()->boolean(50)) {
                        $chronic = fake()->boolean(60) ? fake()->randomElements($chronicDiseasesPool, rand(1, 2)) : [];
                        $allergies = fake()->boolean(30) ? fake()->randomElements($allergiesPool, rand(1, 2)) : [];
                        $meds = ! empty($chronic) ? fake()->randomElements($medicationsPool, rand(1, 2)) : [];

                        $patient->medicalInfo()->create([
                            'chronic_diseases' => $chronic,
                            'allergies' => $allergies,
                            'current_medications' => $meds,
                            'previous_surgeries' => fake()->boolean(20) ? fake()->randomElements($surgeriesPool, 1) : [],
                            'family_medical_history' => fake()->boolean(30) ? 'تاريخ عائلي لمرض السكر وضغط الدم' : null,
                            'smoking_status' => fake()->randomElement(['never', 'former', 'current']),
                            'exercise_frequency' => fake()->randomElement(['none', 'light', 'moderate', 'active']),
                        ]);
                    }

                    // Seed condition for ~25% of patients
                    if (fake()->boolean(25)) {
                        $patient->conditions()->create([
                            'type' => 'chronic_disease',
                            'value' => fake()->randomElement($chronicDiseasesPool),
                        ]);
                    }

                    // Seed 1-2 appointments for ~20% of patients
                    if ($index % 5 === 0) {
                        $isPast = fake()->boolean(70);
                        $aptDate = $isPast
                            ? now()->subDays(rand(1, 120))
                            : now()->addDays(1 + ($patient->id % 60)); // Spread future appointments across 60 distinct future days

                        $hours = [9, 10, 11, 12, 14, 15, 16, 17, 18];
                        $timeSlot = sprintf('%02d:00:00', $hours[($patient->id + $index) % count($hours)]);

                        try {
                            Appointment::create([
                                'doctor_id' => $patient->doctor_id,
                                'branch_id' => $patient->branch_id,
                                'patient_id' => $patient->id,
                                'appointment_date' => $aptDate->format('Y-m-d'),
                                'appointment_time' => $timeSlot,
                                'status' => $isPast ? 'completed' : 'scheduled',
                                'type' => fake()->randomElement(['first_visit', 'follow_up', 'routine_check', 'emergency']),
                                'diagnosis' => $isPast ? fake()->randomElement(['متابعة دورية', 'فحص عام', 'التهاب بسيط', 'ارتفاع في ضغط الدم']) : null,
                            ]);
                        } catch (\Throwable $e) {
                            // Ignore rare unique slot collision during seeding
                        }
                    }
                }
            }
        });

        $this->command?->info("تم إنشاء {$this->count} مريض بنجاح!");
    }
}
