<?php

namespace App\Providers;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Contracts\Repositories\PatientRepositoryInterface;
use App\Contracts\Services\AIServiceInterface;
use App\Contracts\Services\WhatsAppServiceInterface;
use App\Repositories\AppointmentRepository;
use App\Repositories\FollowUpRepository;
use App\Repositories\PatientRepository;
// use App\Services\AI\OpenAIService;
// use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(AppointmentRepositoryInterface::class, AppointmentRepository::class);
        $this->app->bind(FollowUpRepositoryInterface::class, FollowUpRepository::class);
        
        // Bind AI and WhatsApp Services
        $this->app->bind(WhatsAppServiceInterface::class, \App\Services\WhatsApp\WhatsAppService::class);
        $this->app->bind(AIServiceInterface::class, \App\Services\AI\OpenAIService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
