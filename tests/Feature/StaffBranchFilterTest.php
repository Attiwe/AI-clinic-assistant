<?php

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\StaffMember;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create([
        'subscription_plan' => 'pro',
    ]);

    $this->branch1 = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'الفرع الأول',
        'is_default' => true,
    ]);

    $this->branch2 = Branch::factory()->create([
        'doctor_id' => $this->doctor->id,
        'name' => 'الفرع الثاني',
    ]);

    // Staff in branch 1
    $this->staffBranch1 = StaffMember::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch1->id,
        'name' => 'موظف الفرع الأول',
    ]);

    // Staff in branch 2
    $this->staffBranch2 = StaffMember::factory()->create([
        'doctor_id' => $this->doctor->id,
        'branch_id' => $this->branch2->id,
        'name' => 'موظف الفرع الثاني',
    ]);

    $this->actingAs($this->doctor);
});

it('shows only staff from the current branch by default', function () {
    session(['current_branch_id' => $this->branch1->id]);

    $response = $this->get(route('staff.index'));

    $response->assertStatus(200);
    $response->assertSee('موظف الفرع الأول');
    $response->assertDontSee('موظف الفرع الثاني');
});

it('shows staff from a specific branch when filtered', function () {
    session(['current_branch_id' => $this->branch1->id]);

    $response = $this->get(route('staff.index', ['branch_id' => $this->branch2->id]));

    $response->assertStatus(200);
    $response->assertSee('موظف الفرع الثاني');
    $response->assertDontSee('موظف الفرع الأول');
});

it('shows all staff when "all" branch filter is selected', function () {
    session(['current_branch_id' => $this->branch1->id]);

    $response = $this->get(route('staff.index', ['branch_id' => 'all']));

    $response->assertStatus(200);
    $response->assertSee('موظف الفرع الأول');
    $response->assertSee('موظف الفرع الثاني');
});
