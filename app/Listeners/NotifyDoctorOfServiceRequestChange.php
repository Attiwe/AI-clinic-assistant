<?php

namespace App\Listeners;

use App\Events\ServiceRequestAccepted;
use App\Events\ServiceRequestCancelled;
use App\Events\ServiceRequestCompleted;
use App\Events\ServiceRequestRejected;
use App\Events\ServiceRequestScheduled;
use App\Events\ServiceRequestStarted;
use App\Notifications\ServiceRequestStatusNotification;

class NotifyDoctorOfServiceRequestChange
{
    public function handleAccepted(ServiceRequestAccepted $event): void
    {
        $event->serviceRequest->doctor->notify(
            new ServiceRequestStatusNotification($event->serviceRequest, 'accepted')
        );
    }

    public function handleRejected(ServiceRequestRejected $event): void
    {
        $event->serviceRequest->doctor->notify(
            new ServiceRequestStatusNotification($event->serviceRequest, 'rejected')
        );
    }

    public function handleScheduled(ServiceRequestScheduled $event): void
    {
        $event->serviceRequest->doctor->notify(
            new ServiceRequestStatusNotification($event->serviceRequest, 'scheduled')
        );
    }

    public function handleCompleted(ServiceRequestCompleted $event): void
    {
        $event->serviceRequest->doctor->notify(
            new ServiceRequestStatusNotification($event->serviceRequest, 'completed')
        );
    }

    public function handleCancelled(ServiceRequestCancelled $event): void
    {
        $event->serviceRequest->doctor->notify(
            new ServiceRequestStatusNotification($event->serviceRequest, 'cancelled')
        );
    }

    public function handleStarted(ServiceRequestStarted $event): void
    {
        $event->serviceRequest->doctor->notify(
            new ServiceRequestStatusNotification($event->serviceRequest, 'started')
        );
    }

    /**
     * @return array<string, string>
     */
    public function subscribe(): array
    {
        return [
            ServiceRequestAccepted::class => 'handleAccepted',
            ServiceRequestRejected::class => 'handleRejected',
            ServiceRequestScheduled::class => 'handleScheduled',
            ServiceRequestCompleted::class => 'handleCompleted',
            ServiceRequestCancelled::class => 'handleCancelled',
            ServiceRequestStarted::class => 'handleStarted',
        ];
    }
}
