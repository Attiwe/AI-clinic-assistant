<?php

namespace App\Services\Oncology;

use App\Models\Doctor;
use App\Models\OncologyAuditLog;
use App\Models\StaffMember;
use Illuminate\Database\Eloquent\Model;

class OncologyAuditService
{
    /**
     * Record an immutable clinical audit log entry for an oncology action.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public function log(
        string $action,
        Model $auditable,
        ?int $patientId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $doctorId = null,
        ?int $branchId = null,
    ): OncologyAuditLog {
        $actor = current_user();
        $resolvedDoctorId = $doctorId
            ?? ($auditable->getAttribute('doctor_id') ? (int) $auditable->getAttribute('doctor_id') : null)
            ?? current_actor_doctor_id();

        $resolvedBranchId = $branchId
            ?? ($auditable->getAttribute('branch_id') ? (int) $auditable->getAttribute('branch_id') : null)
            ?? current_branch_id();

        $resolvedPatientId = $patientId
            ?? ($auditable->getAttribute('patient_id') ? (int) $auditable->getAttribute('patient_id') : null);

        $actorType = match (true) {
            $actor instanceof Doctor => Doctor::class,
            $actor instanceof StaffMember => StaffMember::class,
            default => 'system',
        };

        $request = request();

        return OncologyAuditLog::create([
            'doctor_id' => $resolvedDoctorId,
            'branch_id' => $resolvedBranchId,
            'patient_id' => $resolvedPatientId,
            'actor_type' => $actorType,
            'actor_id' => $actor?->id,
            'actor_name' => $actor?->name ?? 'System',
            'action' => $action,
            'auditable_type' => $auditable::class,
            'auditable_id' => (int) $auditable->getKey(),
            'old_values' => $oldValues ? $this->sanitize($oldValues) : null,
            'new_values' => $newValues ? $this->sanitize($newValues) : null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    protected function sanitize(array $values): array
    {
        $redacted = ['password', 'token', 'api_key', 'secret', 'openai_api_key', 'whatsapp_access_token'];

        foreach ($values as $key => $value) {
            if (in_array(strtolower((string) $key), $redacted, true)) {
                $values[$key] = '***REDACTED***';
            }
        }

        return $values;
    }
}
