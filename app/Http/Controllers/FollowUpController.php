<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Jobs\DispatchFollowUpMessageJob;
use App\Models\AiConversation;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Services\AI\AIConversationManager;
use App\Services\FollowUpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FollowUpController extends Controller
{
    public function __construct(
        protected FollowUpRepositoryInterface $followUpRepository,
        protected FollowUpService $followUpService
    ) {}

    public function store(Request $request)
    {
        Gate::authorize('create', FollowUp::class);

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'scheduled_at' => 'required|date|after_or_equal:now',
            'message_sent' => 'nullable|string|max:2000',
        ]);

        $patient = Patient::where('doctor_id', auth()->id())->findOrFail($validated['patient_id']);

        $followUp = $this->followUpRepository->create([
            'patient_id' => $patient->id,
            'doctor_id' => auth()->id(),
            'branch_id' => $patient->branch_id,
            'appointment_id' => null,
            'type' => 'manual',
            'scheduled_at' => $validated['scheduled_at'],
            'message_sent' => $validated['message_sent'] ?? null,
            'status' => 'pending',
            'risk_level' => 'normal',
            'portal_chat_enabled' => true,
        ]);

        return back()->with('success', 'تم جدولة متابعة المريض بنجاح وسيتم إرسالها في الموعد المحدد.');
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', FollowUp::class);

        $needsReviewSearch = $request->input('needs_review_search', $request->input('search'));
        $pendingSearch = $request->input('pending_search', $request->input('search'));
        $sentSearch = $request->input('sent_search', $request->input('search'));
        $repliedSearch = $request->input('replied_search', $request->input('search'));
        $cancelledSearch = $request->input('cancelled_search', $request->input('search'));

        $pending = $this->followUpRepository->paginatePending(auth()->id(), 10, 'pending_page', $pendingSearch);
        $needsReview = $this->followUpRepository->paginateNeedsReview(auth()->id(), 10, 'needs_review_page', $needsReviewSearch);
        $sent = $this->followUpRepository->paginateSent(auth()->id(), 10, 'sent_page', $sentSearch);
        $replied = $this->followUpRepository->paginateReplied(auth()->id(), 10, 'replied_page', $repliedSearch);
        $cancelled = $this->followUpRepository->paginateCancelled(auth()->id(), 10, 'cancelled_page', $cancelledSearch);

        $unreadCount = FollowUp::where('doctor_id', auth()->id())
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
        $items = $this->followUpRepository->getNeedsReview(auth()->id(), $search);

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
        auth()->user()->notifications()
            ->where('type', 'ai_escalation')
            ->whereNull('read_at')
            ->where(function ($q) use ($followUp) {
                $q->where('data->follow_up_id', $followUp->id)
                    ->orWhere('data->conversation_id', $followUp->aiConversations()->first()?->id);
            })
            ->update(['read_at' => now()]);
        auth()->user()->clearUnreadNotificationsCache();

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
        $followUp = FollowUp::onlyTrashed()->where('doctor_id', auth()->id())->findOrFail($id);

        Gate::authorize('update', $followUp);

        $this->followUpRepository->restore($id, auth()->id());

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
            ->where('doctor_id', auth()->id())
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
        if ($conversation->doctor_id !== auth()->id()) {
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
                auth()->user()->notifications()
                    ->where('type', 'ai_escalation')
                    ->whereNull('read_at')
                    ->where(function ($q) use ($followUp, $conversation) {
                        $q->where('data->follow_up_id', $followUp->id)
                            ->orWhere('data->conversation_id', $conversation->id);
                    })
                    ->update(['read_at' => now()]);
                auth()->user()->clearUnreadNotificationsCache();
            }
        }

        return back()->with('success', 'تم إرسال ردك إلى المريض وحفظه في المحادثة بنجاح.');
    }
}
