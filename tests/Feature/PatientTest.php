<?php

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
});

it('lists patients', function () {
    Patient::factory()->count(3)->create(['doctor_id' => $this->doctor->id]);

    $this->get(route('patients.index'))
        ->assertSuccessful()
        ->assertSee(Patient::first()->name);
});

it('shows create patient form', function () {
    $this->get(route('patients.create'))->assertSuccessful();
});

it('creates a new patient', function () {
    $patientData = [
        'name' => 'مريض اختبار',
        'phone' => '01012345678',
        'age' => 30,
        'gender' => 'male',
        'blood_type' => 'A+',
        'address' => 'شارع التحرير، ميدان التحرير، القاهرة',
    ];

    $response = $this->post(route('patients.store'), $patientData);

    $patient = Patient::where('phone', '01012345678')->first();
    $response->assertRedirect(route('appointments.create', ['patient_id' => $patient->id]));

    $this->assertDatabaseHas('patients', [
        'name' => 'مريض اختبار',
        'doctor_id' => $this->doctor->id,
        'address' => 'شارع التحرير، ميدان التحرير، القاهرة',
    ]);
});

it('creates a new patient with rich medical info and normalizes array fields', function () {
    $patientData = [
        'name' => 'مريض طبي غني',
        'phone' => '01011112222',
        'age' => 28,
        'gender' => 'female',
        'blood_type' => 'O-',
        'address' => 'مصر الجديدة، القاهرة',
        'medical_info' => [
            'smoking_status' => 'never',
            'exercise_frequency' => 'active',
            'allergies' => ['بنسلين، حساسية فراولة, لاكتوز'],
            'current_medications' => ['أسبرين, بنادول'],
            'previous_surgeries' => ['زائدة دودية'],
            'dental_history' => ['restorations', 'whitening'],
            'nutrition_goal' => 'lose_weight',
            'nutrition_dietary_restrictions' => ['كيتو، صيام متقطع'],
            'nutrition_food_allergies' => ['المكسرات'],
        ],
    ];

    $response = $this->post(route('patients.store'), $patientData);

    $patient = Patient::where('phone', '01011112222')->first();
    expect($patient)->not->toBeNull();

    $medicalInfo = $patient->medicalInfo;
    expect($medicalInfo)->not->toBeNull();

    // Check normalization works (split comma-separated strings inside arrays into multiple elements)
    expect($medicalInfo->allergies)->toBe(['بنسلين', 'حساسية فراولة', 'لاكتوز']);
    expect($medicalInfo->current_medications)->toBe(['أسبرين', 'بنادول']);
    expect($medicalInfo->previous_surgeries)->toBe(['زائدة دودية']);
    expect($medicalInfo->dental_history)->toBe(['restorations', 'whitening']);
    expect($medicalInfo->nutrition_goal)->toBe('lose_weight');
    expect($medicalInfo->nutrition_dietary_restrictions)->toBe(['كيتو', 'صيام متقطع']);
    expect($medicalInfo->nutrition_food_allergies)->toBe(['المكسرات']);
});

it('shows patient details', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->get(route('patients.show', $patient))
        ->assertSuccessful()
        ->assertSee($patient->name);
});

it('updates a patient', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->put(route('patients.update', $patient), [
        'name' => 'اسم محدث',
        'phone' => $patient->phone,
        'address' => 'شارع النصر، الإسكندرية',
    ])->assertRedirect(route('patients.show', $patient));

    expect($patient->fresh()->name)->toBe('اسم محدث');
});

it('deletes a patient', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->delete(route('patients.destroy', $patient))
        ->assertRedirect(route('patients.index'));

    expect(Patient::find($patient->id))->toBeNull();
});

it('prevents accessing another doctors patient', function () {
    $otherDoctor = Doctor::factory()->create();
    $patient = Patient::factory()->create(['doctor_id' => $otherDoctor->id]);

    $this->get(route('patients.show', $patient))->assertNotFound();
});

it('flags a patient', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->post(route('patients.flag', $patient), ['reason' => 'متابعة حرجة'])
        ->assertSessionHas('success');

    expect($patient->fresh()->is_flagged)->toBeTrue();
});

