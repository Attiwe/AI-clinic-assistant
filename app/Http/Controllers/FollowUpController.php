<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Jobs\DispatchFollowUpMessageJob;
use App\Jobs\SendPostVisitFollowUpJob;
use App\Models\AiConversation;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Services\AI\AIConversationManager;
use App\Services\FollowUpService;
use App\Services\PatientPortalTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class FollowUpController extends Controller
{
    public function __construct(
        protected FollowUpRepositoryInterface $followUpRepository,
        protected FollowUpService $followUpService
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', FollowUp::class);

        $needsReviewSearch = $request->input('needs_review_search', $request->input('search'));
        $pendingSearch = $request->input('pending_search', $request->input('search'));
        $sentSearch = $request->input('sent_search', $request->input('search'));
        $repliedSearch = $request->input('replied_search', $request->input('search'));
        $cancelledSearch = $request->input('cancelled_search', $request->input('search'));

        $pending = $this->followUpRepository->paginatePending(current_actor_doctor_id(), 10, 'pending_page', $pendingSearch);
        $needsReview = $this->followUpRepository->paginateNeedsReview(current_actor_doctor_id(), 10, 'needs_review_page', $needsReviewSearch);
        $sent = $this->followUpRepository->paginateSent(current_actor_doctor_id(), 10, 'sent_page', $sentSearch);
        $replied = $this->followUpRepository->paginateReplied(current_actor_doctor_id(), 10, 'replied_page', $repliedSearch);
        $cancelled = $this->followUpRepository->paginateCancelled(current_actor_doctor_id(), 10, 'cancelled_page', $cancelledSearch);

        $unreadCount = FollowUp::where('doctor_id', current_actor_doctor_id())
            ->where('requires_doctor_review', true)
            ->whereNull('doctor_reviewed_at')
            ->count();

        return view('follow-ups.index', compact(
            'pending',
            'needsReview',
            'sent',
            'replied',
            'cancelled',
            'unreadCount',
            'needsReviewSearch',
            'pendingSearch',
            'sentSearch',
            'repliedSearch',
            'cancelledSearch'
        ));
    }

    /**
     * JSON endpoint for AJAX polling of needs-review follow-ups.
     */
    public function needsReviewJson(Request $request)
    {
        Gate::authorize('viewAny', FollowUp::class);

        $search = $request->input('needs_review_search', $request->input('search'));
        $items = $this->followUpRepository->getNeedsReview(current_actor_doctor_id(), $search);

        return response()->json([
            'count' => $items->whereNull('doctor_reviewed_at')->count(),
            'items' => $items->map(fn (FollowUp $f) => [
                'id' => $f->id,
                'patient_name' => $f->patient?->name ?? 'مريض محذوف',
                'patient_url' => $f->patient ? route('patients.show', $f->patient) : '#',
                'show_url' => route('follow-ups.show', $f),
                'review_url' => route('follow-ups.review', $f),
                'patient_reply' => $f->patient_reply,
                'reply_received_at' => $f->reply_received_at?->diffForHumans(),
                'escalated' => $f->aiConversations->where('escalated_to_human', true)->isNotEmpty(),
                'is_reviewed' => $f->doctor_reviewed_at !== null,
            ]),
        ]);
    }

    public function show(FollowUp $followUp)
    {
        Gate::authorize('view', $followUp);
        $followUp->load(['patient', 'appointment', 'aiConversations']);

        return view('follow-ups.show', compact('followUp'));
    }

    public function markReviewed(FollowUp $followUp)
    {
        Gate::authorize('markReviewed', $followUp);

        $this->followUpService->markReviewed($followUp);

        // Also mark any related unread doctor notification as read
        if ($doctor = current_doctor()) {
            $doctor->notifications()
                ->where('type', 'ai_escalation')
                ->whereNull('read_at')
                ->where(function ($q) use ($followUp) {
                    $q->where('data->follow_up_id', $followUp->id)
                        ->orWhere('data->conversation_id', $followUp->aiConversations()->first()?->id);
                })
                ->update(['read_at' => now()]);
            $doctor->clearUnreadNotificationsCache();
        }

        return back()->with('success', 'تم مراجعة رد المريض.');
    }

    public function reschedule(Request $request, FollowUp $followUp)
    {
        Gate::authorize('update', $followUp);

        $request->validate([
            'scheduled_at' => 'required|date',
        ]);

        $this->followUpRepository->update($followUp, [
            'scheduled_at' => $request->scheduled_at,
        ]);

        return back()->with('success', 'تم تعديل موعد إرسال المتابعة بنجاح.');
    }

    public function sendNow(FollowUp $followUp)
    {
        Gate::authorize('update', $followUp);

        if ($followUp->status !== 'pending') {
            return back()->with('error', 'هذه المتابعة تم إرسالها بالفعل أو ليست قيد الانتظار.');
        }

        try {
            DispatchFollowUpMessageJob::dispatchSync($followUp);

            return back()->with('success', 'تم إرسال رسالة المتابعة إلى المريض بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'فشل إرسال الرسالة: '.$e->getMessage());
        }
    }

    public function destroy(FollowUp $followUp)
    {
        Gate::authorize('delete', $followUp);

        $followUp->delete();

        return back()->with('success', 'تم إلغاء المتابعة المجدولة بنجاح.');
    }

    public function restore(Request $request, $id)
    {
        $followUp = FollowUp::onlyTrashed()->where('doctor_id', current_actor_doctor_id())->findOrFail($id);

        Gate::authorize('update', $followUp);

        $this->followUpRepository->restore($id, current_actor_doctor_id());

        return redirect()->route('follow-ups.index')->with('success', 'تم استعادة المتابعة بنجاح ورجوع الـ AI للمريض.');
    }

    /**
     * View portal conversation history for a follow-up.
     */
    public function portalConversations(FollowUp $followUp)
    {
        Gate::authorize('view', $followUp);

        $conversations = AiConversation::withoutGlobalScopes()
            ->where('follow_up_id', $followUp->id)
            ->where('doctor_id', current_actor_doctor_id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'conversations' => $conversations,
        ]);
    }

    /**
     * Send doctor's reply directly to the patient portal conversation.
     */
    public function replyToConversation(Request $request, AiConversation $conversation)
    {
        if ($conversation->doctor_id !== current_actor_doctor_id()) {
            abort(403);
        }

        $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

        $conversationManager = app(AIConversationManager::class);
        $conversationManager->addMessage($conversation, 'doctor', $request->reply);

        $conversation->update([
            'doctor_replied' => true,
            'resolved' => true, // Resolve to spawn new AI session for next query
        ]);

        // Mark the follow-up as reviewed
        if ($conversation->follow_up_id) {
            $followUp = $conversation->followUp;
            if ($followUp) {
                $this->followUpService->markReviewed($followUp);

                // Also mark any related unread doctor notification as read
                if ($doctor = current_doctor()) {
                    $doctor->notifications()
                        ->where('type', 'ai_escalation')
                        ->whereNull('read_at')
                        ->where(function ($q) use ($followUp, $conversation) {
                            $q->where('data->follow_up_id', $followUp->id)
                                ->orWhere('data->conversation_id', $conversation->id);
                        })
                        ->update(['read_at' => now()]);
                    $doctor->clearUnreadNotificationsCache();
                }
            }
        }

        return back()->with('success', 'تم إرسال ردك إلى المريض وحفظه في المحادثة بنجاح.');
    }

    /**
     * Renew / create a new follow-up for a patient whose follow-up has expired.
     */
    public function renewFollowUp(Request $request, Patient $patient)
    {
        Gate::authorize('create', FollowUp::class);

        $doctorId = current_actor_doctor_id();

        // Get the latest appointment for this patient under this doctor
        $latestAppointment = $patient->appointments()
            ->where('doctor_id', $doctorId)
            ->latest('appointment_date')
            ->first();

        if (! $latestAppointment) {
            return back()->with('error', 'لا يوجد موعد سابق لهذا المريض. يجب حجز موعد أولاً قبل تجديد المتابعة.');
        }

        // Check there's no active (pending/sent) follow-up already
        $activeFollowUp = FollowUp::where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->whereIn('status', ['pending', 'sent'])
            ->first();

        if ($activeFollowUp && ! $activeFollowUp->isExpired()) {
            return back()->with('error', 'يوجد بالفعل متابعة نشطة لهذا المريض. لا يمكن تجديد المتابعة إلا بعد انتهائها.');
        }

        $scheduledDays = $request->input('days', 7);
        $scheduledAt = now()->addDays((int) $scheduledDays);

        $doctor = current_doctor();
        $followUp = FollowUp::create([
            'appointment_id' => $latestAppointment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctorId,
            'type' => 'post_visit_checkin',
            'scheduled_at' => $scheduledAt,
            'duration_days' => $doctor?->follow_up_duration_days ?? 7,
            'expires_at' => $scheduledAt->copy()->addDays($doctor?->follow_up_duration_days ?? 7),
            'status' => 'pending',
            'risk_level' => 'normal',
            'portal_chat_enabled' => true,
        ]);

        // Ensure the patient has a portal token
        if (! $patient->portal_token) {
            try {
                app(PatientPortalTokenService::class)->ensureToken($patient);
            } catch (\Exception $e) {
                Log::warning("Failed to generate portal token for patient {$patient->id}: {$e->getMessage()}");
            }
        }

        // Dispatch post-visit AI follow-up job (delayed until scheduled time)
        SendPostVisitFollowUpJob::dispatch($followUp)->delay($scheduledAt);

        Log::info("Follow-up renewed for patient {$patient->id}, scheduled at {$scheduledAt}");

        return back()->with('success', "تم تجديد المتابعة بنجاح. سيتم إرسال رسالة المتابعة بعد {$scheduledDays} أيام.");
    }

    /**
     * Extend / increase the duration of a follow-up.
     */
    public function extendDuration(Request $request, FollowUp $followUp)
    {
        Gate::authorize('update', $followUp);

        $request->validate([
            'days' => 'required|integer|min:1|max:180',
        ]);

        $additionalDays = (int) $request->input('days');
        $defaultDuration = $followUp->doctor?->follow_up_duration_days ?? 7;
        $currentExpiresAt = $followUp->expires_at
            ?? ($followUp->scheduled_at ? $followUp->scheduled_at->copy()->addDays($followUp->duration_days ?? $defaultDuration) : now());

        if ($followUp->isExpired() || $currentExpiresAt->isPast()) {
            $newExpiresAt = now()->addDays($additionalDays);
        } else {
            $newExpiresAt = $currentExpiresAt->copy()->addDays($additionalDays);
        }

        $newDurationDays = $followUp->scheduled_at
            ? max(1, (int) ceil($followUp->scheduled_at->diffInDays($newExpiresAt, false)))
            : $additionalDays;

        $followUp->update([
            'expires_at' => $newExpiresAt,
            'duration_days' => $newDurationDays,
            'portal_chat_enabled' => true,
        ]);

        Log::info("Follow-up {$followUp->id} extended by {$additionalDays} days. New expires_at: {$newExpiresAt}");

        return back()->with('success', "تم زيادة مدة المتابعة بنجاح (+{$additionalDays} يوم). المتابعة سارية حتى {$newExpiresAt->format('Y-m-d')}.");
    }
}
