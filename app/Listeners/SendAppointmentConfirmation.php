<?php

namespace App\Listeners;

use App\Events\AppointmentCreated;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendAppointmentConfirmation implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(AppointmentCreated $event): void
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
            Log::channel('whatsapp')->info("WhatsApp not configured for doctor {$doctor->id}. Logging appointment confirmation for {$patient->name}");

            return;
        }

        try {
            $waService = WhatsAppService::forDoctor($instance, $apiKey);

            $date = $appointment->appointment_date->format('Y-m-d');
            $time = Carbon::parse($appointment->appointment_time)->format('h:i A');

            $message = "مرحباً {$patient->name}،\n\n";
            $message .= "تم تأكيد حجز موعدك في عيادة {$doctor->clinic_name} ✅\n\n";
            $message .= "📅 التاريخ: {$date}\n";
            $message .= "⏰ الوقت: {$time}\n\n";
            $message .= "نرحب بحضورك في الموعد المحدد.\n";
            $message .= "للاستفسار، يرجى الرد على هذه الرسالة.\n\n";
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

            Log::channel('whatsapp')->info("Appointment confirmation sent to {$patient->name}");
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('Failed to send appointment confirmation: '.$e->getMessage());
        }
    }
}
