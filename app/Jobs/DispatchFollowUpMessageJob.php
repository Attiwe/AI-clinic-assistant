<?php

namespace App\Jobs;

use App\Models\FollowUp;
use App\Services\WhatsApp\TemplateBuilder;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DispatchFollowUpMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public FollowUp $followUp
    ) {}

    public function handle(): void
    {
        $doctor = $this->followUp->doctor;

        if (! $doctor->is_active || ! $doctor->hasActiveSubscription() || $this->followUp->status !== 'pending') {
            return;
        }

        try {
            $waService = WhatsAppDriverFactory::forDoctor($doctor);

            // Sandbox mode auto-fallback
            if ($doctor->whatsapp_phone_number_id === '1088746080990893') {
                $components = [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $this->followUp->patient->name],
                            ['type' => 'text', 'text' => $doctor->name],
                            ['type' => 'text', 'text' => 'متابعة دورية'],
                        ],
                    ],
                ];

                $waService->sendTemplate(
                    $this->followUp->patient->phone,
                    'jaspers_market_order_confirmation_v1',
                    $components,
                    'en_US'
                );
            } else {
                $components = TemplateBuilder::followUpPrompt(
                    $this->followUp->patient->name,
                    $doctor->name
                );

                $waService->sendTemplate(
                    $this->followUp->patient->phone,
                    'clinic_followup_v1',
                    $components
                );
            }

            $this->followUp->update([
                'status' => 'sent',
                'sent_at' => now(),
                'message_sent' => 'تم إرسال رسالة المتابعة التلقائية بنجاح.',
            ]);
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send follow-up ID '.$this->followUp->id.': '.$e->getMessage());

            $this->followUp->update([
                'status' => 'missed',
                'message_sent' => 'فشل الإرسال: '.$e->getMessage(),
            ]);

            throw $e;
        }
    }
}
