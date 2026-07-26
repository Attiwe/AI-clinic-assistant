<?php

namespace App\Http\Middleware;

use App\Models\StaffMember;
use App\Support\CurrentBranch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantScope
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    public function handle(Request $request, Closure $next): Response
    {
        // ── Staff member: lock to assigned branch ──
        if (auth('staff')->check()) {
            /** @var StaffMember $staff */
            $staff = auth('staff')->user();

            if (! $staff->is_active) {
                auth('staff')->logout();

                return redirect()->route('login')
                    ->with('error', 'تم تعطيل حسابك. تواصل مع مدير العيادة.');
            }

            // Staff members are locked to their assigned branch
            $this->currentBranch->set($staff->branch_id);

            return $next($request);
        }

        // ── Doctor (web guard) ──
        if (! auth()->check()) {
            abort(403, 'غير مصرح بالدخول.');
        }

        $doctor = auth()->user();

        if (! $doctor->is_active) {
            auth()->logout();

            return redirect()->route('login')
                ->with('error', 'تم تعطيل حسابك. تواصل مع الدعم الفني.');
        }

        // Auto-initialize the active branch in session on first request.
        if (! $this->currentBranch->id()) {
            $defaultBranch = $doctor->branches()
                ->where('is_active', true)
                ->where('is_default', true)
                ->first()
                ?? $doctor->branches()->where('is_active', true)->first();

            if ($defaultBranch) {
                $this->currentBranch->set($defaultBranch->id);
            }
        }

        return $next($request);
    }
}
