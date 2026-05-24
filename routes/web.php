<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CloudApiWebhookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\WhatsAppWebhookController;
use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────────────────────
// Development/Debug Routes — Local environment only
// ──────────────────────────────────────────────────────────────────────────
if (App::isLocal()) {

    Route::get('/test-wa', function () {
        $doctor = Doctor::first();
        $patient = Patient::where('phone', '01150629726')->first();

        if (! $doctor || ! $doctor->whatsapp_phone_number_id || ! $doctor->whatsapp_access_token) {
            return 'Credentials missing in DB.';
        }

        try {
            $service = WhatsAppDriverFactory::forDoctor($doctor);
            $result = $service->sendText($patient->phone, 'مرحباً بك في عيادة الشفاء! هذا اختبار لنظام الواتساب المربوط بالذكاء الاصطناعي. كيف يمكننا مساعدتك اليوم؟');

            return $result;
        } catch (Exception $e) {
            return 'Error: '.$e->getMessage();
        }
    });

    Route::get('/connect-whatsapp', function () {
        $apiUrl = rtrim(config('services.evolution.api_url'), '/');
        $instance = config('services.evolution.instance');
        $apiKey = config('services.evolution.api_key');

        // 1. Automatically configure Webhook in Evolution API so the user doesn't have to do it manually!
        try {
            // Use the LAN IP so Docker-based Evolution API can reach Laravel on the host
            $hostIp = gethostbyname(gethostname());
            $webhookUrl = "http://{$hostIp}:8000/webhook/whatsapp";

            Http::withHeaders([
                'apikey' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post($apiUrl.'/webhook/set/'.$instance, [
                'webhook' => [
                    'enabled' => true,
                    'url' => $webhookUrl,
                    'byEvents' => false,
                    'base64' => false,
                    'events' => ['MESSAGES_UPSERT'],
                ],
            ]);
        } catch (Exception $e) {
            // Ignore if instance doesn't exist yet
        }

        // 2. Request QR Code from Evolution API
        try {
            $response = Http::withHeaders([
                'apikey' => $apiKey,
            ])->get($apiUrl.'/instance/connect/'.$instance);

            $data = $response->json();

            $isConnected = isset($data['instance']['state']) && $data['instance']['state'] === 'open';
            $qrCodeBase64 = $data['base64'] ?? ($data['code'] ?? null);

            if (! $qrCodeBase64 && ! $isConnected) {
                // Let's try creating the instance first in case it's not created
                Http::withHeaders([
                    'apikey' => $apiKey,
                    'Content-Type' => 'application/json',
                ])->post($apiUrl.'/instance/create', [
                    'instanceName' => $instance,
                    'token' => $apiKey,
                    'qrcode' => true,
                ]);

                // Try getting QR code again
                sleep(1);
                $response = Http::withHeaders(['apikey' => $apiKey])->get($apiUrl.'/instance/connect/'.$instance);
                $data = $response->json();
                $qrCodeBase64 = $data['base64'] ?? ($data['code'] ?? null);
                $isConnected = isset($data['instance']['state']) && $data['instance']['state'] === 'open';
            }

            return view('connect_whatsapp', compact('qrCodeBase64', 'instance', 'isConnected'));

        } catch (Exception $e) {
            return 'تنبيه: لم نتمكن من الاتصال بسيرفر Evolution API المحلي المكتوب في .env على الرابط '.$apiUrl.'. تأكد من تشغيل سيرفر Evolution API لتتمكن من توليد الـ QR Code الخاص برقمك الحقيقي. الخطأ: '.$e->getMessage();
        }
    });

    // Interactive WhatsApp Booking Simulator (GET, POST, RESET)
    Route::get('/booking-simulator', function () {
        $doctor = Doctor::first();
        $patient = Patient::first();

        if (! $doctor || ! $patient) {
            return 'تنبيه: يجب إضافة طبيب ومريض واحد على الأقل في قاعدة البيانات لتجربة المحاكي.';
        }

        // Load active session state from cache
        $session = Cache::get("booking:{$doctor->id}:{$patient->id}");
        $sessionState = $session ? 'نشطة ('.$session['state'].')' : 'لا توجد جلسة حجز نشطة (اكتب "احجز" للبدء)';

        // Get messages history
        $history = WhatsappMessage::where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('booking_simulator', compact('doctor', 'patient', 'sessionState', 'history'));
    })->name('booking.simulator');

    Route::post('/booking-simulator/send', function (Request $request) {
        $doctor = Doctor::first();
        $patient = Patient::first();
        $message = $request->input('message');

        if ($doctor && $patient && ! empty($message)) {
            // Log inbound message
            $dbMessage = WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'inbound',
                'message_type' => 'text',
                'message_id' => 'sim_'.time(),
                'content' => $message,
                'status' => 'delivered',
            ]);

            // Process message synchronously for instant simulator response
            $job = new ProcessIncomingWhatsAppMessage($dbMessage, $doctor, $patient);
            app()->call([$job, 'handle']);
        }

        return redirect()->route('booking.simulator');
    })->name('booking.simulator.send');

    Route::post('/booking-simulator/reset', function () {
        $doctor = Doctor::first();
        $patient = Patient::first();

        if ($doctor && $patient) {
            // Clear booking session cache
            Cache::forget("booking:{$doctor->id}:{$patient->id}");
            // Delete messages history between them to clean up the simulator chat
            WhatsappMessage::where('patient_id', $patient->id)
                ->where('doctor_id', $doctor->id)
                ->delete();
        }

        return redirect()->route('booking.simulator');
    })->name('booking.simulator.reset');

} // end App::isLocal()

