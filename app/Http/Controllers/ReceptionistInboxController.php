<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Models\WhatsappMessage;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceptionistInboxController extends Controller
{
    public function index()
    {
        $doctorId = current_actor_doctor_id();
        $query = AiConversation::query()
            ->with('patient:id,name,phone,branch_id')
            ->where('doctor_id', $doctorId)
            ->where('escalated_to_human', true)
            ->where('resolved', false);

        if (is_staff()) {
            $query->whereHas('patient', fn ($q) => $q->where('branch_id', auth('staff')->user()->branch_id));
        }

        $conversations = $query->latest('updated_at')->paginate(20);

        return view('receptionist-inbox.index', compact('conversations'));
    }

    public function reply(Request $request, AiConversation $conversation)
    {
        $this->authorizeConversation($conversation);
        $validated = $request->validate(['reply' => ['required', 'string', 'max:2000']]);
        $patient = $conversation->patient;

        abort_unless($patient && $patient->phone, 422, 'رقم هاتف المريض غير متاح.');

        try {
            WhatsAppDriverFactory::forDoctor($conversation->doctor)->sendText($patient->phone, $validated['reply']);
        } catch (\\Throwable $exception) {
            report($exception);
            return back()->with('error', 'تعذر إرسال الرد عبر واتساب. لم يتم حفظه كمُرسل.');
        }

        DB::transaction(function () use ($conversation, $patient, $validated) {
            $messages = $conversation->messages ?? [];
            $messages[] = [
                'role' => 'staff',
                'content' => $validated['reply'],
                'timestamp' => now()->toIso8601String(),
                'staff_id' => is_staff() ? auth('staff')->id() : null,
            ];
            $conversation->update(['messages' => $messages, 'doctor_replied' => true]);

            WhatsappMessage::create([
                'doctor_id' => $conversation->doctor_id,
                'branch_id' => $patient->branch_id,
                'patient_id' => $patient->id,
                'direction' => 'outbound',
                'message_type' => 'text',
                'content' => $validated['reply'],
                'status' => 'sent',
                'is_ai_reply' => false,
                'conversation_id' => (string) $conversation->session_id,
            ]);
        });

        try {
            WhatsAppDriverFactory::forDoctor($conversation->doctor)->sendText($patient->phone, $validated['reply']);
        } catch (\Throwable $exception) {
            report($exception);
            return back()->with('error', 'تم حفظ الرد لكن تعذر إرساله عبر واتساب. راجع إعدادات الربط.');
        }

        return back()->with('success', 'تم إرسال الرد للمريض بنجاح.');
    }

    public function close(AiConversation $conversation)
    {
        $this->authorizeConversation($conversation);
        $conversation->update([
            'escalated_to_human' => false,
            'resolved' => true,
            'ended_at' => now(),
        ]);

        return back()->with('success', 'تم إغلاق المحادثة.');
    }

    protected function authorizeConversation(AiConversation $conversation): void
    {
        abort_unless($conversation->doctor_id === current_actor_doctor_id(), 404);
        if (is_staff()) {
            abort_unless($conversation->patient && $conversation->patient->branch_id === auth('staff')->user()->branch_id, 404);
        }
    }
}
