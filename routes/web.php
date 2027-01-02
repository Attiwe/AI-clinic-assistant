<?php

use App\Http\Controllers\CloudApiWebhookController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\PatientAiChatController;
use App\Http\Controllers\Public\PatientMedicationController;
use App\Http\Controllers\Public\PatientSymptomController;
use App\Http\Controllers\Public\PatientPortalController;
use App\Http\Controllers\Public\PatientUploadController;
use App\Http\Controllers\WhatsAppWebhookController;
use App\Jobs\ProcessIncomingWhatsAppMessage;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WhatsappMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────────────────────
// Development/Debug Routes — Local environment only
// ──────────────────────────────────────────────────────────────────────────
if (App::isLocal()) {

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

// WhatsApp Webhooks — Cloud API (Official Meta)
Route::get('webhook/whatsapp/cloud', [CloudApiWebhookController::class, 'verify']);
Route::post('webhook/whatsapp/cloud', [CloudApiWebhookController::class, 'handle']);

// WhatsApp Webhook — Meta WhatsApp Cloud API (الجديد)
Route::match(['GET', 'POST'], '/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle']);

// Public digital prescription share route (accessible by patients without auth)
Route::get('/prescription/share/{appointment}/{token}', [PrescriptionController::class, 'share'])->name('prescriptions.share');

// ──────────────────────────────────────────────────────────────────────────
// Public Online Booking — no auth required, rate-limited
// ──────────────────────────────────────────────────────────────────────────
Route::middleware(['throttle:30,1'])->group(function () {
    Route::get('/book/{doctor_slug}', [BookingController::class, 'show'])
        ->name('public.booking.show');

    Route::get('/book/{doctor_slug}/check-active', [BookingController::class, 'checkActive'])
        ->name('public.booking.check-active');

    Route::post('/book/{doctor_slug}/cancel/{appointment}/{token}', [BookingController::class, 'cancel'])
        ->name('public.booking.cancel');

    Route::get('/book/{doctor_slug}/{branch_id}', [BookingController::class, 'show'])
        ->name('public.booking.show.branch');

    Route::post('/book/{doctor_slug}', [BookingController::class, 'store'])
        ->name('public.booking.store');

    Route::post('/book/{doctor_slug}/{branch_id}', [BookingController::class, 'store'])
        ->name('public.booking.store.branch');

    Route::get('/book/{doctor_slug}/confirm/{appointment}/{token}', [BookingController::class, 'confirm'])
        ->name('public.booking.confirm');
});

// ──────────────────────────────────────────────────────────────────────────
// Patient Portal — public, rate-limited, token-authenticated
// ──────────────────────────────────────────────────────────────────────────
Route::prefix('patient-portal')->name('patient-portal.')->group(function () {
    Route::get('/{token}', [PatientPortalController::class, 'show'])
        ->name('show');

    Route::get('/{token}/symptoms', [PatientSymptomController::class, 'create'])
        ->name('symptoms.create');
    Route::post('/{token}/symptoms', [PatientSymptomController::class, 'store'])
        ->middleware('throttle:20,10')
        ->name('symptoms.store');

    Route::get('/{token}/print-pdf', [PatientPortalController::class, 'printPdf'])
        ->name('print-pdf');

    Route::get('/{token}/download/{file}', [PatientPortalController::class, 'downloadFile'])
        ->name('download-file');

    Route::middleware(['throttle:5,10'])->group(function () {
        Route::post('/{token}/upload', [PatientUploadController::class, 'store'])
            ->name('upload');
    });

    Route::middleware(['throttle:30,1'])->group(function () {
        Route::post('/{token}/chat', [PatientAiChatController::class, 'send'])
            ->name('chat.send');
        Route::get('/{token}/chat/history', [PatientAiChatController::class, 'history'])
            ->name('chat.history');

        // Medication reminders & dose tracking
        Route::get('/{token}/medications', [PatientMedicationController::class, 'index'])
            ->name('medications.index');
        Route::post('/{token}/medications/dose/confirm', [PatientMedicationController::class, 'confirmDose'])
            ->name('medications.dose.confirm');
        Route::post('/{token}/medications/dose/snooze', [PatientMedicationController::class, 'snoozeDose'])
            ->name('medications.dose.snooze');
        Route::post('/{token}/medications/dose/skip', [PatientMedicationController::class, 'skipDose'])
            ->name('medications.dose.skip');
        Route::post('/{token}/push/subscribe', [PatientMedicationController::class, 'registerPushSubscription'])
            ->name('push.subscribe');
        Route::post('/{token}/push/unsubscribe', [PatientMedicationController::class, 'unregisterPushSubscription'])
            ->name('push.unsubscribe');
        Route::post('/{token}/notification-preferences', [PatientMedicationController::class, 'updateNotificationPreferences'])
            ->name('notification-preferences.update');
    });
});

// Load Split Routes
require __DIR__.'/auth.php';
require __DIR__.'/doctor.php';
require __DIR__.'/staff.php';
require __DIR__.'/admin.php';
require __DIR__.'/pharmacy.php';
require __DIR__.'/service_provider.php';
