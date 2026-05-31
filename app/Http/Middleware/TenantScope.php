<?php

namespace App\Http\Middleware;

use App\Support\CurrentBranch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantScope
{
    public function __construct(protected CurrentBranch $currentBranch) {}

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

        // Auto-initialize the active branch in session on first request.
        if (! $this->currentBranch->id()) {
            $defaultBranch = $doctor->branches()
                ->where('is_active', true)
                ->where('is_default', true)
                ->first()
                ?? $doctor->branches()->where('is_active', true)->first();

            if ($defaultBranch) {
                $this->currentBranch->set($defaultBranch->id);
            }
        }

        return $next($request);
    }
}
