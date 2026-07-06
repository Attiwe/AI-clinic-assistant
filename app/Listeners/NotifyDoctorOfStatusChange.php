<?php

namespace App\Listeners;

use App\Events\MedicalRequestStatusChanged;
use App\Models\DoctorNotification;
use App\Models\MedicalRequest;

class NotifyDoctorOfStatusChange
{
    /**
     * Handle the event.
     */
    public function handle(MedicalRequestStatusChanged $event): void
    {
        $request = MedicalRequest::find($event->id);
        if ($request) {
            $statusLabel = $request->status->label();
            $icon = $request->status->icon();

            $uniqueKey = "medical_request_status:{$request->id}:{$request->status->value}";

            // Prevent duplicate notification for the same request+status combination
            if (DoctorNotification::where('unique_notification_key', $uniqueKey)->exists()) {
                return;
            }

            DoctorNotification::create([
                'doctor_id' => $request->doctor_id,
                'branch_id' => $request->branch_id,
                'type' => 'medical_request_status_changed',
                'title' => "تحديث حالة طلب فحص {$icon}",
                'body' => "تم تغيير حالة طلب الفحص \"{$request->title}\" للمريض {$request->patient->name} إلى \"{$statusLabel}\".",
                'priority' => $request->status->value === 'completed' ? 'high' : 'normal',
                'data' => [
                    'request_id' => $request->id,
                    'patient_name' => $request->patient->name,
                    'status' => $request->status->value,
                    'message' => $event->message,
                ],
                'unique_notification_key' => $uniqueKey,
            ]);
        }
    }
}
