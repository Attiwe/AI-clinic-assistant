<?php

namespace App\Services\WhatsApp;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;

class FollowUpMessageBuilder
{
    /**
     * Build a personalized follow-up message in Egyptian Arabic.
     *
     * Includes the next scheduled appointment date if one exists,
     * otherwise prompts the patient to book a new appointment.
     */
    public static function buildMessage(Patient $patient, Doctor $doctor, ?Appointment $nextAppointment = null): string
    {
        $message = "السلام عليكم {$patient->name} 👋\n\n";
        $message .= "دي رسالة متابعة من عيادة {$doctor->clinic_name} للاطمئنان عليك بعد زيارتك الأخيرة 🩺\n\n";
        $message .= "نتمنى إنك بخير وبصحة كويسة! 💙\n\n";

        if ($nextAppointment) {
            $date = $nextAppointment->appointment_date;
            $time = Carbon::parse($nextAppointment->appointment_time);
            $dayName = $date->locale('ar')->dayName;
            $formattedDate = $date->format('Y/m/d');
            $formattedTime = $time->format('h:i A');

            $message .= "📅 ميعاد إعادة الكشف القادم: {$dayName} {$formattedDate} الساعة {$formattedTime}\n\n";
        } else {
            $message .= "⚠️ مفيش ميعاد إعادة كشف محجوز دلوقتي.\n";
            $message .= "لو محتاج تحجز، ابعتلنا \"احجز\" وهنرتبلك أقرب ميعاد متاح 📅\n\n";
        }

        $message .= "لو عندك أي استفسار أو حاسس بأي حاجة، ابعتلنا هنا وهنرد عليك.\n\n";
        $message .= "مع تحيات د. {$doctor->name}\n";
        $message .= "عيادة {$doctor->clinic_name} 🏥";

        return $message;
    }

    /**
     * Find the next upcoming appointment for a patient with a specific doctor.
     */
    public static function findNextAppointment(int $patientId, int $doctorId): ?Appointment
    {
        return Appointment::where('patient_id', $patientId)
            ->where('doctor_id', $doctorId)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->where('appointment_date', '>=', now()->toDateString())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->first();
    }
}
