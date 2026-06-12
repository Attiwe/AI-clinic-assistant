<?php

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use App\Support\CurrentBranch;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ─────────────────────────────────────────────────────────
// Helper: create a doctor and log them in
// ─────────────────────────────────────────────────────────
function loginDoctor(): Doctor
{
    $doctor = Doctor::factory()->create();
    test()->actingAs($doctor);

    return $doctor;
}

// ─────────────────────────────────────────────────────────
// Creating Branches
// ─────────────────────────────────────────────────────────

it('allows a doctor to create a new branch', function () {
    $doctor = loginDoctor();

    $response = $this->post(route('branches.store'), [
        'name' => 'فرع الزمالك',
        'address' => 'شارع النيل',
        'phone' => '0123456789',
        'is_active' => true,
    ]);

    $response->assertRedirect(route('branches.index'));
    $this->assertDatabaseHas('branches', [
        'doctor_id' => $doctor->id,
        'name' => 'فرع الزمالك',
        'specialty' => $doctor->specialty,
    ]);
});

it('requires a name to create a branch', function () {
    loginDoctor();

    $this->post(route('branches.store'), ['name' => ''])
        ->assertSessionHasErrors('name');
});

// ─────────────────────────────────────────────────────────
// Viewing / Listing Branches
// ─────────────────────────────────────────────────────────

it('doctor sees only their own branches on index', function () {
    $doctor = loginDoctor();
    $other = Doctor::factory()->create();

    Branch::factory()->create(['doctor_id' => $doctor->id, 'name' => 'فرعي']);
    Branch::factory()->create(['doctor_id' => $other->id,  'name' => 'فرع الغير']);

    $this->get(route('branches.index'))
        ->assertOk()
        ->assertSee('فرعي')
        ->assertDontSee('فرع الغير');
});

// ─────────────────────────────────────────────────────────
// Switching Branches
// ─────────────────────────────────────────────────────────

it('allows a doctor to switch between their branches', function () {
    $doctor = loginDoctor();
    $branch1 = Branch::factory()->create(['doctor_id' => $doctor->id, 'is_default' => true]);
    $branch2 = Branch::factory()->create(['doctor_id' => $doctor->id]);

    $this->post(route('branches.switch', $branch2))
        ->assertRedirect();

    expect(app(CurrentBranch::class)->id())->toBe($branch2->id);
});

it('prevents a doctor from switching to another doctor\'s branch', function () {
    loginDoctor();
    $otherDoctor = Doctor::factory()->create();
    $otherBranch = Branch::factory()->create(['doctor_id' => $otherDoctor->id]);

    $this->post(route('branches.switch', $otherBranch))
        ->assertForbidden();
});

it('prevents switching to an inactive branch', function () {
    $doctor = loginDoctor();
    $inactive = Branch::factory()->inactive()->create(['doctor_id' => $doctor->id]);

    $this->post(route('branches.switch', $inactive))
        ->assertForbidden();
});

// ─────────────────────────────────────────────────────────
// Data Isolation
// ─────────────────────────────────────────────────────────

it('forCurrentBranch scope returns only patients of the active branch', function () {
    $doctor = loginDoctor();
    $branch1 = Branch::factory()->create(['doctor_id' => $doctor->id]);
    $branch2 = Branch::factory()->create(['doctor_id' => $doctor->id]);

    // Set active branch to branch1
    app(CurrentBranch::class)->set($branch1->id);

    Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch1->id, 'name' => 'مريض الفرع 1']);
    Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch2->id, 'name' => 'مريض الفرع 2']);

    $patients = Patient::forCurrentBranch()->get();

    expect($patients)->toHaveCount(1)
        ->and($patients->first()->name)->toBe('مريض الفرع 1');
});

it('forBranch scope returns patients for a specific branch', function () {
    $doctor = loginDoctor();
    $branch1 = Branch::factory()->create(['doctor_id' => $doctor->id]);
    $branch2 = Branch::factory()->create(['doctor_id' => $doctor->id]);

    Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch1->id]);
    Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch2->id]);

    expect(Patient::forBranch($branch1->id)->count())->toBe(1)
        ->and(Patient::forBranch($branch2->id)->count())->toBe(1);
});

// ─────────────────────────────────────────────────────────
// Unauthorised Access
// ─────────────────────────────────────────────────────────

