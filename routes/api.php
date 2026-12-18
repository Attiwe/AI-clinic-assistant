<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\Api\ReceptionistIntegrationController;
use App\Http\Controllers\Api\ReceptionistIntegrationAuthController;
use App\Http\Middleware\AuthenticateReceptionistIntegration;
use App\Models\Appointment;
use Illuminate\Support\Facades\Route;

Route::post('v1/integrations/receptionist/auth/login', [ReceptionistIntegrationAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.receptionist.auth.login');

Route::prefix('v1/integrations/receptionist')
    ->middleware([AuthenticateReceptionistIntegration::class, 'throttle:120,1'])
    ->name('api.receptionist.')
    ->group(function () {
        Route::get('/clinic/profile', [ReceptionistIntegrationController::class, 'profile'])->name('clinic.profile');
        Route::get('/availability', [ReceptionistIntegrationController::class, 'availability'])->name('availability');
        Route::post('/patients/lookup', [ReceptionistIntegrationController::class, 'lookupPatient'])->name('patients.lookup');
        Route::post('/patients', [ReceptionistIntegrationController::class, 'createPatient'])->name('patients.create');
        Route::post('/appointments', [ReceptionistIntegrationController::class, 'createAppointment'])->name('appointments.create');
        Route::post('/messages/send', [ReceptionistIntegrationController::class, 'sendMessage'])->name('messages.send');
        Route::post('/conversations/handoff', [ReceptionistIntegrationController::class, 'handoff'])->name('conversations.handoff');
        Route::get('/conversations', [ReceptionistIntegrationController::class, 'conversations'])->name('conversations.index');
        Route::post('/conversations/{conversation}/resume', [ReceptionistIntegrationController::class, 'resume'])->name('conversations.resume');
    });

Route::middleware(['auth:sanctum', 'tenant', 'subscription', 'throttle:60,1'])->group(function () {
    Route::get('/dashboard/stats', function () {
        $doctor = auth()->user();

        return response()->json([
            'today_appointments' => $doctor->appointments()->whereDate('appointment_date', now())->count(),
            'total_patients' => $doctor->patients()->count(),
            'pending_follow_ups' => $doctor->followUps()->where('status', 'pending')->count(),
            'needs_review' => $doctor->followUps()->where('requires_doctor_review', true)->whereNull('doctor_reviewed_at')->count(),
            'flagged_patients' => $doctor->patients()->where('is_flagged', true)->count(),
        ]);
    })->name('api.dashboard.stats');

    Route::get('patients', [PatientController::class, 'index'])->name('api.patients.index');
    Route::get('patients/{patient}', [PatientController::class, 'show'])->name('api.patients.show');
    Route::get('patients/search/{term}', function (string $term) {
        return app(PatientController::class)->index(request()->merge(['search' => $term]));
    })->name('api.patients.search');

    Route::get('appointments', [AppointmentController::class, 'index'])->name('api.appointments.index');
    Route::get('appointments/{appointment}', [AppointmentController::class, 'show'])->name('api.appointments.show');
    Route::get('appointments/daily/{date}', function (string $date) {
        $doctorId = auth()->id();
        $appointments = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->with('patient')
            ->get();

        return response()->json($appointments);
    })->name('api.appointments.daily');

    Route::get('follow-ups', [FollowUpController::class, 'index'])->name('api.follow-ups.index');
    Route::get('follow-ups/pending', [FollowUpController::class, 'pending'])->name('api.follow-ups.pending');
});
