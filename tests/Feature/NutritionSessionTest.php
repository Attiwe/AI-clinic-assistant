<?php

use App\Models\Doctor;
use App\Models\NutritionSession;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
});

it('shows nutrition sessions index', function () {
    NutritionSession::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'session_number' => 1,
        'session_date' => now()->format('Y-m-d'),
        'weight' => 80.0,
        'height' => 180.0,
        'bmi' => 24.69,
    ]);

    $this->get(route('nutrition.sessions.index', $this->patient))
        ->assertSuccessful()
        ->assertSee('متابعة تغذية - زيارة رقم 1')
        ->assertSee('80 كجم');
});

it('shows create nutrition session form', function () {
    $this->get(route('nutrition.sessions.create', $this->patient))
        ->assertSuccessful()
        ->assertSee('تسجيل زيارة تغذية ونظام غذائي');
});

it('creates a new nutrition session and auto calculates bmi', function () {
    $sessionData = [
        'session_date' => now()->format('Y-m-d'),
        'weight' => 90.0,
        'height' => 180.0,
        'calories' => 2000,
        'carbs_grams' => 200,
        'protein_grams' => 150,
        'fat_grams' => 60,
        'meal_breakfast' => 'بيض وجبن',
        'meal_lunch' => 'دجاج وأرز',
        'meal_dinner' => 'زبادي وتفاح',
    ];

    $response = $this->post(route('nutrition.sessions.store', $this->patient), $sessionData);

    $session = NutritionSession::where('patient_id', $this->patient->id)->first();
    expect($session)->not->toBeNull();
    expect($session->bmi)->toBe(27.78); // 90 / (1.8 * 1.8) = 27.78

    $response->assertRedirect(route('nutrition.sessions.show', [$this->patient, $session]));

    $this->assertDatabaseHas('nutrition_sessions', [
        'patient_id' => $this->patient->id,
        'weight' => 90.0,
        'calories' => 2000,
        'meal_breakfast' => 'بيض وجبن',
    ]);
});

it('shows nutrition session details', function () {
    $session = NutritionSession::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'session_number' => 1,
        'session_date' => now()->format('Y-m-d'),
        'weight' => 85.0,
        'height' => 180.0,
        'bmi' => 26.23,
        'meal_breakfast' => 'وجبة فطور مخصصة',
    ]);

    $this->get(route('nutrition.sessions.show', [$this->patient, $session]))
        ->assertSuccessful()
        ->assertSee('وجبة فطور مخصصة')
        ->assertSee('85 كجم')
        ->assertSee('26.2');
});

it('deletes a nutrition session', function () {
    $session = NutritionSession::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'session_number' => 1,
        'session_date' => now()->format('Y-m-d'),
        'weight' => 85.0,
    ]);

    $this->delete(route('nutrition.sessions.destroy', [$this->patient, $session]))
        ->assertRedirect(route('nutrition.sessions.index', $this->patient));

    expect(NutritionSession::find($session->id))->toBeNull();
});

it('prevents another doctor from accessing patients nutrition sessions', function () {
    $otherDoctor = Doctor::factory()->create();
    $otherPatient = Patient::factory()->create(['doctor_id' => $otherDoctor->id]);

    $this->get(route('nutrition.sessions.index', $otherPatient))
        ->assertNotFound();
});

it('sends nutrition plan via whatsapp successfully', function () {
    $this->doctor->update([
        'whatsapp_phone_number_id' => '123456789',
        'whatsapp_access_token' => 'test_token',
    ]);

    // Mock both Graph API calls: media upload and send message
    Http::fake([
        'graph.facebook.com/*/media' => Http::response([
            'id' => 'media_id_123',
        ], 200),
        'graph.facebook.com/*/messages' => Http::response([
            'messaging_product' => 'whatsapp',
            'messages' => [['id' => 'wamid.HBgL...']],
        ], 200),
    ]);

    // Ensure patient has a phone
    $this->patient->update(['phone' => '01012345678']);

    // Generate base64 image payload (representing a small red pixel png)
    $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAUAAAAFCAYAAACNbyblAAAAHElEQVQI12P4//8/w38GIAXDIBKE0DHxgljNBAAO9TXL0Y4OHwAAAABJRU5ErkJggg==';

    $response = $this->postJson(route('nutrition.sessions.send_whatsapp', $this->patient), [
        'image' => $base64Image,
    ]);

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'تم إرسال النظام الغذائي التفصيلي للمريض عبر واتساب بنجاح.',
        ]);
});

it('fails sending whatsapp if credentials are missing', function () {
    $this->patient->update(['phone' => '01012345678']);
    $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAUAAAAFCAYAAACNbyblAAAAHElEQVQI12P4//8/w38GIAXDIBKE0DHxgljNBAAO9TXL0Y4OHwAAAABJRU5ErkJggg==';

    $response = $this->postJson(route('nutrition.sessions.send_whatsapp', $this->patient), [
        'image' => $base64Image,
    ]);

    $response->assertStatus(500)
        ->assertJson([
            'success' => false,
        ]);
});

it('fails sending whatsapp if patient phone is missing', function () {
    $this->doctor->update([
        'whatsapp_phone_number_id' => '123456789',
        'whatsapp_access_token' => 'test_token',
    ]);

    $this->patient->update(['phone' => '']);
    $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAUAAAAFCAYAAACNbyblAAAAHElEQVQI12P4//8/w38GIAXDIBKE0DHxgljNBAAO9TXL0Y4OHwAAAABJRU5ErkJggg==';

    $response = $this->postJson(route('nutrition.sessions.send_whatsapp', $this->patient), [
        'image' => $base64Image,
    ]);

    $response->assertStatus(422)
        ->assertJson([
            'success' => false,
            'message' => 'رقم هاتف المريض غير مسجل.',
        ]);
});

it('caps calculated BMI to 200 to prevent database exceptions on extreme weight/height inputs', function () {
    $sessionData = [
        'session_date' => now()->format('Y-m-d'),
        'weight' => 85.0,
        'height' => 22.0, // This would calculate BMI as 1756.20
    ];

    $response = $this->post(route('nutrition.sessions.store', $this->patient), $sessionData);

    $session = NutritionSession::where('patient_id', $this->patient->id)->first();
    expect($session)->not->toBeNull();
    expect($session->bmi)->toBe(200.0); // Capped at 200.0
});

it('validation fails if user inputs BMI greater than 200', function () {
    $sessionData = [
        'session_date' => now()->format('Y-m-d'),
        'weight' => 85.0,
        'height' => 22.0,
        'bmi' => 250.0, // Explicitly greater than 200
    ];

    $response = $this->post(route('nutrition.sessions.store', $this->patient), $sessionData);
    $response->assertSessionHasErrors(['bmi']);
});
