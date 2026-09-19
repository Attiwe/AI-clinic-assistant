<?php

use App\Enums\StaffPermission;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Radiology;
use App\Models\StaffMember;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

use function Pest\Laravel\actingAs;

function setupStaffTestEnvironment(array $permissions = []): array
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

    $staff = StaffMember::factory()->create([
        'doctor_id' => $doctor->id,
        'branch_id' => $branch->id,
        'permissions' => $permissions,
        'is_active' => true,
    ]);

    return [$doctor, $branch, $staff];
}

describe('Staff Resource Access - Patients', function () {
    it('allows staff with patients.view to see the doctor patients under the branch', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([StaffPermission::PatientsView->value]);

        // Create patients for this doctor and branch
        $patient1 = Patient::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'name' => 'احمد مريض تجريبي',
        ]);

        $patient2 = Patient::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'name' => 'محمود مريض تجريبي',
        ]);

        // Create another doctor's patient
        $otherDoctor = Doctor::factory()->create();
        $otherBranch = Branch::factory()->create(['doctor_id' => $otherDoctor->id]);
        $otherPatient = Patient::factory()->create([
            'doctor_id' => $otherDoctor->id,
            'branch_id' => $otherBranch->id,
            'name' => 'مريض طبيب آخر',
        ]);

        actingAs($staff, 'staff')
            ->get(route('patients.index'))
            ->assertOk()
            ->assertSee('احمد مريض تجريبي')
            ->assertSee('محمود مريض تجريبي')
            ->assertDontSee('مريض طبيب آخر')
            ->assertDontSee('لا توجد نتائج مطابقة');
    });

    it('saves new patient with doctor_id of the clinic when created by staff', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([
            StaffPermission::PatientsView->value,
            StaffPermission::PatientsCreate->value,
        ]);

        $patientData = [
            'name' => 'مريض جديد بواسطة موظف',
            'phone' => '01012345678',
            'gender' => 'male',
            'age' => 30,
            'address' => 'شارع الجمهورية، القاهرة',
        ];

        actingAs($staff, 'staff')
            ->post(route('patients.store'), $patientData)
            ->assertRedirect();

        $patient = Patient::where('phone', '01012345678')->first();
        expect($patient)->not->toBeNull();
        expect($patient->doctor_id)->toBe($doctor->id);
        expect($patient->branch_id)->toBe($branch->id);
    });

    it('forbids staff without patients.view from viewing patient list', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([]);

        actingAs($staff, 'staff')
            ->get(route('patients.index'))
            ->assertForbidden();
    });

    it('forbids staff without patients.create from creating a patient', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([StaffPermission::PatientsView->value]);

        actingAs($staff, 'staff')
            ->post(route('patients.store'), [
                'name' => 'مريض غير مصرح',
                'phone' => '01099999999',
                'address' => 'شارع التحرير',
            ])
            ->assertForbidden();
    });
});

describe('Staff Resource Access - Appointments', function () {
    it('allows staff with appointments.view to view appointments', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([StaffPermission::AppointmentsView->value]);

        $patient = Patient::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
        ]);

        $appointment = Appointment::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient->id,
            'notes' => 'موعد متابعة خاص بالموظف',
        ]);

        actingAs($staff, 'staff')
            ->get(route('appointments.index'))
            ->assertOk()
            ->assertSee($patient->name);
    });

    it('saves new appointment with doctor_id when created by staff', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([
            StaffPermission::AppointmentsView->value,
            StaffPermission::AppointmentsCreate->value,
        ]);

        $patient = Patient::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
        ]);

        $appointmentDate = now()->addDays(2)->format('Y-m-d');
        $appointmentData = [
            'patient_id' => $patient->id,
            'appointment_date' => $appointmentDate,
            'appointment_time' => '10:00',
            'type' => 'first_visit',
            'notes' => 'حجز عبر الاستقبال',
        ];

        $response = actingAs($staff, 'staff')
            ->post(route('appointments.store'), $appointmentData);

        $response->assertSessionHasNoErrors()
            ->assertRedirect();

        $appointment = Appointment::where('patient_id', $patient->id)->first();

        expect($appointment)->not->toBeNull();
        expect($appointment->doctor_id)->toBe($doctor->id);
    });
});

describe('Staff Resource Access - Radiologies', function () {
    it('allows staff with radiologies.view to view radiologies', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([StaffPermission::RadiologiesView->value]);

        $patient = Patient::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
        ]);

        Radiology::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient->id,
            'title' => 'أشعة سينية للصدر',
        ]);

        actingAs($staff, 'staff')
            ->get(route('radiologies.global-index'))
            ->assertOk()
            ->assertSee('أشعة سينية للصدر');
    });
});

describe('Staff Resource Access - FollowUps', function () {
    it('allows staff with follow_ups.view to view follow ups', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([StaffPermission::FollowUpsView->value]);

        $patient = Patient::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
        ]);

        $appointment = Appointment::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient->id,
        ]);

        FollowUp::factory()->create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'patient_id' => $patient->id,
            'appointment_id' => $appointment->id,
        ]);

        actingAs($staff, 'staff')
            ->get(route('follow-ups.index'))
            ->assertOk()
            ->assertSee($patient->name);
    });
});

describe('Staff Resource Access - Accounting', function () {
    it('allows staff with accounting.view to view accounting dashboard', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([StaffPermission::AccountingView->value]);

        actingAs($staff, 'staff')
            ->get(route('accounting.dashboard'))
            ->assertOk();
    });

    it('forbids staff without accounting.view from viewing accounting dashboard', function () {
        [$doctor, $branch, $staff] = setupStaffTestEnvironment([]);

        actingAs($staff, 'staff')
            ->get(route('accounting.dashboard'))
            ->assertForbidden();
    });
});
