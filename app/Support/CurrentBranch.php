<?php

namespace App\Support;

use App\Models\Branch;

/**
 * Centralized service for resolving the currently active branch.
 *
 * Using this service instead of session('current_branch_id') directly
 * makes it trivial to swap the storage driver in the future
 * (Redis, JWT, Subdomain Tenancy, etc.) without touching any callers.
 */
class CurrentBranch
{
    protected ?Branch $cachedBranch = null;

    protected bool $isResolved = false;

    protected ?int $explicitBranchId = null;

    /**
     * Get the ID of the currently active branch.
     */
    public function id(): ?int
    {
        if ($this->explicitBranchId !== null) {
            return $this->explicitBranchId;
        }

        $id = function_exists('session') ? session('current_branch_id') : null;

        return $id ? (int) $id : null;
    }

    /**
     * Get the currently active Branch model.
     */
    public function branch(): ?Branch
    {
        $id = $this->id();

        if (! $id) {
            return null;
        }

        if (! $this->isResolved || ($this->cachedBranch && $this->cachedBranch->id !== $id)) {
            $this->cachedBranch = Branch::find($id);
            $this->isResolved = true;
        }

        return $this->cachedBranch;
    }

    /**
     * Set the active branch for this session or CLI/MCP context.
     */
    public function set(int $branchId): void
    {
        $this->explicitBranchId = $branchId;
        if (function_exists('session') && session()->isStarted()) {
            session(['current_branch_id' => $branchId]);
        }
        $this->cachedBranch = null;
        $this->isResolved = false;
    }

    /**
     * Clear the active branch from session or CLI/MCP context.
     */
    public function clear(): void
    {
        $this->explicitBranchId = null;
        if (function_exists('session') && session()->isStarted()) {
            session()->forget('current_branch_id');
        }
        $this->cachedBranch = null;
        $this->isResolved = false;
    }

    /**
     * Check whether a specific branch ID is the currently active one.
     */
    public function is(int $branchId): bool
    {
        return $this->id() === $branchId;
    }
}
