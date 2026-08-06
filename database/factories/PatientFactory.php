<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);

        $maleFirstNames = [
            'أحمد', 'محمد', 'محمود', 'مصطفى', 'إبراهيم', 'علي', 'حازم', 'طارق', 'كريم',
            'عمر', 'يوسف', 'خالد', 'زياد', 'سيف', 'عبد الرحمن', 'عبد الله', 'عمرو', 'حسن',
            'حسين', 'إسلام', 'شريف', 'ياسين', 'وائل', 'رامز', 'سامح', 'وليد', 'حمزة',
            'بلال', 'مالك', 'يحيى', 'سامي', 'تامر', 'أشرف', 'أيمن', 'عصام', 'إيهاب',
        ];

        $femaleFirstNames = [
            'فاطمة', 'مريم', 'نورهان', 'سارة', 'هاجر', 'أمنية', 'دعاء', 'شيماء', 'آية',
            'أسماء', 'رنا', 'ياسمين', 'منى', 'هبة', 'مي', 'سلمى', 'ندى', 'إيمان',
            'رحمة', 'حبيبة', 'شهد', 'نور', 'فرح', 'هنا', 'فريدة', 'ريم', 'بسنت',
            'ميرنا', 'علا', 'داليا', 'جهاد', 'نهى', 'رضوى', 'ياسمينة', 'ملك',
        ];

        $lastNames = [
            'عبد العزيز', 'عبد الرحمن', 'محمود', 'إبراهيم', 'فتحي', 'السيد', 'حسن',
            'حسين', 'توفيق', 'ممدوح', 'الشافعي', 'النجار', 'رضوان', 'مصطفى', 'خليل',
            'الجمال', 'حمودة', 'صبري', 'الفقي', 'زكي', 'عبد الله', 'صلاح', 'فؤاد', 'سالم',
            'الغندور', 'الباز', 'الشريف', 'زهران', 'البقلي', 'عبد السلام', 'بدوي', 'عمران',
            'العوضي', 'منصور', 'البحيري', 'سليمان', 'الشبراوي', 'الجزار', 'سليم', 'جابر',
        ];

        $firstName = $gender === 'male'
            ? fake()->randomElement($maleFirstNames)
            : fake()->randomElement($femaleFirstNames);
        $middleName = fake()->randomElement($maleFirstNames);
        $lastName = fake()->randomElement($lastNames);

        $fullName = "{$firstName} {$middleName} {$lastName}";

        $phonePrefixes = ['010', '011', '012', '015'];
        $phone = fake()->randomElement($phonePrefixes).fake()->numerify('########');

        $emergencyPrefix = fake()->randomElement($phonePrefixes);
        $emergencyPhone = $emergencyPrefix.fake()->numerify('########');
        $emergencyName = fake()->randomElement($maleFirstNames).' '.fake()->randomElement($lastNames);

        $governorates = [
            'القاهرة - المعادي - شارع 9',
            'القاهرة - مدينة نصر - مكرم عبيد',
            'القاهرة - التجمع الخامس - الشويفات',
            'القاهرة - مصر الجديدة - شارع الميرغني',
            'الجيزة - الدقي - شارع مصدق',
            'الجيزة - المهندسين - شارع جامعة الدول',
            'الجيزة - 6 أكتوبر - الحي المتميز',
            'الإسكندرية - سموحة - شارع فوزي معاذ',
            'الإسكندرية - ميامي - طريق الكورنيش',
            'المنصورة - شارع المشاية السفلى',
            'طنطا - شارع النحاس',
            'الزقازيق - القومية',
            'أسيوط - شارع الجمهورية',
            'المنيا - كورنيش النيل',
            'بنها - الفلل',
            'شبين الكوم - شارع صبري أبو علم',
            'السويس - شارع الجلاء',
            'الإسماعيلية - حي الأشجار',
            'بورسعيد - شارع 23 يوليو',
        ];

        $age = fake()->numberBetween(5, 82);
        $birthDate = now()->subYears($age)->subDays(rand(1, 350));

        $isFlagged = fake()->boolean(12);
        $flagReasons = [
            'حساسية مفرطة للبنسلين وأدوية السولفا',
            'تأخر عن المواعيد بشكل متكرر',
            'حالة حرجة تحذر من المجهود الشديد',
            'متأخر في سداد المستحقات المالية',
            'مريض سكر ضغط غير منتظم',
        ];

        return [
            'doctor_id' => Doctor::factory(),
            'branch_id' => null,
            'name' => $fullName,
            'phone' => $phone,
            'age' => $age,
            'birth_date' => $birthDate->format('Y-m-d'),
            'gender' => $gender,
            'blood_type' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']),
            'national_id' => fake()->boolean(70) ? fake()->numerify('2###########') : null,
            'address' => fake()->randomElement($governorates),
            'emergency_contact_name' => $emergencyName,
            'emergency_contact_phone' => $emergencyPhone,
            'last_visit_date' => fake()->optional(0.85)->dateTimeBetween('-1 year', 'now'),
            'is_flagged' => $isFlagged,
            'flag_reason' => $isFlagged ? fake()->randomElement($flagReasons) : null,
            'notes' => fake()->optional(0.4)->randomElement([
                'مريض يحتاج عناية خاصة أثناء أخذ العينات',
                'يفضل المواعيد الصباحية دائماً',
                'لديه استفسارات كثيرة عن العلاج والبدائل',
                'متابع في مركز متخصص للقلب',
                'تم التحويل من عيادة د. أحمد عبد اللطيف',
            ]),
        ];
    }
}
