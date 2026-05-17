<?php

namespace App\Notifications;

use App\Notifications\Channels\WhatsAppChannel;
use App\Services\WhatsApp\TemplateBuilder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class WhatsAppReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected string $time,
        protected string $clinicName
    ) {}

    public function via(object $notifiable): array
    {
        return [WhatsAppChannel::class];
    }

    public function toWhatsApp(object $notifiable): array
    {
        return [
            'to' => $notifiable->phone,
            'template' => 'appointment_reminder_v1',
            'components' => TemplateBuilder::appointmentReminder(
                $notifiable->name,
                $this->time,
                $this->clinicName
            ),
        ];
    }
}
