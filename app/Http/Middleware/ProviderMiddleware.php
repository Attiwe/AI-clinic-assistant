<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ProviderMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('provider')->check()) {
            return redirect()->route('provider.login')->with('error', 'يجب تسجيل الدخول كمزود خدمة أولاً.');
        }

        $provider = Auth::guard('provider')->user();

        if (! $provider->is_active) {
            Auth::guard('provider')->logout();

            return redirect()->route('provider.login')->with('error', 'تم تعطيل حسابك.');
        }

        if (! $provider->is_verified) {
            Auth::guard('provider')->logout();

            return redirect()->route('provider.login')->with('error', 'حسابك لم يتم التحقق منه بعد.');
        }

        // Share the provider with all views in this guard
        view()->share('provider', $provider);

        return $next($request);
    }
}
