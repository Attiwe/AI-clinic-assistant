<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('provider.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('provider')->attempt($credentials, $request->boolean('remember'))) {
            $provider = Auth::guard('provider')->user();

            if (! $provider->is_active) {
                Auth::guard('provider')->logout();

                return back()->withErrors([
                    'email' => 'تم تعطيل حسابك. تواصل مع الإدارة.',
                ])->onlyInput('email');
            }

            if (! $provider->is_verified) {
                Auth::guard('provider')->logout();

                return back()->withErrors([
                    'email' => 'حسابك لم يتم التحقق منه بعد. يرجى الانتظار.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('provider.dashboard'));
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('provider')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('provider.login');
    }
}
