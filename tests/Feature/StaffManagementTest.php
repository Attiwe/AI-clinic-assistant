<?php

use App\Enums\StaffPermission;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\StaffMember;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

// ─────────────────────────────────────────────────────────────
// Helpers
// ─────────────────────────────────────────────────────────────

function createDoctorWithBranch(): array
{
    $doctor = Doctor::factory()->create([
        'subscription_plan' => 'pro',
        'is_active' => true,
    ]);
    $branch = Branch::factory()->create([
        'doctor_id' => $doctor->id,
        'is_active' => true,
        'is_default' => true,
    ]);

    return [$doctor, $branch];
}

// ─────────────────────────────────────────────────────────────
// StaffPermission Enum
// ─────────────────────────────────────────────────────────────

describe('StaffPermission enum', function () {
    it('has a label for every permission', function () {
        foreach (StaffPermission::cases() as $permission) {
            expect($permission->label())->toBeString()->not->toBeEmpty();
        }
    });

    it('groups all permissions into named groups', function () {
        $groups = StaffPermission::grouped();

        expect($groups)->toBeArray()->not->toBeEmpty();

        foreach ($groups as $groupName => $group) {
            expect($groupName)->toBeString();
            expect($group['icon'])->toBeString();
            expect($group['permissions'])->toBeArray()->not->toBeEmpty();
        }
    });

    it('returns empty array for unknown role template', function () {
        expect(StaffPermission::roleTemplate('unknown_role'))->toBe([]);
    });
});

// ─────────────────────────────────────────────────────────────
// StaffMember Model
// ─────────────────────────────────────────────────────────────

describe('StaffMember model', function () {
    it('checks a single permission correctly', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'permissions' => [StaffPermission::PatientsView->value],
        ]);

        expect($staff->hasPermission(StaffPermission::PatientsView->value))->toBeTrue();
        expect($staff->hasPermission(StaffPermission::AccountingManage->value))->toBeFalse();
    });

    it('checks any permission correctly', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'permissions' => [StaffPermission::PatientsView->value],
        ]);

        expect($staff->hasAnyPermission([
            StaffPermission::AccountingManage->value,
            StaffPermission::PatientsView->value,
        ]))->toBeTrue();

        expect($staff->hasAnyPermission([
            StaffPermission::AccountingManage->value,
            StaffPermission::ExpensesManage->value,
        ]))->toBeFalse();
    });

    it('belongs to the correct doctor and branch', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
        ]);

        expect($staff->doctor->id)->toBe($doctor->id);
        expect($staff->branch->id)->toBe($branch->id);
    });
});

// ─────────────────────────────────────────────────────────────
// Staff CRUD — Doctor Access
// ─────────────────────────────────────────────────────────────

