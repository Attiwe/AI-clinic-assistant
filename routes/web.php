<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/test-wa', function () {
    $doctor = \App\Models\Doctor::first();
    $patient = \App\Models\Patient::where('phone', '01150629726')->first();
    
    if (!$doctor || !$doctor->whatsapp_phone_number_id || !$doctor->whatsapp_access_token) {
        return 'Credentials missing in DB.';
    }
    
    try {
        $service = \App\Services\WhatsApp\WhatsAppService::forDoctor($doctor->whatsapp_phone_number_id, $doctor->whatsapp_access_token);
        $result = $service->sendText($patient->phone, 'مرحباً بك في عيادة الشفاء! هذا اختبار لنظام الواتساب المربوط بالذكاء الاصطناعي. كيف يمكننا مساعدتك اليوم؟');
        return $result;
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/', function () {
    return redirect()->route('login');
});

// WhatsApp Webhook (Meta Verification & Incoming Messages)
Route::get('webhook/whatsapp', [\App\Http\Controllers\WhatsAppWebhookController::class, 'verify']);
Route::post('webhook/whatsapp', [\App\Http\Controllers\WhatsAppWebhookController::class, 'handle']);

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
        Route::resource('patients', PatientController::class);

        // Appointments
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
        Route::post('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
        Route::resource('appointments', AppointmentController::class);

        // Prescriptions
        Route::post('/appointments/{appointment}/prescriptions', [\App\Http\Controllers\PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::delete('/prescriptions/{prescription}', [\App\Http\Controllers\PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');

        // Follow-ups
        Route::post('/follow-ups/{follow_up}/review', [FollowUpController::class, 'markReviewed'])->name('follow-ups.review');
        Route::resource('follow-ups', FollowUpController::class)->only(['index', 'show']);

        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    });
});

// ──────────────────────────────────────────────────────────────────────────
// Super Admin Panel Routes
// ──────────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login.post');
    });

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

        // Doctors Management
        Route::get('/doctors', [\App\Http\Controllers\Admin\DoctorController::class, 'index'])->name('doctors.index');
        Route::get('/doctors/{doctor}', [\App\Http\Controllers\Admin\DoctorController::class, 'show'])->name('doctors.show');
        Route::post('/doctors/{doctor}/toggle', [\App\Http\Controllers\Admin\DoctorController::class, 'toggleActive'])->name('doctors.toggle');
        Route::post('/doctors/{doctor}/extend', [\App\Http\Controllers\Admin\DoctorController::class, 'extendTrial'])->name('doctors.extend-trial');
        Route::post('/doctors/{doctor}/update-plan', [\App\Http\Controllers\Admin\DoctorController::class, 'updatePlan'])->name('doctors.update-plan');
    });
});

