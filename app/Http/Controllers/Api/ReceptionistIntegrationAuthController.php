<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Doctor;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Hash;
use Illuminate\\Support\\Str;

class ReceptionistIntegrationAuthController extends Controller
{
    /**
     * Exchange a doctor's existing dashboard credentials for a scoped
     * receptionist integration bearer token.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:100'],
        ]);

        $doctor = Doctor::query()
            ->where('email', $validated['email'])
            ->first();

        if (! $doctor || ! Hash::check($validated['password'], $doctor->password)) {
            return response()->json([
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                    'message' => 'The email or password is incorrect.',
                ],
            ], 401);
        }

        if (! $doctor->hasActiveSubscription()) {
            return response()->json([
                'error' => [
                    'code' => 'ACCOUNT_NOT_ELIGIBLE',
                    'message' => 'The doctor account must be approved, active, and have an active subscription.',
                ],
            ], 403);
        }

        $plainToken = Str::random(80);
        $expiresAt = now()->addDays(30);

        $token = $doctor->integrationTokens()->create([
            'name' => $validated['name'] ?? 'Postman Receptionist',
            'token_hash' => hash('sha256', $plainToken),
            'abilities' => [
                'clinic:read',
                'availability:read',
                'patients:lookup',
                'patients:create',
                'appointments:create',
                'messages:send',
                'conversations:handoff',
                'conversations:read',
                'conversations:resume',
            ],
            'expires_at' => $expiresAt,
        ]);

        return response()->json([
            'data' => [
                'access_token' => $plainToken,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt->toIso8601String(),
                'doctor' => [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'email' => $doctor->email,
                ],
            ],
        ]);
    }
}
