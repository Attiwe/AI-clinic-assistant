<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\Patient;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PublicBookingService
{
    public function __construct(
        protected WhatsAppQuotaService $quotaService
    ) {}

    /**
     * Find the doctor by their public booking slug.
     */
    public function findDoctorBySlug(string $slug): ?Doctor
    {
        return Doctor::where('booking_slug', $slug)->first();
    }

    /**
     * Resolve the target branch: explicit branch_id or the doctor's default branch.
     * Always verifies the branch belongs to this doctor (multi-tenancy guard).
     */
    public function resolveBranch(Doctor $doctor, ?int $branchId = null): ?Branch
    {
        if ($branchId) {
            return Branch::where('id', $branchId)
                ->where('doctor_id', $doctor->id)
                ->where('is_active', true)
                ->first();
        }

        return $doctor->defaultBranch();
    }

    /**
     * Get the available appointment slots for the next 7 days for a branch.
     * Slots are computed from branch working_hours with a configurable duration.
     *
     * @return array<string, array<int, string>>
     */
    public function getAvailableSlots(Doctor $doctor, Branch $branch, int $daysAhead = 7): array
    {
        $slots = [];
        $workingHours = $branch->working_hours ?? $doctor->working_hours;

        if (! $workingHours) {
            return [];
        }

        $slotDurationMinutes = $doctor->appointment_duration_minutes ?: 30;

        for ($d = 0; $d < $daysAhead; $d++) {
            $date = Carbon::now('Africa/Cairo')->addDays($d);

            // Skip today's past time slots by starting from now if today
            $dayName = strtolower($date->format('l'));
            $dayConfig = $workingHours[$dayName] ?? null;

            if (! $dayConfig || ! ($dayConfig['is_open'] ?? false)) {
                continue;
            }

            $openTime = Carbon::parse($date->format('Y-m-d').' '.$dayConfig['open'], 'Africa/Cairo');
            $closeTime = Carbon::parse($date->format('Y-m-d').' '.$dayConfig['close'], 'Africa/Cairo');

            // For today, skip slots that are already past
            if ($d === 0) {
                $openTime = $openTime->max(Carbon::now('Africa/Cairo')->addMinutes(15));
            }

            $daySlots = [];
            $current = $openTime->copy();

            while ($current->lt($closeTime)) {
                $timeStr = $current->format('H:i:s');

                if (! Appointment::hasConflict($doctor->id, $date->toDateString(), $timeStr, null, $branch->id)) {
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
     * Find an existing patient for this doctor by phone number.
     */
    public function findPatientByPhone(Doctor $doctor, string $phone): ?Patient
    {
        return Patient::where('doctor_id', $doctor->id)
            ->where('phone', $phone)
            ->first();
    }

    /**
     * Create a new patient record for this doctor.
     */
    public function createPatient(Doctor $doctor, Branch $branch, string $phone, string $name, string $address, ?string $gender = null): Patient
    {
        return Patient::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'gender' => $gender,
        ]);
    }

    /**
     * Check if the patient already has an appointment on this date with this doctor.
     */
    public function hasAppointmentOnDate(Doctor $doctor, Patient $patient, string $date): bool
    {
        return Appointment::where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', ['cancelled', 'missed'])
            ->exists();
    }

    /**
     * Create the appointment, send WhatsApp confirmation, and create dashboard notification.
     * Wrapped in a DB transaction with a final conflict check.
     */
    public function book(
        Doctor $doctor,
        Branch $branch,
        Patient $patient,
        string $date,
        string $time,
        ?string $type,
        ?string $notes
    ): Appointment {
        return DB::transaction(function () use ($doctor, $branch, $patient, $date, $time, $type, $notes) {
            // Final conflict check inside the transaction
            if (Appointment::hasConflict($doctor->id, $date, $time, null, $branch->id)) {
                throw new \RuntimeException('slot_taken');
            }

            $appointment = Appointment::create([
                'doctor_id' => $doctor->id,
                'branch_id' => $branch->id,
                'patient_id' => $patient->id,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'status' => 'scheduled',
                'type' => $type ?? 'first_visit',
                'notes' => $notes,
                'booking_source' => 'online',
            ]);

            $this->createDoctorNotification($doctor, $branch, $appointment, $patient);
            $this->sendWhatsAppConfirmation($doctor, $patient, $appointment);

            return $appointment;
        });
    }

    /**
     * Create a dashboard notification for the doctor about the new online booking.
     */
    protected function createDoctorNotification(
        Doctor $doctor,
        Branch $branch,
        Appointment $appointment,
        Patient $patient
    ): void {
        $date = Carbon::parse($appointment->appointment_date)->locale('ar')->isoFormat('dddd D MMMM');
        $time = Carbon::parse($appointment->appointment_time)->format('h:i A');

        DoctorNotification::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'type' => 'new_online_booking',
            'title' => 'حجز إلكتروني جديد',
            'body' => "قام {$patient->name} بحجز موعد يوم {$date} الساعة {$time} عبر الحجز الإلكتروني",
            'data' => [
                'appointment_id' => $appointment->id,
                'patient_id' => $patient->id,
                'booking_source' => 'online',
            ],
            'priority' => 'normal',
        ]);
    }

    /**
     * Send a WhatsApp confirmation to the patient if quota allows.
     * Silently skips if quota is exhausted or credentials are missing.
     */
    protected function sendWhatsAppConfirmation(Doctor $doctor, Patient $patient, Appointment $appointment): void
    {
        if (empty($patient->phone)) {
            return;
        }

        try {
            if (! $this->quotaService->canSendMessage($doctor)) {
                return;
            }

            $waService = WhatsAppDriverFactory::forDoctor($doctor);

            $date = Carbon::parse($appointment->appointment_date)->locale('ar')->isoFormat('dddd D MMMM');
            $time = Carbon::parse($appointment->appointment_time)->format('h:i A');

            $message = "✅ تم تأكيد حجزك في {$doctor->clinic_name}\n\n"
                ."📅 {$date}\n"
                ."⏰ {$time}\n"
                ."🏥 {$doctor->clinic_name}\n\n"
                .'نتمنى لك السلامة! 💙';

            $waService->sendText($patient->phone, $message);
            $this->quotaService->recordMessageSent($doctor);
        } catch (\Exception $e) {
            Log::channel('whatsapp')->warning(
                "Public booking: failed sending WhatsApp confirmation to patient {$patient->id}: ".$e->getMessage()
            );
        }
    }
}