it('doctor cannot view another doctor\'s branch edit form', function () {
    loginDoctor();
    $otherBranch = Branch::factory()->create();

    $this->get(route('branches.edit', $otherBranch))->assertForbidden();
});

it('doctor cannot update another doctor\'s branch', function () {
    loginDoctor();
    $otherBranch = Branch::factory()->create();

    $this->put(route('branches.update', $otherBranch), ['name' => 'هجوم'])
        ->assertForbidden();
});

it('doctor cannot delete another doctor\'s branch', function () {
    loginDoctor();
    $otherBranch = Branch::factory()->create();

    $this->delete(route('branches.destroy', $otherBranch))->assertForbidden();
});

// ─────────────────────────────────────────────────────────
// Last Branch Guard
// ─────────────────────────────────────────────────────────

it('doctor cannot delete their only branch', function () {
    $doctor = loginDoctor();
    $only = Branch::factory()->create(['doctor_id' => $doctor->id, 'is_default' => true]);

    $this->delete(route('branches.destroy', $only))->assertForbidden();

    $this->assertDatabaseHas('branches', ['id' => $only->id]);
});

it('doctor can delete a branch when they have more than one', function () {
    $doctor = loginDoctor();
    $branch1 = Branch::factory()->create(['doctor_id' => $doctor->id, 'is_default' => true]);
    $branch2 = Branch::factory()->create(['doctor_id' => $doctor->id]);

    app(CurrentBranch::class)->set($branch1->id);

    $this->delete(route('branches.destroy', $branch2))
        ->assertRedirect(route('branches.index'));

    $this->assertSoftDeleted('branches', ['id' => $branch2->id]);
});

// ─────────────────────────────────────────────────────────
// Set Default Branch
// ─────────────────────────────────────────────────────────

it('doctor can set a branch as default', function () {
    $doctor = loginDoctor();
    $branch1 = Branch::factory()->create(['doctor_id' => $doctor->id, 'is_default' => true]);
    $branch2 = Branch::factory()->create(['doctor_id' => $doctor->id, 'is_default' => false]);

    $this->post(route('branches.set-default', $branch2))
        ->assertRedirect(route('branches.index'));

    expect($branch2->fresh()->is_default)->toBeTrue()
        ->and($branch1->fresh()->is_default)->toBeFalse();
});

// ─────────────────────────────────────────────────────────
// CurrentBranch Service
// ─────────────────────────────────────────────────────────

it('CurrentBranch service correctly stores and retrieves branch id', function () {
    $doctor = loginDoctor();
    $branch = Branch::factory()->create(['doctor_id' => $doctor->id]);

    $service = app(CurrentBranch::class);
    $service->set($branch->id);

    expect($service->id())->toBe($branch->id)
        ->and($service->is($branch->id))->toBeTrue()
        ->and($service->branch()->id)->toBe($branch->id);

    $service->clear();
    expect($service->id())->toBeNull();
});

it('current_branch_id() helper returns the active branch id', function () {
    $doctor = loginDoctor();
    $branch = Branch::factory()->create(['doctor_id' => $doctor->id]);

    app(CurrentBranch::class)->set($branch->id);

    expect(current_branch_id())->toBe($branch->id);
});

it('automatically isolates patients globally based on active branch', function () {
    $doctor = loginDoctor();
    $branch1 = Branch::factory()->create(['doctor_id' => $doctor->id]);
    $branch2 = Branch::factory()->create(['doctor_id' => $doctor->id]);

    // Set branch 1 active and create a patient
    app(CurrentBranch::class)->set($branch1->id);
    $patient1 = Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch1->id, 'name' => 'مريض الفرع الأول']);

    // Set branch 2 active and create a patient
    app(CurrentBranch::class)->set($branch2->id);
    $patient2 = Patient::factory()->create(['doctor_id' => $doctor->id, 'branch_id' => $branch2->id, 'name' => 'مريض الفرع الثاني']);

    // When branch 2 is active, we should only see patient 2
    expect(Patient::count())->toBe(1)
        ->and(Patient::first()->name)->toBe('مريض الفرع الثاني');

    // Switch back to branch 1
    app(CurrentBranch::class)->set($branch1->id);
    expect(Patient::count())->toBe(1)
        ->and(Patient::first()->name)->toBe('مريض الفرع الأول');
});
