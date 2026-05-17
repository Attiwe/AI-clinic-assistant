<?php

use Illuminate\Support\Facades\Schedule;
use App\Models\Appointment;
use App\Models\FollowUp;
use App\Jobs\SendAppointmentReminderJob;
use App\Jobs\DispatchFollowUpMessageJob;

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
