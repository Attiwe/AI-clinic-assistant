<?php

use App\Contracts\Services\AIServiceInterface;
use App\Jobs\SendPostVisitFollowUpJob;
use App\Models\AiConversation;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Radiology;
use App\Services\PatientPortalTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->tokenService = new PatientPortalTokenService;
});

it('allows doctor to generate and revoke portal links', function () {
    $this->actingAs($this->doctor);

    // Initial state: token is null
    expect($this->patient->portal_token)->toBeNull();

    // Generate token
    $response = $this->post(route('patients.portal-link.generate', $this->patient));
    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->patient->refresh();
    expect($this->patient->portal_token)->not->toBeNull();

    $portalUrl = route('patient-portal.show', $this->patient->portal_token);
    $response->assertSessionHas('portal_url', $portalUrl);

    // Revoke token
    $response = $this->delete(route('patients.portal-link.revoke', $this->patient));
    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->patient->refresh();
    expect($this->patient->portal_token)->toBeNull();
});

it('renders public portal with valid token and loads data without global scopes', function () {
    // Generate token
    $token = $this->tokenService->generateToken($this->patient);

    // Create a radiology under this patient
    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة ركبة',
    ]);

    // View portal publicly (unauthenticated)
    $response = $this->get(route('patient-portal.show', $token));
    $response->assertSuccessful();
    $response->assertSee($this->patient->name);
    $response->assertSee('أشعة ركبة');
});

it('returns 404 for invalid or expired portal token', function () {
    $response = $this->get(route('patient-portal.show', 'invalid_token_string_here_longer_than_32_characters'));
    $response->assertNotFound();
});

it('allows patients to upload files via portal', function () {
    Storage::fake('local');
    $token = $this->tokenService->generateToken($this->patient);

    $file = UploadedFile::fake()->image('chest_xray.png');

    $uploadData = [
        'files' => [$file],
        'type' => 'xray',
        'title' => 'أشعة صدر جديدة',
        'notes' => 'أشعر بألم خفيف عند التنفس',
    ];

    $response = $this->postJson(route('patient-portal.upload', $token), $uploadData);
    $response->assertSuccessful();
    $response->assertJson(['success' => true]);

    $this->assertDatabaseHas('radiologies', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'uploaded_by' => 'patient',
        'title' => 'أشعة صدر جديدة',
    ]);

    // Check doctor notification was created
    $this->assertDatabaseHas('doctor_notifications', [
        'doctor_id' => $this->doctor->id,
        'type' => 'patient_uploaded_file',
    ]);
});

it('allows patients to chat and handles normal questions contextually', function () {
    $token = $this->tokenService->generateToken($this->patient);

    // Active follow-up is required for chat
    $followUp = FollowUp::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    // Mock AI service
    $aiMock = Mockery::mock(AIServiceInterface::class);
    // 1st call for escalation classification (returns respond)
    $aiMock->shouldReceive('chat')
        ->once()
        ->andReturn(json_encode(['action' => 'respond', 'reason' => 'سؤال آمن']));
    // 2nd call for actual response
    $aiMock->shouldReceive('chat')
        ->once()
        ->andReturn('أهلاً بك، يمكنك أخذ المسكن الموصوف كل 8 ساعات عند اللزوم.');

    $this->app->instance(AIServiceInterface::class, $aiMock);

    $response = $this->postJson(route('patient-portal.chat.send', $token), [
        'message' => 'جرعة البنادول كام؟',
    ]);

    $response->assertSuccessful();
    $response->assertJson([
        'reply' => 'أهلاً بك، يمكنك أخذ المسكن الموصوف كل 8 ساعات عند اللزوم.',
        'escalated' => false,
    ]);
});

it('disables chat if the active follow-up is cancelled (soft-deleted)', function () {
    $token = $this->tokenService->generateToken($this->patient);

    // Active follow-up is created
    $followUp = FollowUp::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    // Soft delete the follow-up
    $followUp->delete();

    // Check trying to send a chat message
    $response = $this->postJson(route('patient-portal.chat.send', $token), [
        'message' => 'جرعة البنادول كام؟',
    ]);

    $response->assertSuccessful();
    $response->assertJson([
        'chat_closed' => true,
    ]);

    // Check getting chat history
    $historyResponse = $this->getJson(route('patient-portal.chat.history', $token));
    $historyResponse->assertSuccessful();
    $historyResponse->assertJson([
        'chat_closed' => true,
    ]);
});

