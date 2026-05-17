<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or Update Demo Doctor (Admin)
        $doctor = Doctor::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'د. إبراهيم سامي',
                'phone' => '01150629726',
                'clinic_name' => 'عيادة الشفاء',
                'specialty' => 'باطنة عامة',
                'subscription_plan' => 'pro',
                'subscription_ends_at' => now()->addYear(),
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        // 2. Create 10 Patients
        $patients = Patient::factory()->count(10)->create([
            'doctor_id' => $doctor->id,
            'phone' => '01150629726',
        ]);

        // 3. Add Medical Info & Conditions to patients
        foreach ($patients as $patient) {
            $patient->medicalInfo()->create([
                'chronic_diseases' => fake()->boolean(40) ? ['السكر', 'الضغط'] : [],
                'allergies' => fake()->boolean(20) ? ['بنسلين'] : [],
            ]);

            if (fake()->boolean(30)) {
                $patient->conditions()->create([
                    'type' => 'chronic_disease',
                    'value' => 'السكري النوع الثاني',
                ]);
            }
        }

        // 4. Create Appointments
        foreach ($patients as $patient) {
            // Past appointment
            Appointment::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'appointment_date' => now()->subDays(rand(1, 30)),
                'appointment_time' => '10:00:00',
                'status' => 'completed',
                'type' => 'first_visit',
                'diagnosis' => 'التهاب بسيط',
            ]);

            // Future appointment
            if (fake()->boolean(50)) {
                Appointment::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'appointment_date' => now()->addDays(rand(1, 7)),
                    'appointment_time' => fake()->randomElement(['11:00:00', '13:30:00', '16:00:00', '19:00:00']),
                    'status' => 'scheduled',
                    'type' => 'follow_up',
                ]);
            }
        }
    }
}
