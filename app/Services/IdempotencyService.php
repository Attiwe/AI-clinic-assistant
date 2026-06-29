<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class IdempotencyService
{
    /**
     * Handle an idempotent operation.
     * If the key is already processed, it returns the cached redirect URL.
     * If it is currently processing, it waits and retries.
     * Otherwise, it locks the key, runs the callback, caches the result, and returns it.
     *
     * @param  callable(): string  $callback
     */
    public function handle(string $key, callable $callback): ?string
    {
        $cacheKey = "idempotency:{$key}";

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $status = Cache::get($cacheKey);

            if ($status === 'processing') {
                // Wait for the concurrent request to complete (500ms)
                usleep(500000);

                continue;
            }

            if ($status !== null) {
                // Already completed, return the cached redirect URL
                return (string) $status;
            }

            // Attempt to acquire processing status atomically (expires in 60s)
            if (Cache::add($cacheKey, 'processing', 60)) {
                try {
                    $redirectUrl = $callback();
                    // Store redirect URL for 24 hours
                    Cache::put($cacheKey, $redirectUrl, 86400);

                    return $redirectUrl;
                } catch (\Throwable $e) {
                    // On failure, remove the key so patient can try again
                    Cache::forget($cacheKey);
                    throw $e;
                }
            }

            // Lock acquisition failed (concurrent add), wait 100ms and check again
            usleep(100000);
        }

        return null;
    }
}
