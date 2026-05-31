<?php

use App\Models\Branch;
use App\Support\CurrentBranch;

if (! function_exists('current_branch_id')) {
    /**
     * Get the ID of the currently active branch.
     * Returns null when no branch is selected (e.g. during queue jobs).
     */
    function current_branch_id(): ?int
    {
        return app(CurrentBranch::class)->id();
    }
}

if (! function_exists('current_branch')) {
    /**
     * Get the currently active Branch model instance.
     */
    function current_branch(): ?Branch
    {
        return app(CurrentBranch::class)->branch();
    }
}
