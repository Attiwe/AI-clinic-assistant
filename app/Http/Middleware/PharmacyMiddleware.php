<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PharmacyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('pharmacy')->check()) {
            return redirect()->route('pharmacy.login')->with('error', 'يجب تسجيل الدخول كصيدلية أولاً.');
        }

        return $next($request);
    }
}
