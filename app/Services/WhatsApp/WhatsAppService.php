<?php

namespace App\Services\WhatsApp;

use App\Contracts\Services\WhatsAppServiceInterface;
use App\Exceptions\WhatsAppApiException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService implements WhatsAppServiceInterface
{
    protected string $apiUrl;

    protected string $instance;

    protected string $apiKey;

    public function __construct()
    {
        $this->apiUrl = (string) config('services.evolution.api_url', '');
        $this->instance = (string) config('services.evolution.instance', '');
        $this->apiKey = (string) config('services.evolution.api_key', '');
    }

    /**
     * Factory method to initialize service for a specific doctor's credentials.
     * Reusing the old columns (whatsapp_phone_number_id -> instance, whatsapp_access_token -> api_key)
     * to avoid database migrations for now.
     */
    public static function forDoctor(string $instance, string $apiKey): self
    {
        $service = new self;

        // Only override config defaults when doctor has credentials set
        if (! empty($instance)) {
            $service->instance = $instance;
        }

        if (! empty($apiKey)) {
            $service->apiKey = $apiKey;
        }

        return $service;
    }

    public function sendTemplate(string $to, string $templateName, array $components, string $language = 'ar'): array
    {
        // Evolution API does not use Meta's strict templates.
        // We can just construct a basic text message if a template was requested.
        $message = "Template: $templateName\n";

        return $this->sendText($to, $message);
    }

    public function sendText(string $to, string $message): array
    {
        $payload = [
            'number' => $this->formatPhone($to),
            'text' => $message,
        ];

        return $this->sendRequest('/message/sendText', $payload);
    }

    public function sendInteractive(string $to, array $buttons, string $body): array
    {
        // Evolution API handles interactive buttons differently or standard text with options.
        // Basic fallback to text since some WhatsApp versions don't support Baileys buttons well.
        $message = $body."\n\nالخيارات المتاحة:\n";
        foreach ($buttons as $index => $button) {
            $message .= ($index + 1).'. '.$button['title']."\n";
        }

        return $this->sendText($to, $message);
    }

    public function markAsRead(string $messageId): void
    {
        // Evolution API automatically marks as read based on instance settings,
        // or uses a different endpoint (/chat/markMessageAsRead).
        // We will leave this as a no-op or implement it if needed later.
    }

    protected function sendRequest(string $endpoint, array $payload): array
    {
        if (empty($this->instance) || empty($this->apiKey)) {
            Log::channel('whatsapp')->error('Missing Evolution API credentials.', ['payload' => $payload]);
            throw new WhatsAppApiException('بيانات الاعتماد لخدمة واتساب غير مكتملة.');
        }

        // Format URL: https://api.example.com/message/sendText/my_instance
        $url = rtrim($this->apiUrl, '/').$endpoint.'/'.$this->instance;

        $response = Http::withHeaders([
            'apikey' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])
            ->timeout(10)
            ->post($url, $payload);

        if ($response->failed()) {
            $errorData = $response->json() ?? ['body' => $response->body()];
            Log::channel('whatsapp')->error('Evolution API request failed.', [
                'url' => $url,
                'payload' => $payload,
                'response' => $errorData,
                'status' => $response->status(),
            ]);

            throw new WhatsAppApiException('فشل إرسال رسالة واتساب عبر Evolution API.', $response->status(), null, is_array($errorData) ? $errorData : []);
        }

        Log::channel('whatsapp')->info('Evolution API message sent successfully.', [
            'to' => $payload['number'] ?? 'unknown',
        ]);

        return $response->json() ?? [];
    }

    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Handle Egyptian local numbers starting with 01
        if (str_starts_with($phone, '01') && strlen($phone) === 11) {
            return '2'.$phone;
        }

        return $phone;
    }
}
