<?php

namespace App\Providers;

use App\Models\Doctor;
use App\Observers\DoctorObserver;
use App\Support\CurrentBranch;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CurrentBranch::class);
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
{
    App::setLocale('ar');
    Carbon::setLocale('ar');

    if (app()->environment('production')) {
        URL::forceScheme('https');
    }

      Doctor::observe(DoctorObserver::class);
}
}
