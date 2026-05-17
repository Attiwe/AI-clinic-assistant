<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        $doctor = auth()->user();

        if (! $doctor) {
            return $next($request);
        }

        if ($doctor->hasActiveSubscription()) {
            return $next($request);
        }

        // Subscription expired
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'انتهت فترة الاشتراك. يرجى تجديد الاشتراك للمتابعة.',
            ], 402);
        }

        return redirect()->route('subscription.index')
            ->with('warning', 'انتهت الفترة التجريبية. اختر خطة اشتراك للمتابعة.');
    }
}
