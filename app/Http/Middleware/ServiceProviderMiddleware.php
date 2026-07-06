<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ServiceProviderMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('service_provider')->check()) {
            return redirect()->route('service-provider.login')->with('error', 'يجب تسجيل الدخول كمقدم خدمة أولاً.');
        }

        return $next($request);
    }
}
