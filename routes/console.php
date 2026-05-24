<?php

use App\Jobs\DispatchFollowUpMessageJob;
use App\Jobs\SendAppointmentReminderJob;
use App\Jobs\SendWeeklyDoctorReportJob;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use Illuminate\Support\Facades\Schedule;

// Send Day-Before Reminders (runs daily at 10 AM)
Schedule::call(function () {
    $appointments = Appointment::whereDate('appointment_date', now()->addDay()->toDateString())
        ->whereNotIn('status', ['cancelled', 'missed'])
        ->where('reminder_sent_day_before', false)
        ->get();

    foreach ($appointments as $apt) {
        SendAppointmentReminderJob::dispatch($apt, 'day_before');
    }
})->dailyAt('10:00');

// Send Hour-Before Reminders (runs every 15 minutes)
Schedule::call(function () {
    $appointments = Appointment::whereDate('appointment_date', now()->toDateString())
        ->whereTime('appointment_time', '>=', now()->addHour()->toTimeString())
        ->whereTime('appointment_time', '<', now()->addHours(1)->addMinutes(15)->toTimeString())
        ->whereNotIn('status', ['cancelled', 'missed'])
        ->where('reminder_sent_hour_before', false)
        ->get();

    foreach ($appointments as $apt) {
        SendAppointmentReminderJob::dispatch($apt, 'hour_before');
    }
})->everyFifteenMinutes();

// Dispatch pending Follow-ups (runs every 5 minutes)
Schedule::call(function () {
    $followUps = FollowUp::where('status', 'pending')
        ->where('scheduled_at', '<=', now())
        ->get();

    foreach ($followUps as $followUp) {
        DispatchFollowUpMessageJob::dispatch($followUp);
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
