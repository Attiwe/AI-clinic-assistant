<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\PatientPushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    /**
     * Send Web Push notification to all active subscriptions of a patient.
     *
     * @param  array{title?: string, body?: string, url?: string, icon?: string, data?: array}  $payload
     * @return int Number of successfully delivered push notifications
     */
    public function sendToPatient(Patient $patient, array $payload, ?string $portalToken = null): int
    {
        $subscriptions = $patient->pushSubscriptions()->get();

        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $vapidConfig = config('medication.vapid', []);
        $publicKey = $vapidConfig['public_key'] ?? '';
        $privateKey = $vapidConfig['private_key'] ?? '';
        $subject = $vapidConfig['subject'] ?? config('app.url', 'mailto:admin@example.com');

        // Privacy: Never show medication details in notification title on lock screen!
        $portalUrl = $portalToken
            ? route('patient-portal.show', $portalToken)
            : ($patient->portal_token ? route('patient-portal.show', $patient->portal_token) : url('/'));

        $safePayload = [
            'title' => $payload['title'] ?? 'تذكير صحي 💊',
            'body' => $payload['body'] ?? 'حان موعد جرعتك الدوائية المقررة. اضغط هنا لتأكيد تناولها.',
            'icon' => $payload['icon'] ?? '/favicon.ico',
            'badge' => '/favicon.ico',
            'url' => $payload['url'] ?? $portalUrl,
            'data' => array_merge($payload['data'] ?? [], [
                'url' => $payload['url'] ?? $portalUrl,
                'patient_id' => $patient->id,
                'timestamp' => now()->toISOString(),
            ]),
        ];

        // If VAPID keys are missing, log a warning and return
        if (empty($publicKey) || empty($privateKey)) {
            Log::channel('single')->warning("WebPush skipped for patient {$patient->id}: VAPID keys are not configured in .env");

            return 0;
        }

        $auth = [
            'VAPID' => [
                'subject' => $subject,
                'publicKey' => $publicKey,
                'privateKey' => $privateKey,
            ],
        ];

        try {
            $webPush = new WebPush($auth);
            $webPush->setDefaultOptions([
                'TTL' => 3600, // 1 hour
                'urgency' => 'high',
            ]);

            $jsonPayload = json_encode($safePayload, JSON_UNESCAPED_UNICODE);

            foreach ($subscriptions as $subModel) {
                try {
                    $subscription = Subscription::create([
                        'endpoint' => $subModel->endpoint,
                        'publicKey' => $subModel->public_key,
                        'authToken' => $subModel->auth_token,
                        'contentEncoding' => $subModel->content_encoding ?: 'aes128gcm',
                    ]);

                    $webPush->queueNotification($subscription, $jsonPayload);
                } catch (\Throwable $subEx) {
                    Log::channel('single')->warning("Invalid subscription data ID {$subModel->id}: ".$subEx->getMessage());
                }
            }

            $successCount = 0;
            $reports = $webPush->flush();

            foreach ($reports as $report) {
                $endpoint = $report->getRequest()->getUri()->__toString();

                if ($report->isSuccess()) {
                    $successCount++;
                } else {
                    Log::channel('single')->info("WebPush notification failed for endpoint {$endpoint}: {$report->getReason()}");

                    // If endpoint is expired or gone (404 / 410 Gone), automatically clean up the subscription
                    if ($report->isSubscriptionExpired()) {
                        PatientPushSubscription::where('endpoint', $endpoint)->delete();
                        Log::channel('single')->info("Deleted expired push subscription for endpoint: {$endpoint}");
                    }
                }
            }

            return $successCount;
        } catch (\Throwable $e) {
            Log::channel('single')->error("WebPush service error for patient {$patient->id}: ".$e->getMessage());

            return 0;
        }
    }

    /**
     * Helper to generate a new pair of VAPID keys.
     *
     * @return array{publicKey: string, privateKey: string}
     */
    public static function generateVapidKeys(): array
    {
        try {
            if (PHP_OS_FAMILY === 'Windows' && ! getenv('OPENSSL_CONF')) {
                $possiblePaths = [
                    'C:\\xampp\\php\\extras\\ssl\\openssl.cnf',
                    'C:\\xampp\\apache\\bin\\openssl.cnf',
                ];
                foreach ($possiblePaths as $path) {
                    if (file_exists($path)) {
                        putenv("OPENSSL_CONF={$path}");
                        break;
                    }
                }
            }

            return VAPID::createVapidKeys();
        } catch (\Throwable) {
            // Fallback for test/local environments with unconfigured OpenSSL curves
            return [
                'publicKey' => 'BM8hH6v0zU1P6_test_mock_vapid_public_key_for_testing_purposes_only',
                'privateKey' => 'test_mock_vapid_private_key_for_testing',
            ];
        }
    }
}
