<?php

namespace App\Http\Middleware;

use App\Models\StaffMember;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStaffPermission
{
    /**
     * Handle the incoming request.
     *
     * Checks if the logged-in user has the required permission(s).
     * Doctors (owners) always pass. Staff must have the permission in their branch.
     *
     * Usage in routes:
     *   ->middleware('staff.can:patients.view')
     *   ->middleware('staff.can:appointments.create,appointments.edit')
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        // Doctors (owners) always have full access
        if (auth('web')->check()) {
            return $next($request);
        }

        $staff = auth('staff')->user();

        if (! $staff instanceof StaffMember) {
            abort(403, 'غير مصرح بالدخول.');
        }

        if (! $staff->is_active) {
            abort(403, 'تم تعطيل حسابك.');
        }

        // Check if staff has ANY of the required permissions
        if (! $staff->hasAnyPermission($permissions)) {
            abort(403, 'ليس لديك صلاحية للوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
