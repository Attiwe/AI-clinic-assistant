<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\ClinicMedicineController;
use App\Http\Controllers\ClinicSaleController;
use App\Http\Controllers\CloudApiWebhookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DentalToothController;
use App\Http\Controllers\DoctorPharmacyController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NutritionSessionController;
use App\Http\Controllers\OrthodonticCaseController;
use App\Http\Controllers\OrthodonticPaymentController;
use App\Http\Controllers\OrthodonticPhotoController;
use App\Http\Controllers\OrthodonticSessionController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientImportController;
use App\Http\Controllers\Pharmacy\PharmacyController;
use App\Http\Controllers\PhysioSessionController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\PatientAiChatController;
use App\Http\Controllers\Public\PatientPortalController;
use App\Http\Controllers\Public\PatientUploadController;
use App\Http\Controllers\RadiologyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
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

// Public digital prescription share route (accessible by patients without auth)
Route::get('/prescription/share/{appointment}/{token}', [PrescriptionController::class, 'share'])->name('prescriptions.share');

// ──────────────────────────────────────────────────────────────────────────
// Public Online Booking — no auth required, rate-limited
// ──────────────────────────────────────────────────────────────────────────
Route::middleware(['throttle:5,10'])->group(function () {
    Route::get('/book/{doctor_slug}', [BookingController::class, 'show'])
        ->name('public.booking.show');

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

    Route::middleware(['throttle:5,10'])->group(function () {
        Route::post('/{token}/upload', [PatientUploadController::class, 'store'])
            ->name('upload');
    });

    Route::middleware(['throttle:30,1'])->group(function () {
        Route::post('/{token}/chat', [PatientAiChatController::class, 'send'])
            ->name('chat.send');
        Route::get('/{token}/chat/history', [PatientAiChatController::class, 'history'])
            ->name('chat.history');
    });
});

Route::middleware(['guest'])->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');

    Route::middleware('throttle:5,1')->group(function () {
        Route::post('login', [LoginController::class, 'store']);
        Route::post('register', [RegisterController::class, 'store']);
    });

    Route::get('register', [RegisterController::class, 'create'])->name('register');
});

// Pending Approval Page (accessible without auth)
Route::get('approval/pending', function () {
    return view('auth.pending-approval');
})->name('approval.pending');

