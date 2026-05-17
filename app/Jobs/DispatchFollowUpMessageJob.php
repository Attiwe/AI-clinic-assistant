<?php

namespace App\Jobs;

use App\Models\FollowUp;
use App\Services\WhatsApp\TemplateBuilder;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DispatchFollowUpMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public FollowUp $followUp
    ) {}

    public function handle(): void
    {
        $doctor = $this->followUp->doctor;

        if (!$doctor->is_active || !$doctor->hasActiveSubscription() || $this->followUp->status !== 'pending') {
            return;
        }

        $waService = WhatsAppService::forDoctor($doctor->whatsapp_phone_number_id, $doctor->whatsapp_access_token);
        
        $components = TemplateBuilder::followUpPrompt(
            $this->followUp->patient->name,
            $doctor->name
        );

        $waService->sendTemplate(
            $this->followUp->patient->phone,
            'clinic_followup_v1', // Should match Meta template name
            $components
        );

        $this->followUp->update([
            'status' => 'sent',
            'sent_at' => now(),
            'message_sent' => 'تم إرسال رسالة المتابعة التلقائية.',
        ]);
    }
}
