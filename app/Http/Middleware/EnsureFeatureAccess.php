<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFeatureAccess
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $doctor = current_doctor();

        if (! $doctor || ! $doctor->hasFeature($feature)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'عذراً، هذه الميزة غير مفعلة لباقة اشتراكك الحالية.',
                ], 403);
            }

            abort(403, 'عذراً، هذه الميزة غير مفعلة لباقة اشتراكك الحالية.');
        }

        return $next($request);
    }
}
