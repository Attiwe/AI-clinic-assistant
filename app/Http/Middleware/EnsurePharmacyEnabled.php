<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePharmacyEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->pharmacy_enabled) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'ميزة صيدلية العيادة غير مفعلة لحسابك. يرجى التواصل مع الإدارة لتفعيلها.',
                ], 403);
            }

            return redirect()->route('dashboard')->with('error', 'ميزة صيدلية العيادة غير مفعلة لحسابك. يرجى التواصل مع الإدارة لتفعيلها.');
        }

        return $next($request);
    }
}
