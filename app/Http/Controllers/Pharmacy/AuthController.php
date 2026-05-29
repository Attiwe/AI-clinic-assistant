<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('pharmacy.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('pharmacy')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('pharmacy.dashboard'));
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة الخاصة بالصيدلية.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('pharmacy')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('pharmacy.login');
    }
}
