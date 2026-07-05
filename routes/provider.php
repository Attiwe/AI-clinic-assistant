<?php

use App\Http\Controllers\Provider\AuthController;
use App\Http\Controllers\Provider\CatalogController;
use App\Http\Controllers\Provider\DashboardController;
use App\Http\Controllers\Provider\ServiceRequestController;
use App\Http\Controllers\Provider\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('provider')->name('provider.')->group(function () {
    // Guest Routes
    Route::middleware('guest:provider')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    // Protected Provider Routes
    Route::middleware('provider')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Service Requests
        Route::get('/requests', [ServiceRequestController::class, 'index'])->name('requests.index');
        Route::get('/requests/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('requests.show');
        Route::post('/requests/{serviceRequest}/accept', [ServiceRequestController::class, 'accept'])->name('requests.accept');
        Route::post('/requests/{serviceRequest}/reject', [ServiceRequestController::class, 'reject'])->name('requests.reject');
        Route::post('/requests/{serviceRequest}/schedule', [ServiceRequestController::class, 'schedule'])->name('requests.schedule');
        Route::post('/requests/{serviceRequest}/collect-sample', [ServiceRequestController::class, 'collectSample'])->name('requests.collect-sample');
        Route::post('/requests/{serviceRequest}/start', [ServiceRequestController::class, 'startProcessing'])->name('requests.start');
        Route::post('/requests/{serviceRequest}/complete', [ServiceRequestController::class, 'complete'])->name('requests.complete');
        Route::post('/requests/{serviceRequest}/upload-files', [ServiceRequestController::class, 'uploadFiles'])->name('requests.upload-files');
        Route::get('/requests/{serviceRequest}/files/{file}/download', [ServiceRequestController::class, 'downloadFile'])->name('requests.files.download');
        Route::post('/requests/{serviceRequest}/cancel', [ServiceRequestController::class, 'cancel'])->name('requests.cancel');

        // Service Catalog
        Route::resource('catalog', CatalogController::class)->except(['show']);

        // Settings
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    });
});
