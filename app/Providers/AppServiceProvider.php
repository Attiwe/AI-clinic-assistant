<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Arabic locale
        \Illuminate\Support\Facades\App::setLocale('ar');
        \Carbon\Carbon::setLocale('ar');

        // 2. Doctor model alias (maps to User auth guard)
        class_alias(\App\Models\Doctor::class, 'App\Models\User');
    }
}
