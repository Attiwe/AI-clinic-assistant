<?php

namespace App\Services;

use App\Models\Patient;

class PatientPortalTokenService
{
    /**
     * Generate a secure HMAC-SHA256 portal token for a patient.
     * Uses the same pattern as Appointment::getShareTokenAttribute().
     */
    public function generateToken(Patient $patient): string
    {
        $token = hash_hmac(
            'sha256',
            $patient->id.':'.$patient->doctor_id.':'.microtime(true),
            config('app.key')
        );

        $patient->withoutGlobalScopes()->where('id', $patient->id)->update([
            'portal_token' => $token,
            'portal_token_expires_at' => null,
        ]);

        $patient->portal_token = $token;
        $patient->portal_token_expires_at = null;

        return $token;
    }

    /**
     * Resolve a portal token to a patient.
     * Returns null if token is invalid, expired, or not found.
     */
    public function resolveToken(string $token): ?Patient
    {
        if (empty($token) || strlen($token) < 32) {
            return null;
        }

        $patient = Patient::withoutGlobalScopes()
            ->where('portal_token', $token)
            ->first();

        if (! $patient) {
            return null;
        }

        // Check expiration if set
        if ($patient->portal_token_expires_at && $patient->portal_token_expires_at->isPast()) {
            return null;
        }

        return $patient;
    }

    /**
     * Revoke the current token and generate a new one.
     */
    public function revokeAndRegenerate(Patient $patient): string
    {
        return $this->generateToken($patient);
    }

    /**
     * Revoke access entirely (remove token).
     */
    public function revokeToken(Patient $patient): void
    {
        $patient->withoutGlobalScopes()->where('id', $patient->id)->update([
            'portal_token' => null,
            'portal_token_expires_at' => null,
        ]);

        $patient->portal_token = null;
        $patient->portal_token_expires_at = null;
    }

    /**
     * Ensure a patient has a portal token, generating one if needed.
     */
    public function ensureToken(Patient $patient): string
    {
        if ($patient->portal_token) {
            // Check if not expired
            if (! $patient->portal_token_expires_at || $patient->portal_token_expires_at->isFuture()) {
                return $patient->portal_token;
            }
        }

        return $this->generateToken($patient);
    }
}
