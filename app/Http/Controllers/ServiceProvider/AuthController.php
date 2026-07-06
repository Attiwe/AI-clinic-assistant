<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('service-provider.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('service_provider')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('service-provider.dashboard'));
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة الخاصة بمركز الخدمات الطبية.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('service_provider')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('service-provider.login');
    }
}
