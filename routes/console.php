<?php

use App\Jobs\DispatchFollowUpMessageJob;
use App\Jobs\DispatchMedicationRemindersJob;
use App\Jobs\GenerateMedicationDosesJob;
use App\Jobs\ScanAndSendAutoFollowUpRemindersJob;
use App\Jobs\SendAppointmentReminderJob;
use App\Jobs\SendWeeklyDoctorReportJob;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

// Generate upcoming medication dose records (runs every minute / idempotent)
Schedule::job(new GenerateMedicationDosesJob)->everyMinute()->withoutOverlapping();

// Dispatch due medication dose reminders via Web Push & WhatsApp (runs every minute)
Schedule::job(new DispatchMedicationRemindersJob)->everyMinute()->withoutOverlapping();

// Auto-scan patients needing follow-up and send reminders via Portal & WhatsApp (runs daily at 10:00)
Schedule::job(new ScanAndSendAutoFollowUpRemindersJob)->dailyAt('10:00');

// Send Custom Appointment Reminders (runs every 5 minutes)
Schedule::call(function () {
    $appointments = Appointment::withoutGlobalScopes()
        ->whereIn('status', ['scheduled', 'confirmed'])
        ->whereNull('reminder_sent_at')
        ->whereBetween('appointment_date', [now()->toDateString(), now()->addDays(4)->toDateString()])
        ->with('doctor')
        ->get();

    foreach ($appointments as $apt) {
        $doctor = $apt->doctor;
        if (! $doctor || ! $doctor->is_active || ! $doctor->hasActiveSubscription()) {
            continue;
        }

        $minutesBefore = $doctor->reminder_minutes_before ?? 120;
        $appointmentTime = Carbon::parse($apt->appointment_date->format('Y-m-d').' '.$apt->appointment_time);
        $triggerTime = $appointmentTime->copy()->subMinutes($minutesBefore);

        // Send if we have reached or passed the trigger time
        if (now()->greaterThanOrEqualTo($triggerTime)) {
            try {
                SendAppointmentReminderJob::dispatch($apt, 'custom');
            } catch (Exception $e) {
                Log::channel('whatsapp')->error("Failed dispatching appointment reminder for ID {$apt->id}: ".$e->getMessage());
            }
        }
    }
})->everyFiveMinutes();

// Dispatch pending Follow-ups (runs every 5 minutes)
Schedule::call(function () {
    $followUps = FollowUp::withoutGlobalScopes()
        ->where('status', 'pending')
        ->where('scheduled_at', '<=', now())
        ->get();

    foreach ($followUps as $followUp) {
        try {
            DispatchFollowUpMessageJob::dispatch($followUp);
        } catch (Exception $e) {
            Log::channel('whatsapp')->error("Failed dispatching follow-up for ID {$followUp->id}: ".$e->getMessage());
        }
    }
})->everyFiveMinutes();

// Send Weekly AI Report to doctors (every Sunday at 9 AM Cairo time)
Schedule::call(function () {
    Doctor::where('is_active', true)
        ->whereNotNull('doctor_phone')
        ->chunk(50, function ($doctors) {
            foreach ($doctors as $doctor) {
                if ($doctor->hasActiveSubscription()) {
                    SendWeeklyDoctorReportJob::dispatch($doctor);
                }
            }
        });
})->weeklyOn(0, '09:00');

// Auto-mark past appointments as missed (runs every 5 minutes)
Schedule::call(function () {
    Appointment::withoutGlobalScopes()
        ->whereIn('status', ['scheduled', 'confirmed'])
        ->where(function ($query) {
            $query->whereDate('appointment_date', '<', today()->toDateString())
                ->orWhere(function ($q) {
                    $q->whereDate('appointment_date', '=', today()->toDateString())
                        ->where('appointment_time', '<', now()->toTimeString());
                });
        })
        ->update(['status' => 'missed']);
})->everyFiveMinutes();
