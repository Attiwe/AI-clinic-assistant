<?php

namespace App\Services\WhatsApp;

use App\Contracts\Services\WhatsAppServiceInterface;
use App\Models\Doctor;

class WhatsAppDriverFactory
{
    /**
     * Resolve the WhatsApp service for a given doctor using Cloud API.
     */
    public static function forDoctor(Doctor $doctor): WhatsAppServiceInterface
    {
        $phoneNumberId = (string) ($doctor->whatsapp_phone_number_id ?? '');
        $accessToken = (string) ($doctor->whatsapp_access_token ?? '');

        return CloudApiWhatsAppService::forDoctor($phoneNumberId, $accessToken);
    }
}
