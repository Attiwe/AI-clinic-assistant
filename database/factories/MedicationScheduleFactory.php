<?php

namespace Database\Factories;

use App\Enums\DoseFrequencyType;
use App\Models\Doctor;
use App\Models\MedicationSchedule;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicationScheduleFactory extends Factory
{
    protected $model = MedicationSchedule::class;

    public function definition(): array
    {
        $medications = [
            ['name' => 'بنادول إكسترا', 'dosage' => 'قرص واحد 500 مجم'],
            ['name' => 'كونكور', 'dosage' => '5 مجم صباحاً'],
            ['name' => 'جلوكوفاج', 'dosage' => '1000 مجم بعد الأكل'],
            ['name' => 'أوجمنتين', 'dosage' => '1 جم كل 12 ساعة'],
            ['name' => 'أوميبريزول', 'dosage' => '20 مجم قبل الإفطار'],
        ];

        $med = fake()->randomElement($medications);

        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'branch_id' => null,
            'prescription_id' => null,
            'medication_name' => $med['name'],
            'dosage' => $med['dosage'],
            'instructions' => 'تناول الدواء مع كوب ماء كبير بعد الوجبة',
            'frequency_type' => DoseFrequencyType::Daily,
            'dose_times' => ['08:00', '20:00'],
            'specific_days' => ['sat', 'sun', 'mon', 'tue', 'wed', 'thu', 'fri'],
            'interval_hours' => null,
            'timezone' => 'Africa/Cairo',
            'starts_at' => today(),
            'ends_at' => today()->addDays(30),
            'is_active' => true,
            'auto_remind' => true,
        ];
    }
}