it('unflags a patient', function () {
    $patient = Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'is_flagged' => true,
        'flag_reason' => 'سبب اختبار',
    ]);

    $this->post(route('patients.unflag', $patient))
        ->assertSessionHas('success');

    expect($patient->fresh()->is_flagged)->toBeFalse();
});

it('searches patients by name', function () {
    Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'أحمد محمد',
    ]);
    Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'علي حسن',
    ]);

    $this->get(route('patients.index', ['search' => 'أحمد']))
        ->assertSuccessful()
        ->assertSee('أحمد محمد')
        ->assertDontSee('علي حسن');
});

it('exports patients to CSV', function () {
    Patient::factory()->count(2)->create(['doctor_id' => $this->doctor->id]);

    $response = $this->get(route('patients.export-csv'))
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    $content = $response->streamedContent();
    expect($content)->toContain('الاسم')
        ->toContain('الهاتف')
        ->toContain(Patient::first()->name);
});

it('exports patients to pdf view', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->get(route('patients.export-pdf'))
        ->assertSuccessful()
        ->assertViewIs('patients.export-pdf')
        ->assertSee($patient->name);
});

it('restores an archived patient', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $patient->delete();

    $this->post(route('patients.restore', $patient->id))
        ->assertRedirect(route('patients.index', ['filter' => 'archived']));

    expect(Patient::find($patient->id))->not->toBeNull();
});

it('force deletes an archived patient', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $patient->delete();

    $this->delete(route('patients.force-delete', $patient->id))
        ->assertRedirect(route('patients.index', ['filter' => 'archived']));

    expect(Patient::withTrashed()->find($patient->id))->toBeNull();
});

it('filters patients list by archived status', function () {
    $activePatient = Patient::factory()->create(['doctor_id' => $this->doctor->id, 'name' => 'سليم النشط']);
    $archivedPatient = Patient::factory()->create(['doctor_id' => $this->doctor->id, 'name' => 'خالد المحذوف']);
    $archivedPatient->delete();

    // Default active filter
    $this->get(route('patients.index'))
        ->assertSuccessful()
        ->assertSee('سليم النشط')
        ->assertDontSee('خالد المحذوف');

    // Archived filter
    $this->get(route('patients.index', ['filter' => 'archived']))
        ->assertSuccessful()
        ->assertSee('خالد المحذوف')
        ->assertDontSee('سليم النشط');

    // All filter
    $this->get(route('patients.index', ['filter' => 'all']))
        ->assertSuccessful()
        ->assertSee('سليم النشط')
        ->assertDontSee('خالد المحذوف');
});

it('creates a new patient quickly via quick-store endpoint', function () {
    $patientData = [
        'name' => 'سليم السريع',
        'phone' => '01299999999',
        'address' => 'العنوان السريع بالتفصيل',
        'age' => 45,
        'gender' => 'male',
    ];

    $this->postJson(route('patients.quick-store'), $patientData)
        ->assertSuccessful()
        ->assertJson([
            'success' => true,
            'patient' => [
                'name' => 'سليم السريع',
                'phone' => '01299999999',
            ],
        ]);

    $this->assertDatabaseHas('patients', [
        'name' => 'سليم السريع',
        'phone' => '01299999999',
        'address' => 'العنوان السريع بالتفصيل',
        'doctor_id' => $this->doctor->id,
        'age' => 45,
        'gender' => 'male',
    ]);
});

it('fails to quick-store patient if address is missing', function () {
    $patientData = [
        'name' => 'سليم السريع',
        'phone' => '01299999999',
        'age' => 45,
        'gender' => 'male',
    ];

    $this->postJson(route('patients.quick-store'), $patientData)
        ->assertStatus(422)
        ->assertJsonValidationErrors(['address']);
});