Route::get('/', function () {
    return redirect()->route('login');
});

// WhatsApp Webhooks — Evolution API
Route::get('webhook/whatsapp', [WhatsAppWebhookController::class, 'verify']);
Route::post('webhook/whatsapp', [WhatsAppWebhookController::class, 'handle']);

// WhatsApp Webhooks — Cloud API (Official Meta)
Route::get('webhook/whatsapp/cloud', [CloudApiWebhookController::class, 'verify']);
Route::post('webhook/whatsapp/cloud', [CloudApiWebhookController::class, 'handle']);

// Authentication Routes
Route::middleware(['guest'])->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');

    Route::middleware('throttle:5,1')->group(function () {
        Route::post('login', [LoginController::class, 'store']);
        Route::post('register', [RegisterController::class, 'store']);
    });

    Route::get('register', [RegisterController::class, 'create'])->name('register');
});

Route::middleware(['auth', 'tenant'])->group(function () {
    Route::post('logout', [LogoutController::class, 'destroy'])->name('logout');

    // Subscription routes (exempt from subscription check middleware)
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');

    // Core application routes (require active subscription or trial)
    Route::middleware(['subscription'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Settings
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

        // Patients
        Route::post('/patients/{patient}/flag', [PatientController::class, 'flag'])->name('patients.flag');
        Route::post('/patients/{patient}/unflag', [PatientController::class, 'unflag'])->name('patients.unflag');
        Route::post('/patients/{patient}/ai-summary/refresh', [PatientController::class, 'refreshAiSummary'])->name('patients.ai-summary.refresh');
        Route::post('/patients/{patient}/ai-summary/send', [PatientController::class, 'sendSummaryToWhatsapp'])->name('patients.ai-summary.send');
        Route::get('/patients/export/csv', [PatientController::class, 'exportCsv'])->name('patients.export-csv');
        Route::resource('patients', PatientController::class);

        // Appointments
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
        Route::post('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
        Route::resource('appointments', AppointmentController::class);

        // Prescriptions
        Route::post('/appointments/{appointment}/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');

        // Follow-ups
        Route::post('/follow-ups/{follow_up}/review', [FollowUpController::class, 'markReviewed'])->name('follow-ups.review');
        Route::resource('follow-ups', FollowUpController::class)->only(['index', 'show']);

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    });
});

// ──────────────────────────────────────────────────────────────────────────
// Super Admin Panel Routes
// ──────────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Doctors Management
        Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
        Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');
        Route::post('/doctors/{doctor}/toggle', [DoctorController::class, 'toggleActive'])->name('doctors.toggle');
        Route::post('/doctors/{doctor}/extend', [DoctorController::class, 'extendTrial'])->name('doctors.extend-trial');
        Route::post('/doctors/{doctor}/update-plan', [DoctorController::class, 'updatePlan'])->name('doctors.update-plan');
    });
});
