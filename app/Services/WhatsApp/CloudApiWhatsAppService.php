<?php

namespace App\Services\WhatsApp;

use App\Contracts\Services\WhatsAppServiceInterface;
use App\Exceptions\WhatsAppApiException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CloudApiWhatsAppService implements WhatsAppServiceInterface
{
    protected string $baseUrl;

    protected string $phoneNumberId;

    protected string $accessToken;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.whatsapp_cloud.base_url', 'https://graph.facebook.com/v21.0');
        $this->phoneNumberId = '';
        $this->accessToken = '';
    }

    /**
     * Factory method to initialize service for a specific doctor's Cloud API credentials.
     * whatsapp_phone_number_id → Meta Phone Number ID
     * whatsapp_access_token → Permanent System User Access Token
     */
    public static function forDoctor(string $phoneNumberId, string $accessToken): self
    {
        $service = new self;
        $service->phoneNumberId = $phoneNumberId;
        $service->accessToken = $accessToken;

        return $service;
    }

    public function sendTemplate(string $to, string $templateName, array $components, string $language = 'ar'): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $language],
                'components' => $components,
            ],
        ];

        return $this->sendRequest($payload);
    }

    public function sendText(string $to, string $message): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhone($to),
            'type' => 'text',
            'text' => [
                'preview_url' => false,
                'body' => $message,
            ],
        ];

        return $this->sendRequest($payload);
    }

    public function sendInteractive(string $to, array $buttons, string $body): array
    {
        $buttonPayload = [];
        foreach ($buttons as $index => $button) {
            $buttonPayload[] = [
                'type' => 'reply',
                'reply' => [
                    'id' => 'btn_'.$index,
                    'title' => mb_substr($button['title'], 0, 20),
                ],
            ];
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhone($to),
            'type' => 'interactive',
            'interactive' => [
                'type' => 'button',
                'body' => ['text' => $body],
                'action' => ['buttons' => $buttonPayload],
            ],
        ];

        return $this->sendRequest($payload);
    }

    public function markAsRead(string $messageId): void
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'status' => 'read',
            'message_id' => $messageId,
        ];

        try {
            $this->sendRequest($payload);
        } catch (\Exception $e) {
            Log::channel('whatsapp')->warning('Failed to mark message as read: '.$e->getMessage());
        }
    }

    protected function sendRequest(array $payload): array
    {
        if (empty($this->phoneNumberId) || empty($this->accessToken)) {
            if (app()->isLocal()) {
                Log::channel('whatsapp')->info('Local Mock: WhatsApp message skipped (missing credentials).', ['payload' => $payload]);

                return ['mock' => true, 'message_id' => 'mock_'.time()];
            }

            Log::channel('whatsapp')->error('Missing WhatsApp Cloud API credentials.', ['payload' => $payload]);
            throw new WhatsAppApiException('بيانات الاعتماد لخدمة واتساب Cloud API غير مكتملة.');
        }

        $url = rtrim($this->baseUrl, '/').'/'.$this->phoneNumberId.'/messages';

        $response = Http::withToken($this->accessToken)
            ->timeout(10)
            ->post($url, $payload);

        if ($response->failed()) {
            $errorData = $response->json() ?? ['body' => $response->body()];
            Log::channel('whatsapp')->error('WhatsApp Cloud API request failed.', [
                'url' => $url,
                'payload' => $payload,
                'response' => $errorData,
                'status' => $response->status(),
            ]);

            throw new WhatsAppApiException(
                'فشل إرسال رسالة واتساب عبر Cloud API.',
                $response->status(),
                null,
                is_array($errorData) ? $errorData : []
            );
        }

        Log::channel('whatsapp')->info('WhatsApp Cloud API message sent successfully.', [
            'to' => $payload['to'] ?? 'unknown',
        ]);

        return $response->json() ?? [];
    }

    public function sendImage(string $to, string $mediaIdOrUrl, bool $isId = true): array
    {
        $imagePayload = $isId
            ? ['id' => $mediaIdOrUrl]
            : ['link' => $mediaIdOrUrl];

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhone($to),
            'type' => 'image',
            'image' => $imagePayload,
        ];

        return $this->sendRequest($payload);
    }

    public function uploadMedia(string $filePath, string $mimeType): string
    {
        if (empty($this->phoneNumberId) || empty($this->accessToken)) {
            if (app()->isLocal()) {
                Log::channel('whatsapp')->info('Local Mock: WhatsApp media upload skipped (missing credentials).', ['file' => $filePath]);

                return 'mock_media_id_'.time();
            }

            Log::channel('whatsapp')->error('Missing WhatsApp Cloud API credentials for media upload.');
            throw new WhatsAppApiException('بيانات الاعتماد لخدمة واتساب Cloud API غير مكتملة.');
        }

        $url = rtrim($this->baseUrl, '/').'/'.$this->phoneNumberId.'/media';

        $response = Http::withToken($this->accessToken)
            ->timeout(30)
            ->attach('file', file_get_contents($filePath), basename($filePath), [
                'Content-Type' => $mimeType,
            ])
            ->post($url, [
                'messaging_product' => 'whatsapp',
                'type' => $mimeType,
            ]);

        if ($response->failed()) {
            $errorData = $response->json() ?? ['body' => $response->body()];
            Log::channel('whatsapp')->error('WhatsApp Cloud API media upload failed.', [
                'url' => $url,
                'response' => $errorData,
                'status' => $response->status(),
            ]);

            throw new WhatsAppApiException(
                'فشل رفع الصورة إلى خوادم واتساب عبر Cloud API.',
                $response->status(),
                null,
                is_array($errorData) ? $errorData : []
            );
        }

        $data = $response->json();

        return $data['id'] ?? '';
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