it('instantly escalates chat on emergency keywords (Layer 1)', function () {
    $token = $this->tokenService->generateToken($this->patient);

    $followUp = FollowUp::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    $response = $this->postJson(route('patient-portal.chat.send', $token), [
        'message' => 'عندي ألم شديد في الصدر وضيق تنفس',
    ]);

    $response->assertSuccessful();
    $response->assertJson([
        'escalated' => true,
    ]);

    // Check notification created
    $this->assertDatabaseHas('doctor_notifications', [
        'doctor_id' => $this->doctor->id,
        'type' => 'ai_escalation',
        'priority' => 'high',
    ]);
});

it('escalates chat via AI classification on risky questions (Layer 2)', function () {
    $token = $this->tokenService->generateToken($this->patient);

    $followUp = FollowUp::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    // Mock AI service
    $aiMock = Mockery::mock(AIServiceInterface::class);
    // Escalation classification returns "escalate"
    $aiMock->shouldReceive('chat')
        ->once()
        ->andReturn(json_encode(['action' => 'escalate', 'reason' => 'طلب تغيير جرعة أو أدوية جديدة']));

    $this->app->instance(AIServiceInterface::class, $aiMock);

    $response = $this->postJson(route('patient-portal.chat.send', $token), [
        'message' => 'عايز أزود جرعة الدواء لـ 3 مرات في اليوم لأن الوجع مش بيروح',
    ]);

    $response->assertSuccessful();
    $response->assertJson([
        'escalated' => true,
    ]);

    // Check notification created
    $this->assertDatabaseHas('doctor_notifications', [
        'doctor_id' => $this->doctor->id,
        'type' => 'ai_escalation',
    ]);
});

it('allows doctors to reply to escalated conversations', function () {
    $this->actingAs($this->doctor);

    $followUp = FollowUp::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    $conversation = AiConversation::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'session_id' => 'test-session',
        'context' => 'patient_portal',
        'messages' => [['role' => 'user', 'content' => 'كيف حالك؟']],
        'escalated_to_human' => true,
        'follow_up_id' => $followUp->id,
        'resolved' => false,
        'started_at' => now(),
    ]);

    $response = $this->post(route('ai-conversations.doctor-reply', $conversation), [
        'reply' => 'أهلاً بك، لقد راجعت حالتك ويرجى الاستمرار على نفس الجرعة.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $conversation->refresh();
    expect($conversation->doctor_replied)->toBeTrue();
    expect($conversation->resolved)->toBeTrue();
    expect($conversation->messages)->toHaveCount(2);
    expect($conversation->messages[1]['role'])->toBe('doctor');
});

it('sends automated post-visit follow-up message with portal link', function () {
    $this->doctor->update([
        'whatsapp_phone_number_id' => '1088746080990893',
        'whatsapp_access_token' => 'test_access_token',
    ]);

    Http::fake([
        'graph.facebook.com/*' => Http::response([
            'messaging_product' => 'whatsapp',
            'contacts' => [['input' => '201150629726', 'wa_id' => '201150629726']],
            'messages' => [['id' => 'wamid.HBgL...']],
        ], 200),
    ]);

    // Create completed appointment
    $appointment = Appointment::factory()->create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'status' => 'completed',
        'diagnosis' => 'نزلة برد شديدة',
    ]);

    // Create follow-up
    $followUp = FollowUp::factory()->create([
        'appointment_id' => $appointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'type' => 'post_visit_checkin',
        'status' => 'pending',
        'portal_chat_enabled' => true,
    ]);

    // Mock AI service
    $aiMock = Mockery::mock(AIServiceInterface::class);
    $aiMock->shouldReceive('chat')
        ->once()
        ->andReturn('مرحبا بك يا أحمد، كيف حال نزلة البرد؟ تفضل بزيارة البوابة: {portal_link}');

    $this->app->instance(AIServiceInterface::class, $aiMock);

    // Run job
    $job = new SendPostVisitFollowUpJob($followUp);
    $job->handle($aiMock);

    $followUp->refresh();
    expect($followUp->status)->toBe('sent');
    expect($followUp->message_sent)->toContain('مرحبا بك يا أحمد');
    expect($followUp->message_sent)->toContain($this->patient->portal_token);
});

