<?php

namespace App\Services\WhatsApp;

use App\DTOs\AppointmentDTO;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\Patient;
use App\Services\AppointmentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WhatsAppBookingService
{
    protected const CACHE_TTL_MINUTES = 10;

    public function __construct(
        protected AppointmentService $appointmentService
    ) {}

    /**
     * Check if a message is a booking request.
     */
    public function isBookingRequest(string $message): bool
    {
        $message = mb_strtolower(trim($message));

        $triggers = [
            'احجز', 'عايز احجز', 'حجز', 'ميعاد', 'عايز اتابع',
            'عايز كشف', 'بوك', 'booking', 'book', 'عاوز احجز',
            'عايزة احجز', 'محتاج موعد', 'محتاجة موعد', 'حجزلي',
            'ابغى موعد', 'أبغى موعد', 'موعد جديد',
        ];

        foreach ($triggers as $trigger) {
            if (mb_strpos($message, $trigger) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if a booking session exists for this patient.
     */
    public function hasActiveSession(int $doctorId, int $patientId): bool
    {
        return Cache::has($this->sessionKey($doctorId, $patientId));
    }

    /**
     * Start a booking flow — compute available slots and send them.
     */
    public function startBookingFlow(Doctor $doctor, Patient $patient): string
    {
        $slots = $this->getAvailableSlots($doctor, 3);

        if (empty($slots)) {
            return "عذراً، لا توجد مواعيد متاحة خلال الأيام القادمة. 😔\nيرجى التواصل مع العيادة مباشرة.";
        }

        // Store slots in cache for this session
        Cache::put($this->sessionKey($doctor->id, $patient->id), [
            'state' => 'selecting_slot',
            'slots' => $slots,
            'flat_slots' => $this->flattenSlots($slots),
        ], now()->addMinutes(self::CACHE_TTL_MINUTES));

        return $this->formatSlotsMessage($slots, $doctor);
    }

    /**
     * Handle a response during an active booking session.
     */
    public function handleBookingResponse(Doctor $doctor, Patient $patient, string $message): string
    {
        $session = Cache::get($this->sessionKey($doctor->id, $patient->id));

        if (! $session) {
            return '';
        }

        $message = mb_strtolower(trim($message));

        // Handle cancellation
        if (in_array($message, ['لا', 'الغاء', 'إلغاء', 'cancel', 'no', 'لأ'])) {
            Cache::forget($this->sessionKey($doctor->id, $patient->id));

            return "تم إلغاء الحجز. ❌\nلو عايز تحجز تاني، اكتب \"احجز\".";
        }

        return match ($session['state']) {
            'selecting_slot' => $this->handleSlotSelection($doctor, $patient, $message, $session),
            'confirming' => $this->handleConfirmation($doctor, $patient, $message, $session),
            default => '',
        };
    }

    /**
     * Handle slot number selection.
     */
    protected function handleSlotSelection(Doctor $doctor, Patient $patient, string $message, array $session): string
    {
        $flatSlots = $session['flat_slots'] ?? [];
        $slotIndex = $this->parseSlotNumber($message);

        if ($slotIndex === null || ! isset($flatSlots[$slotIndex])) {
            $maxSlot = count($flatSlots);

            return "يرجى اختيار رقم من 1 إلى {$maxSlot} 🔢\nأو اكتب \"لا\" للإلغاء.";
        }

        $selectedSlot = $flatSlots[$slotIndex];
        $date = Carbon::parse($selectedSlot['date']);
        $time = Carbon::parse($selectedSlot['time']);

        // Check if slot is still available (race condition prevention)
        if (Appointment::hasConflict($doctor->id, $selectedSlot['date'], $selectedSlot['time'])) {
            Cache::forget($this->sessionKey($doctor->id, $patient->id));

            return "عذراً، هذا الموعد تم حجزه للتو. 😔\nاكتب \"احجز\" لعرض المواعيد المتاحة مرة أخرى.";
        }

        // Move to confirmation state
        Cache::put($this->sessionKey($doctor->id, $patient->id), [
            'state' => 'confirming',
            'selected_date' => $selectedSlot['date'],
            'selected_time' => $selectedSlot['time'],
        ], now()->addMinutes(self::CACHE_TTL_MINUTES));

        $dayName = $date->locale('ar')->dayName;

        return "تأكيد الحجز:\n\n"
            ."📅 {$dayName} {$date->format('Y/m/d')}\n"
            ."⏰ {$time->format('h:i A')}\n"
            ."🏥 {$doctor->clinic_name}\n\n"
            .'اكتب "*نعم*" للتأكيد أو "*لا*" للإلغاء.';
    }

    /**
     * Handle booking confirmation.
     */
    protected function handleConfirmation(Doctor $doctor, Patient $patient, string $message, array $session): string
    {
        $confirmWords = ['نعم', 'اه', 'أه', 'اة', 'ايوه', 'أيوه', 'yes', 'ok', 'اوك', 'تمام', 'اكد', 'أكد', 'موافق'];
        $isConfirmed = in_array($message, $confirmWords);

        Cache::forget($this->sessionKey($doctor->id, $patient->id));

        if (! $isConfirmed) {
            return "تم إلغاء الحجز. ❌\nلو عايز تحجز تاني، اكتب \"احجز\".";
        }

        // Final race condition check
        if (Appointment::hasConflict($doctor->id, $session['selected_date'], $session['selected_time'])) {
            return "عذراً، هذا الموعد تم حجزه للتو. 😔\nاكتب \"احجز\" لعرض المواعيد المتاحة.";
        }

        try {
            $dto = new AppointmentDTO(
                doctor_id: $doctor->id,
                patient_id: $patient->id,
                appointment_date: $session['selected_date'],
                appointment_time: $session['selected_time'],
                type: 'first_visit',
            );

            $appointment = $this->appointmentService->createAppointment($dto);

            $date = Carbon::parse($session['selected_date']);
            $time = Carbon::parse($session['selected_time']);
            $dayName = $date->locale('ar')->dayName;

            // 1. Create a dashboard notification for the doctor
            DoctorNotification::create([
                'doctor_id' => $doctor->id,
                'type' => 'appointment_booked',
                'title' => 'حجز جديد عبر واتساب 📅',
                'body' => "قام المريض {$patient->name} بحجز موعد جديد يوم {$dayName} {$date->format('Y/m/d')} الساعة {$time->format('h:i A')}.",
                'data' => [
                    'appointment_id' => $appointment->id,
                    'patient_id' => $patient->id,
                    'patient_name' => $patient->name,
                    'date' => $session['selected_date'],
                    'time' => $session['selected_time'],
                ],
                'priority' => 'normal',
            ]);

            // 2. Send a WhatsApp alert to the doctor's phone if configured
            if (! empty($doctor->doctor_phone)) {
                try {
                    $waService = WhatsAppDriverFactory::forDoctor($doctor);
                    $doctorMessage = "📢 حجز جديد عبر واتساب!\n\n"
                        ."المريض: {$patient->name}\n"
                        ."📅 التاريخ: {$dayName} {$date->format('Y/m/d')}\n"
                        ."⏰ الوقت: {$time->format('h:i A')}\n\n"
                        .'تم تسجيل الحجز تلقائياً في لوحة التحكم الخاصة بك. 🏥';
                    $waService->sendText($doctor->doctor_phone, $doctorMessage);
                } catch (\Exception $ex) {
                    Log::channel('whatsapp')->warning('Failed sending WhatsApp notification to doctor: '.$ex->getMessage());
                }
            }

            return "تم الحجز بنجاح! ✅🎉\n\n"
                ."📅 {$dayName} {$date->format('Y/m/d')}\n"
                ."⏰ {$time->format('h:i A')}\n"
                ."🏥 {$doctor->clinic_name}\n"
                ."📍 {$doctor->clinic_address}\n\n"
                ."هنبعتلك تذكير قبل الموعد إن شاء الله. 🔔\n"
                .'نتمنالك السلامة! 💙';

        } catch (\Exception $e) {
            Log::error("WhatsApp booking failed for patient {$patient->id}: ".$e->getMessage());

            return "عذراً، حصل خطأ أثناء الحجز. 😔\nيرجى المحاولة مرة أخرى أو التواصل مع العيادة مباشرة.";
        }
    }

    /**
     * Get available appointment slots for the next N days.
     *
     * @return array<string, array<int, string>>
     */
    public function getAvailableSlots(Doctor $doctor, int $daysAhead = 3): array
    {
        $slots = [];
        $workingHours = $doctor->working_hours;

        if (! $workingHours) {
            return [];
        }

        $slotDurationMinutes = 30;

        for ($d = 1; $d <= $daysAhead; $d++) {
            $date = Carbon::now()->addDays($d);
            $dayName = strtolower($date->format('l'));
            $dayConfig = $workingHours[$dayName] ?? null;

            if (! $dayConfig || ! ($dayConfig['is_open'] ?? false)) {
                continue;
            }

            $openTime = Carbon::parse($date->format('Y-m-d').' '.$dayConfig['open']);
            $closeTime = Carbon::parse($date->format('Y-m-d').' '.$dayConfig['close']);
            $daySlots = [];

            $current = $openTime->copy();
            while ($current->lt($closeTime)) {
                $timeStr = $current->format('H:i:s');

                if (! Appointment::hasConflict($doctor->id, $date->toDateString(), $timeStr)) {
                    $daySlots[] = $timeStr;
                }

                $current->addMinutes($slotDurationMinutes);
            }

            if (! empty($daySlots)) {
                $slots[$date->toDateString()] = $daySlots;
            }
        }

        return $slots;
    }

    /**
     * Format available slots as a readable Arabic WhatsApp message.
     */
    protected function formatSlotsMessage(array $slots, Doctor $doctor): string
    {
        $message = "أهلاً! 👋 المواعيد المتاحة في *{$doctor->clinic_name}*:\n\n";
        $counter = 1;

        foreach ($slots as $date => $times) {
            $dateObj = Carbon::parse($date);
            $dayName = $dateObj->locale('ar')->dayName;
            $message .= "📅 *{$dayName} {$dateObj->format('m/d')}*:\n";

            foreach ($times as $time) {
                $timeFormatted = Carbon::parse($time)->format('h:i A');
                $message .= "  {$counter}. {$timeFormatted}\n";
                $counter++;
            }

            $message .= "\n";
        }

        $message .= "اختر *رقم* الميعاد المناسب 🔢\n";
        $message .= 'أو اكتب "*لا*" للإلغاء.';

        return $message;
    }

    /**
     * Flatten nested slots array into indexed list for easy lookup.
     *
     * @return array<int, array{date: string, time: string}>
     */
    protected function flattenSlots(array $slots): array
    {
        $flat = [];
        $index = 1;

        foreach ($slots as $date => $times) {
            foreach ($times as $time) {
                $flat[$index] = ['date' => $date, 'time' => $time];
                $index++;
            }
        }

        return $flat;
    }

    /**
     * Parse slot number from Arabic/English input.
     */
    protected function parseSlotNumber(string $input): ?int
    {
        // Try direct numeric
        $input = trim($input);

        // Convert Arabic-Indic numerals to Western
        $arabicNumerals = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $westernNumerals = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $input = str_replace($arabicNumerals, $westernNumerals, $input);

        if (is_numeric($input)) {
            return (int) $input;
        }

        // Arabic ordinal words
        $wordMap = [
            'واحد' => 1, 'الأول' => 1, 'الاول' => 1,
            'اتنين' => 2, 'اثنين' => 2, 'التاني' => 2, 'الثاني' => 2,
            'تلاتة' => 3, 'ثلاثة' => 3, 'التالت' => 3, 'الثالث' => 3,
            'أربعة' => 4, 'اربعة' => 4, 'الرابع' => 4,
            'خمسة' => 5, 'الخامس' => 5,
            'ستة' => 6, 'السادس' => 6,
        ];

        foreach ($wordMap as $word => $number) {
            if (mb_strpos($input, $word) !== false) {
                return $number;
            }
        }

        return null;
    }

    protected function sessionKey(int $doctorId, int $patientId): string
    {
        return "booking:{$doctorId}:{$patientId}";
    }
}
