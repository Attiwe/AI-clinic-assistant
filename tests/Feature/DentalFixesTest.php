<?php

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\DentalTooth;
use App\Models\DentalToothHistory;
use App\Models\Doctor;
use App\Models\OrthodonticCase;
use App\Models\OrthodonticPayment;
use App\Models\OrthodonticPhoto;
use App\Models\Patient;
use App\Models\Transaction;
use App\Support\CurrentBranch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->actingAs($this->doctor);
    $this->branch = Branch::factory()->create(['doctor_id' => $this->doctor->id, 'specialty' => 'dental']);
    app(CurrentBranch::class)->set($this->branch->id);
    $this->patient = Patient::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->case = OrthodonticCase::factory()->create([
        'doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id,
        'branch_id' => $this->branch->id, 'status' => 'active', 'total_amount' => 3000, 'paid_amount' => 0,
    ]);
});

function schedule($test): void
{
    $test->post(route('ortho.cases.generate-installments', $test->case), ['installment_amount' => 1000, 'start_date' => now()->toDateString()]);
}

it('renders the dental workspace with patient directory and overview metrics', function () {
    $response = $this->get(route('dental.index'));

    $response->assertOk()
        ->assertViewIs('dental.index')
        ->assertSee($this->patient->name)
        ->assertViewHas('stats', fn (array $stats) => $stats['patients'] === 1
            && $stats['active_orthodontic_cases'] === 1
            && $stats['teeth'] === 0);
});

it('opens the dedicated dental tab from a patient profile link', function () {
    $this->get(route('patients.show', ['patient' => $this->patient, 'tab' => 'dental']))
        ->assertOk()
        ->assertSee('ملف الأسنان')
        ->assertSee('خريطة الأسنان التفاعلية');
});

it('records the down payment in accounting', function () {
    $this->post(route('ortho.cases.store'), [
        'patient_id' => $this->patient->id, 'brace_type' => 'metal', 'status' => 'active',
        'start_date' => now()->toDateString(), 'estimated_duration_months' => 12,
        'total_amount' => 5000, 'paid_amount' => 500,
    ])->assertSessionHasNoErrors();

    expect((float) Transaction::sum('amount'))->toBe(500.0);
});

it('pays an installment only once', function () {
    schedule($this);
    $installment = $this->case->payments()->pending()->first();
    $data = ['payment_date' => now()->toDateString(), 'payment_method' => 'cash'];

    $this->post(route('ortho.payments.pay', [$this->case, $installment]), $data);
    $this->post(route('ortho.payments.pay', [$this->case, $installment]), $data)->assertSessionHasErrors('payment');

    expect(Transaction::count())->toBe(1);
});

it('shrinks the schedule after a manual payment', function () {
    schedule($this);

    $this->post(route('ortho.payments.store', $this->case), ['amount' => 1500, 'payment_date' => now()->toDateString(), 'payment_method' => 'cash']);

    expect($this->case->payments()->pending()->orderBy('due_date')->pluck('amount')->map(fn ($a) => (float) $a)->all())->toBe([500.0, 1000.0]);
});

it('refuses a total below the collected amount', function () {
    $this->post(route('ortho.payments.store', $this->case), ['amount' => 2000, 'payment_date' => now()->toDateString(), 'payment_method' => 'cash']);

    $this->put(route('ortho.cases.update', $this->case), [
        'brace_type' => 'metal', 'status' => 'active', 'start_date' => now()->toDateString(),
        'estimated_duration_months' => 12, 'total_amount' => 1000,
    ])->assertSessionHasErrors('total_amount');
});

it('cancels unpaid installments when a case is deleted', function () {
    schedule($this);
    $this->delete(route('ortho.cases.destroy', $this->case));

    expect(OrthodonticPayment::count())->toBe(0);
});

it('serves photos privately to the owner only', function () {
    Storage::fake('local');
    $this->post(route('ortho.photos.store', $this->case), [
        'photo' => UploadedFile::fake()->image('a.jpg'), 'photo_type' => 'xray',
        'description' => null, 'taken_at' => now()->toDateString(),
    ]);
    $url = OrthodonticPhoto::first()->photo_url;

    $this->get($url)->assertOk();
    $this->actingAs(Doctor::factory()->create());
    expect($this->get($url)->status())->toBeIn([403, 404]);
    auth()->logout();
    $this->get($url)->assertRedirect();
});

it('keeps tooth history including resets and accepts primary teeth', function () {
    $this->post(route('dental.teeth.upsert', $this->patient), ['tooth_number' => 33, 'condition' => 'caries'])->assertSessionHasNoErrors();
    $this->post(route('dental.teeth.reset', $this->patient), ['tooth_number' => 33]);

    expect(DentalTooth::count())->toBe(0)
        ->and(DentalToothHistory::pluck('action')->all())->toBe(['saved', 'reset']);
    $this->get(route('dental.chart', $this->patient))->assertOk()->assertSee('السن 55');
});

it('books the next orthodontic session', function () {
    Event::fake();
    $this->post(route('ortho.sessions.store', $this->case), [
        'session_date' => now()->toDateString(),
        'next_appointment_date' => now()->addWeek()->toDateString(),
        'next_appointment_time' => '15:00',
    ])->assertSessionHasNoErrors();

    expect(Appointment::where('patient_id', $this->patient->id)->count())->toBe(1);
});