it('allows doctor to store and update radiology with doctor_note', function () {
    Storage::fake('local');
    $this->actingAs($this->doctor);

    // 1. Test create/store
    $file = UploadedFile::fake()->image('chest.png');
    $storeData = [
        'type' => 'xray',
        'title' => 'أشعة صدر',
        'body_part' => 'الصدر',
        'radiology_date' => date('Y-m-d'),
        'status' => 'normal',
        'doctor_note' => 'الرئتان سليمتان تماماً ولا يوجد أي التهاب.',
        'files' => [$file],
    ];

    $response = $this->post(route('radiologies.store', $this->patient), $storeData);
    $response->assertRedirect();

    $this->assertDatabaseHas('radiologies', [
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'doctor_note' => 'الرئتان سليمتان تماماً ولا يوجد أي التهاب.',
    ]);

    // Get the created radiology
    $radiology = Radiology::where('patient_id', $this->patient->id)->first();

    // 2. Test update
    $updateData = [
        'type' => 'xray',
        'title' => 'أشعة صدر معدلة',
        'body_part' => 'الصدر',
        'radiology_date' => date('Y-m-d'),
        'status' => 'normal',
        'doctor_note' => 'تم مراجعة الأشعة مرة أخرى وهي سليمة.',
    ];

    $response = $this->put(route('radiologies.update', $radiology), $updateData);
    $response->assertRedirect();

    $this->assertDatabaseHas('radiologies', [
        'id' => $radiology->id,
        'doctor_note' => 'تم مراجعة الأشعة مرة أخرى وهي سليمة.',
    ]);
});

it('displays doctor_note in patient portal', function () {
    $token = $this->tokenService->generateToken($this->patient);

    $radiology = Radiology::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'title' => 'أشعة ركبة',
        'doctor_note' => 'هذه الأشعة طبيعية تماماً يا بطل',
    ]);

    $response = $this->get(route('patient-portal.show', $token));
    $response->assertSuccessful();
    $response->assertSee('أشعة ركبة');
    $response->assertSee('هذه الأشعة طبيعية تماماً يا بطل');
});

it('shows doctor reply in chat history even after conversation is resolved', function () {
    $token = $this->tokenService->generateToken($this->patient);

    $followUp = FollowUp::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'sent',
        'portal_chat_enabled' => true,
    ]);

    // Create an older, resolved conversation with a doctor reply
    $resolvedConversation = AiConversation::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'session_id' => 'resolved-session',
        'context' => 'patient_portal',
        'messages' => [
            ['role' => 'user', 'content' => 'أنا حاسس بوجع', 'timestamp' => now()->subHour()->toISOString()],
            ['role' => 'assistant', 'content' => 'هحول للدكتور', 'timestamp' => now()->subHour()->toISOString()],
            ['role' => 'doctor', 'content' => 'استمر على الدواء واتواصل معايا لو الوجع زاد', 'timestamp' => now()->subMinutes(30)->toISOString()],
        ],
        'escalated_to_human' => true,
        'doctor_replied' => true,
        'resolved' => true,
        'follow_up_id' => $followUp->id,
        'started_at' => now()->subHour(),
    ]);

    // Create a newer, active conversation (as would happen after doctor resolved the old one)
    $activeConversation = AiConversation::create([
        'doctor_id' => $this->doctor->id,
        'patient_id' => $this->patient->id,
        'session_id' => 'active-session',
        'context' => 'patient_portal',
        'messages' => [
            ['role' => 'user', 'content' => 'شكراً دكتور', 'timestamp' => now()->toISOString()],
            ['role' => 'assistant', 'content' => 'العفو! لو محتاج أي حاجة أنا هنا.', 'timestamp' => now()->toISOString()],
        ],
        'escalated_to_human' => false,
        'doctor_replied' => false,
        'resolved' => false,
        'follow_up_id' => $followUp->id,
        'started_at' => now(),
    ]);

    // Load chat history — should include messages from BOTH conversations
    $response = $this->getJson(route('patient-portal.chat.history', $token));
    $response->assertSuccessful();

    $messages = $response->json('messages');

    // Should have 5 messages total (3 from resolved + 2 from active)
    expect($messages)->toHaveCount(5);

    // The doctor's reply from the resolved conversation must be present
    $doctorMessages = collect($messages)->where('role', 'doctor');
    expect($doctorMessages)->toHaveCount(1);
    expect($doctorMessages->first()['content'])->toBe('استمر على الدواء واتواصل معايا لو الوجع زاد');
});

it('renders printable medical file pdf report with valid token', function () {
    $token = $this->tokenService->generateToken($this->patient);

    $appointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'diagnosis' => 'نزلة معوية حادة',
        'doctor_notes' => 'شرب سوائل كثيرة والراحة التامة',
        'status' => 'completed',
    ]);

    $response = $this->get(route('patient-portal.print-pdf', $token));
    $response->assertSuccessful();
    $response->assertSee($this->patient->name);
    $response->assertSee('نزلة معوية حادة');
    $response->assertSee('تقرير السجل الطبي الشامل للمريض');
    $response->assertSee('طباعة / حفظ كـ PDF');
});
