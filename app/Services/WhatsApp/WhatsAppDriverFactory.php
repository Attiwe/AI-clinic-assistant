<?php

namespace App\Services\WhatsApp;

use App\Contracts\Services\WhatsAppServiceInterface;
use App\Models\Doctor;

class WhatsAppDriverFactory
{
    /**
     * Resolve the correct WhatsApp service based on doctor's preferred driver.
     */
    public static function forDoctor(Doctor $doctor): WhatsAppServiceInterface
    {
        $instance = (string) ($doctor->whatsapp_phone_number_id ?? '');
        $apiKey = (string) ($doctor->whatsapp_access_token ?? '');

        return match ($doctor->whatsapp_driver) {
            'cloud_api' => CloudApiWhatsAppService::forDoctor($instance, $apiKey),
            default => WhatsAppService::forDoctor($instance, $apiKey),
        };
    }
}
