<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');

    Route::middleware('throttle:5,1')->group(function () {
        Route::post('login', [LoginController::class, 'store']);
        Route::post('register', [RegisterController::class, 'store']);
    });

    Route::get('register', [RegisterController::class, 'create'])->name('register');
});

Route::get('approval/pending', function () {
    return view('auth.pending-approval');
})->name('approval.pending');
