<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    /**
     * Handle GET & POST requests.
     */
    public function handle(Request $request): Response|JsonResponse
    {
        if ($request->isMethod('GET')) {
            return $this->verifyWebhook($request);
        }

        return $this->processWebhook($request);
    }

    /**
     * Verify Webhook from Meta.
     */
    private function verifyWebhook(Request $request): Response
    {
        /*
         * PHP يحول أسماء البارامترات التي تحتوي على نقطة (.)
         * مثل hub.mode إلى hub_mode تلقائياً. :contentReference[oaicite:0]{index=0}
         */

        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        $verifyToken = env('WHATSAPP_VERIFY_TOKEN');

        Log::info('Webhook Verification Request', [
            'mode' => $mode,
            'token' => $token,
            'verify_token' => $verifyToken,
        ]);

        if ($mode === 'subscribe' && $token === $verifyToken) {

            Log::info('WhatsApp Webhook Verified Successfully');

            return response($challenge, 200)
                ->header('Content-Type', 'text/plain');
        }

        Log::warning('WhatsApp Webhook Verification Failed');

        return response('Forbidden', 403);
    }

    /**
     * Receive WhatsApp Events.
     */
    private function processWebhook(Request $request): JsonResponse
    {
        Log::info('WhatsApp Webhook Received', [
            'payload' => $request->all(),
        ]);

        return response()->json([
            'success' => true,
        ], 200);
    }
}
