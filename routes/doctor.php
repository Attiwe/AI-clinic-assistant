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
use App\Http\Controllers\Doctor\PredictiveRiskController;
use App\Http\Controllers\DoctorMedicalRequestController;
use App\Http\Controllers\DoctorPharmacyController;
use App\Http\Controllers\DoctorServiceProviderController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\HealthRiskController;
use App\Http\Controllers\MedicationScheduleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NutritionSessionController;
use App\Http\Controllers\Oncology\OncologyAdverseEventController;
use App\Http\Controllers\Oncology\OncologyAiController;
use App\Http\Controllers\Oncology\OncologyDashboardController;
use App\Http\Controllers\Oncology\OncologyImagingController;
use App\Http\Controllers\Oncology\OncologyLabController;
use App\Http\Controllers\Oncology\OncologyPatientController;
use App\Http\Controllers\Oncology\OncologyTreatmentController;
use App\Http\Controllers\OrthodonticCaseController;
use App\Http\Controllers\OrthodonticPaymentController;
use App\Http\Controllers\OrthodonticPhotoController;
use App\Http\Controllers\OrthodonticSessionController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientImportController;
use App\Http\Controllers\PatientIntelligenceController;
use App\Http\Controllers\PhysioSessionController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\RadiologyController;
use App\Http\Controllers\ReceptionistInboxController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web,staff', 'approved', 'tenant'])->group(function () {
    Route::post('logout', [LogoutController::class, 'destroy'])->name('logout');

    // Subscription routes (exempt from subscription check middleware)
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');

    // Core application routes (require active subscription or trial)
    Route::middleware(['subscription'])->group(function () {
        // Dashboard — route staff to their own controller, doctors to the main one
        Route::get('/dashboard', function () {
            if (is_staff()) {
                // Check if staff has dashboard permission
                if (! staff_can('dashboard.view')) {
                    return app(StaffDashboardController::class)->redirectToFirstAllowedPage();
                }

                return app(StaffDashboardController::class)->index();
            }

            return app(DashboardController::class)->index(request());
        })->name('dashboard');

        // Doctor-only dashboard actions
        Route::middleware(['auth:web'])->group(function () {
            Route::post('/dashboard/request-pharmacy', [DashboardController::class, 'requestPharmacy'])->name('dashboard.request-pharmacy');
        });

        // ── Doctor-Only Routes (Staff cannot access) ──
        Route::middleware(['auth:web'])->group(function () {
            // Branches
            Route::post('/branches/{branch}/switch', [BranchController::class, 'switch'])->name('branches.switch')->middleware('branch');
            Route::post('/branches/{branch}/set-default', [BranchController::class, 'setDefault'])->name('branches.set-default')->middleware('branch');
            Route::resource('branches', BranchController::class)->except(['show'])->middleware(['branch']);

            // Staff Management (إدارة الموظفين)
            Route::resource('staff', StaffController::class)->except(['show']);
            Route::post('/staff/{staff}/toggle', [StaffController::class, 'toggleActive'])->name('staff.toggle');
        });

        // ── Settings (Doctor-only except view) ──
        Route::middleware(['auth:web'])->group(function () {
            Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
            Route::get('/settings/password', [SettingsController::class, 'editPassword'])->name('settings.password.edit');
            Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
            Route::get('/settings/qr-code/download', [SettingsController::class, 'downloadQrCode'])->name('settings.qr-code.download');
            Route::get('/settings/qr-code/print', [SettingsController::class, 'printQrCode'])->name('settings.qr-code.print');
            Route::get('/settings/qr-code/image', [SettingsController::class, 'qrCodeImage'])->name('settings.qr-code.image');
        });

        // Pharmacies Management (Doctor-only)
        Route::middleware(['auth:web', 'feature:external_pharmacy_connection'])->group(function () {
            Route::get('/settings/pharmacies', [DoctorPharmacyController::class, 'index'])->name('settings.pharmacies.index');
            Route::post('/settings/pharmacies', [DoctorPharmacyController::class, 'store'])->name('settings.pharmacies.store');
            Route::delete('/settings/pharmacies/{pharmacy}', [DoctorPharmacyController::class, 'destroy'])->name('settings.pharmacies.destroy');
            Route::post('/settings/pharmacies/default', [DoctorPharmacyController::class, 'saveDefault'])->name('settings.pharmacies.default');
        });

        // Service Providers Management (Doctor-only)
        Route::middleware(['auth:web', 'feature:service_providers'])->group(function () {
            Route::get('/settings/service-providers', [DoctorServiceProviderController::class, 'index'])->name('settings.service-providers.index');
            Route::post('/settings/service-providers', [DoctorServiceProviderController::class, 'store'])->name('settings.service-providers.store');
            Route::delete('/settings/service-providers/{serviceProvider}', [DoctorServiceProviderController::class, 'destroy'])->name('settings.service-providers.destroy');
            Route::post('/settings/service-providers/default', [DoctorServiceProviderController::class, 'saveDefault'])->name('settings.service-providers.default');
        });

        // ======================================== Patient Import (First to avoid clash) ===============================================
        Route::controller(PatientImportController::class)->prefix('patients/import')->group(function () {
            Route::get('/', 'index')->name('patients.import')->middleware('staff.can:patients.create');
            Route::get('/template', 'downloadTemplate')->name('patients.import.template')->middleware('staff.can:patients.create');
            Route::post('/upload', 'upload')->name('patients.import.upload')->middleware('staff.can:patients.create');
            Route::post('/preview', 'preview')->name('patients.import.preview')->middleware('staff.can:patients.create');
            Route::post('/confirm', 'confirm')->name('patients.import.confirm')->middleware('staff.can:patients.create');
            Route::get('/{uuid}/status', 'status')->name('patients.import.status')->middleware('staff.can:patients.create');
            Route::get('/{uuid}/failed-export', 'exportFailed')->name('patients.import.failed-export')->middleware('staff.can:patients.create');
        });

        // ======================================== Patients (Permission-gated) ===============================================
        Route::controller(PatientController::class)->prefix('patients')->group(function () {
            // Specific routes first
            Route::get('/export/csv', 'exportCsv')->name('patients.export-csv')->middleware('staff.can:patients.view');
            Route::get('/export/pdf', 'exportPdf')->name('patients.export-pdf')->middleware('staff.can:patients.view');
            Route::get('/create', 'create')->name('patients.create')->middleware('staff.can:patients.create');
            Route::post('/', 'store')->name('patients.store')->middleware('staff.can:patients.create');
            Route::post('/quick-store', 'quickStore')->name('patients.quick-store')->middleware('staff.can:patients.create');

            // Wildcard routes
            Route::get('/', 'index')->name('patients.index')->middleware('staff.can:patients.view');
            Route::get('/{patient}', 'show')->name('patients.show')->middleware('staff.can:patients.view');
            Route::get('/{patient}/edit', 'edit')->name('patients.edit')->middleware('staff.can:patients.edit');
            Route::put('/{patient}', 'update')->name('patients.update')->middleware('staff.can:patients.edit');
            Route::delete('/{patient}', 'destroy')->name('patients.destroy')->middleware('staff.can:patients.delete');

            Route::post('/{id}/restore', 'restore')->name('patients.restore')->middleware('staff.can:patients.delete');
            Route::delete('/{id}/force-delete', 'forceDelete')->name('patients.force-delete')->middleware('staff.can:patients.delete');
            Route::post('/{patient}/flag', 'flag')->name('patients.flag')->middleware('staff.can:patients.edit');
            Route::post('/{patient}/unflag', 'unflag')->name('patients.unflag')->middleware('staff.can:patients.edit');
            Route::post('/{patient}/ai-summary/refresh', 'refreshAiSummary')->name('patients.ai-summary.refresh')->middleware('staff.can:patients.edit');
            Route::post('/{patient}/ai-summary/send', 'sendSummaryToWhatsapp')->name('patients.ai-summary.send')->middleware('staff.can:patients.edit');
            Route::post('/{patient}/portal-link', 'generatePortalLink')->name('patients.portal-link.generate')->middleware('staff.can:patients.edit');
            Route::delete('/{patient}/portal-link', 'revokePortalLink')->name('patients.portal-link.revoke')->middleware('staff.can:patients.edit');

            // ── Predictive Clinical Risk Engine ──
            Route::controller(PredictiveRiskController::class)->prefix('{patient}/predictive-risk')->group(function () {
                Route::post('/refresh', 'refresh')->name('patients.predictive-risk.refresh')->middleware('staff.can:patients.edit');
                Route::get('/{riskId}', 'showRiskDetail')->name('patients.predictive-risk.detail')->middleware('staff.can:patients.view');
            });

            // ── Patient Intelligence (AI Features) ──
            Route::controller(PatientIntelligenceController::class)->prefix('{patient}/intelligence')->group(function () {
                Route::get('/insights', 'getInsights')->name('intelligence.patient-insights')->middleware('staff.can:patients.view');
            });

            // ── Health Risk Analysis ──
            Route::controller(HealthRiskController::class)->prefix('{patient}/health-risk')->group(function () {
                Route::post('/analyze', 'analyze')->name('health-risk.analyze')->middleware('staff.can:patients.edit');
                Route::post('/{report}/approve', 'approve')->name('health-risk.approve')->middleware('staff.can:patients.edit');
                Route::post('/{report}/reject', 'reject')->name('health-risk.reject')->middleware('staff.can:patients.edit');
                Route::post('/{report}/edit', 'edit')->name('health-risk.edit')->middleware('staff.can:patients.edit');
                Route::post('/{report}/send', 'send')->name('health-risk.send')->middleware('staff.can:patients.edit');
            });
        });

        // ── Appointments (Permission-gated) ──
        Route::controller(AppointmentController::class)->prefix('appointments')->group(function () {
            // Specific routes first
            Route::get('/available-slots', 'availableSlots')->name('appointments.available-slots')->middleware('staff.can:appointments.view');
            Route::post('/check-conflict', 'checkConflict')->name('appointments.check-conflict')->middleware('staff.can:appointments.create');
            Route::get('/export/excel', 'exportExcel')->name('appointments.export.excel')->middleware('staff.can:appointments.view');
            Route::get('/export/pdf', 'exportPdf')->name('appointments.export.pdf')->middleware('staff.can:appointments.view');
            Route::get('/create', 'create')->name('appointments.create')->middleware('staff.can:appointments.create');
            Route::post('/', 'store')->name('appointments.store')->middleware('staff.can:appointments.create');

            // Wildcard / resource routes
            Route::get('/', 'index')->name('appointments.index')->middleware('staff.can:appointments.view');
            Route::get('/{appointment}', 'show')->name('appointments.show')->middleware('staff.can:appointments.view');
            Route::get('/{appointment}/edit', 'edit')->name('appointments.edit')->middleware('staff.can:appointments.edit');
            Route::put('/{appointment}', 'update')->name('appointments.update')->middleware('staff.can:appointments.edit');
            Route::delete('/{appointment}', 'destroy')->name('appointments.destroy')->middleware('staff.can:appointments.cancel');

            Route::post('/{id}/restore', 'restore')->name('appointments.restore')->middleware('staff.can:appointments.edit');
            Route::delete('/{id}/force-delete', 'forceDelete')->name('appointments.force-delete')->middleware('staff.can:appointments.cancel');
            Route::post('/{appointment}/cancel', 'cancel')->name('appointments.cancel')->middleware('staff.can:appointments.cancel');
            Route::post('/{appointment}/complete', 'complete')->name('appointments.complete')->middleware('staff.can:appointments.edit');
            Route::post('/{appointment}/reschedule', 'reschedule')->name('appointments.reschedule')->middleware('staff.can:appointments.edit');
        });

        // ── Prescriptions (Permission-gated) ──
        Route::middleware(['staff.can:prescriptions.manage'])->group(function () {
            Route::post('/appointments/{appointment}/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
            Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
            Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
            Route::post('/prescriptions/check-safety', [PrescriptionController::class, 'checkSafety'])->name('prescriptions.check-safety');
            Route::post('/appointments/{appointment}/prescriptions/dispatch', [PrescriptionController::class, 'dispatchPrescriptions'])->name('prescriptions.dispatch');

            // ── Prescription Digital Signature ──
            Route::controller(PatientIntelligenceController::class)->prefix('prescriptions/{prescription}')->group(function () {
                Route::post('/sign', 'signPrescription')->name('intelligence.sign-prescription');
                Route::get('/verify', 'verifySignature')->name('intelligence.verify-signature');
            });

            // ── Medication Schedules & Dose Reminders ──
            Route::controller(MedicationScheduleController::class)->prefix('patients/{patient}/medication-schedules')->group(function () {
                Route::get('/create', 'create')->name('medication-schedules.create');
                Route::post('/', 'store')->name('medication-schedules.store');
                Route::get('/{schedule}/edit', 'edit')->name('medication-schedules.edit');
                Route::put('/{schedule}', 'update')->name('medication-schedules.update');
                Route::delete('/{schedule}', 'destroy')->name('medication-schedules.destroy');
                Route::get('/adherence', 'adherenceSummary')->name('medication-schedules.adherence');
            });
        });

        // ── Patient AI Receptionist Inbox ──
        Route::prefix('receptionist-inbox')->name('receptionist-inbox.')->controller(ReceptionistInboxController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('staff.can:receptionist_inbox.view');
            Route::post('/{conversation}/reply', 'reply')->name('reply')->middleware('staff.can:receptionist_inbox.manage');
            Route::post('/{conversation}/close', 'close')->name('close')->middleware('staff.can:receptionist_inbox.manage');
        });

        // ── Follow-ups (Permission-gated) ──
        Route::controller(FollowUpController::class)->prefix('follow-ups')->group(function () {
            Route::get('/needs-review-json', 'needsReviewJson')->name('follow-ups.needs-review-json')->middleware('staff.can:follow_ups.view');
            Route::get('/', 'index')->name('follow-ups.index')->middleware('staff.can:follow_ups.view');
            Route::get('/{follow_up}', 'show')->name('follow-ups.show')->middleware('staff.can:follow_ups.view');
            Route::get('/{follow_up}/portal-conversations', 'portalConversations')->name('follow-ups.portal-conversations')->middleware('staff.can:follow_ups.view');

            Route::post('/{follow_up}/review', 'markReviewed')->name('follow-ups.review')->middleware('staff.can:follow_ups.manage');
            Route::post('/{follow_up}/reschedule', 'reschedule')->name('follow-ups.reschedule')->middleware('staff.can:follow_ups.manage');
            Route::post('/{follow_up}/send', 'sendNow')->name('follow-ups.send')->middleware('staff.can:follow_ups.manage');
            Route::post('/{id}/restore', 'restore')->name('follow-ups.restore')->middleware('staff.can:follow_ups.manage');
            Route::delete('/{follow_up}', 'destroy')->name('follow-ups.destroy')->middleware('staff.can:follow_ups.manage');
            Route::post('/patient/{patient}/renew', 'renewFollowUp')->name('follow-ups.renew')->middleware('staff.can:follow_ups.manage');
            Route::post('/{follow_up}/extend', 'extendDuration')->name('follow-ups.extend')->middleware('staff.can:follow_ups.manage');
        });
        Route::post('/ai-conversations/{conversation}/doctor-reply', [FollowUpController::class, 'replyToConversation'])->name('ai-conversations.doctor-reply')->middleware('staff.can:follow_ups.manage');

        // ── Radiologies (Permission-gated) ──
        Route::controller(RadiologyController::class)->group(function () {
            Route::get('/radiologies', 'globalIndex')->name('radiologies.global-index')->middleware('staff.can:radiologies.view');
            Route::get('/patients/{patient}/radiologies', 'index')->name('radiologies.index')->middleware('staff.can:radiologies.view');
            Route::get('/patients/{patient}/radiologies/create', 'create')->name('radiologies.create')->middleware('staff.can:radiologies.manage');
            Route::post('/patients/{patient}/radiologies', 'store')->name('radiologies.store')->middleware('staff.can:radiologies.manage');
            Route::get('/radiologies/{radiology}', 'show')->name('radiologies.show')->middleware('staff.can:radiologies.view');
            Route::get('/radiologies/{radiology}/edit', 'edit')->name('radiologies.edit')->middleware('staff.can:radiologies.manage');
            Route::put('/radiologies/{radiology}', 'update')->name('radiologies.update')->middleware('staff.can:radiologies.manage');
            Route::delete('/radiologies/{radiology}', 'destroy')->name('radiologies.destroy')->middleware('staff.can:radiologies.manage');
            Route::post('/radiologies/{radiology}/upload-files', 'uploadFiles')->name('radiologies.upload-files')->middleware('staff.can:radiologies.manage');
            Route::get('/radiology-files/{radiologyFile}/download', 'download')->name('radiology-files.download')->middleware('staff.can:radiologies.view');
            Route::get('/radiology-files/{radiologyFile}/view', 'viewFile')->name('radiology-files.view')->middleware('staff.can:radiologies.view');
            Route::delete('/radiology-files/{radiologyFile}', 'deleteFile')->name('radiology-files.destroy')->middleware('staff.can:radiologies.manage');

            // ── AI Radiology Analysis ──
            Route::post('/radiology-files/{radiologyFile}/analyze', [PatientIntelligenceController::class, 'analyzeFile'])->name('intelligence.analyze-file')->middleware('staff.can:radiologies.manage');
        });

        // ── Medical Requests (Permission-gated) ──
        Route::controller(DoctorMedicalRequestController::class)->prefix('medical-requests')->group(function () {
            Route::get('/', 'globalIndex')->name('medical-requests.global-index')->middleware('staff.can:medical_requests.view');
            Route::get('/create', 'create')->name('medical-requests.create-global')->middleware('staff.can:medical_requests.manage');
            Route::post('/', 'store')->name('medical-requests.store-global')->middleware('staff.can:medical_requests.manage');
            Route::get('/{request}', 'show')->name('medical-requests.show')->withTrashed()->middleware('staff.can:medical_requests.view');
            Route::post('/{request}/cancel', 'cancel')->name('medical-requests.cancel')->middleware('staff.can:medical_requests.manage');
            Route::delete('/{request}', 'destroy')->name('medical-requests.destroy')->middleware('staff.can:medical_requests.manage');
            Route::post('/{request}/restore', 'restore')->name('medical-requests.restore')->withTrashed()->middleware('staff.can:medical_requests.manage');
            Route::delete('/{request}/force-delete', 'forceDelete')->name('medical-requests.force-delete')->withTrashed()->middleware('staff.can:medical_requests.manage');
            Route::post('/{medicalRequest}/upload-attachment', 'uploadAttachment')->name('medical-requests.upload-attachment')->middleware('staff.can:medical_requests.manage');
        });

        Route::controller(DoctorMedicalRequestController::class)->prefix('patients/{patient}/medical-requests')->group(function () {
            Route::get('/', 'index')->name('medical-requests.index')->middleware('staff.can:medical_requests.view');
            Route::get('/create', 'create')->name('medical-requests.create')->middleware('staff.can:medical_requests.manage');
            Route::post('/', 'store')->name('medical-requests.store')->middleware('staff.can:medical_requests.manage');
        });

        Route::get('/medical-request-attachments/{attachment}/download', [DoctorMedicalRequestController::class, 'download'])->name('medical-requests.download')->middleware('staff.can:medical_requests.view');
        Route::get('/medical-request-attachments/{attachment}/view', [DoctorMedicalRequestController::class, 'viewAttachment'])->name('medical-requests.view-attachment')->middleware('staff.can:medical_requests.view');

        // ── Dental (أسنان) ──
        Route::get('/dental', [DentalToothController::class, 'index'])->name('dental.index')->middleware('staff.can:patients.view');
        Route::get('/patients/{patient}/dental-chart', [DentalToothController::class, 'chart'])->name('dental.chart')->middleware('staff.can:patients.view');
        Route::post('/patients/{patient}/dental-teeth/upsert', [DentalToothController::class, 'upsert'])->name('dental.teeth.upsert')->middleware('staff.can:patients.edit');
        Route::post('/patients/{patient}/dental-teeth/reset', [DentalToothController::class, 'reset'])->name('dental.teeth.reset')->middleware('staff.can:patients.edit');

        // ── Orthodontics (تقويم الأسنان) ──
        Route::prefix('ortho')->name('ortho.')->group(function () {
            Route::get('/dashboard', [OrthodonticCaseController::class, 'dashboard'])->name('dashboard')->middleware('staff.can:patients.view');
            Route::controller(OrthodonticCaseController::class)->prefix('cases')->group(function () {
                Route::get('/create', 'create')->name('cases.create')->middleware('staff.can:patients.edit');
                Route::post('/', 'store')->name('cases.store')->middleware('staff.can:patients.edit');
                Route::get('/', 'index')->name('cases.index')->middleware('staff.can:patients.view');
                Route::get('/{case}', 'show')->name('cases.show')->middleware('staff.can:patients.view');
                Route::get('/{case}/edit', 'edit')->name('cases.edit')->middleware('staff.can:patients.edit');
                Route::put('/{case}', 'update')->name('cases.update')->middleware('staff.can:patients.edit');
                Route::delete('/{case}', 'destroy')->name('cases.destroy')->middleware('staff.can:patients.edit');
                Route::post('/{case}/installments/generate', 'generateInstallments')->name('cases.generate-installments')->middleware('staff.can:patients.edit');
            });
            Route::post('/cases/{case}/sessions', [OrthodonticSessionController::class, 'store'])->name('sessions.store')->middleware('staff.can:patients.edit');
            Route::delete('/cases/{case}/sessions/{session}', [OrthodonticSessionController::class, 'destroy'])->name('sessions.destroy')->middleware('staff.can:patients.edit');
            Route::post('/cases/{case}/payments', [OrthodonticPaymentController::class, 'store'])->name('payments.store')->middleware('staff.can:patients.edit');
            Route::post('/cases/{case}/payments/{payment}/pay', [OrthodonticPaymentController::class, 'pay'])->name('payments.pay')->middleware('staff.can:patients.edit');
            Route::delete('/cases/{case}/payments/{payment}', [OrthodonticPaymentController::class, 'destroy'])->name('payments.destroy')->middleware('staff.can:patients.edit');
            Route::get('/cases/{case}/photos/{photo}', [OrthodonticPhotoController::class, 'show'])->name('photos.show')->middleware('staff.can:patients.view');
            Route::post('/cases/{case}/photos', [OrthodonticPhotoController::class, 'store'])->name('photos.store')->middleware('staff.can:patients.edit');
            Route::delete('/cases/{case}/photos/{photo}', [OrthodonticPhotoController::class, 'destroy'])->name('photos.destroy')->middleware('staff.can:patients.edit');
        });

        // ── Physiotherapy (علاج طبيعي) ──
        Route::controller(PhysioSessionController::class)->group(function () {
            Route::get('/physio-sessions', 'globalIndex')->name('physio.sessions.global-index')->middleware('staff.can:patients.view');
            Route::get('/patients/{patient}/physio-sessions', 'index')->name('physio.sessions.index')->middleware('staff.can:patients.view');
            Route::get('/patients/{patient}/physio-sessions/create', 'create')->name('physio.sessions.create')->middleware('staff.can:patients.edit');
            Route::post('/patients/{patient}/physio-sessions', 'store')->name('physio.sessions.store')->middleware('staff.can:patients.edit');
            Route::get('/patients/{patient}/physio-sessions/{session}', 'show')->name('physio.sessions.show')->middleware('staff.can:patients.view');
            Route::get('/patients/{patient}/physio-sessions/{session}/edit', 'edit')->name('physio.sessions.edit')->middleware('staff.can:patients.edit');
            Route::put('/patients/{patient}/physio-sessions/{session}', 'update')->name('physio.sessions.update')->middleware('staff.can:patients.edit');
            Route::delete('/patients/{patient}/physio-sessions/{session}', 'destroy')->name('physio.sessions.destroy')->middleware('staff.can:patients.edit');
        });

        // ── Nutrition (تغذية علاجية) ──
        Route::controller(NutritionSessionController::class)->prefix('patients/{patient}/nutrition-sessions')->group(function () {
            Route::get('/create', 'create')->name('nutrition.sessions.create')->middleware('staff.can:patients.edit');
            Route::post('/', 'store')->name('nutrition.sessions.store')->middleware('staff.can:patients.edit');
            Route::post('/send-whatsapp', 'sendWhatsapp')->name('nutrition.sessions.send_whatsapp')->middleware('staff.can:patients.edit');
            Route::get('/', 'index')->name('nutrition.sessions.index')->middleware('staff.can:patients.view');
            Route::get('/{session}', 'show')->name('nutrition.sessions.show')->middleware('staff.can:patients.view');
            Route::delete('/{session}', 'destroy')->name('nutrition.sessions.destroy')->middleware('staff.can:nutrition.sessions.destroy'); // Using exact permission as defined in Enum
        });

        // ── Oncology Module (طب الأورام) ──
        Route::prefix('oncology')->name('oncology.')->group(function () {
            Route::get('/dashboard', [OncologyDashboardController::class, 'dashboard'])->name('dashboard')->middleware('staff.can:oncology.view');

            // Configurable Protocol Templates
            Route::get('/protocols', [OncologyDashboardController::class, 'protocolsIndex'])->name('protocols.index')->middleware('staff.can:oncology.view');
            Route::post('/protocols', [OncologyDashboardController::class, 'storeProtocol'])->name('protocols.store')->middleware('staff.can:oncology.manage');
            Route::put('/protocols/{protocol}', [OncologyDashboardController::class, 'updateProtocol'])->name('protocols.update')->middleware('staff.can:oncology.manage');
            Route::post('/protocols/{protocol}/copy', [OncologyDashboardController::class, 'copyProtocol'])->name('protocols.copy')->middleware('staff.can:oncology.manage');
            Route::delete('/protocols/{protocol}', [OncologyDashboardController::class, 'destroyProtocol'])->name('protocols.destroy')->middleware('staff.can:oncology.manage');

            // Configurable Clinical Lab Thresholds
            Route::get('/thresholds', [OncologyDashboardController::class, 'thresholdsIndex'])->name('thresholds.index')->middleware('staff.can:oncology.view');
            Route::post('/thresholds', [OncologyDashboardController::class, 'storeThreshold'])->name('thresholds.store')->middleware('staff.can:oncology.manage');
            Route::delete('/thresholds/{threshold}', [OncologyDashboardController::class, 'destroyThreshold'])->name('thresholds.destroy')->middleware('staff.can:oncology.manage');

            // Patient Oncology Chart & Profile/Staging
            Route::get('/patients/{patient}/tumor-board', [OncologyDashboardController::class, 'report'])->name('patients.report')->middleware('staff.can:oncology.view');
            Route::post('/symptom-reports/{report}/review', [OncologyDashboardController::class, 'reviewSymptoms'])->name('symptoms.review')->middleware('staff.can:oncology.manage');
            Route::get('/patients/{patient}', [OncologyPatientController::class, 'show'])->name('patients.show')->middleware('staff.can:oncology.view');
            Route::put('/patients/{patient}/profile', [OncologyPatientController::class, 'upsertProfile'])->name('patients.profile.upsert')->middleware('staff.can:oncology.manage');

            // Biopsies, Histopathology, IHC, Molecular & Genetic Reports
            Route::post('/patients/{patient}/pathology-reports', [OncologyPatientController::class, 'storePathologyReport'])->name('pathology.store')->middleware('staff.can:oncology.manage');
            Route::get('/pathology-reports/{report}/view', [OncologyPatientController::class, 'viewPathologyFile'])->name('pathology.view')->middleware('staff.can:oncology.view');
            Route::get('/pathology-reports/{report}/download', [OncologyPatientController::class, 'downloadPathologyFile'])->name('pathology.download')->middleware('staff.can:oncology.view');
            Route::delete('/pathology-reports/{report}', [OncologyPatientController::class, 'destroyPathologyReport'])->name('pathology.destroy')->middleware('staff.can:oncology.manage');

            // Treatment Plans & Cycles / Sessions
            Route::post('/patients/{patient}/treatment-plans', [OncologyTreatmentController::class, 'storePlan'])->name('treatments.plans.store')->middleware('staff.can:oncology.manage');
            Route::patch('/treatment-plans/{plan}/status', [OncologyTreatmentController::class, 'updatePlanStatus'])->name('treatments.plans.status')->middleware('staff.can:oncology.manage');
            Route::post('/treatment-plans/{plan}/cycles', [OncologyTreatmentController::class, 'storeCycle'])->name('treatments.cycles.store')->middleware('staff.can:oncology.manage');
            Route::get('/treatment-cycles/{cycle}/readiness', [OncologyTreatmentController::class, 'readinessScreen'])->name('treatments.cycles.readiness')->middleware('staff.can:oncology.view');
            Route::patch('/treatment-cycles/{cycle}', [OncologyTreatmentController::class, 'updateCycle'])->name('treatments.cycles.update')->middleware('staff.can:oncology.manage');

            // Lab Monitoring & Review (Images + Numeric Results)
            Route::post('/patients/{patient}/labs/images', [OncologyLabController::class, 'storeImages'])->name('labs.images.store')->middleware('staff.can:oncology.manage');
            Route::get('/lab-files/{radiologyFile}/view', [OncologyLabController::class, 'viewFile'])->name('labs.files.view')->middleware('staff.can:oncology.view');
            Route::get('/lab-files/{radiologyFile}/download', [OncologyLabController::class, 'downloadFile'])->name('labs.files.download')->middleware('staff.can:oncology.view');
            Route::delete('/labs/images/{radiology}', [OncologyLabController::class, 'destroyImages'])->name('labs.images.destroy')->middleware('staff.can:oncology.manage');
            Route::post('/patients/{patient}/labs', [OncologyLabController::class, 'store'])->name('labs.store')->middleware('staff.can:oncology.manage');
            Route::post('/labs/{labResult}/review', [OncologyLabController::class, 'markReviewed'])->name('labs.review')->middleware('staff.can:oncology.manage');
            Route::delete('/labs/{labResult}', [OncologyLabController::class, 'destroy'])->name('labs.destroy')->middleware('staff.can:oncology.manage');

            // Imaging & Response Assessment (RECIST 1.1 / Deauville) extending existing Radiology
            Route::post('/patients/{patient}/imaging', [OncologyImagingController::class, 'storeWithAssessment'])->name('imaging.store')->middleware('staff.can:oncology.manage');
            Route::get('/imaging-files/{radiologyFile}/view', [OncologyImagingController::class, 'viewFile'])->name('imaging.files.view')->middleware('staff.can:oncology.view');
            Route::get('/imaging-files/{radiologyFile}/download', [OncologyImagingController::class, 'downloadFile'])->name('imaging.files.download')->middleware('staff.can:oncology.view');
            Route::delete('/imaging/{radiology}', [OncologyImagingController::class, 'destroy'])->name('imaging.destroy')->middleware('staff.can:oncology.manage');
            Route::put('/imaging/{radiology}/assessment', [OncologyImagingController::class, 'upsertAssessment'])->name('imaging.assessment.upsert')->middleware('staff.can:oncology.manage');

            // Adverse Events (CTCAE)
            Route::post('/patients/{patient}/adverse-events', [OncologyAdverseEventController::class, 'store'])->name('adverse-events.store')->middleware('staff.can:oncology.manage');
            Route::get('/adverse-events/{adverseEvent}/file/view', [OncologyAdverseEventController::class, 'viewFile'])->name('adverse-events.file.view')->middleware('staff.can:oncology.view');
            Route::get('/adverse-events/{adverseEvent}/file/download', [OncologyAdverseEventController::class, 'downloadFile'])->name('adverse-events.file.download')->middleware('staff.can:oncology.view');
            Route::post('/adverse-events/{adverseEvent}/progression', [OncologyAdverseEventController::class, 'recordProgression'])->name('adverse-events.progression')->middleware('staff.can:oncology.manage');

            // Oncology AI Assistant
            Route::post('/patients/{patient}/ai-insights', [OncologyAiController::class, 'generate'])->name('ai.generate')->middleware('staff.can:oncology.view');
            Route::post('/ai-insights/{insight}/review', [OncologyAiController::class, 'markReviewed'])->name('ai.review')->middleware('staff.can:oncology.manage');
        });

        // ── Notifications (Permission-gated) ──
        Route::controller(NotificationController::class)->prefix('notifications')->group(function () {
            Route::get('/', 'index')->name('notifications.index')->middleware('staff.can:notifications.view');
            Route::post('/read-all', 'markAllRead')->name('notifications.read-all')->middleware('staff.can:notifications.view');
            Route::post('/{id}/read', 'markAsRead')->name('notifications.read')->middleware('staff.can:notifications.view');
            Route::get('/{id}/click', 'click')->name('notifications.click')->middleware('staff.can:notifications.view');
            Route::delete('/{id}', 'destroy')->name('notifications.destroy')->middleware('staff.can:notifications.view');
            Route::post('/bulk-destroy', 'bulkDestroy')->name('notifications.bulk-destroy')->middleware('staff.can:notifications.view');
            Route::get('/sync', 'sync')->name('notifications.sync')->middleware('staff.can:notifications.view');
        });

        // ── Clinic Medicines (Doctor's own stock) ──
        Route::controller(ClinicMedicineController::class)->prefix('clinic-medicines')->group(function () {
            Route::get('/search', 'search')->name('clinic-medicines.search')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.view');
            Route::get('/barcode', 'lookupBarcode')->name('clinic-medicines.barcode')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.view');
            Route::get('/create', 'create')->name('clinic-medicines.create')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.manage');
            Route::get('/', 'index')->name('clinic-medicines.index')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.view');
            Route::post('/', 'store')->name('clinic-medicines.store')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.manage');
            Route::get('/{clinicMedicine}/edit', 'edit')->name('clinic-medicines.edit')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.manage');
            Route::put('/{clinicMedicine}', 'update')->name('clinic-medicines.update')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.manage');
            Route::delete('/{clinicMedicine}', 'destroy')->name('clinic-medicines.destroy')->middleware('feature:clinic_pharmacy', 'staff.can:clinic_pharmacy.manage');
        });

        // ── Clinic Sales (Doctor sells medicines to patients) ──
        Route::controller(ClinicSaleController::class)->prefix('clinic-sales')->group(function () {
            Route::get('/create', 'create')->name('clinic-sales.create')->middleware('feature:sales', 'staff.can:sales.manage');
            Route::get('/', 'index')->name('clinic-sales.index')->middleware('feature:sales', 'staff.can:sales.view');
            Route::post('/', 'store')->name('clinic-sales.store')->middleware('feature:sales', 'staff.can:sales.manage');
            Route::get('/{clinicSale}/edit', 'edit')->name('clinic-sales.edit')->middleware('feature:sales', 'staff.can:sales.manage');
            Route::put('/{clinicSale}', 'update')->name('clinic-sales.update')->middleware('feature:sales', 'staff.can:sales.manage');
            Route::delete('/{clinicSale}', 'destroy')->name('clinic-sales.destroy')->middleware('feature:sales', 'staff.can:sales.manage');
            Route::get('/{clinicSale}', 'show')->name('clinic-sales.show')->middleware('feature:sales', 'staff.can:sales.view');
        });

        // ── Accounting (Permission-gated) ──
        Route::middleware(['feature:accounting'])->group(function () {
            Route::middleware(['staff.can:accounting.view'])->group(function () {
                Route::prefix('accounting')->name('accounting.')->group(function () {
                    Route::get('/', [AccountingController::class, 'dashboard'])->name('dashboard');
                    Route::get('/transactions', [AccountingController::class, 'transactions'])->name('transactions');
                    Route::get('/transactions/export', [AccountingController::class, 'exportTransactions'])->name('transactions.export');
                    Route::get('/report-pdf', [AccountingController::class, 'reportPdf'])->name('report-pdf');
                });
            });

            Route::middleware(['staff.can:accounting.manage'])->group(function () {
                Route::post('/accounting/payment', [AccountingController::class, 'recordPayment'])->name('accounting.record-payment');
                Route::post('/appointments/{appointment}/payment', [AppointmentController::class, 'updatePayment'])->name('appointments.payment');
            });

            // ── Expenses (Permission-gated) ──
            Route::middleware(['staff.can:expenses.view'])->group(function () {
                Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
            });

            Route::middleware(['staff.can:expenses.manage'])->group(function () {
                Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
                Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
                Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
                Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
                Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
            });

            // ── Cash Register (Permission-gated) ──
            Route::middleware(['staff.can:cash_register.view'])->group(function () {
                Route::prefix('cash-register')->name('cash-register.')->group(function () {
                    Route::get('/', [CashRegisterController::class, 'index'])->name('index');
                    Route::get('/today', [CashRegisterController::class, 'today'])->name('today');
                });
            });

            Route::middleware(['staff.can:cash_register.manage'])->group(function () {
                Route::post('/cash-register/close', [CashRegisterController::class, 'close'])->name('cash-register.close');
            });
        });
    });
});
