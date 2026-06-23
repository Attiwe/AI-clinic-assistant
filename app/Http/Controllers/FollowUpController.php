<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Jobs\DispatchFollowUpMessageJob;
use App\Models\AiConversation;
use App\Models\FollowUp;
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

    public function index(Request $request)
    {
        Gate::authorize('viewAny', FollowUp::class);

        $pending = $this->followUpRepository->paginatePending(auth()->id());
        $needsReview = $this->followUpRepository->paginateNeedsReview(auth()->id());
        $sent = $this->followUpRepository->paginateSent(auth()->id());

        return view('follow-ups.index', compact('pending', 'needsReview', 'sent'));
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

        return back()->with('success', 'تم إرسال ردك إلى المريض وحفظه في المحادثة بنجاح.');
    }
}
