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
    ];

    $this->post(route('patients.store'), $patientData)
        ->assertRedirect(route('patients.index'));

    $this->assertDatabaseHas('patients', [
        'name' => 'مريض اختبار',
        'doctor_id' => $this->doctor->id,
    ]);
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
        ->assertSee('خالد المحذوف');
});

it('creates a new patient quickly via quick-store endpoint', function () {
    $patientData = [
        'name' => 'سليم السريع',
        'phone' => '01299999999',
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
        'doctor_id' => $this->doctor->id,
        'age' => 45,
        'gender' => 'male',
    ]);
});
