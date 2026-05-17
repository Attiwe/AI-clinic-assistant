<?php

namespace App\Listeners;

use App\Events\AppointmentCancelled;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendAppointmentCancellation implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(AppointmentCancelled $event): void
    {
        $appointment = $event->appointment;
        $doctor = $appointment->doctor;
        $patient = $appointment->patient;

        if (! $doctor->is_active || ! $doctor->hasActiveSubscription()) {
            return;
        }

        $instance = $doctor->whatsapp_phone_number_id;
        $apiKey = $doctor->whatsapp_access_token;

        if (empty($instance) || empty($apiKey)) {
            Log::channel('whatsapp')->info("WhatsApp not configured for doctor {$doctor->id}. Logging cancellation notice for {$patient->name}");

            return;
        }

        try {
            $waService = WhatsAppService::forDoctor($instance, $apiKey);

            $date = $appointment->appointment_date->format('Y-m-d');
            $time = Carbon::parse($appointment->appointment_time)->format('h:i A');

            $message = "عذراً {$patient->name}،\n\n";
            $message .= "تم إلغاء موعدك في عيادة {$doctor->clinic_name} ❌\n\n";
            $message .= "📅 التاريخ: {$date}\n";
            $message .= "⏰ الوقت: {$time}\n\n";
            $message .= "لإعادة حجز موعد جديد، يرجى التواصل معنا.\n\n";
            $message .= "نعتذر عن أي إزعاج.\n";
            $message .= "مع تحيات فريق {$doctor->clinic_name} 🏥";

            $waService->sendText($patient->phone, $message);

            WhatsappMessage::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => 'text',
                'content' => $message,
                'status' => 'sent',
            ]);

            Log::channel('whatsapp')->info("Cancellation notice sent to {$patient->name}");
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send cancellation notice: '.$e->getMessage());
        }
    }
}
