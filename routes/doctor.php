<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\ClinicMedicineController;
use App\Http\Controllers\ClinicSaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DentalToothController;
use App\Http\Controllers\DoctorMedicalRequestController;
use App\Http\Controllers\DoctorPharmacyController;
use App\Http\Controllers\DoctorServiceProviderController;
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
use App\Http\Controllers\PhysioSessionController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\RadiologyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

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
        Route::get('/settings/password', [SettingsController::class, 'editPassword'])->name('settings.password.edit');
        Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
        Route::get('/settings/qr-code/download', [SettingsController::class, 'downloadQrCode'])->name('settings.qr-code.download');
        Route::get('/settings/qr-code/print', [SettingsController::class, 'printQrCode'])->name('settings.qr-code.print');
        Route::get('/settings/qr-code/image', [SettingsController::class, 'qrCodeImage'])->name('settings.qr-code.image');

        // Pharmacies Management
        Route::middleware(['feature:external_pharmacy_connection'])->group(function () {
            Route::get('/settings/pharmacies', [DoctorPharmacyController::class, 'index'])->name('settings.pharmacies.index');
            Route::post('/settings/pharmacies', [DoctorPharmacyController::class, 'store'])->name('settings.pharmacies.store');
            Route::delete('/settings/pharmacies/{pharmacy}', [DoctorPharmacyController::class, 'destroy'])->name('settings.pharmacies.destroy');
            Route::post('/settings/pharmacies/default', [DoctorPharmacyController::class, 'saveDefault'])->name('settings.pharmacies.default');
        });

        // Service Providers Management
        Route::middleware(['feature:service_providers'])->group(function () {
            Route::get('/settings/service-providers', [DoctorServiceProviderController::class, 'index'])->name('settings.service-providers.index');
            Route::post('/settings/service-providers', [DoctorServiceProviderController::class, 'store'])->name('settings.service-providers.store');
            Route::delete('/settings/service-providers/{serviceProvider}', [DoctorServiceProviderController::class, 'destroy'])->name('settings.service-providers.destroy');
            Route::post('/settings/service-providers/default', [DoctorServiceProviderController::class, 'saveDefault'])->name('settings.service-providers.default');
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
        Route::get('/radiology-files/{radiologyFile}/view', [RadiologyController::class, 'viewFile'])->name('radiology-files.view');
        Route::delete('/radiology-files/{radiologyFile}', [RadiologyController::class, 'deleteFile'])->name('radiology-files.destroy');

        // Medical Requests (Outer Centers Integration)
        Route::get('/medical-requests', [DoctorMedicalRequestController::class, 'globalIndex'])->name('medical-requests.global-index');
        Route::get('/medical-requests/create', [DoctorMedicalRequestController::class, 'create'])->name('medical-requests.create-global');
        Route::post('/medical-requests', [DoctorMedicalRequestController::class, 'store'])->name('medical-requests.store-global');
        Route::get('/patients/{patient}/medical-requests', [DoctorMedicalRequestController::class, 'index'])->name('medical-requests.index');
        Route::get('/patients/{patient}/medical-requests/create', [DoctorMedicalRequestController::class, 'create'])->name('medical-requests.create');
        Route::post('/patients/{patient}/medical-requests', [DoctorMedicalRequestController::class, 'store'])->name('medical-requests.store');
        Route::get('/medical-requests/{request}', [DoctorMedicalRequestController::class, 'show'])->name('medical-requests.show');
        Route::post('/medical-requests/{request}/cancel', [DoctorMedicalRequestController::class, 'cancel'])->name('medical-requests.cancel');
        Route::get('/medical-request-attachments/{attachment}/download', [DoctorMedicalRequestController::class, 'download'])->name('medical-requests.download');
        Route::get('/medical-request-attachments/{attachment}/view', [DoctorMedicalRequestController::class, 'viewAttachment'])->name('medical-requests.view-attachment');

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
        Route::get('/notifications/{id}/click', [NotificationController::class, 'click'])->name('notifications.click');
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
