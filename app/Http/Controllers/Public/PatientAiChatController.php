<?php

namespace App\Http\Controllers\Public;

use App\Contracts\Services\AIServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Radiology;
use App\Services\AI\AIConversationManager;
use App\Services\AI\AIPromptBuilder;
use App\Services\AiContextBuilderService;
use App\Services\AiEscalationService;
use App\Services\PatientPortalTokenService;
use App\Services\PatientRagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PatientAiChatController extends Controller
{
    public function __construct(
        protected PatientPortalTokenService $tokenService,
        protected AiEscalationService $escalationService,
        protected AiContextBuilderService $contextBuilder,
        protected AIConversationManager $conversationManager,
        protected PatientRagService $ragService,
    ) {}

    /**
     * POST /patient-portal/{token}/chat
     * Handle a chat message from the patient.
     */
    public function send(Request $request, string $token, AIServiceInterface $aiService): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);

        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح.'], 404);
        }

        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message = trim($request->input('message'));
        $doctor = Doctor::withoutGlobalScopes()->findOrFail($patient->doctor_id);

        // Check if chat is available (active follow-up)
        $activeFollowUp = FollowUp::withoutGlobalScopes(['doctor', 'branch'])
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->activeForPortal()
            ->latest('scheduled_at')
            ->first();

        // If the active follow-up is expired, return a closed message.
        if ($activeFollowUp && $activeFollowUp->isExpired()) {
            return response()->json([
                'reply' => 'عذراً، فترة المتابعة انتهت. لو محتاج مساعدة، تواصل مع العيادة لحجز موعد جديد. 🏥',
                'escalated' => false,
                'chat_closed' => true,
            ]);
        }

        if (! $activeFollowUp) {
            return response()->json([
                'reply' => 'عذراً، فترة المتابعة انتهت. لو محتاج مساعدة، تواصل مع العيادة لحجز موعد جديد. 🏥',
                'escalated' => false,
                'chat_closed' => true,
            ]);
        }

        // Get or create conversation for this portal session
        $conversation = $this->getOrCreateConversation($patient, $doctor, $activeFollowUp);

        // Check if conversation was already escalated and doctor hasn't resolved it
        if ($conversation->escalated_to_human && ! $conversation->resolved) {
            // If doctor already replied, allow new questions
            if (! $conversation->doctor_replied) {
                return response()->json([
                    'reply' => 'استفسارك السابق محوّل للدكتور وهيتواصل معاك قريب. لو في حاجة طارئة، توجه لأقرب طوارئ فوراً. 🚨',
                    'escalated' => true,
                    'chat_closed' => false,
                ]);
            }

            // Doctor replied, create a new conversation for new topic
            $conversation = $this->createNewConversation($patient, $doctor, $activeFollowUp);
        }

        // Add patient message to conversation
        $this->conversationManager->addMessage($conversation, 'user', $message);

        // ── Layer 1: Instant keyword-based escalation ──
        if ($this->escalationService->detectEmergencyKeywords($message)) {
            $this->escalationService->escalate($conversation, $patient, $doctor, $message, 'كلمات تدل على حالة طارئة');

            $escalationReply = "يا {$patient->name}، الموضوع ده محتاج الدكتور يشوفه فوراً. هنوصّل استفسارك للدكتور {$doctor->name} دلوقتي وهيتواصل معاك في أقرب وقت. 🏥\n\nلو حاسس بخطر فوري، من فضلك توجه لأقرب طوارئ.";
            $this->conversationManager->addMessage($conversation, 'assistant', $escalationReply);

            return response()->json([
                'reply' => $escalationReply,
                'escalated' => true,
                'chat_closed' => false,
            ]);
        }

        // ── Layer 2: AI-based escalation classification ──
        $classification = $this->escalationService->classifyWithAi($message, $doctor, $aiService);

        if ($classification['should_escalate']) {
            $this->escalationService->escalate($conversation, $patient, $doctor, $message, $classification['reason']);

            $escalationReply = "يا {$patient->name}، الموضوع ده محتاج الدكتور يراجعه. هنوصّل استفسارك للدكتور {$doctor->name} فوراً وهيتواصل معاك قريب. 😊\n\nمتقلقش، الدكتور هيشوف رسالتك كاملة.";
            $this->conversationManager->addMessage($conversation, 'assistant', $escalationReply);

            return response()->json([
                'reply' => $escalationReply,
                'escalated' => true,
                'chat_closed' => false,
            ]);
        }

        // ── Safe: Generate AI response with full patient context ──
        try {
            // Generate the booking URL if the doctor has a booking slug
            $bookingUrl = $doctor->booking_slug
                ? url('/book/'.$doctor->booking_slug)
                : null;

            // ── RAG Path: استرجاع السياق من Chroma DB ──
            $useRag = $this->ragService->isAvailable();
            $temperature = 0.7; // default

            if ($useRag) {
                $ragContext = $this->ragService->retrieveContext($message, $patient->id);

                if (! empty($ragContext)) {
                    // بناء البيانات الأساسية فقط من MySQL (الاسم، العمر، الجنس)
                    $basicInfo = $this->buildBasicPatientInfo($patient);

                    $systemPrompt = AIPromptBuilder::buildRagPatientPortalSystemPrompt(
                        $patient->name,
                        $doctor->name,
                        $doctor->specialty ?? '',
                        $ragContext,
                        $basicInfo,
                        $bookingUrl
                    );
                    $temperature = 0.1; // خفض الحرارة لمنع الهلوسة مع RAG
                } else {
                    // RAG فارغ — fallback للنظام القديم
                    $useRag = false;
                }
            }

            // ── Fallback: النظام القديم (MySQL-only context) ──
            if (! $useRag) {
                $patientContext = $this->contextBuilder->buildPortalContext($patient);
                $systemPrompt = AIPromptBuilder::buildPatientPortalSystemPrompt(
                    $patient->name,
                    $doctor->name,
                    $doctor->specialty ?? '',
                    $patientContext,
                    $bookingUrl
                );
            }

            // Build conversation history for context
            $chatMessages = $this->conversationManager->buildContextMessages($conversation, 10);

            // Prepend system prompt
            array_unshift($chatMessages, [
                'role' => 'system',
                'content' => $systemPrompt,
            ]);

            // Use the AI service directly (bypasses the default WhatsApp system prompt)
            $aiReply = $this->callAiDirectly($chatMessages, $doctor, $aiService, $temperature);

            $this->conversationManager->addMessage($conversation, 'assistant', $aiReply);

            return response()->json([
                'reply' => $aiReply,
                'escalated' => false,
                'chat_closed' => false,
            ]);
        } catch (\Exception $e) {
            Log::error('Portal AI chat error', ['error' => $e->getMessage(), 'patient_id' => $patient->id]);

            $fallbackReply = "عذراً يا {$patient->name}، حصل مشكلة تقنية. حاول تاني بعد شوية، أو تواصل مع العيادة مباشرة. 🙏";
            $this->conversationManager->addMessage($conversation, 'assistant', $fallbackReply);

            return response()->json([
                'reply' => $fallbackReply,
                'escalated' => false,
                'chat_closed' => false,
            ]);
        }
    }

    /**
     * GET /patient-portal/{token}/chat/history
     * Load chat history for the portal widget.
     */
    public function history(string $token): JsonResponse
    {
        $patient = $this->tokenService->resolveToken($token);

        if (! $patient) {
            return response()->json(['error' => 'رابط غير صالح.'], 404);
        }

        $doctor = Doctor::withoutGlobalScopes()->findOrFail($patient->doctor_id);

        // Get ALL portal conversations for this patient+doctor (oldest first)
        // so doctor replies from resolved conversations are visible
        $conversations = AiConversation::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->where('context', 'patient_portal')
            ->orderBy('created_at', 'asc')
            ->get();

        $appointmentsNotesText = Appointment::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->whereNotNull('doctor_notes')
            ->orderBy('id', 'desc')
            ->pluck('doctor_notes')
            ->implode('|');

        $radiologyNotesText = Radiology::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->whereNotNull('doctor_note')
            ->orderBy('id', 'desc')
            ->pluck('doctor_note')
            ->implode('|');

        $directivesHash = md5($appointmentsNotesText.'||'.$radiologyNotesText);

        $activeFollowUp = FollowUp::withoutGlobalScopes(['doctor', 'branch'])
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->activeForPortal()
            ->latest('scheduled_at')
            ->first();

        $chatClosed = $activeFollowUp === null || $activeFollowUp->isExpired();

        if ($conversations->isEmpty()) {
            return response()->json([
                'messages' => [],
                'escalated' => false,
                'directives_hash' => $directivesHash,
                'chat_closed' => $chatClosed,
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        // Merge messages from all conversations in chronological order
        $allMessages = [];
        foreach ($conversations as $conversation) {
            foreach ($conversation->messages ?? [] as $msg) {
                $allMessages[] = $msg;
            }
        }

        // Check the latest conversation for escalation status
        $latestConversation = $conversations->last();

        return response()->json([
            'messages' => $allMessages,
            'escalated' => $latestConversation->escalated_to_human && ! $latestConversation->doctor_replied,
            'doctor_replied' => $latestConversation->doctor_replied,
            'directives_hash' => $directivesHash,
            'chat_closed' => $chatClosed,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Get or create a portal conversation for the patient.
     */
    private function getOrCreateConversation($patient, $doctor, FollowUp $followUp): AiConversation
    {
        $conversation = AiConversation::withoutGlobalScopes()
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->where('context', 'patient_portal')
            ->where('follow_up_id', $followUp->id)
            ->where('resolved', false)
            ->latest()
            ->first();

        if ($conversation) {
            return $conversation;
        }

        return $this->createNewConversation($patient, $doctor, $followUp);
    }

    /**
     * Create a new portal conversation.
     */
    private function createNewConversation($patient, $doctor, FollowUp $followUp): AiConversation
    {
        return AiConversation::withoutGlobalScopes()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'session_id' => (string) Str::uuid(),
            'context' => 'patient_portal',
            'messages' => [],
            'resolved' => false,
            'escalated_to_human' => false,
            'follow_up_id' => $followUp->id,
            'started_at' => now(),
        ]);
    }

    /**
     * Call the AI service with custom system prompt (not the default WhatsApp one).
     */
    private function callAiDirectly(array $messages, Doctor $doctor, AIServiceInterface $aiService, float $temperature = 0.7): string
    {
        // The chat() method prepends the WhatsApp system prompt, but we already have our own.
        // We separate system from messages and pass directly.
        $systemMessage = null;
        $chatMessages = [];

        foreach ($messages as $msg) {
            if ($msg['role'] === 'system') {
                $systemMessage = $msg['content'];
            } else {
                $chatMessages[] = $msg;
            }
        }

        // Use the underlying HTTP call via the service's chat method
        // The service will prepend its own system prompt, so we pass our context as a user message
        // to override it. Better approach: pass messages directly.
        // Since both services implement chat() which auto-prepends system prompt,
        // we'll inject our system prompt as the first user message context instead.
        $messagesWithContext = [];
        if ($systemMessage) {
            $messagesWithContext[] = ['role' => 'user', 'content' => "[SYSTEM CONTEXT - لا ترد على هذه الرسالة، استخدمها كتعليمات فقط]\n\n".$systemMessage];
            $messagesWithContext[] = ['role' => 'assistant', 'content' => 'فهمت. هرد على المريض بناءً على التعليمات والبيانات دي.'];
        }

        foreach ($chatMessages as $msg) {
            $messagesWithContext[] = $msg;
        }

        return $aiService->chat($messagesWithContext, $doctor, 800);
    }

    /**
     * Build basic patient info string (name, age, gender, blood type) for RAG prompt.
     */
    private function buildBasicPatientInfo(Patient $patient): string
    {
        $lines = [];
        $lines[] = "الاسم: {$patient->name}";
        $lines[] = 'العمر: '.($patient->computed_age ?? 'غير محدد');
        $lines[] = 'الجنس: '.($patient->gender ?? 'غير محدد');
        $lines[] = 'فصيلة الدم: '.($patient->blood_type ?? 'غير محدد');

        return implode("\n", $lines);
    }
}
