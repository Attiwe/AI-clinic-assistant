<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Models\Appointment;
use App\Models\DoctorNotification;
use App\Models\Patient;
use App\Services\AvailableSlotService;
use App\Actions\Appointments\CreateAppointmentAction;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use App\Models\WhatsappMessage;
use App\DTOs\AppointmentDTO;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReceptionistIntegrationController extends Controller
{
    protected function doctor(Request $request)
    {
        return $request->attributes->get('receptionist_doctor');
    }

    protected function requireAbility(Request $request, string $ability): void
    {
        abort_unless($request->attributes->get('receptionist_token')?->allows($ability), 403, 'Integration token lacks the required ability.');
    }

    public function profile(Request $request)
    {
        $this->requireAbility($request, 'clinic:read');
        $doctor = $this->doctor($request);
        $branch = $doctor->defaultBranch();

        return response()->json(['data' => [
            'clinic_name' => $doctor->clinic_name,
            'clinic_address' => $branch?->address ?: $doctor->clinic_address,
            'clinic_phone' => $branch?->phone ?: $doctor->doctor_phone ?: $doctor->phone,
            'specialty' => $doctor->specialty,
            'working_hours' => $branch?->working_hours ?: $doctor->working_hours,
            'branch' => $branch ? ['id' => $branch->id, 'name' => $branch->name] : null,
            'timezone' => config('app.timezone'),
            'whatsapp_enabled' => filled($doctor->whatsapp_phone_number_id) && filled($doctor->whatsapp_access_token),
        ]]);
    }

    public function availability(Request $request, AvailableSlotService $slots)
    {
        $this->requireAbility($request, 'availability:read');
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'branch_id' => ['nullable', 'integer'],
        ]);

        $doctor = $this->doctor($request);
        $branch = $validated['branch_id'] ?? $doctor->defaultBranch()?->id;

        if ($branch && ! $doctor->branches()->whereKey($branch)->where('is_active', true)->exists()) {
            return response()->json(['error' => ['code' => 'INVALID_BRANCH', 'message' => 'Branch does not belong to this clinic.']], 422);
        }

        $result = $slots->getAvailableSlotsForDoctorAndDate($doctor, $validated['date'], null, $branch);

        return response()->json(['data' => [
            'date' => $validated['date'],
            'branch_id' => $branch,
            'closed' => $result['closed'] ?? false,
            'no_working_hours' => $result['no_working_hours'] ?? false,
            'slots' => collect($result['slots'] ?? [])->where('is_available', true)->values(),
        ]]);
    }

    public function lookupPatient(Request $request)
    {
        $this->requireAbility($request, 'patients:lookup');
        $validated = $request->validate(['phone' => ['required', 'string', 'max:30']]);
        $doctor = $this->doctor($request);
        $digits = preg_replace('/\D+/', '', $validated['phone']);
        $local = str_starts_with($digits, '20') ? '0'.substr($digits, 2) : $digits;

        $patient = Patient::query()->where('doctor_id', $doctor->id)
            ->where(function ($query) use ($digits, $local) {
                $query->where('phone', $digits)->orWhere('phone', $local);
            })->first();

        return response()->json(['data' => $patient ? [
            'found' => true,
            'patient' => ['id' => $patient->id, 'name' => $patient->name, 'phone' => $patient->phone],
        ] : ['found' => false, 'patient' => null]]);
    }

    public function createPatient(Request $request)
    {
        $this->requireAbility($request, 'patients:create');
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $doctor = $this->doctor($request);
        $digits = preg_replace('/\D+/', '', $validated['phone']);
        $local = str_starts_with($digits, '20') ? '0'.substr($digits, 2) : $digits;

        $existing = Patient::query()->where('doctor_id', $doctor->id)
            ->where(function ($query) use ($digits, $local) {
                $query->where('phone', $digits)->orWhere('phone', $local);
            })->first();

        if ($existing) {
            return response()->json(['data' => ['created' => false, 'patient' => ['id' => $existing->id, 'name' => $existing->name, 'phone' => $existing->phone]]]);
        }

        $patient = Patient::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $doctor->defaultBranch()?->id,
            'name' => $validated['name'],
            'phone' => $digits,
            'address' => 'غير محدد',
        ]);

        return response()->json(['data' => ['created' => true, 'patient' => ['id' => $patient->id, 'name' => $patient->name, 'phone' => $patient->phone]]], 201);
    }

    public function createAppointment(Request $request, CreateAppointmentAction $createAppointment)
    {
        $this->requireAbility($request, 'appointments:create');
        $validated = $request->validate([
            'patient_id' => ['required', 'integer'],
            'appointment_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'type' => ['nullable', 'in:first_visit,follow_up,emergency,routine_check'],
            'chief_complaint' => ['nullable', 'string', 'max:255'],
        ]);

        $doctor = $this->doctor($request);
        $idempotencyKey = $request->header('Idempotency-Key');

        if (! is_string($idempotencyKey) || $idempotencyKey === '' || strlen($idempotencyKey) > 128) {
            return response()->json(['error' => ['code' => 'IDEMPOTENCY_KEY_REQUIRED', 'message' => 'Send a unique Idempotency-Key header for every booking attempt.']], 400);
        }

        $requestHash = hash('sha256', json_encode($validated, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        try {
            $result = DB::transaction(function () use ($doctor, $validated, $idempotencyKey, $requestHash, $createAppointment) {
                $lockedDoctor = $doctor->newQuery()->lockForUpdate()->findOrFail($doctor->id);
                $existing = DB::table('receptionist_idempotency_keys')
                    ->where('doctor_id', $lockedDoctor->id)
                    ->where('idempotency_key', $idempotencyKey)
                    ->first();

                if ($existing) {
                    if (! hash_equals($existing->request_hash, $requestHash)) {
                        return ['conflict' => true];
                    }

                    return ['cached' => json_decode($existing->response, true)];
                }

                $patient = Patient::query()->where('doctor_id', $lockedDoctor->id)->findOrFail($validated['patient_id']);

                if (Appointment::hasConflict($lockedDoctor->id, $validated['appointment_date'], $validated['appointment_time'])) {
                    return ['slot_unavailable' => true];
                }

                $appointment = $createAppointment->execute(new AppointmentDTO(
                    doctor_id: $lockedDoctor->id,
                    patient_id: $patient->id,
                    appointment_date: $validated['appointment_date'],
                    appointment_time: $validated['appointment_time'],
                    type: $validated['type'] ?? 'first_visit',
                    chief_complaint: $validated['chief_complaint'] ?? null,
                    branch_id: $patient->branch_id ?: $lockedDoctor->defaultBranch()?->id,
                ));

                $payload = [
                    'id' => $appointment->id,
                    'patient_id' => $patient->id,
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'appointment_time' => $appointment->appointment_time,
                    'status' => $appointment->status,
                ];

                DB::table('receptionist_idempotency_keys')->insert([
                    'doctor_id' => $lockedDoctor->id,
                    'idempotency_key' => $idempotencyKey,
                    'request_hash' => $requestHash,
                    'response' => json_encode($payload),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return ['created' => $payload];
            });
        } catch (QueryException $exception) {
            if (str_contains($exception->getMessage(), 'uq_active_doctor_slot')) {
                return response()->json(['error' => ['code' => 'SLOT_UNAVAILABLE', 'message' => 'The selected appointment slot is no longer available.']], 409);
            }

            throw $exception;
        }

        if (isset($result['conflict'])) {
            return response()->json(['error' => ['code' => 'IDEMPOTENCY_KEY_REUSED', 'message' => 'This key was already used with a different request.']], 409);
        }
        if (isset($result['slot_unavailable'])) {
            return response()->json(['error' => ['code' => 'SLOT_UNAVAILABLE', 'message' => 'The selected appointment slot is no longer available.']], 409);
        }

        return response()->json(['data' => $result['cached'] ?? $result['created']], isset($result['created']) ? 201 : 200);
    }

    public function sendMessage(Request $request)
    {
        $this->requireAbility($request, 'messages:send');
        $validated = $request->validate([
            'patient_id' => ['required', 'integer'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $doctor = $this->doctor($request);
        $patient = Patient::query()->where('doctor_id', $doctor->id)->findOrFail($validated['patient_id']);

        if (! filled($doctor->whatsapp_phone_number_id) || ! filled($doctor->whatsapp_access_token)) {
            return response()->json(['error' => ['code' => 'WHATSAPP_NOT_CONFIGURED', 'message' => 'WhatsApp is not configured for this clinic.']], 422);
        }

        try {
            WhatsAppDriverFactory::forDoctor($doctor)->sendText($patient->phone, $validated['message']);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json(['error' => ['code' => 'MESSAGE_SEND_FAILED', 'message' => 'WhatsApp message could not be sent.']], 502);
        }

        $message = WhatsappMessage::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $patient->branch_id,
            'patient_id' => $patient->id,
            'direction' => 'outbound',
            'message_type' => 'text',
            'content' => $validated['message'],
            'status' => 'sent',
            'is_ai_reply' => true,
        ]);

        $conversation = AiConversation::query()
            ->where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->where('resolved', false)
            ->latest()
            ->first();

        if ($conversation) {
            $messages = $conversation->messages ?? [];
            $messages[] = ['role' => 'assistant', 'content' => $validated['message'], 'timestamp' => now()->toIso8601String()];
            $conversation->update(['messages' => $messages]);
        }

        return response()->json(['data' => ['message_id' => $message->id, 'status' => 'sent']], 201);
    }

    public function handoff(Request $request)
    {
        $this->requireAbility($request, 'conversations:handoff');
        $validated = $request->validate([
            'patient_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $doctor = $this->doctor($request);
        $patient = Patient::query()->where('doctor_id', $doctor->id)->findOrFail($validated['patient_id']);

        $conversation = AiConversation::query()
            ->where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->where('resolved', false)
            ->latest()
            ->first();

        if (! $conversation) {
            $conversation = AiConversation::create([
                'doctor_id' => $doctor->id,
                'branch_id' => $patient->branch_id,
                'patient_id' => $patient->id,
                'session_id' => (string) Str::uuid(),
                'context' => 'general',
                'messages' => [],
                'resolved' => false,
                'started_at' => now(),
            ]);
        }

        $messages = $conversation->messages ?? [];
        if (filled($validated['message'] ?? null)) {
            $messages[] = ['role' => 'user', 'content' => $validated['message'], 'timestamp' => now()->toIso8601String()];
        }

        $conversation->update([
            'messages' => $messages,
            'escalated_to_human' => true,
            'escalated_at' => now(),
            'escalation_reason' => $validated['reason'],
        ]);

        DoctorNotification::withoutGlobalScopes()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $patient->branch_id,
            'type' => 'ai_escalation',
            'title' => 'محادثة جديدة تحتاج تدخل موظف العيادة',
            'body' => 'المريض '.$patient->name.' يحتاج إلى متابعة بشرية: '.$validated['reason'],
            'data' => ['conversation_id' => $conversation->id, 'patient_id' => $patient->id],
            'priority' => 'high',
        ]);

        return response()->json(['data' => ['conversation_id' => $conversation->id, 'status' => 'waiting_for_clinic_staff']], 202);
    }

    public function conversations(Request $request)
    {
        $this->requireAbility($request, 'conversations:read');
        $doctor = $this->doctor($request);

        $items = AiConversation::query()->with('patient:id,name,phone')
            ->where('doctor_id', $doctor->id)
            ->where('escalated_to_human', true)
            ->where('resolved', false)
            ->latest('updated_at')
            ->limit(100)
            ->get()
            ->map(fn (AiConversation $conversation) => [
                'id' => $conversation->id,
                'patient' => $conversation->patient ? [
                    'id' => $conversation->patient->id,
                    'name' => $conversation->patient->name,
                    'phone' => $conversation->patient->phone,
                ] : null,
                'reason' => $conversation->escalation_reason,
                'messages' => $conversation->messages ?? [],
                'updated_at' => $conversation->updated_at?->toIso8601String(),
            ]);

        return response()->json(['data' => $items]);
    }

    public function resume(Request $request, AiConversation $conversation)
    {
        $this->requireAbility($request, 'conversations:resume');
        abort_unless($conversation->doctor_id === $this->doctor($request)->id, 404);

        $conversation->update([
            'escalated_to_human' => false,
            'resolved' => false,
            'ended_at' => null,
        ]);

        return response()->json(['data' => ['conversation_id' => $conversation->id, 'status' => 'resolved']]);
    }
}
