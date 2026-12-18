<?php

namespace App\Mcp;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\StaffMember;
use App\Support\CurrentBranch;
use Illuminate\Support\Collection;

class McpContext
{
    protected Doctor $doctor;

    protected Branch $currentBranch;

    protected Collection $availableBranches;

    /** @var Doctor|StaffMember */
    protected mixed $actor;

    /** @var array<string, bool> */
    protected array $permissions;

    /**
     * @param  Collection<int, Branch>  $availableBranches
     * @param  Doctor|StaffMember|null  $actor
     * @param  array<string, bool>  $permissions
     */
    public function __construct(
        Doctor $doctor,
        Branch $currentBranch,
        Collection $availableBranches,
        mixed $actor = null,
        array $permissions = []
    ) {
        $this->doctor = $doctor;
        $this->availableBranches = $availableBranches;
        $this->actor = $actor ?? $doctor;
        $this->permissions = $permissions;

        $this->setBranch($currentBranch);
    }

    /**
     * Factory to build McpContext for a Doctor and optional preferred branch ID.
     */
    public static function forDoctor(Doctor $doctor, ?int $preferredBranchId = null): self
    {
        $branches = $doctor->branches()->orderBy('id')->get();

        if ($branches->isEmpty()) {
            $defaultBranch = $doctor->branches()->create([
                'name' => 'الفرع الرئيسي',
                'is_active' => true,
            ]);
            $branches = collect([$defaultBranch]);
        }

        $currentBranch = null;
        if ($preferredBranchId) {
            $currentBranch = $branches->firstWhere('id', $preferredBranchId);
        }

        $currentBranch = $currentBranch ?? $branches->first();

        return new self(
            doctor: $doctor,
            currentBranch: $currentBranch,
            availableBranches: $branches,
            actor: $doctor,
            permissions: ['*' => true] // Doctors have full permissions
        );
    }

    public function doctor(): Doctor
    {
        return $this->doctor;
    }

    public function currentBranch(): Branch
    {
        return $this->currentBranch;
    }

    public function branchId(): int
    {
        return $this->currentBranch->id;
    }

    /**
     * @return Collection<int, Branch>
     */
    public function availableBranches(): Collection
    {
        return $this->availableBranches;
    }

    public function actor(): mixed
    {
        return $this->actor;
    }

    public function can(string $permission): bool
    {
        if (isset($this->permissions['*']) && $this->permissions['*'] === true) {
            return true;
        }

        return ! empty($this->permissions[$permission]);
    }

    /**
     * Switch active branch securely. Validates ownership before switching.
     */
    public function switchBranch(int $branchId): bool
    {
        $target = $this->availableBranches->firstWhere('id', $branchId);

        if (! $target) {
            return false;
        }

        $this->setBranch($target);

        return true;
    }

    protected function setBranch(Branch $branch): void
    {
        $this->currentBranch = $branch;

        // Keep system helper & CurrentBranch service in sync
        if (app()->bound(CurrentBranch::class)) {
            app(CurrentBranch::class)->set($branch->id);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'doctor_id' => $this->doctor->id,
            'doctor_name' => $this->doctor->name,
            'current_branch_id' => $this->currentBranch->id,
            'current_branch_name' => $this->currentBranch->name,
            'available_branches_count' => $this->availableBranches->count(),
        ];
    }
}
