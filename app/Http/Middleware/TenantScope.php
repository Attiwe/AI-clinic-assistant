<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantScope
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            abort(403, 'غير مصرح بالدخول.');
        }

        $doctor = auth()->user();

        if (! $doctor->is_active) {
            auth()->logout();

            return redirect()->route('login')
                ->with('error', 'تم تعطيل حسابك. تواصل مع الدعم الفني.');
        }

        return $next($request);
    }
}
