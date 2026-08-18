<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MedicationDoseLog;
use App\Models\MedicationSchedule;
use App\Models\PatientNotificationPreference;
use App\Models\PatientPushSubscription;
use App\Services\MedicationAdherenceService;
use App\Services\PatientPortalTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientMedicationController extends Controller
{
    public function __construct(
        protected PatientPortalTokenService $tokenService,
        protected MedicationAdherenceService $adherenceService
    ) {}

    /**
     * GET /patient-portal/{token}/medications
     * Load medication schedules, active doses, and notification status.
     */
    public function index(string $token): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);
        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح أو منتهي الصلاحية.'], 404);
        }

        $schedules = MedicationSchedule::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        // Load upcoming and recent doses (last 3 days + next 2 days)
        $doses = MedicationDoseLog::whereHas('medicationSchedule', function ($query) use ($patient) {
            $query->withoutGlobalScopes()->where('patient_id', $patient->id);
        })
            ->with(['medicationSchedule' => function ($query) {
                $query->withoutGlobalScopes();
            }])
            ->where('scheduled_at', '>=', now()->subDays(3))
            ->where('scheduled_at', '<=', now()->addDays(2))
            ->orderBy('scheduled_at', 'asc')
            ->get();

        $preferences = PatientNotificationPreference::firstOrCreate(
            ['patient_id' => $patient->id],
            ['web_push_enabled' => true, 'whatsapp_reminders_enabled' => false]
        );

        $hasPushSubscription = PatientPushSubscription::where('patient_id', $patient->id)->exists();
        $adherence = $this->adherenceService->getSummaryForPatient($patient);

        return response()->json([
            'schedules' => $schedules,
            'doses' => $doses,
            'preferences' => $preferences,
            'has_push_subscription' => $hasPushSubscription,
            'adherence' => $adherence,
            'vapid_public_key' => config('medication.vapid.public_key', ''),
            'whatsapp_available' => (bool) config('medication.whatsapp_reminders_enabled', false),
        ]);
    }

    /**
     * POST /patient-portal/{token}/medications/dose/confirm
     * Confirm taking a dose.
     */
    public function confirmDose(string $token, Request $request): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);
        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح أو منتهي الصلاحية.'], 404);
        }

        $validated = $request->validate([
            'dose_id' => 'required|integer',
        ]);

        $dose = MedicationDoseLog::findOrFail($validated['dose_id']);

        // Safety check: ensure dose belongs to the resolved patient
        if ($dose->medicationSchedule->patient_id !== $patient->id) {
            return response()->json(['error' => 'غير مصرح لك بتعديل هذه الجرعة.'], 403);
        }

        $dose->markAsTaken();

        $adherence = $this->adherenceService->getSummaryForPatient($patient, null, true);

        return response()->json([
            'success' => true,
            'message' => 'تم تأكيد تناول الجرعة بنجاح.',
            'dose' => $dose->fresh(),
            'adherence' => $adherence,
        ]);
    }

    /**
     * POST /patient-portal/{token}/medications/dose/snooze
     * Snooze a dose by 10 minutes (or specified minutes).
     */
    public function snoozeDose(string $token, Request $request): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);
        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح أو منتهي الصلاحية.'], 404);
        }

        $validated = $request->validate([
            'dose_id' => 'required|integer',
            'minutes' => 'nullable|integer|min:1|max:120',
        ]);

        $dose = MedicationDoseLog::findOrFail($validated['dose_id']);

        if ($dose->medicationSchedule->patient_id !== $patient->id) {
            return response()->json(['error' => 'غير مصرح لك بتعديل هذه الجرعة.'], 403);
        }

        $minutes = $validated['minutes'] ?? (int) config('medication.snooze_minutes', 10);
        $dose->snooze($minutes);

        return response()->json([
            'success' => true,
            'message' => "تم تأجيل التذكير لمدة {$minutes} دقيقة.",
            'dose' => $dose->fresh(),
        ]);
    }

    /**
     * POST /patient-portal/{token}/medications/dose/skip
     * Skip a dose with optional reason.
     */
    public function skipDose(string $token, Request $request): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);
        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح أو منتهي الصلاحية.'], 404);
        }

        $validated = $request->validate([
            'dose_id' => 'required|integer',
            'reason' => 'nullable|string|max:255',
        ]);

        $dose = MedicationDoseLog::findOrFail($validated['dose_id']);

        if ($dose->medicationSchedule->patient_id !== $patient->id) {
            return response()->json(['error' => 'غير مصرح لك بتعديل هذه الجرعة.'], 403);
        }

        $dose->skip($validated['reason'] ?? null);

        $adherence = $this->adherenceService->getSummaryForPatient($patient, null, true);

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل تخطي الجرعة.',
            'dose' => $dose->fresh(),
            'adherence' => $adherence,
        ]);
    }

    /**
     * POST /patient-portal/{token}/push/subscribe
     * Register a new Web Push subscription.
     */
    public function registerPushSubscription(string $token, Request $request): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);
        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح أو منتهي الصلاحية.'], 404);
        }

        $validated = $request->validate([
            'endpoint' => 'required|string',
            'public_key' => 'required|string',
            'auth_token' => 'required|string',
            'content_encoding' => 'nullable|string|max:32',
        ]);

        PatientPushSubscription::updateOrCreate(
            [
                'patient_id' => $patient->id,
                'endpoint' => $validated['endpoint'],
            ],
            [
                'public_key' => $validated['public_key'],
                'auth_token' => $validated['auth_token'],
                'content_encoding' => $validated['content_encoding'] ?? 'aes128gcm',
                'user_agent' => $request->userAgent(),
            ]
        );

        // Ensure preferences reflect web push enabled
        PatientNotificationPreference::updateOrCreate(
            ['patient_id' => $patient->id],
            ['web_push_enabled' => true]
        );

        return response()->json([
            'success' => true,
            'message' => 'تم تفعيل إشعارات المتصفح بنجاح.',
        ]);
    }

    /**
     * POST /patient-portal/{token}/push/unsubscribe
     * Unregister a Web Push subscription.
     */
    public function unregisterPushSubscription(string $token, Request $request): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);
        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح أو منتهي الصلاحية.'], 404);
        }

        $validated = $request->validate([
            'endpoint' => 'required|string',
        ]);

        PatientPushSubscription::where('patient_id', $patient->id)
            ->where('endpoint', $validated['endpoint'])
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم إلغاء تفعيل إشعارات المتصفح.',
        ]);
    }

    /**
     * POST /patient-portal/{token}/notification-preferences
     * Update notification preferences (web push / whatsapp toggles).
     */
    public function updateNotificationPreferences(string $token, Request $request): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);
        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح أو منتهي الصلاحية.'], 404);
        }

        $validated = $request->validate([
            'web_push_enabled' => 'nullable|boolean',
            'whatsapp_reminders_enabled' => 'nullable|boolean',
            'quiet_hours_start' => 'nullable|date_format:H:i',
            'quiet_hours_end' => 'nullable|date_format:H:i',
        ]);

        $pref = PatientNotificationPreference::updateOrCreate(
            ['patient_id' => $patient->id],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث تفضيلات التنبيهات بنجاح.',
            'preferences' => $pref,
        ]);
    }
}