describe('Doctor manages staff', function () {
    it('can view the staff index page', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        actingAs($doctor)
            ->get(route('staff.index'))
            ->assertOk()
            ->assertSee('إدارة الموظفين');
    });

    it('can view the create staff form', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        actingAs($doctor)
            ->get(route('staff.create'))
            ->assertOk()
            ->assertSee('إضافة موظف');
    });

    it('can create a staff member with custom permissions', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        actingAs($doctor)
            ->post(route('staff.store'), [
                'name' => 'علي أحمد',
                'email' => 'ali@clinic.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'branch_id' => $branch->id,
                'role_template' => 'custom',
                'permissions' => [
                    StaffPermission::PatientsView->value,
                    StaffPermission::AccountingView->value,
                ],
            ])
            ->assertRedirect(route('staff.index'));

        $staff = StaffMember::where('email', 'ali@clinic.com')->first();
        expect($staff->hasPermission(StaffPermission::PatientsView->value))->toBeTrue();
        expect($staff->hasPermission(StaffPermission::AccountingView->value))->toBeTrue();
        expect($staff->hasPermission(StaffPermission::AppointmentsCreate->value))->toBeFalse();
    });

    it('cannot create staff member for another doctor\'s branch', function () {
        [$doctor, $branch] = createDoctorWithBranch();
        [$otherDoctor, $otherBranch] = createDoctorWithBranch();

        actingAs($doctor)
            ->post(route('staff.store'), [
                'name' => 'Test Staff',
                'email' => 'test@clinic.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'branch_id' => $otherBranch->id, // Branch of another doctor
                'role_template' => 'custom',
                'permissions' => [],
            ])
            ->assertStatus(404);
    });

    it('can edit a staff member', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
        ]);

        actingAs($doctor)
            ->get(route('staff.edit', $staff))
            ->assertOk()
            ->assertSee($staff->name);
    });

    it('can update a staff member\'s permissions', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'permissions' => [
                StaffPermission::AppointmentsView->value,
                StaffPermission::AppointmentsCreate->value,
                StaffPermission::PatientsView->value,
            ],
        ]);

        actingAs($doctor)
            ->put(route('staff.update', $staff), [
                'name' => $staff->name,
                'email' => $staff->email,
                'branch_id' => $branch->id,
                'role_template' => 'custom',
                'permissions' => [StaffPermission::PatientsView->value],
            ])
            ->assertRedirect(route('staff.index'));

        $staff->refresh();
        expect($staff->hasPermission(StaffPermission::PatientsView->value))->toBeTrue();
        expect($staff->hasPermission(StaffPermission::AppointmentsCreate->value))->toBeFalse();
    });

    it('can toggle staff member active status', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);

        actingAs($doctor)
            ->post(route('staff.toggle', $staff))
            ->assertRedirect();

        expect($staff->fresh()->is_active)->toBeFalse();

        actingAs($doctor)
            ->post(route('staff.toggle', $staff))
            ->assertRedirect();

        expect($staff->fresh()->is_active)->toBeTrue();
    });

    it('can delete a staff member', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
        ]);

        actingAs($doctor)
            ->delete(route('staff.destroy', $staff))
            ->assertRedirect(route('staff.index'));

        assertDatabaseMissing('staff_members', ['id' => $staff->id, 'deleted_at' => null]);
    });

    it('cannot access another doctor\'s staff member', function () {
        [$doctor, $branch] = createDoctorWithBranch();
        [$otherDoctor, $otherBranch] = createDoctorWithBranch();

        $otherStaff = StaffMember::factory()->create([
            'doctor_id' => $otherDoctor->id,
            'branch_id' => $otherBranch->id,
        ]);

        actingAs($doctor)
            ->get(route('staff.edit', $otherStaff))
            ->assertForbidden();
    });
});

// ─────────────────────────────────────────────────────────────
// Staff Login
// ─────────────────────────────────────────────────────────────

describe('Staff login', function () {
    it('shows the login page', function () {
        get(route('login'))
            ->assertOk()
            ->assertSee('تسجيل الدخول');
    });

    it('can login with valid credentials', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'email' => 'staff@test.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        post(route('login'), [
            'email' => 'staff@test.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    });

    it('can access the dashboard after logging in', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        $staff = StaffMember::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'email' => 'staff@test.com',
            'password' => bcrypt('password'),
            'is_active' => true,
            'permissions' => [StaffPermission::DashboardView->value],
        ]);

        actingAs($staff, 'staff')
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($staff->name);
    });

    it('cannot login with invalid credentials', function () {
        post(route('login'), [
            'email' => 'nobody@test.com',
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors('email');
    });

    it('cannot login when inactive', function () {
        [$doctor, $branch] = createDoctorWithBranch();

        StaffMember::factory()->inactive()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'email' => 'inactive@test.com',
            'password' => bcrypt('password'),
        ]);

        post(route('login'), [
            'email' => 'inactive@test.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    });
});

// ─────────────────────────────────────────────────────────────
// Unauthenticated Access
// ─────────────────────────────────────────────────────────────

describe('Unauthenticated access blocked', function () {
    it('redirects guests from staff management pages', function () {
        get(route('staff.index'))->assertRedirect(route('login'));
        get(route('staff.create'))->assertRedirect(route('login'));
    });
});
