<?php

use App\Http\Controllers\Pharmacy\AuthController;
use App\Http\Controllers\Pharmacy\PharmacyController;
use Illuminate\Support\Facades\Route;

Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
    // Guest Routes
    Route::middleware('guest:pharmacy')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    // Protected Pharmacy Routes
    Route::middleware('pharmacy')->group(function () {
        Route::get('/dashboard', [PharmacyController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/prescriptions/{id}', [PharmacyController::class, 'show'])->name('prescriptions.show');
        Route::post('/prescriptions/{id}/complete', [PharmacyController::class, 'complete'])->name('prescriptions.complete');
        Route::get('/notifications', [PharmacyController::class, 'notifications'])->name('notifications');
        Route::post('/notifications/{id}/read', [PharmacyController::class, 'markNotificationAsRead'])->name('notifications.read');
        Route::delete('/notifications/{id}', [PharmacyController::class, 'deleteNotification'])->name('notifications.destroy');
        Route::post('/notifications/bulk-destroy', [PharmacyController::class, 'bulkDeleteNotifications'])->name('notifications.bulk-destroy');
        Route::get('/prescriptions-sync', [PharmacyController::class, 'pollPrescriptions'])->name('prescriptions.sync');
    });
});
