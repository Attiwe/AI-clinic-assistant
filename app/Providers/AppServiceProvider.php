<?php

namespace App\Providers;

use App\Events\MedicalRequestCreated;
use App\Events\MedicalRequestStatusChanged;
use App\Listeners\NotifyDoctorOfStatusChange;
use App\Listeners\NotifyProviderOfNewRequest;
use App\Models\Doctor;
use App\Observers\DoctorObserver;
use App\Support\CurrentBranch;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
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

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Doctor::observe(DoctorObserver::class);

        // Register Medical Request Event Listeners
        Event::listen(MedicalRequestCreated::class, NotifyProviderOfNewRequest::class);
        Event::listen(MedicalRequestStatusChanged::class, NotifyDoctorOfStatusChange::class);
    }
}
