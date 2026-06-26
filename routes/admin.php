<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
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
        Route::post('/doctors/{doctor}/restore', [DoctorController::class, 'restore'])->name('doctors.restore')->withTrashed();
        Route::delete('/doctors/{doctor}/force-delete', [DoctorController::class, 'forceDelete'])->name('doctors.force-delete')->withTrashed();
    });
});