it('filters patients list by today status showing newest first', function () {
    // Create a patient created yesterday
    Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'مريض قديم',
        'created_at' => now()->subDay(),
    ]);

    // Create two patients created today with different times to check ordering
    Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'مريض اليوم الأول',
        'created_at' => now()->subMinutes(10),
    ]);

    Patient::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'مريض اليوم الأحدث',
        'created_at' => now()->subMinutes(1),
    ]);

    $response = $this->get(route('patients.index', ['filter' => 'today']))
        ->assertSuccessful()
        ->assertSee('مريض اليوم الأحدث')
        ->assertSee('مريض اليوم الأول')
        ->assertDontSee('مريض قديم');

    // Verify ordering: newest patient should appear before the older today patient in the response html
    $content = $response->getContent();
    $pos1 = strpos($content, 'مريض اليوم الأول');
    $pos2 = strpos($content, 'مريض اليوم الأحدث');

    expect($pos2)->toBeLessThan($pos1);
});

it('paginates patients list by 9', function () {
    // Create 15 patients
    Patient::factory()->count(15)->create(['doctor_id' => $this->doctor->id]);

    $response = $this->get(route('patients.index'))
        ->assertSuccessful();

    $patients = $response->viewData('patients');
    expect($patients->count())->toBe(9);
    expect($patients->total())->toBe(15);
});

it('returns table partial via ajax request', function () {
    Patient::factory()->create(['doctor_id' => $this->doctor->id, 'name' => 'سليم النشط']);

    $this->get(route('patients.index'), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertSuccessful()
        ->assertSee('سليم النشط')
        ->assertDontSee('nav-dashboard');
});

it('generates smart alerts from both conditions and medical info', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    // Create a chronic disease via conditions relation
    $patient->conditions()->create([
        'type' => 'chronic_disease',
        'value' => 'السكر',
    ]);

    // Create a dangerous allergy via medicalInfo relation
    $patient->medicalInfo()->create([
        'allergies' => ['بنسلين'],
        'last_updated_by' => $this->doctor->id,
    ]);

    // Retrieve alerts (should merge both and trigger critical 🔴 alert)
    $alerts = $patient->fresh(['conditions', 'medicalInfo'])->smart_alerts;

    $criticalAlert = collect($alerts)->firstWhere('level', 'critical');
    expect($criticalAlert)->not->toBeNull();
    expect($criticalAlert['icon'])->toBe('🔴');
});

it('generates emergency smart alerts for patients with active emergency appointments', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    // Create an emergency appointment today
    $patient->appointments()->create([
        'doctor_id' => $this->doctor->id,
        'appointment_date' => now()->format('Y-m-d'),
        'appointment_time' => '12:00',
        'type' => 'emergency',
        'status' => 'scheduled',
    ]);

    // Retrieve alerts (should trigger emergency 🚨 alert)
    $alerts = $patient->fresh(['appointments'])->smart_alerts;

    $emergencyAlert = collect($alerts)->firstWhere('icon', '🚨');
    expect($emergencyAlert)->not->toBeNull();
    expect($emergencyAlert['level'])->toBe('critical');
});

it('merges chronic diseases and allergies from conditions and medical info relations', function () {
    $patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);

    // Create conditions
    $patient->conditions()->create([
        'type' => 'chronic_disease',
        'value' => 'السكر',
    ]);
    $patient->conditions()->create([
        'type' => 'allergy',
        'value' => 'بنسلين',
    ]);

    // Create medicalInfo
    $patient->medicalInfo()->create([
        'chronic_diseases' => ['أمراض القلب'],
        'allergies' => ['أسبرين'],
        'last_updated_by' => $this->doctor->id,
    ]);

    $patient = $patient->fresh(['conditions', 'medicalInfo']);

    expect($patient->all_chronic_diseases)->toContain('السكر', 'أمراض القلب')
        ->and($patient->all_allergies)->toContain('بنسلين', 'أسبرين');
});

it('quick stores a patient with referred_by_doctor', function () {
    $data = [
        'name' => 'مريض سريع',
        'phone' => '01234567890',
        'address' => 'القاهرة، مصر',
        'referred_by_doctor' => 'د. حسام الدين',
    ];

    $response = $this->postJson(route('patients.quick-store'), $data);

    $response->assertSuccessful()
        ->assertJson(['success' => true]);

    $this->assertDatabaseHas('patients', [
        'name' => 'مريض سريع',
        'phone' => '01234567890',
        'referred_by_doctor' => 'د. حسام الدين',
    ]);
});
