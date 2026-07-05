<?php

namespace App\Listeners;

use App\Events\ServiceRequestSent;
use App\Notifications\ServiceRequestStatusNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyProviderOfNewRequest implements ShouldQueue
{
    public function handle(ServiceRequestSent $event): void
    {
        $event->serviceRequest->provider->notify(
            new ServiceRequestStatusNotification($event->serviceRequest, 'new_request')
        );
    }
}
