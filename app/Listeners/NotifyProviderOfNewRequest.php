<?php

namespace App\Listeners;

use App\Events\MedicalRequestCreated;
use App\Models\MedicalRequest;
use App\Services\ServiceProviderNotificationService;

class NotifyProviderOfNewRequest
{
    public function __construct(
        protected ServiceProviderNotificationService $notificationService
    ) {}

    /**
     * Handle the event.
     */
    public function handle(MedicalRequestCreated $event): void
    {
        $request = MedicalRequest::find($event->id);
        if ($request) {
            $this->notificationService->sendNewRequestNotification($request);
        }
    }
}