Route::middleware(['auth', 'approved', 'tenant'])->group(function () {
    Route::post('logout', [LogoutController::class, 'destroy'])->name('logout');

    // Subscription routes (exempt from subscription check middleware)
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');

    // Core application routes (require active subscription or trial)
    Route::middleware(['subscription'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/dashboard/request-pharmacy', [DashboardController::class, 'requestPharmacy'])->name('dashboard.request-pharmacy');

        // Branches
        Route::post('/branches/{branch}/switch', [BranchController::class, 'switch'])->name('branches.switch')->middleware('branch');
        Route::post('/branches/{branch}/set-default', [BranchController::class, 'setDefault'])->name('branches.set-default')->middleware('branch');
        Route::resource('branches', BranchController::class)->except(['show'])->middleware(['branch']);

        // Settings
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

        // Pharmacies Management
        Route::middleware(['feature:external_pharmacy_connection'])->group(function () {
            Route::get('/settings/pharmacies', [DoctorPharmacyController::class, 'index'])->name('settings.pharmacies.index');
            Route::post('/settings/pharmacies', [DoctorPharmacyController::class, 'store'])->name('settings.pharmacies.store');
            Route::delete('/settings/pharmacies/{pharmacy}', [DoctorPharmacyController::class, 'destroy'])->name('settings.pharmacies.destroy');
            Route::post('/settings/pharmacies/default', [DoctorPharmacyController::class, 'saveDefault'])->name('settings.pharmacies.default');
        });

        // ======================================== Patients ===============================================
        Route::controller(PatientController::class)->name('patients.')->prefix('patients')->group(function () {
            Route::post('/{id}/restore', 'restore')->name('restore');
            Route::delete('/{id}/force-delete', 'forceDelete')->name('force-delete');
            Route::post('/{patient}/flag', 'flag')->name('flag');
            Route::post('/{patient}/unflag', 'unflag')->name('unflag');
            Route::post('/{patient}/ai-summary/refresh', 'refreshAiSummary')->name('ai-summary.refresh');
            Route::post('/{patient}/ai-summary/send', 'sendSummaryToWhatsapp')->name('ai-summary.send');
            Route::get('/export/csv', 'exportCsv')->name('export-csv');
            Route::get('/export/pdf', 'exportPdf')->name('export-pdf');
            Route::post('/quick-store', 'quickStore')->name('quick-store');
            Route::post('/{patient}/portal-link', 'generatePortalLink')->name('portal-link.generate');
            Route::delete('/{patient}/portal-link', 'revokePortalLink')->name('portal-link.revoke');
        });

        // Patient Import
        Route::get('/patients/import', [PatientImportController::class, 'index'])->name('patients.import');
        Route::get('/patients/import/template', [PatientImportController::class, 'downloadTemplate'])->name('patients.import.template');
        Route::post('/patients/import/upload', [PatientImportController::class, 'upload'])->name('patients.import.upload');
        Route::post('/patients/import/preview', [PatientImportController::class, 'preview'])->name('patients.import.preview');
        Route::post('/patients/import/confirm', [PatientImportController::class, 'confirm'])->name('patients.import.confirm');
        Route::get('/patients/import/{uuid}/status', [PatientImportController::class, 'status'])->name('patients.import.status');
        Route::get('/patients/import/{uuid}/failed-export', [PatientImportController::class, 'exportFailed'])->name('patients.import.failed-export');

        Route::resource('patients', PatientController::class);

        // Appointments
        Route::get('/appointments/available-slots', [AppointmentController::class, 'availableSlots'])->name('appointments.available-slots');
        Route::post('/appointments/check-conflict', [AppointmentController::class, 'checkConflict'])->name('appointments.check-conflict');
        Route::get('/appointments/export/excel', [AppointmentController::class, 'exportExcel'])->name('appointments.export.excel');
        Route::get('/appointments/export/pdf', [AppointmentController::class, 'exportPdf'])->name('appointments.export.pdf');
        Route::post('/appointments/{id}/restore', [AppointmentController::class, 'restore'])->name('appointments.restore');
        Route::delete('/appointments/{id}/force-delete', [AppointmentController::class, 'forceDelete'])->name('appointments.force-delete');
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
        Route::post('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
        Route::resource('appointments', AppointmentController::class);

        // Prescriptions
        Route::post('/appointments/{appointment}/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
        Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::post('/prescriptions/check-safety', [PrescriptionController::class, 'checkSafety'])->name('prescriptions.check-safety');
        Route::post('/appointments/{appointment}/prescriptions/dispatch', [PrescriptionController::class, 'dispatchPrescriptions'])->name('prescriptions.dispatch');

        // Follow-ups
        Route::post('/follow-ups/{follow_up}/review', [FollowUpController::class, 'markReviewed'])->name('follow-ups.review');
        Route::post('/follow-ups/{follow_up}/reschedule', [FollowUpController::class, 'reschedule'])->name('follow-ups.reschedule');
        Route::post('/follow-ups/{follow_up}/send', [FollowUpController::class, 'sendNow'])->name('follow-ups.send');
        Route::post('/follow-ups/{id}/restore', [FollowUpController::class, 'restore'])->name('follow-ups.restore');
        Route::delete('/follow-ups/{follow_up}', [FollowUpController::class, 'destroy'])->name('follow-ups.destroy');
        Route::get('/follow-ups/{follow_up}/portal-conversations', [FollowUpController::class, 'portalConversations'])->name('follow-ups.portal-conversations');
        Route::get('/follow-ups/needs-review-json', [FollowUpController::class, 'needsReviewJson'])->name('follow-ups.needs-review-json');
        Route::post('/ai-conversations/{conversation}/doctor-reply', [FollowUpController::class, 'replyToConversation'])->name('ai-conversations.doctor-reply');
        Route::resource('follow-ups', FollowUpController::class)->only(['index', 'show', 'destroy']);

        // Radiologies (Patient Radiology/Lab Reports)
        Route::get('/radiologies', [RadiologyController::class, 'globalIndex'])->name('radiologies.global-index');
        Route::get('/patients/{patient}/radiologies', [RadiologyController::class, 'index'])->name('radiologies.index');
        Route::get('/patients/{patient}/radiologies/create', [RadiologyController::class, 'create'])->name('radiologies.create');
        Route::post('/patients/{patient}/radiologies', [RadiologyController::class, 'store'])->name('radiologies.store');
        Route::get('/radiologies/{radiology}', [RadiologyController::class, 'show'])->name('radiologies.show');
        Route::get('/radiologies/{radiology}/edit', [RadiologyController::class, 'edit'])->name('radiologies.edit');
        Route::put('/radiologies/{radiology}', [RadiologyController::class, 'update'])->name('radiologies.update');
        Route::delete('/radiologies/{radiology}', [RadiologyController::class, 'destroy'])->name('radiologies.destroy');
        Route::get('/radiology-files/{radiologyFile}/download', [RadiologyController::class, 'download'])->name('radiology-files.download');
        Route::delete('/radiology-files/{radiologyFile}', [RadiologyController::class, 'deleteFile'])->name('radiology-files.destroy');

        // Dental (أسنان)
        Route::get('/dental', [DentalToothController::class, 'index'])->name('dental.index');
        Route::get('/patients/{patient}/dental-chart', [DentalToothController::class, 'chart'])->name('dental.chart');
        Route::post('/patients/{patient}/dental-teeth/upsert', [DentalToothController::class, 'upsert'])->name('dental.teeth.upsert');
        Route::post('/patients/{patient}/dental-teeth/reset', [DentalToothController::class, 'reset'])->name('dental.teeth.reset');

        // Orthodontics (تقويم الأسنان)
        Route::prefix('ortho')->name('ortho.')->group(function () {
            Route::get('/dashboard', [OrthodonticCaseController::class, 'dashboard'])->name('dashboard');
            Route::post('/cases/{case}/installments/generate', [OrthodonticCaseController::class, 'generateInstallments'])->name('cases.generate-installments');
            Route::resource('cases', OrthodonticCaseController::class)->names([
                'index' => 'cases.index',
                'create' => 'cases.create',
                'store' => 'cases.store',
                'show' => 'cases.show',
                'edit' => 'cases.edit',
                'update' => 'cases.update',
                'destroy' => 'cases.destroy',
            ]);
            Route::post('/cases/{case}/sessions', [OrthodonticSessionController::class, 'store'])->name('sessions.store');
            Route::delete('/cases/{case}/sessions/{session}', [OrthodonticSessionController::class, 'destroy'])->name('sessions.destroy');
            Route::post('/cases/{case}/payments', [OrthodonticPaymentController::class, 'store'])->name('payments.store');
            Route::post('/cases/{case}/payments/{payment}/pay', [OrthodonticPaymentController::class, 'pay'])->name('payments.pay');
            Route::delete('/cases/{case}/payments/{payment}', [OrthodonticPaymentController::class, 'destroy'])->name('payments.destroy');
            Route::post('/cases/{case}/photos', [OrthodonticPhotoController::class, 'store'])->name('photos.store');
            Route::delete('/cases/{case}/photos/{photo}', [OrthodonticPhotoController::class, 'destroy'])->name('photos.destroy');
        });

        // Physiotherapy (علاج طبيعي)
        Route::get('/physio-sessions', [PhysioSessionController::class, 'globalIndex'])->name('physio.sessions.global-index');
        Route::get('/patients/{patient}/physio-sessions', [PhysioSessionController::class, 'index'])->name('physio.sessions.index');
        Route::get('/patients/{patient}/physio-sessions/create', [PhysioSessionController::class, 'create'])->name('physio.sessions.create');
        Route::post('/patients/{patient}/physio-sessions', [PhysioSessionController::class, 'store'])->name('physio.sessions.store');
        Route::get('/patients/{patient}/physio-sessions/{session}', [PhysioSessionController::class, 'show'])->name('physio.sessions.show');
        Route::get('/patients/{patient}/physio-sessions/{session}/edit', [PhysioSessionController::class, 'edit'])->name('physio.sessions.edit');
        Route::put('/patients/{patient}/physio-sessions/{session}', [PhysioSessionController::class, 'update'])->name('physio.sessions.update');
        Route::delete('/patients/{patient}/physio-sessions/{session}', [PhysioSessionController::class, 'destroy'])->name('physio.sessions.destroy');

        // Nutrition (تغذية علاجية)
        Route::get('/patients/{patient}/nutrition-sessions', [NutritionSessionController::class, 'index'])->name('nutrition.sessions.index');
        Route::get('/patients/{patient}/nutrition-sessions/create', [NutritionSessionController::class, 'create'])->name('nutrition.sessions.create');
        Route::post('/patients/{patient}/nutrition-sessions', [NutritionSessionController::class, 'store'])->name('nutrition.sessions.store');
        Route::post('/patients/{patient}/nutrition-sessions/send-whatsapp', [NutritionSessionController::class, 'sendWhatsapp'])->name('nutrition.sessions.send_whatsapp');
        Route::get('/patients/{patient}/nutrition-sessions/{session}', [NutritionSessionController::class, 'show'])->name('nutrition.sessions.show');
        Route::delete('/patients/{patient}/nutrition-sessions/{session}', [NutritionSessionController::class, 'destroy'])->name('nutrition.sessions.destroy');

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::post('/notifications/bulk-destroy', [NotificationController::class, 'bulkDestroy'])->name('notifications.bulk-destroy');
        Route::get('/notifications/sync', [NotificationController::class, 'sync'])->name('notifications.sync');

        // ── Clinic Medicines (Doctor's own stock) ──
        Route::middleware(['feature:clinic_pharmacy'])->group(function () {
            Route::get('/clinic-medicines/search', [ClinicMedicineController::class, 'search'])->name('clinic-medicines.search');
            Route::get('/clinic-medicines/barcode', [ClinicMedicineController::class, 'lookupBarcode'])->name('clinic-medicines.barcode');
            Route::get('/clinic-medicines/create', [ClinicMedicineController::class, 'create'])->name('clinic-medicines.create');
            Route::get('/clinic-medicines/{clinicMedicine}/edit', [ClinicMedicineController::class, 'edit'])->name('clinic-medicines.edit');
            Route::get('/clinic-medicines', [ClinicMedicineController::class, 'index'])->name('clinic-medicines.index');
            Route::post('/clinic-medicines', [ClinicMedicineController::class, 'store'])->name('clinic-medicines.store');
            Route::put('/clinic-medicines/{clinicMedicine}', [ClinicMedicineController::class, 'update'])->name('clinic-medicines.update');
            Route::delete('/clinic-medicines/{clinicMedicine}', [ClinicMedicineController::class, 'destroy'])->name('clinic-medicines.destroy');
        });

        // ── Clinic Sales (Doctor sells medicines to patients) ──
        Route::middleware(['feature:sales'])->group(function () {
            Route::get('/clinic-sales', [ClinicSaleController::class, 'index'])->name('clinic-sales.index');
            Route::get('/clinic-sales/create', [ClinicSaleController::class, 'create'])->name('clinic-sales.create');
            Route::post('/clinic-sales', [ClinicSaleController::class, 'store'])->name('clinic-sales.store');
            Route::get('/clinic-sales/{clinicSale}/edit', [ClinicSaleController::class, 'edit'])->name('clinic-sales.edit');
            Route::put('/clinic-sales/{clinicSale}', [ClinicSaleController::class, 'update'])->name('clinic-sales.update');
            Route::delete('/clinic-sales/{clinicSale}', [ClinicSaleController::class, 'destroy'])->name('clinic-sales.destroy');
            Route::get('/clinic-sales/{clinicSale}', [ClinicSaleController::class, 'show'])->name('clinic-sales.show');
        });

        Route::middleware(['feature:accounting'])->group(function () {
            Route::prefix('accounting')->name('accounting.')->group(function () {
                Route::get('/', [AccountingController::class, 'dashboard'])->name('dashboard');
                Route::get('/transactions', [AccountingController::class, 'transactions'])->name('transactions');
                Route::post('/payment', [AccountingController::class, 'recordPayment'])->name('record-payment');
                Route::get('/transactions/export', [AccountingController::class, 'exportTransactions'])->name('transactions.export');
                Route::get('/report-pdf', [AccountingController::class, 'reportPdf'])->name('report-pdf');
            });

            Route::post('/appointments/{appointment}/payment', [AppointmentController::class, 'updatePayment'])->name('appointments.payment');

            // ── Expenses (المصروفات) ──
            Route::resource('expenses', ExpenseController::class)->except(['show']);

            // ── Cash Register (الخزينة) ──
            Route::prefix('cash-register')->name('cash-register.')->group(function () {
                Route::get('/', [CashRegisterController::class, 'index'])->name('index');
                Route::get('/today', [CashRegisterController::class, 'today'])->name('today');
                Route::post('/close', [CashRegisterController::class, 'close'])->name('close');
            });
        });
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
        Route::post('/doctors/{doctor}/toggle-pharmacy', [DoctorController::class, 'togglePharmacy'])->name('doctors.toggle-pharmacy');
        Route::post('/doctors/{doctor}/approve', [DoctorController::class, 'approve'])->name('doctors.approve');
        Route::post('/doctors/{doctor}/reject', [DoctorController::class, 'reject'])->name('doctors.reject');
        Route::get('/doctors/pending/poll', [DoctorController::class, 'pollPending'])->name('doctors.pending.poll');
        Route::post('/doctors/{doctor}/extend', [DoctorController::class, 'extendTrial'])->name('doctors.extend-trial');
        Route::post('/doctors/{doctor}/update-plan', [DoctorController::class, 'updatePlan'])->name('doctors.update-plan');
        Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');
<<<<<<< HEAD
        Route::post('/doctors/{doctor}/restore', [DoctorController::class, 'restore'])->name('doctors.restore')->withTrashed();
        Route::delete('/doctors/{doctor}/force-delete', [DoctorController::class, 'forceDelete'])->name('doctors.force-delete')->withTrashed();
=======
        Route::post('/doctors/{doctor}/restore', [DoctorController::class, 'restore'])->name('doctors.restore');
        Route::delete('/doctors/{doctor}/force-delete', [DoctorController::class, 'forceDelete'])->name('doctors.force-delete');
>>>>>>> release-1
    });
});

// ──────────────────────────────────────────────────────────────────────────
// Pharmacy Panel Routes
// ──────────────────────────────────────────────────────────────────────────
Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
    // Guest Routes
    Route::middleware('guest:pharmacy')->group(function () {
        Route::get('/login', [\App\Http\Controllers\Pharmacy\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [\App\Http\Controllers\Pharmacy\AuthController::class, 'login'])->name('login.post');
    });

    // Protected Pharmacy Routes
    Route::middleware('pharmacy')->group(function () {
        Route::get('/dashboard', [PharmacyController::class, 'index'])->name('dashboard');
        Route::post('/logout', [\App\Http\Controllers\Pharmacy\AuthController::class, 'logout'])->name('logout');
        Route::get('/prescriptions/{id}', [PharmacyController::class, 'show'])->name('prescriptions.show');
        Route::post('/prescriptions/{id}/complete', [PharmacyController::class, 'complete'])->name('prescriptions.complete');
        Route::get('/notifications', [PharmacyController::class, 'notifications'])->name('notifications');
        Route::post('/notifications/{id}/read', [PharmacyController::class, 'markNotificationAsRead'])->name('notifications.read');
        Route::delete('/notifications/{id}', [PharmacyController::class, 'deleteNotification'])->name('notifications.destroy');
        Route::post('/notifications/bulk-destroy', [PharmacyController::class, 'bulkDeleteNotifications'])->name('notifications.bulk-destroy');
        Route::get('/prescriptions-sync', [PharmacyController::class, 'pollPrescriptions'])->name('prescriptions.sync');
    });
});
