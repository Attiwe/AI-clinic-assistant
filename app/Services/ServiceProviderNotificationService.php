<?php

namespace App\Services;

use App\Models\MedicalRequest;
use App\Models\ServiceProviderNotification;

class ServiceProviderNotificationService
{
    /**
     * Create a notification record in the database for the service provider.
     * Uses a unique key to prevent duplicate notifications for the same request.
     */
    public function sendNewRequestNotification(MedicalRequest $request): ServiceProviderNotification
    {
        $uniqueKey = "new_medical_request:{$request->id}";

        $existing = ServiceProviderNotification::where('unique_notification_key', $uniqueKey)->first();
        if ($existing) {
            return $existing;
        }

        return ServiceProviderNotification::create([
            'service_provider_id' => $request->service_provider_id,
            'type' => 'new_medical_request',
            'title' => 'طلب فحص طبي جديد',
            'body' => "تم استلام طلب جديد من الطبيب {$request->doctor->name} للمريض {$request->patient->name}.",
            'data' => [
                'request_id' => $request->id,
                'patient_name' => $request->patient->name,
                'title' => $request->title,
                'priority' => $request->priority->value,
            ],
            'unique_notification_key' => $uniqueKey,
        ]);
    }
}
