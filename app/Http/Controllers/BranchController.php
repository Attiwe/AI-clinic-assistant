<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Support\CurrentBranch;
use App\Traits\HasWorkingHours;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    /**
     * List all branches for the authenticated doctor.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', Branch::class);

        $branches = auth()->user()
            ->branches()
            ->withCount(['patients', 'appointments'])
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        return view('branches.index', [
            'branches' => $branches,
            'currentBranch' => $this->currentBranch->branch(),
        ]);
    }

    /**
     * Show the create-branch form.
     */
    public function create(): View
    {
        Gate::authorize('create', Branch::class);

        return view('branches.create');
    }

    /**
     * Store a new branch.
     */
    public function store(Request $request): RedirectResponse
    {
        if (Gate::denies('create', Branch::class)) {
            $doctor = auth()->user();
            $max = $doctor->maxBranches();
            if ($max !== null && $doctor->branches()->count() >= $max) {
                return redirect()->route('branches.index')
                    ->with('error', "عذراً، لقد وصلت للحد الأقصى المسموح به للباقة الحالية وهو {$max} فروع فقط.");
            }
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'working_hours' => 'nullable|array',
            'logo' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('branch-logos', 'public');
        }

        // Transform working_hours checkboxes to bools
        if (isset($validated['working_hours'])) {
            $validated['working_hours'] = HasWorkingHours::transformWorkingHours($validated['working_hours']);
        }

        $validated['doctor_id'] = auth()->id();
        $validated['is_default'] = false;
        $validated['specialty'] = auth()->user()->specialty;

        $branch = Branch::create($validated);

        return redirect()->route('branches.index')
            ->with('success', "تم إضافة الفرع «{$branch->name}» بنجاح.");
    }

    /**
     * Show the edit form for a branch.
     */
    public function edit(Branch $branch): View
    {
        Gate::authorize('update', $branch);

        return view('branches.edit', compact('branch'));
    }

    /**
     * Update an existing branch.
     */
    public function update(Request $request, Branch $branch): RedirectResponse
    {
        Gate::authorize('update', $branch);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'working_hours' => 'nullable|array',
            'logo' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('branch-logos', 'public');
        }

        if (isset($validated['working_hours'])) {
            $validated['working_hours'] = HasWorkingHours::transformWorkingHours($validated['working_hours']);
        }

        $validated['specialty'] = auth()->user()->specialty;

        $branch->update($validated);

        return redirect()->route('branches.index')
            ->with('success', "تم تحديث بيانات الفرع «{$branch->name}» بنجاح.");
    }

    /**
     * Delete a branch (guarded by policy — cannot delete last branch).
     */
    public function destroy(Branch $branch): RedirectResponse
    {
        Gate::authorize('delete', $branch);

        $name = $branch->name;

        // If deleting the currently active branch, fall back to another
        if ($this->currentBranch->is($branch->id)) {
            $fallback = auth()->user()
                ->branches()
                ->where('id', '!=', $branch->id)
                ->where('is_active', true)
                ->first();

            if ($fallback) {
                $this->currentBranch->set($fallback->id);
            }
        }

        $branch->delete();

        return redirect()->route('branches.index')
            ->with('success', "تم حذف الفرع «{$name}» بنجاح.");
    }

    /**
     * Switch the active branch for this session.
     */
    public function switch(Branch $branch): RedirectResponse
    {
        Gate::authorize('switch', $branch);

        $this->currentBranch->set($branch->id);

        return back()->with('success', "تم التبديل إلى فرع «{$branch->name}».");
    }

    /**
     * Set a branch as the default.
     */
    public function setDefault(Branch $branch): RedirectResponse
    {
        Gate::authorize('update', $branch);

        // Remove existing default flag from all doctor's branches
        auth()->user()->branches()->update(['is_default' => false]);

        $branch->update(['is_default' => true]);

        return redirect()->route('branches.index')
            ->with('success', "تم تعيين «{$branch->name}» كفرع افتراضي.");
    }
}
