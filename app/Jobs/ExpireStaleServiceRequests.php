<?php

namespace App\Jobs;

use App\Enums\ServiceRequestStatus;
use App\Models\ServiceRequest;
use App\Services\ServiceRequestService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExpireStaleServiceRequests implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(ServiceRequestService $service): void
    {
        $staleRequests = ServiceRequest::withoutGlobalScopes()
            ->where('status', ServiceRequestStatus::PendingAcceptance)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($staleRequests as $request) {
            try {
                $service->expireRequest($request);

                Log::info("Service request #{$request->request_number} expired automatically.");
            } catch (\Throwable $e) {
                Log::error("Failed to expire service request #{$request->request_number}: {$e->getMessage()}");
            }
        }
    }
}
