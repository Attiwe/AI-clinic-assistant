<?php

use App\Http\Controllers\ServiceProvider\AuthController;
use App\Http\Controllers\ServiceProvider\DashboardController;
use App\Http\Controllers\ServiceProvider\MedicalRequestController;
use App\Http\Controllers\ServiceProvider\NotificationController;
use App\Http\Controllers\ServiceProvider\ProfileController;
use App\Http\Controllers\ServiceProvider\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('service-provider')->name('service-provider.')->group(function () {
    // Guest Routes
    Route::middleware('guest:service_provider')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    // Protected Routes
    Route::middleware('service_provider')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Medical Requests
        Route::get('/requests', [MedicalRequestController::class, 'index'])->name('requests.index');
        Route::get('/requests/sync', [MedicalRequestController::class, 'sync'])->name('requests.sync'); // live JSON sync
        Route::get('/requests/{request}', [MedicalRequestController::class, 'show'])->name('requests.show');
        Route::post('/requests/{request}/status', [MedicalRequestController::class, 'updateStatus'])->name('requests.update-status');
        Route::post('/requests/{request}/complete', [MedicalRequestController::class, 'complete'])->name('requests.complete');
        Route::put('/requests/{request}/results', [MedicalRequestController::class, 'updateResults'])->name('requests.update-results');
        Route::delete('/requests/{request}/attachments/{attachment}', [MedicalRequestController::class, 'destroyAttachment'])->name('requests.destroy-attachment');
        Route::get('/requests/{request}/download/{attachment}', [MedicalRequestController::class, 'download'])->name('requests.download');

        // Notifications
        Route::get('/notifications/sync', [NotificationController::class, 'sync'])->name('notifications.sync');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::post('/notifications/bulk-destroy', [NotificationController::class, 'bulkDestroy'])->name('notifications.bulk-destroy');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Settings
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
