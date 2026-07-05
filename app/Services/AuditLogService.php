<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogService
{
    /**
     * Log an audit entry for a model action.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     * @param  array<string, mixed>  $meta
     */
    public function log(
        Model $auditable,
        string $action,
        ?array $oldValues = null,
        ?array $newValues = null,
        array $meta = [],
    ): AuditLog {
        [$actorType, $actorId] = $this->resolveActor();

        return AuditLog::create([
            'auditable_type' => $auditable->getMorphClass(),
            'auditable_id' => $auditable->getKey(),
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => ! empty($meta) ? $meta : null,
            'created_at' => now(),
        ]);
    }

    /**
     * Resolve the current actor (user) performing the action.
     *
     * @return array{0: string, 1: int|null}
     */
    private function resolveActor(): array
    {
        if (auth()->guard('web')->check()) {
            return ['doctor', auth()->guard('web')->id()];
        }

        if (auth()->guard('provider')->check()) {
            return ['provider', auth()->guard('provider')->id()];
        }

        if (auth()->guard('admin')->check()) {
            return ['admin', auth()->guard('admin')->id()];
        }

        if (auth()->guard('pharmacy')->check()) {
            return ['pharmacy', auth()->guard('pharmacy')->id()];
        }

        return ['system', null];
    }
}
