<?php

namespace App\Services;

use App\Events\AppointmentCancelled;
use App\Events\AppointmentCreated;
use App\Exceptions\DuplicateBookingException;
use App\Exceptions\SlotUnavailableException;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Models\Patient;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Services\WhatsApp\WhatsAppQuotaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PublicBookingService
{
    public function __construct(
        protected WhatsAppQuotaService $quotaService,
        protected AvailableSlotService $availableSlotService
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

        return $doctor->branches()->where('is_active', true)->where('is_default', true)->first()
            ?? $doctor->branches()->where('is_active', true)->first();
    }

    /**
     * Get the available appointment slots for the next 7 days for a branch.
     * Slots are computed from branch working_hours with a configurable duration.
     *
     * @return array<string, array<int, string>>
     */
    public function getAvailableSlots(Doctor $doctor, Branch $branch, int $daysAhead = 7): array
    {
        return $this->availableSlotService->getAvailableSlotsForBranch($doctor, $branch, $daysAhead);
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
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->exists();
    }

    /**
     * Check if the patient already has an appointment on this date with this doctor, excluding a specific appointment ID.
     */
    public function hasAppointmentOnDateExcluding(Doctor $doctor, Patient $patient, string $date, int $excludeId): bool
    {
        return Appointment::where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->whereDate('appointment_date', $date)
            ->where('id', '!=', $excludeId)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->exists();
    }

    /**
     * Get the active appointment for a patient on a date if it exists.
     */
    public function getActiveAppointmentForDate(Doctor $doctor, Patient $patient, string $date): ?Appointment
    {
        return Appointment::where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->first();
    }

    /**
     * Create the appointment, send WhatsApp confirmation, and create dashboard notification.
     * Wrapped in a DB transaction with lock.
     */
    public function book(
        Doctor $doctor,
        Branch $branch,
        Patient $patient,
        string $date,
        string $time,
        ?string $type,
        ?string $notes,
        ?string $referredByDoctor = null
    ): Appointment {
        // Atomic cache lock for slot to prevent race conditions
        $slotLockKey = "slot_lock_{$doctor->id}_{$date}_{$time}";
        if (! Cache::add($slotLockKey, true, 10)) {
            throw new SlotUnavailableException;
        }

        try {
            return DB::transaction(function () use ($doctor, $branch, $patient, $date, $time, $type, $notes, $referredByDoctor) {
                // Lock patient record to serialize requests for the same patient
                Patient::where('id', $patient->id)->lockForUpdate()->first();

                // Check for duplicate active booking on the same day
                if ($this->hasAppointmentOnDate($doctor, $patient, $date)) {
                    Log::warning("Duplicate booking attempt: Patient ID {$patient->id} (Phone: {$patient->phone}) tried to book an appointment with Doctor ID {$doctor->id} on {$date}, but already has an active booking.");
                    throw new DuplicateBookingException;
                }

                // Final conflict check inside transaction (only when specific slot booking is enabled)
                if ($doctor->online_booking_enabled !== false && Appointment::hasConflict($doctor->id, $date, $time, null, $branch->id)) {
                    throw new SlotUnavailableException;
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
                    'referred_by_doctor' => $referredByDoctor,
                    'booking_source' => 'online',
                ]);

                $this->createDoctorNotification($doctor, $branch, $appointment, $patient);
                $this->sendWhatsAppConfirmation($doctor, $patient, $appointment);

                return $appointment;
            });
        } finally {
            Cache::forget($slotLockKey);
        }
    }

    /**
     * Cancel an appointment.
     */
    public function cancel(Appointment $appointment, string $reason): void
    {
        DB::transaction(function () use ($appointment, $reason) {
            $appointment->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            event(new AppointmentCancelled($appointment));
        });
    }

    /**
     * Reschedule an existing appointment.
     */
    public function reschedule(
        Appointment $oldAppointment,
        Doctor $doctor,
        Branch $branch,
        Patient $patient,
        string $date,
        string $time,
        ?string $type,
        ?string $notes,
        ?string $referredByDoctor = null
    ): Appointment {
        // Atomic cache lock for slot to prevent race conditions
        $slotLockKey = "slot_lock_{$doctor->id}_{$date}_{$time}";
        if (! Cache::add($slotLockKey, true, 10)) {
            throw new SlotUnavailableException;
        }

        try {
            return DB::transaction(function () use ($oldAppointment, $doctor, $branch, $patient, $date, $time, $type, $notes, $referredByDoctor) {
                // Lock patient record to serialize requests
                Patient::where('id', $patient->id)->lockForUpdate()->first();

                // Check for duplicate active booking on the same day (excluding the one being rescheduled)
                if ($this->hasAppointmentOnDateExcluding($doctor, $patient, $date, $oldAppointment->id)) {
                    Log::warning("Duplicate booking attempt during reschedule: Patient ID {$patient->id} (Phone: {$patient->phone}) tried to reschedule appointment to {$date}, but already has another active booking.");
                    throw new DuplicateBookingException;
                }

                // Final conflict check inside transaction (excluding the one being rescheduled)
                if ($doctor->online_booking_enabled !== false && Appointment::hasConflict($doctor->id, $date, $time, $oldAppointment->id, $branch->id)) {
                    throw new SlotUnavailableException;
                }

                // Mark old appointment as rescheduled
                $oldAppointment->update([
                    'status' => 'rescheduled',
                ]);

                // Create new appointment
                $newAppointment = Appointment::create([
                    'doctor_id' => $doctor->id,
                    'branch_id' => $branch->id,
                    'patient_id' => $patient->id,
                    'appointment_date' => $date,
                    'appointment_time' => $time,
                    'status' => 'scheduled',
                    'type' => $type ?? 'first_visit',
                    'notes' => $notes,
                    'referred_by_doctor' => $referredByDoctor,
                    'rescheduled_from' => $oldAppointment->id,
                    'booking_source' => 'online',
                ]);

                $this->createRescheduleDoctorNotification($doctor, $branch, $newAppointment, $oldAppointment, $patient);
                $this->sendWhatsAppConfirmation($doctor, $patient, $newAppointment);

                event(new AppointmentCreated($newAppointment));

                return $newAppointment;
            });
        } finally {
            Cache::forget($slotLockKey);
        }
    }

    /**
     * Create a dashboard notification for the doctor about the rescheduled booking.
     */
    protected function createRescheduleDoctorNotification(
        Doctor $doctor,
        Branch $branch,
        Appointment $newAppointment,
        Appointment $oldAppointment,
        Patient $patient
    ): void {
        $oldDate = Carbon::parse($oldAppointment->appointment_date)->locale('ar')->isoFormat('dddd D MMMM');
        $oldTime = Carbon::parse($oldAppointment->appointment_time)->format('h:i A');

        $newDate = Carbon::parse($newAppointment->appointment_date)->locale('ar')->isoFormat('dddd D MMMM');
        $newTime = Carbon::parse($newAppointment->appointment_time)->format('h:i A');

        DoctorNotification::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'type' => 'new_online_booking',
            'title' => 'تعديل حجز إلكتروني',
            'body' => "قام {$patient->name} بتعديل موعده من يوم {$oldDate} الساعة {$oldTime} إلى يوم {$newDate} الساعة {$newTime} عبر الحجز الإلكتروني",
            'data' => [
                'appointment_id' => $newAppointment->id,
                'old_appointment_id' => $oldAppointment->id,
                'patient_id' => $patient->id,
                'booking_source' => 'online',
            ],
            'priority' => 'normal',
        ]);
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
