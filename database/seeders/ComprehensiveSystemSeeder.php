<?php

namespace Database\Seeders;

use App\Enums\ApprovalStatus;
use App\Enums\BraceType;
use App\Enums\MedicalRequestPriority;
use App\Enums\MedicalRequestStatus;
use App\Enums\OrthodonticCaseStatus;
use App\Enums\ProviderType as ProviderTypeEnum;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Enums\ToothCondition;
use App\Enums\TreatmentStatus;
use App\Models\AiSummary;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\ClinicMedicine;
use App\Models\ClinicSale;
use App\Models\DailyCashRegister;
use App\Models\DentalTooth;
use App\Models\Doctor;
use App\Models\Expense;
use App\Models\FollowUp;
use App\Models\MedicalRequest;
use App\Models\MedicalRequestStatusHistory;
use App\Models\NutritionSession;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\OrthodonticSession;
use App\Models\Patient;
use App\Models\PhysioSession;
use App\Models\Prescription;
use App\Models\ProviderType;
use App\Models\Radiology;
use App\Models\ServiceProvider;
use App\Models\StaffMember;
use App\Models\Transaction;
use App\Models\WhatsappMessage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ComprehensiveSystemSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info('🚀 بدء إنشاء وتجهيز الداتا الشاملة لكافة أقسام المنظومة...');

        // ──────────────────────────────────────────────────────────
        // 1. الطبيب الرئيسي والمسؤول
        // ──────────────────────────────────────────────────────────
        $doctor = Doctor::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'د. إبراهيم سامي',
                'phone' => '01150629726',
                'doctor_phone' => '01207391561',
                'clinic_name' => 'عيادة الشفاء الطبية المتكاملة',
                'specialty' => 'باطنة عامة وخبرة إكلينيكية',
                'subscription_plan' => 'pro',
                'billing_cycle' => 'monthly',
                'subscription_ends_at' => now()->addYear(),
                'approval_status' => ApprovalStatus::Approved,
                'approved_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
                'pharmacy_enabled' => true,
                'booking_slug' => 'dr-ibrahim-sami',
                'appointment_duration_minutes' => 30,
            ]
        );

        $this->command?->info('✓ تم تجهيز حساب الطبيب الرئيسي: admin@gmail.com');

        // ──────────────────────────────────────────────────────────
        // 2. الفروع (Branches)
        // ──────────────────────────────────────────────────────────
        $branchMain = Branch::firstOrCreate(
            ['doctor_id' => $doctor->id, 'name' => 'فرع المعادي (الرئيسي)'],
            [
                'address' => 'القاهرة - المعادي - 15 شارع 9 أمام محطة المترو',
                'phone' => '01012345678',
                'is_active' => true,
                'is_default' => true,
            ]
        );

        $branchGiza = Branch::firstOrCreate(
            ['doctor_id' => $doctor->id, 'name' => 'فرع المهندسين'],
            [
                'address' => 'الجيزة - المهندسين - 22 شارع جامعة الدول العربية',
                'phone' => '01198765432',
                'is_active' => true,
                'is_default' => false,
            ]
        );

        $branchAlex = Branch::firstOrCreate(
            ['doctor_id' => $doctor->id, 'name' => 'فرع الإسكندرية'],
            [
                'address' => 'الإسكندرية - سموحة - شارع فوزي معاذ',
                'phone' => '01234567890',
                'is_active' => true,
                'is_default' => false,
            ]
        );

        $branches = [$branchMain->id, $branchGiza->id, $branchAlex->id];
        $this->command?->info('✓ تم إنشاء 3 فروع للعيادة.');

        // ──────────────────────────────────────────────────────────
        // 3. موظفو العيادة (Staff Members)
        // ──────────────────────────────────────────────────────────
        StaffMember::firstOrCreate(
            ['doctor_id' => $doctor->id, 'email' => 'reception@clinic.com'],
            [
                'name' => 'سارة محمود (استقبال)',
                'password' => Hash::make('password'),
                'phone' => '01011112222',
                'job_title' => 'موظفة استقبال وقيد مواعيد',
                'branch_id' => $branchMain->id,
                'is_active' => true,
                'permissions' => ['patients.view', 'patients.create', 'appointments.manage'],
            ]
        );

        StaffMember::firstOrCreate(
            ['doctor_id' => $doctor->id, 'email' => 'accountant@clinic.com'],
            [
                'name' => 'علي النجار (محاسب)',
                'password' => Hash::make('password'),
                'phone' => '01033334444',
                'job_title' => 'محاسب ومسؤول الخزينة',
                'branch_id' => $branchMain->id,
                'is_active' => true,
                'permissions' => ['accounting.manage', 'expenses.manage', 'reports.view'],
            ]
        );

        StaffMember::firstOrCreate(
            ['doctor_id' => $doctor->id, 'email' => 'nurse@clinic.com'],
            [
                'name' => 'إيمان حسن (تمريض)',
                'password' => Hash::make('password'),
                'phone' => '01055556666',
                'job_title' => 'ممرضة وتجهيز الحالات',
                'branch_id' => $branchGiza->id,
                'is_active' => true,
                'permissions' => ['patients.view', 'vitals.create'],
            ]
        );

        $this->command?->info('✓ تم إنشاء طاقم العمل والسكرتارية والمحاسبة.');

        // ──────────────────────────────────────────────────────────
        // 4. صيدلية العيادة والأدوية (Clinic Inventory)
        // ──────────────────────────────────────────────────────────
        $medicinesList = [
            ['name' => 'بنادول إكسترا (Panadol Extra)', 'purchase_price' => 25.00, 'selling_price' => 35.00, 'stock_quantity' => 150, 'barcode' => '6221001001'],
            ['name' => 'أوجمنتين 1 جم (Augmentin 1g)', 'purchase_price' => 85.00, 'selling_price' => 110.00, 'stock_quantity' => 80, 'barcode' => '6221001002'],
            ['name' => 'كتافلام 50 مجم (Cataflam 50mg)', 'purchase_price' => 30.00, 'selling_price' => 45.00, 'stock_quantity' => 120, 'barcode' => '6221001003'],
            ['name' => 'أوميز 20 مجم (Omez 20mg)', 'purchase_price' => 40.00, 'selling_price' => 58.00, 'stock_quantity' => 90, 'barcode' => '6221001004'],
            ['name' => 'كونكور 5 مجم (Concor 5mg)', 'purchase_price' => 50.00, 'selling_price' => 70.00, 'stock_quantity' => 60, 'barcode' => '6221001005'],
            ['name' => 'سيدوفاج 850 مجم (Cidophage 850mg)', 'purchase_price' => 20.00, 'selling_price' => 32.00, 'stock_quantity' => 200, 'barcode' => '6221001006'],
            ['name' => 'بروفين 400 مجم (Brufen 400mg)', 'purchase_price' => 28.00, 'selling_price' => 42.00, 'stock_quantity' => 110, 'barcode' => '6221001007'],
            ['name' => 'فنتولين بخاخ (Ventolin Inhaler)', 'purchase_price' => 45.00, 'selling_price' => 65.00, 'stock_quantity' => 40, 'barcode' => '6221001008'],
            ['name' => 'كتافاست 50 مجم (Catafast)', 'purchase_price' => 35.00, 'selling_price' => 50.00, 'stock_quantity' => 95, 'barcode' => '6221001009'],
            ['name' => 'ألفنترن أقراص (Alphintern)', 'purchase_price' => 32.00, 'selling_price' => 48.00, 'stock_quantity' => 140, 'barcode' => '6221001010'],
            ['name' => 'راني 150 مجم (Rani)', 'purchase_price' => 18.00, 'selling_price' => 28.00, 'stock_quantity' => 85, 'barcode' => '6221001011'],
            ['name' => 'بايسولفون شراب (Bisolvon)', 'purchase_price' => 22.00, 'selling_price' => 34.00, 'stock_quantity' => 50, 'barcode' => '6221001012'],
            ['name' => 'إلتروكسين 50 ميكروجرام (Eltroxin 50mcg)', 'purchase_price' => 40.00, 'selling_price' => 60.00, 'stock_quantity' => 70, 'barcode' => '6221001013'],
            ['name' => 'جافيسكون شراب (Gaviscon)', 'purchase_price' => 65.00, 'selling_price' => 90.00, 'stock_quantity' => 45, 'barcode' => '6221001014'],
            ['name' => 'نيوروتون أمبولات (Neuroton)', 'purchase_price' => 38.00, 'selling_price' => 55.00, 'stock_quantity' => 65, 'barcode' => '6221001015'],
        ];

        $createdMedicines = [];
        foreach ($medicinesList as $med) {
            $createdMedicines[] = ClinicMedicine::firstOrCreate(
                ['doctor_id' => $doctor->id, 'name' => $med['name']],
                array_merge($med, [
                    'branch_id' => $branchMain->id,
                    'unit' => 'علبة',
                    'low_stock_threshold' => 15,
                    'is_active' => true,
                ])
            );
        }

        $this->command?->info('✓ تم تجهيز مخزون الصيدلية بأحدث الأدوية والمستلزمات.');

        // ──────────────────────────────────────────────────────────
        // 5. مقدمو الخدمات الخارجيين (Service Providers & Labs)
        // ──────────────────────────────────────────────────────────
        $this->call(ProviderTypeSeeder::class);

        $radType = ProviderType::where('slug', ProviderTypeEnum::Radiology->value)->first();
        $labType = ProviderType::where('slug', ProviderTypeEnum::Laboratory->value)->first();

        $providerElBorg = ServiceProvider::firstOrCreate(
            ['doctor_id' => $doctor->id, 'name' => 'معامل البرج للتحاليل الطبية'],
            [
                'provider_type_id' => $labType?->id,
                'email' => 'elborg@example.com',
                'phone' => '19200',
                'address' => 'القاهرة - المعادي - شارع 9',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $providerAlfaScan = ServiceProvider::firstOrCreate(
            ['doctor_id' => $doctor->id, 'name' => 'مركز القاهرة للأشعة والتصوير الطبي'],
            [
                'provider_type_id' => $radType?->id,
                'email' => 'cairorad@example.com',
                'phone' => '19333',
                'address' => 'الجيزة - المهندسين - شارع البطل أحمد عبد العزيز',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->command?->info('✓ تم ربط معامل ومراكز الأشعة الخارجية بالمنظومة.');

        // ──────────────────────────────────────────────────────────
        // 6. تأكيد وجود المرضى وتوزيعهم
        // ──────────────────────────────────────────────────────────
        if (Patient::count() < 100) {
            $seeder = new PatientSeeder;
            $seeder->count = 600;
            $seeder->setCommand($this->command);
            $seeder->run();
        }

        Patient::query()->update(['doctor_id' => $doctor->id]);
        $patients = Patient::all();

        $this->command?->info("✓ إجمالي المرضى الحالي المسجل لدى الطبيب: {$patients->count()} مريض.");

        // ──────────────────────────────────────────────────────────
        // 7. المواعيد والكشوفات (Appointments)
        // ──────────────────────────────────────────────────────────
        $diagnoses = [
            'التهاب حاد بالشعب الهوائية وتمدد بالمجرى الهوائي',
            'ارتجاع المريء والقولون العصبي الوظيفي',
            'النزلة المعوية والجفاف البسيط',
            'التهاب الجيوب الأنفية الحاد',
            'ارتفاع ضغط الدم والسكري غير المنتظم',
            'فحص روتيني وتقييم الدورة الدموية',
            'متابعة مستوى السكر التراكمي ووظائف الكلى',
            'حساسية صدرية وتشنج شعبي',
            'التهاب المفاصل والفقرات القطنية',
        ];

        $chiefComplaints = [
            'صداع مستمر وزغللة في العين مع ارتفاع حرارة',
            'ألم شديد بالمعدة بعد تناول الوجبات',
            'سعال جاف مستمر منذ أسبوع',
            'دوخة ودوار عند الوقوف المفاجئ',
            'ألم في أسفل الظهر يمتد للساق اليمنى',
            'ضيق في التنفس وكتمة بالصدر',
            'تعب عام وإرهاق بدون مجهود شاق',
        ];

        $timeSlotsPool = ['09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00', '12:00:00', '14:00:00', '14:30:00', '15:00:00', '16:00:00', '16:30:00', '17:00:00', '17:30:00', '18:00:00'];

        $createdAppointments = [];

        DB::transaction(function () use ($patients, $doctor, $branches, $diagnoses, $chiefComplaints, $timeSlotsPool, &$createdAppointments) {
            $futureCount = 0;
            $baseDate = today();

            foreach ($patients as $idx => $patient) {
                // 1. Every patient gets 1 past completed appointment
                $pastDate = (clone $baseDate)->subDays(rand(1, 120));
                $pastTimeSlot = fake()->randomElement($timeSlotsPool);
                $branchId = $branches[$idx % count($branches)];

                $fee = fake()->randomElement([250.00, 300.00, 350.00, 400.00]);

                $pastApt = Appointment::create([
                    'doctor_id' => $doctor->id,
                    'branch_id' => $branchId,
                    'patient_id' => $patient->id,
                    'appointment_date' => $pastDate->format('Y-m-d'),
                    'appointment_time' => $pastTimeSlot,
                    'status' => 'completed',
                    'type' => fake()->randomElement(['first_visit', 'follow_up', 'routine_check', 'emergency']),
                    'diagnosis' => fake()->randomElement($diagnoses),
                    'chief_complaint' => fake()->randomElement($chiefComplaints),
                    'fee' => $fee,
                    'paid_amount' => $fee,
                    'payment_method' => fake()->randomElement(['cash', 'visa', 'vodafone_cash']),
                    'payment_status' => 'paid',
                    'booking_source' => fake()->randomElement(['dashboard', 'whatsapp', 'online']),
                    'notes' => 'حالة مستقرة وتم الكشف ورصف العلاج اللازم',
                ]);

                $createdAppointments[] = $pastApt;

                Transaction::create([
                    'doctor_id' => $doctor->id,
                    'branch_id' => $branchId,
                    'patient_id' => $patient->id,
                    'type' => 'income',
                    'category' => 'كشف ومتابعة',
                    'amount' => $fee,
                    'payment_method' => $pastApt->payment_method,
                    'reference_type' => Appointment::class,
                    'reference_id' => $pastApt->id,
                    'description' => "رسوم كشف المريض {$patient->name}",
                    'transaction_date' => $pastDate->format('Y-m-d'),
                ]);

                // 2. 50% of patients get a future active appointment with unique non-colliding slots
                if ($idx % 2 === 0) {
                    $slotsPerDay = count($timeSlotsPool);
                    $dayOffset = (int) floor($futureCount / $slotsPerDay) + 1;
                    $slotIdx = $futureCount % $slotsPerDay;
                    $futureDate = (clone $baseDate)->addDays($dayOffset);
                    $futureTimeSlot = $timeSlotsPool[$slotIdx];
                    $futureCount++;

                    $status = ($idx % 4 === 0) ? 'confirmed' : 'scheduled';
                    $futurePaid = ($status === 'confirmed') ? 100.00 : 0.00;

                    try {
                        $futureApt = Appointment::create([
                            'doctor_id' => $doctor->id,
                            'branch_id' => $branches[($idx + 1) % count($branches)],
                            'patient_id' => $patient->id,
                            'appointment_date' => $futureDate->format('Y-m-d'),
                            'appointment_time' => $futureTimeSlot,
                            'status' => $status,
                            'type' => fake()->randomElement(['follow_up', 'routine_check']),
                            'diagnosis' => null,
                            'chief_complaint' => fake()->randomElement($chiefComplaints),
                            'fee' => $fee,
                            'paid_amount' => $futurePaid,
                            'payment_method' => fake()->randomElement(['cash', 'visa', 'vodafone_cash']),
                            'payment_status' => ($futurePaid > 0) ? 'partial' : 'unpaid',
                            'booking_source' => fake()->randomElement(['dashboard', 'whatsapp', 'online']),
                            'notes' => 'حجز موعد مسبق للمتابعة',
                        ]);

                        $createdAppointments[] = $futureApt;

                        if ($futurePaid > 0) {
                            Transaction::create([
                                'doctor_id' => $doctor->id,
                                'branch_id' => $futureApt->branch_id,
                                'patient_id' => $patient->id,
                                'type' => 'income',
                                'category' => 'دفعة مقدمة حجز',
                                'amount' => $futurePaid,
                                'payment_method' => $futureApt->payment_method,
                                'reference_type' => Appointment::class,
                                'reference_id' => $futureApt->id,
                                'description' => "دفعة حجز المريض {$patient->name}",
                                'transaction_date' => $futureDate->format('Y-m-d'),
                            ]);
                        }
                    } catch (\Throwable $e) {
                        // Skip constraint collision on slot if any
                    }
                }
            }
        });

        $this->command?->info('✓ تم إنشاء مئات المواعيد والكشوفات مع سجل المعاملات المالية.');

        // ──────────────────────────────────────────────────────────
        // 8. الروشتات الرقمية (Prescriptions)
        // ──────────────────────────────────────────────────────────
        $completedApts = array_filter($createdAppointments, fn ($apt) => $apt->status === 'completed');
        $prescriptionCount = 0;

        foreach ($completedApts as $apt) {
            $med = $medicinesList[rand(0, count($medicinesList) - 1)];

            Prescription::create([
                'appointment_id' => $apt->id,
                'patient_id' => $apt->patient_id,
                'doctor_id' => $doctor->id,
                'branch_id' => $apt->branch_id,
                'medication_name' => $med['name'],
                'dosage' => 'قرص واحد',
                'frequency' => 'كل 12 ساعة بعد الأكل',
                'duration' => 'لمدة 7 أيام',
                'instructions' => 'الالتزام بالمواعيد وشرب كميات كافية من الماء',
                'prescription_date' => $apt->appointment_date,
            ]);
            $prescriptionCount++;
        }

        $this->command?->info("✓ تم إنشاء {$prescriptionCount} روشتة طبية رقمية.");

        // ──────────────────────────────────────────────────────────
        // 9. المتابعات التلقائية عبر الواتساب (Follow-Ups)
        // ──────────────────────────────────────────────────────────
        $followUpReplies = [
            'الحمد لله أنا كويس جداً العلاج جاب نتيجة ممتازة',
            'لسه فيه وجع خفيف بس أفضل بكتير من الأول شكراً دكتور',
            'الألم زاد علي شوية ومحتاج استشارة ضروري',
            'تحسنت تماماً والحمد لله حرارتي نزلت',
            'لسه القولون تعبان شوية بعد الأكل',
        ];

        foreach ($completedApts as $i => $apt) {
            $hasReplied = ($i % 2 === 0);
            $reply = $hasReplied ? $followUpReplies[$i % count($followUpReplies)] : null;
            $risk = ($i % 7 === 0) ? 'warning' : 'normal';

            FollowUp::create([
                'appointment_id' => $apt->id,
                'patient_id' => $apt->patient_id,
                'doctor_id' => $doctor->id,
                'branch_id' => $apt->branch_id,
                'scheduled_at' => $apt->appointment_date->addDays(5),
                'sent_at' => $apt->appointment_date->addDays(5),
                'message_sent' => 'رسالة متابعة تلقائية للاطمئنان على صحتك ومدى تحسن حالتك مع العلاج',
                'status' => $hasReplied ? 'replied' : 'sent',
                'patient_reply' => $reply,
                'reply_received_at' => $hasReplied ? now()->subHours(rand(1, 24)) : null,
                'requires_doctor_review' => ($risk === 'warning'),
                'risk_level' => $risk,
                'ai_analysis' => $hasReplied ? json_encode([
                    'risk_level' => $risk,
                    'analysis' => ($risk === 'warning') ? 'يحتاج متابعة الطبيب لمراجعة الجرعة' : 'حالة مستقرة وتحسن ممتاز',
                ]) : null,
            ]);
        }

        $this->command?->info('✓ تم إدراج سجلات المتابعة الذكية للواتساب وتحليلات الـ AI.');

        // ──────────────────────────────────────────────────────────
        // 10. مبيعات الصيدلية بالعيادة (Clinic Sales)
        // ──────────────────────────────────────────────────────────
        foreach (array_slice($patients->toArray(), 0, 60) as $index => $patData) {
            $med = $createdMedicines[$index % count($createdMedicines)];

            $invNumber = 'INV-'.time().'-'.str_pad($index + 1, 4, '0', STR_PAD_LEFT);

            $sale = ClinicSale::create([
                'doctor_id' => $doctor->id,
                'branch_id' => $branches[$index % count($branches)],
                'patient_id' => $patData['id'],
                'invoice_number' => $invNumber,
                'total_amount' => $med->selling_price * 2,
                'paid_amount' => $med->selling_price * 2,
                'sold_at' => now()->subDays(rand(1, 30)),
            ]);

            $sale->items()->create([
                'medicine_id' => $med->id,
                'quantity' => 2,
                'unit_price' => $med->selling_price,
                'subtotal' => $med->selling_price * 2,
            ]);
        }

        $this->command?->info('✓ تم إنشاء مبيعات الصيدلية والفواتير.');

        // ──────────────────────────────────────────────────────────
        // 11. المصروفات والخزينة اليومية (Expenses & Cash Register)
        // ──────────────────────────────────────────────────────────
        $expenseCategories = [
            'مستلزمات طبية وتطهير',
            'إيجار مقر العيادة',
            'فواتير الكهرباء والمياه',
            'صيانة وتحديث أجهزة',
            'أدوات مكتبية ومطبوعات',
            'رواتب ونثريات',
        ];

        for ($d = 30; $d >= 0; $d--) {
            $regDate = now()->subDays($d)->format('Y-m-d');

            $inc = Transaction::where('doctor_id', $doctor->id)
                ->where('type', 'income')
                ->whereDate('transaction_date', $regDate)
                ->sum('amount');

            $expAmount = rand(0, 3) > 0 ? rand(200, 1500) : 0;

            if ($expAmount > 0) {
                Expense::create([
                    'doctor_id' => $doctor->id,
                    'branch_id' => $branchMain->id,
                    'category' => fake()->randomElement($expenseCategories),
                    'amount' => $expAmount,
                    'description' => 'شراء وتجهيز مستلزمات دورية للعيادة',
                    'expense_date' => $regDate,
                ]);

                Transaction::create([
                    'doctor_id' => $doctor->id,
                    'branch_id' => $branchMain->id,
                    'type' => 'expense',
                    'category' => 'مصروفات تشغيل',
                    'amount' => $expAmount,
                    'payment_method' => 'cash',
                    'description' => 'مصروفات تشغيل العيادة اليومية',
                    'transaction_date' => $regDate,
                ]);
            }

            DailyCashRegister::updateOrCreate(
                [
                    'doctor_id' => $doctor->id,
                    'branch_id' => $branchMain->id,
                    'register_date' => $regDate,
                ],
                [
                    'opening_balance' => 500.00,
                    'total_income' => $inc,
                    'total_expenses' => $expAmount,
                    'closing_balance' => 500.00 + $inc - $expAmount,
                    'cash_in_hand' => 500.00 + $inc - $expAmount,
                    'is_closed' => true,
                    'closed_at' => now()->subDays($d)->setHour(22),
                ]
            );
        }

        $this->command?->info('✓ تم إنشاء إغلاقات الخزينة اليومية والمصروفات بالكامل.');

        // ──────────────────────────────────────────────────────────
        // 12. طلبات الأشعة والتحاليل الطبية (Radiology & Medical Requests)
        // ──────────────────────────────────────────────────────────
        $radTitles = [
            ['title' => 'أشعة سينية على الصدر', 'type' => RadiologyType::Xray, 'part' => 'الصدر والقفس الصدري'],
            ['title' => 'أشعة مقطعية على المخ', 'type' => RadiologyType::CtScan, 'part' => 'الرأس والمخ'],
            ['title' => 'رنين مغناطيسي على الركبة اليمنى', 'type' => RadiologyType::Mri, 'part' => 'الركبة اليمنى'],
            ['title' => 'موجات صوتية على البطن والحوض', 'type' => RadiologyType::Ultrasound, 'part' => 'البطن والحوض'],
        ];

        foreach (array_slice($patients->toArray(), 0, 80) as $i => $pat) {
            $radData = $radTitles[$i % count($radTitles)];

            Radiology::create([
                'patient_id' => $pat['id'],
                'doctor_id' => $doctor->id,
                'branch_id' => $branches[$i % count($branches)],
                'service_provider_id' => $providerAlfaScan->id,
                'type' => $radData['type'],
                'title' => $radData['title'],
                'body_part' => $radData['part'],
                'radiology_date' => now()->subDays(rand(1, 40))->format('Y-m-d'),
                'status' => RadiologyStatus::Normal,
                'result' => 'الفحص طبيعي ولا توجد أي التئامات أو التهاب غير عادي',
                'notes' => 'تم الفحص في مركز الأشعة بنجاح',
            ]);

            $medReq = MedicalRequest::create([
                'uuid' => (string) Str::uuid(),
                'doctor_id' => $doctor->id,
                'patient_id' => $pat['id'],
                'branch_id' => $branches[$i % count($branches)],
                'service_provider_id' => $providerElBorg->id,
                'provider_type_id' => $labType?->id,
                'request_type' => 'laboratory',
                'title' => 'تحليل سكر تراكمي HbA1c + وظائف كبد',
                'description' => 'مطلوب قياس نسبة السكر التراكمي وتنزيل التقرير',
                'priority' => MedicalRequestPriority::Normal,
                'status' => MedicalRequestStatus::Completed,
                'result_summary' => 'النتيجة 6.8% (تحت السيطرة مع العلاج)',
                'completed_at' => now()->subDays(rand(1, 20)),
            ]);

            MedicalRequestStatusHistory::create([
                'medical_request_id' => $medReq->id,
                'from_status' => 'pending',
                'to_status' => 'completed',
                'changed_by_type' => 'provider',
                'changed_by_id' => $providerElBorg->id,
                'notes' => 'تم إرفاق نتيجة التحليل الإلكترونية',
            ]);
        }

        $this->command?->info('✓ تم إدراج الفحوصات والتحاليل ونتائج الأشعة.');

        // ──────────────────────────────────────────────────────────
        // 13. البيانات التخصصية (أسنان، علاج طبيعي، تغذية، تقويم)
        // ──────────────────────────────────────────────────────────
        // الأسنان
        $toothSurfaces = ['MO', 'DO', 'MOD', 'O', 'B'];
        $patArray = $patients->toArray();
        $patCount = count($patArray);

        // الأسنان — 30% من المرضى
        $dentalSlice = array_slice($patArray, 0, (int) ($patCount * 0.3));
        foreach ($dentalSlice as $pIdx => $pData) {
            DentalTooth::create([
                'patient_id' => $pData['id'],
                'doctor_id' => $doctor->id,
                'branch_id' => $branches[$pIdx % count($branches)],
                'tooth_number' => rand(11, 48),
                'surface' => $toothSurfaces[$pIdx % count($toothSurfaces)],
                'condition' => ToothCondition::Caries,
                'treatment_plan' => 'حشو عصب + تاج سيراميك',
                'treatment_status' => TreatmentStatus::Completed,
                'notes' => 'تم تنظيف الجذور ووضع الحشوة المؤقتة بنجاح',
            ]);
        }

        // العلاج الطبيعي — 20% من المرضى
        $physioStart = (int) ($patCount * 0.1);
        $physioSlice = array_slice($patArray, $physioStart, (int) ($patCount * 0.2));
        foreach ($physioSlice as $pIdx => $pData) {
            PhysioSession::create([
                'patient_id' => $pData['id'],
                'doctor_id' => $doctor->id,
                'branch_id' => $branches[$pIdx % count($branches)],
                'session_number' => 1,
                'session_date' => now()->subDays(rand(1, 15)),
                'pain_scale' => rand(3, 7),
                'range_of_motion' => ['عادي في الانحناء الأمامي', 'محدود في الدوران الجانبي'],
                'techniques_used' => ['علاج يدوي', 'موجات فوق صوتية', 'تمارين إطالة'],
                'exercises_prescribed' => 'تمارين الجسر وتقوية عضلات الظهر السفلية',
                'patient_progress' => 'تحسن في درجة الألم بنسبة 40%',
            ]);
        }

        // التغذية — 15% من المرضى
        $nutrStart = (int) ($patCount * 0.35);
        $nutrSlice = array_slice($patArray, $nutrStart, (int) ($patCount * 0.15));
        foreach ($nutrSlice as $pIdx => $pData) {
            $w = rand(70, 110);
            $h = rand(165, 185);
            $bmi = round($w / (($h / 100) ** 2), 1);

            NutritionSession::create([
                'patient_id' => $pData['id'],
                'doctor_id' => $doctor->id,
                'branch_id' => $branches[$pIdx % count($branches)],
                'session_number' => 1,
                'session_date' => now()->subDays(rand(1, 20)),
                'weight' => $w,
                'height' => $h,
                'bmi' => $bmi,
                'body_fat_percentage' => rand(22, 35),
                'muscle_mass' => rand(30, 45),
                'calories' => 1800,
                'carbs_grams' => 180,
                'protein_grams' => 120,
                'fat_grams' => 50,
                'meal_breakfast' => '2 بيضة مسلوقة + قطعة جبن قريش + ربع رغيف بلدي',
                'meal_lunch' => 'صدر دجاج مشوي + طبق سلطة خضراء + 5 معالق أرز مسلوق',
                'meal_dinner' => 'علبة زبادي لايت + ثمرة فاكهة (تفاح أو موز)',
                'diet_notes' => 'شرب 3 ليتر مياه يومياً والمشي 30 دقيقة',
            ]);
        }

        // حالات التقويم — 5% من المرضى
        $orthoStart = (int) ($patCount * 0.55);
        $orthoSlice = array_slice($patArray, $orthoStart, (int) ($patCount * 0.05));
        foreach ($orthoSlice as $pIdx => $pData) {
            $case = OrthodonticCase::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $pData['id'],
                'branch_id' => $branches[$pIdx % count($branches)],
                'brace_type' => BraceType::Metal,
                'status' => OrthodonticCaseStatus::Active,
                'start_date' => now()->subMonths(3),
                'estimated_duration_months' => 18,
                'total_amount' => 15000.00,
                'paid_amount' => 4500.00,
                'notes' => 'تقويم معدني تقليدي للفكين العلوي والسفلي',
            ]);

            OrthodonticSession::create([
                'orthodontic_case_id' => $case->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $branches[$pIdx % count($branches)],
                'session_number' => 1,
                'session_date' => now()->subMonths(1),
                'adjustments_made' => 'شد السلك العلوي وتغيير الأربطة المطاطية',
                'next_appointment_date' => now()->addDays(15),
            ]);

            OrthodonticPayment::create([
                'orthodontic_case_id' => $case->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $branches[$pIdx % count($branches)],
                'amount' => 1500.00,
                'payment_date' => now()->subMonths(1),
                'notes' => 'القسط الشهري الأول',
            ]);
        }

        $this->command?->info('✓ تم إنشاء سجلات الأسنان، العلاج الطبيعي، التغذية، والتقويم.');

        // ──────────────────────────────────────────────────────────
        // 14. سجلات المحادثات والـ AI والواتساب
        // ──────────────────────────────────────────────────────────
        $aiSlice = array_slice($patArray, 0, (int) ($patCount * 0.15));
        foreach ($aiSlice as $pData) {
            AiSummary::create([
                'patient_id' => $pData['id'],
                'doctor_id' => $doctor->id,
                'summary' => 'المريض يعاني من حالة استقرار صحي عام مع وجود متابعة دورية لقياس ضغط الدم والسكر.',
                'generated_at' => now()->subDays(rand(1, 10)),
            ]);

            WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $pData['id'],
                'direction' => 'outbound',
                'message_type' => 'text',
                'content' => 'مرحباً بك عزيزي المريض، نذكرك بموعد استشارتك القادمة في عيادة الشفاء.',
                'status' => 'delivered',
            ]);
        }

        $this->command?->info('✓ تم إنشاء سجلات الذكاء الاصطناعي ورسائل الواتساب.');
        $this->command?->info('🎉 اكتملت عملية ملء المنظومة بكافة البيانات وهمية بنجاح 100%!');
    }
}
