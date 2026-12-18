<?php

namespace App\Providers;

use App\Contracts\Services\HealthRiskEngineInterface;
use App\Events\MedicalRequestCreated;
use App\Events\MedicalRequestStatusChanged;
use App\Listeners\NotifyDoctorOfStatusChange;
use App\Listeners\NotifyProviderOfNewRequest;
use App\Mcp\McpAuditLogger;
use App\Mcp\ToolRegistry;
use App\Mcp\Tools\GetAvailableSlotsTool;
use App\Mcp\Tools\GetDailyScheduleTool;
use App\Mcp\Tools\GetFinancialSummaryTool;
use App\Mcp\Tools\GetPatientAiSummaryTool;
use App\Mcp\Tools\GetPatientDetailsTool;
use App\Mcp\Tools\ListMyBranchesTool;
use App\Mcp\Tools\SearchPatientsTool;
use App\Mcp\Tools\SwitchBranchTool;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Models\StaffMember;
use App\Observers\DoctorObserver;
use App\Observers\PrescriptionObserver;
use App\Services\HealthRisk\HealthRiskEngineService;
use App\Support\CurrentBranch;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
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
        $this->app->bind(HealthRiskEngineInterface::class, HealthRiskEngineService::class);

        $this->app->singleton(ToolRegistry::class, function ($app) {
            $registry = new ToolRegistry($app->make(McpAuditLogger::class));
            $registry->register($app->make(ListMyBranchesTool::class));
            $registry->register($app->make(SwitchBranchTool::class));
            $registry->register($app->make(SearchPatientsTool::class));
            $registry->register($app->make(GetPatientDetailsTool::class));
            $registry->register($app->make(GetPatientAiSummaryTool::class));
            $registry->register($app->make(GetDailyScheduleTool::class));
            $registry->register($app->make(GetAvailableSlotsTool::class));
            $registry->register($app->make(GetFinancialSummaryTool::class));

            return $registry;
        });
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
        Prescription::observe(PrescriptionObserver::class);

        // Intercept gate checks for StaffMember to avoid Policy TypeErrors and enforce tenant isolation
        Gate::before(function ($user, string $ability, array $args) {
            if ($user instanceof StaffMember) {
                if (! empty($args)) {
                    $resource = $args[0] ?? null;
                    if (is_object($resource)) {
                        if (isset($resource->doctor_id) && $resource->doctor_id != $user->doctor_id) {
                            return false;
                        }
                    }
                }

                return true;
            }
        });

        // Register Medical Request Event Listeners
        Event::listen(MedicalRequestCreated::class, NotifyProviderOfNewRequest::class);
        Event::listen(MedicalRequestStatusChanged::class, NotifyDoctorOfStatusChange::class);
    }
}
