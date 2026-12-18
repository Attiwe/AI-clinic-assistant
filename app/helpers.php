<?php

use App\Mcp\McpContext;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\StaffMember;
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

if (! function_exists('is_staff')) {
    /**
     * Check if the currently authenticated user is a staff member.
     */
    function is_staff(): bool
    {
        return auth('staff')->check();
    }
}

if (! function_exists('is_doctor')) {
    /**
     * Check if the currently authenticated user is a doctor (account owner).
     */
    function is_doctor(): bool
    {
        return auth('web')->check() && ! is_staff();
    }
}

if (! function_exists('staff_can')) {
    /**
     * Check if the current user has a given staff permission.
     * Returns true always for doctors (owners).
     */
    function staff_can(string $permission): bool
    {
        // Doctors (owners) always have all permissions
        if (auth('web')->check()) {
            return true;
        }

        // Staff members must have the specific permission
        $staff = auth('staff')->user();

        return $staff instanceof StaffMember && $staff->hasPermission($permission);
    }
}

if (! function_exists('current_actor_doctor_id')) {
    /**
     * Get the doctor_id regardless of whether the user is a doctor or staff.
     */
    function current_actor_doctor_id(): ?int
    {
        if (app()->has(McpContext::class)) {
            return app(McpContext::class)->doctor()->id;
        }

        if (auth('web')->check()) {
            return auth('web')->id();
        }

        $staff = auth('staff')->user();

        return $staff instanceof StaffMember ? $staff->doctor_id : null;
    }
}

if (! function_exists('current_doctor')) {
    /**
     * Get the currently active Doctor model instance.
     */
    function current_doctor(): ?Doctor
    {
        if (app()->has(McpContext::class)) {
            return app(McpContext::class)->doctor();
        }

        if (auth('web')->check()) {
            return auth('web')->user();
        }

        if (auth('staff')->check()) {
            $staff = auth('staff')->user();

            return $staff instanceof StaffMember ? $staff->doctor : null;
        }

        return null;
    }
}

if (! function_exists('current_user')) {
    /**
     * Get the currently authenticated user (Doctor or StaffMember).
     *
     * @return Doctor|StaffMember|null
     */
    function current_user(): mixed
    {
        if (app()->has(McpContext::class)) {
            return app(McpContext::class)->actor();
        }

        if (auth('web')->check()) {
            return auth('web')->user();
        }

        if (auth('staff')->check()) {
            return auth('staff')->user();
        }

        return null;
    }
}
