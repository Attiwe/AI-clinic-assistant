<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->call([
            AdminSeeder::class,
            ProviderTypeSeeder::class,
            OncologyClinicalThresholdSeeder::class,
            OncologyProtocolSeeder::class,
        ]);

        $doctor = Doctor::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'د. إبراهيم سامي',
                'phone' => '01150629726',
                'doctor_phone' => '01207391561',
                'clinic_name' => 'عيادة الشفاء',
                'specialty' => 'باطنة عامة',
                'subscription_plan' => 'pro',
                'subscription_ends_at' => now()->addYear(),
                'approval_status' => 'approved',
                'approved_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        // Guard: skip patient/appointment seeding if this doctor already has patients.
        // This makes the seeder safe to run on production without causing duplicates.
        if ($doctor->patients()->exists()) {
            return;
        }

        $patients = Patient::factory()->count(10)->create([
            'doctor_id' => $doctor->id,
            'phone' => '01150629726',
        ]);

        foreach ($patients as $patient) {
            $patient->medicalInfo()->create([
                'chronic_diseases' => fake()->boolean(40) ? ['السكر', 'ضغط الدم'] : [],
                'allergies' => fake()->boolean(20) ? ['بنسلين'] : [],
            ]);

            if (fake()->boolean(30)) {
                $patient->conditions()->create([
                    'type' => 'chronic_disease',
                    'value' => 'السكري النوع الثاني',
                ]);
            }
        }

        $followUpExamples = [
            'الحمد لله أنا كويس',
            'لسه فيه ألم شوية بس أحسن من الأول',
            'مش كويس خالص، الألم زاد',
            'تحسنت بنسبة كبيرة شكراً',
            'لسه محتاج متابعة، النبض عالي',
        ];

        // Unique time slots pool to avoid duplicate slot violations on the same day.
        $timeSlotsPool = ['09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00', '12:00:00', '14:00:00', '14:30:00', '15:00:00'];

        foreach ($patients as $i => $patient) {
            $completedApt = Appointment::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'appointment_date' => now()->subDays(rand(1, 30)),
                'appointment_time' => '10:00:00',
                'status' => 'completed',
                'type' => 'first_visit',
                'diagnosis' => 'التهاب بسيط',
            ]);

            if ($i < 7) {
                $followUp = FollowUp::create([
                    'appointment_id' => $completedApt->id,
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'scheduled_at' => $completedApt->appointment_date->addDays(7),
                    'sent_at' => $completedApt->appointment_date->addDays(7),
                    'message_sent' => 'رسالة متابعة تلقائية للاطمئنان على صحتك',
                    'status' => $i < 4 ? 'replied' : 'sent',
                    'risk_level' => 'normal',
                ]);

                if ($i < 4) {
                    $reply = $followUpExamples[$i] ?? 'الحمد لله أنا كويس';
                    $followUp->update([
                        'patient_reply' => $reply,
                        'reply_received_at' => now()->subHours(rand(1, 48)),
                        'requires_doctor_review' => $i < 2,
                        'ai_analysis' => json_encode([
                            'risk_level' => $i < 2 ? 'warning' : 'normal',
                            'analysis' => $i < 2
                                ? 'يحتاج لمتابعة الطبيب — يوجد تحسن جزئي فقط'
                                : 'تحسن ملحوظ، لا يحتاج تدخل الطبيب حالياً',
                        ]),
                    ]);
                }
            } else {
                FollowUp::create([
                    'appointment_id' => $completedApt->id,
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'scheduled_at' => now()->addDays(rand(1, 5)),
                    'status' => 'pending',
                    'risk_level' => 'normal',
                ]);
            }

            if (fake()->boolean(50)) {
                // Use a unique date per patient (offset by patient index) to avoid
                // duplicate slot constraint (uq_active_doctor_slot) violations.
                $futureDate = now()->addDays(1 + $i);
                $timeSlot = $timeSlotsPool[$i % count($timeSlotsPool)];

                Appointment::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'appointment_date' => $futureDate,
                    'appointment_time' => $timeSlot,
                    'status' => 'scheduled',
                    'type' => 'follow_up',
                ]);
            }
        }
    }
}
