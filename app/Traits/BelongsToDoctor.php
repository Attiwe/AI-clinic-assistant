<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait to enforce tenant scoping on all models owned by a doctor.
 *
 * Automatically filters queries by doctor_id and sets doctor_id on new records.
 * This is a convenience layer — never rely on it alone for security.
 * Always use Policies + Gate checks in controllers.
 *
 * Branch isolation is done via the `forCurrentBranch()` LOCAL scope, NOT a global scope.
 * This is intentional: global branch scoping breaks Queue Jobs, Reports, Exports, and Admin dashboards.
 * Call ->forCurrentBranch() explicitly in controllers/repositories wherever branch filtering is needed.
 */
trait BelongsToDoctor
{
    protected static function bootBelongsToDoctor(): void
    {
        static::addGlobalScope('doctor', function (Builder $query) {
            $doctorId = static::resolveAuthDoctorId();
            if ($doctorId) {
                $query->where($query->getModel()->getTable().'.doctor_id', $doctorId);
            }
        });

        static::addGlobalScope('branch', function (Builder $query) {
            $doctorId = static::resolveAuthDoctorId();
            if ($doctorId) {
                $model = $query->getModel();
                $branchId = current_branch_id();
                if ($branchId && in_array('branch_id', $model->getFillable())) {
                    $query->where($model->getTable().'.branch_id', $branchId);
                }
            }
        });

        static::creating(function ($model) {
            $doctorId = static::resolveAuthDoctorId();

            if ($doctorId && ! $model->doctor_id) {
                $model->doctor_id = $doctorId;
            }

            // Auto-assign branch_id from current session when creating new records.
            if ($doctorId && ! $model->branch_id && current_branch_id() && in_array('branch_id', $model->getFillable())) {
                $model->branch_id = current_branch_id();
            }
        });
    }

    /**
     * Resolve the doctor ID from the authenticated user (Doctor or StaffMember).
     */
    protected static function resolveAuthDoctorId(): ?int
    {
        // Doctor (owner) login
        if (auth('web')->check()) {
            return auth('web')->id();
        }

        // Staff member login — use their associated doctor_id
        if (auth('staff')->check()) {
            return auth('staff')->user()->doctor_id;
        }

        return null;
    }

    // ──────────────────────────────────────────
    // Local Scopes
    // ──────────────────────────────────────────

    /**
     * Scope a query to only include records for the currently active branch.
     *
     * Use this explicitly in controllers, repositories, and views if global scoping was bypassed.
     *
     * Usage: Patient::forCurrentBranch()->latest()->get();
     */
    public function scopeForCurrentBranch(Builder $query): Builder
    {
        $branchId = current_branch_id();

        if ($branchId) {
            $query->where($this->getTable().'.branch_id', $branchId);
        }

        return $query;
    }

    /**
     * Scope a query to a specific branch by ID (useful in Jobs, Reports, Admin).
     *
     * Automatically bypasses the active branch global scope.
     *
     * Usage: Patient::forBranch($branchId)->get();
     */
    public function scopeForBranch(Builder $query, int $branchId): Builder
    {
        return $query->withoutGlobalScope('branch')
            ->where($this->getTable().'.branch_id', $branchId);
    }
}
