<?php

namespace App\Http\Controllers;

use App\Enums\StaffPermission;
use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $doctor = auth()->user();
        $branches = $doctor->branches()->where('is_active', true)->orderBy('name')->get();
        $currentBranchId = current_branch_id();

        $query = StaffMember::where('doctor_id', $doctor->id)
            ->with('branch')
            ->withoutGlobalScope('doctor')
            ->withoutGlobalScope('branch');

        // Filter by branch: use request param if provided, otherwise default to current branch
        if ($request->filled('branch_id')) {
            if ($request->input('branch_id') !== 'all') {
                $query->where('branch_id', $request->input('branch_id'));
            }
        } elseif ($currentBranchId) {
            $query->where('branch_id', $currentBranchId);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        $staff = $query->orderBy('name')->paginate(20)->withQueryString();
        $selectedBranchId = $request->input('branch_id', $currentBranchId);

        return view('staff.index', compact('staff', 'branches', 'currentBranchId', 'selectedBranchId'));
    }

    public function create()
    {
        $doctor = auth()->user();
        $branches = $doctor->branches()->where('is_active', true)->orderBy('name')->get();
        $permissionGroups = StaffPermission::grouped();
        $roleTemplates = StaffPermission::roleTemplates();

        return view('staff.create', compact('branches', 'permissionGroups', 'roleTemplates'));
    }

    public function store(Request $request)
    {
        $doctor = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('staff_members', 'email'),
                Rule::unique('users', 'email'),
            ],
            'password' => ['required', 'confirmed', Password::min(6)],
            'phone' => ['nullable', 'string', 'max:20'],
            'branch_id' => ['required', 'exists:branches,id'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'role_template' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string'],
        ]);

        // Verify branch belongs to doctor
        $branch = $doctor->branches()->findOrFail($validated['branch_id']);

        // Check subscription limits
        $maxStaff = $this->maxStaffPerBranch($doctor);
        if ($maxStaff !== null) {
            $currentCount = StaffMember::withoutGlobalScopes()
                ->where('doctor_id', $doctor->id)
                ->where('branch_id', $branch->id)
                ->count();

            if ($currentCount >= $maxStaff) {
                return back()
                    ->withInput()
                    ->with('error', "لقد وصلت للحد الأقصى من الموظفين ({$maxStaff}) في هذا الفرع. قم بترقية اشتراكك لإضافة المزيد.");
            }
        }

        // Resolve permissions from role template or manual selection
        $permissions = $this->resolvePermissions($validated);

        StaffMember::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $branch->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone' => $validated['phone'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'permissions' => $permissions,
        ]);

        return redirect()->route('staff.index')
            ->with('success', "تم إضافة الموظف «{$validated['name']}» بنجاح.");
    }

    public function edit(StaffMember $staff)
    {
        $this->authorizeStaffAccess($staff);

        $doctor = auth()->user();
        $branches = $doctor->branches()->where('is_active', true)->orderBy('name')->get();
        $permissionGroups = StaffPermission::grouped();
        $roleTemplates = StaffPermission::roleTemplates();

        return view('staff.edit', compact('staff', 'branches', 'permissionGroups', 'roleTemplates'));
    }

    public function update(Request $request, StaffMember $staff)
    {
        $this->authorizeStaffAccess($staff);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('staff_members', 'email')->ignore($staff->id),
                Rule::unique('users', 'email'),
            ],
            'password' => ['nullable', 'confirmed', Password::min(6)],
            'phone' => ['nullable', 'string', 'max:20'],
            'branch_id' => ['required', 'exists:branches,id'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'role_template' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string'],
        ]);

        $doctor = auth()->user();

        // Verify branch belongs to doctor
        $doctor->branches()->findOrFail($validated['branch_id']);

        $permissions = $this->resolvePermissions($validated);

        $staff->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'branch_id' => $validated['branch_id'],
            'job_title' => $validated['job_title'] ?? null,
            'permissions' => $permissions,
        ]);

        if (! empty($validated['password'])) {
            $staff->password = $validated['password'];
        }

        $staff->save();

        return redirect()->route('staff.index')
            ->with('success', "تم تحديث بيانات الموظف «{$staff->name}» بنجاح.");
    }

    public function destroy(StaffMember $staff)
    {
        $this->authorizeStaffAccess($staff);

        $name = $staff->name;
        $staff->delete();

        return redirect()->route('staff.index')
            ->with('success', "تم حذف الموظف «{$name}» بنجاح.");
    }

    public function toggleActive(StaffMember $staff)
    {
        $this->authorizeStaffAccess($staff);

        $staff->is_active = ! $staff->is_active;
        $staff->save();

        $status = $staff->is_active ? 'تفعيل' : 'تعطيل';

        return back()->with('success', "تم {$status} حساب الموظف «{$staff->name}» بنجاح.");
    }

    // ──────────────────────────────────────────
    // Private Helpers
    // ──────────────────────────────────────────

    /**
     * Ensure the staff member belongs to the current doctor.
     */
    private function authorizeStaffAccess(StaffMember $staff): void
    {
        if ($staff->doctor_id !== auth()->id()) {
            abort(403, 'غير مصرح بالوصول لهذا الموظف.');
        }
    }

    /**
     * Resolve permissions from either a role template or manual selection.
     *
     * @param  array<string, mixed>  $validated
     * @return list<string>
     */
    private function resolvePermissions(array $validated): array
    {
        $roleTemplate = $validated['role_template'] ?? null;

        if ($roleTemplate && $roleTemplate !== 'custom') {
            return StaffPermission::roleTemplate($roleTemplate);
        }

        return array_values(array_filter($validated['permissions'] ?? []));
    }

    /**
     * Get the maximum number of staff per branch based on subscription plan.
     */
    private function maxStaffPerBranch($doctor): ?int
    {
        $plan = $doctor->subscription_plan ?? 'trial';

        return config("subscriptions.plans.{$plan}.max_staff_per_branch");
    }
}
