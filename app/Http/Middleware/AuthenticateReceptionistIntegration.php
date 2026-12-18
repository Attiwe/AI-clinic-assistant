<?php

namespace App\\Http\\Middleware;

use App\\Models\\ReceptionistIntegrationToken;
use Closure;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class AuthenticateReceptionistIntegration
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (! is_string($plainToken) || $plainToken === '') {
            return response()->json(['error' => ['code' => 'UNAUTHENTICATED', 'message' => 'Missing integration bearer token.']], 401);
        }

        $token = ReceptionistIntegrationToken::query()
            ->where('token_hash', hash('sha256', $plainToken))
            ->with('doctor')
            ->first();

        if (! $token || ! $token->isUsable() || ! $token->doctor || ! $token->doctor->hasActiveSubscription()) {
            return response()->json(['error' => ['code' => 'INVALID_INTEGRATION_TOKEN', 'message' => 'The integration token is invalid or inactive.']], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();

        $request->attributes->set('receptionist_token', $token);
        $request->attributes->set('receptionist_doctor', $token->doctor);

        return $next($request);
    }
}
