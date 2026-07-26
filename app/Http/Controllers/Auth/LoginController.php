<?php

namespace App\Http\Controllers\Auth;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        // ── Try Doctor (web guard) first ──
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            $doctor = Auth::guard('web')->user();

            // Check approval status before granting access
            if ($doctor->approval_status === ApprovalStatus::Pending) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('approval.pending');
            }

            if ($doctor->approval_status === ApprovalStatus::Rejected) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'تم رفض طلب تسجيل حسابك. يرجى التواصل مع الإدارة لمزيد من المعلومات.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false));
        }

        // ── Try Staff guard ──
        if (Auth::guard('staff')->attempt($credentials, $remember)) {
            /** @var StaffMember $staff */
            $staff = Auth::guard('staff')->user();

            if (! $staff->is_active) {
                Auth::guard('staff')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'تم تعطيل حسابك. تواصل مع مدير العيادة.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false));
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة.',
        ])->onlyInput('email');
    }
}
