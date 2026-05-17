<?php

namespace App\Notifications\Channels;

use App\Contracts\Services\WhatsAppServiceInterface;
use Illuminate\Notifications\Notification;

class WhatsAppChannel
{
    public function __construct(
        protected WhatsAppServiceInterface $whatsappService
    ) {}

    public function send(object $notifiable, Notification $notification): void
    {
        $message = $notification->toWhatsApp($notifiable);

        if (isset($message['template'])) {
            $this->whatsappService->sendTemplate(
                $message['to'],
                $message['template'],
                $message['components'],
                $message['language'] ?? 'ar'
            );
        } else {
            $this->whatsappService->sendText(
                $message['to'],
                $message['body']
            );
        }
    }
}
