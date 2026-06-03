<?php

namespace App\Http\Middleware;

use App\Enums\ApprovalStatus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureDoctorApproved
{
    /**
     * Ensure the authenticated doctor's account has been approved by Super Admin.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $doctor = $request->user();

        if (! $doctor) {
            return $next($request);
        }

        $status = $doctor->approval_status;

        if ($status === ApprovalStatus::Approved) {
            return $next($request);
        }

        // Log the doctor out — they should not have an active session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($status === ApprovalStatus::Pending) {
            return redirect()->route('approval.pending');
        }

        return redirect()->route('login')->withErrors([
            'email' => 'تم رفض طلب تسجيل حسابك. يرجى التواصل مع الإدارة لمزيد من المعلومات.',
        ]);
    }
}
