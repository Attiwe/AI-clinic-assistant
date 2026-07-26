<?php

use App\Http\Controllers\Auth\StaffLoginController;
use Illuminate\Support\Facades\Route;

// ── Staff Logout ──
Route::post('/staff/logout', [StaffLoginController::class, 'destroy'])
    ->middleware('auth:staff')
    ->name('staff.logout');
