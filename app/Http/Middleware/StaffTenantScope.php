<?php

namespace App\Http\Middleware;

use App\Models\StaffMember;
use App\Support\CurrentBranch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffTenantScope
{
    public function __construct(protected CurrentBranch $currentBranch) {}

    public function handle(Request $request, Closure $next): Response
    {
        $staff = auth('staff')->user();

        if (! $staff instanceof StaffMember) {
            abort(403, 'غير مصرح بالدخول.');
        }

        if (! $staff->is_active) {
            auth('staff')->logout();

            return redirect()->route('login')
                ->with('error', 'تم تعطيل حسابك. تواصل مع مدير العيادة.');
        }

        // Auto-set the branch from the staff member's assigned branch.
        // Staff members are locked to their branch — no switching.
        $this->currentBranch->set($staff->branch_id);

        return $next($request);
    }
}
