<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait to enforce tenant scoping on all models owned by a doctor.
 *
 * Automatically filters queries by doctor_id and sets doctor_id on new records.
 * This is a convenience layer — never rely on it alone for security.
 * Always use Policies + Gate checks in controllers.
 */
trait BelongsToDoctor
{
    protected static function bootBelongsToDoctor(): void
    {
        static::addGlobalScope('doctor', function (Builder $query) {
            if (auth()->check()) {
                $query->where($query->getModel()->getTable() . '.doctor_id', auth()->id());
            }
        });

        static::creating(function ($model) {
            if (auth()->check() && ! $model->doctor_id) {
                $model->doctor_id = auth()->id();
            }
        });
    }
}
