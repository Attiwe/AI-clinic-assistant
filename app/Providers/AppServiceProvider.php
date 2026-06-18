<?php

namespace App\Providers;

use App\Models\Doctor;
use App\Observers\DoctorObserver;
use App\Support\CurrentBranch;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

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

        Doctor::observe(DoctorObserver::class);
    }
}
