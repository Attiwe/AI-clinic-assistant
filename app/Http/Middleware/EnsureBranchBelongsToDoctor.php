<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to verify that the branch referenced in the request
 * (via route parameter or session) belongs to the authenticated doctor.
 *
 * Attach this to individual branch routes for route-level protection.
 * The BranchPolicy handles per-action authorization in controllers.
 */
class EnsureBranchBelongsToDoctor
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Branch|null $branch */
        $branch = $request->route('branch');

        if ($branch instanceof Branch) {
            Gate::authorize('view', $branch);
        }

        return $next($request);
    }
}
