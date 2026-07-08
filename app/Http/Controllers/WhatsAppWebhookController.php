<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

/**
 * WhatsApp Webhook Controller
 *
 * يتعامل مع طلبات Meta WhatsApp Cloud API Webhook:
 * - GET  → التحقق من صحة الـ Webhook (Verification)
 * - POST → استقبال الرسائل والأحداث الواردة
 *
 * Callback URL: https://ai-clinic-assistant-production.up.railway.app/webhook/whatsapp
 */
class WhatsAppWebhookController extends Controller
{
    /**
     * نقطة الدخول الرئيسية — توجيه الطلب حسب نوعه (GET أو POST).
     */
    public function handle(Request $request): Response|JsonResponse
    {
        // إذا كان الطلب GET → التحقق من الـ Webhook (Verification)
        if ($request->isMethod('GET')) {
            return $this->verifyWebhook($request);
        }

        // إذا كان الطلب POST → استقبال بيانات الـ Webhook
        return $this->processWebhook($request);
    }

    /**
     * التحقق من صحة الـ Webhook (Webhook Verification).
     *
     * عند إعداد Webhook في Meta Developer Portal، يرسل Meta طلب GET يحتوي على:
     * - hub.mode       → يجب أن تكون قيمته "subscribe"
     * - hub.verify_token → الرمز السري المتفق عليه للتحقق
     * - hub.challenge   → قيمة التحدي التي يجب إرجاعها كما هي
     *
     * إذا تطابق الرمز السري → نُرجع hub.challenge مع HTTP 200
     * إذا لم يتطابق → نُرجع HTTP 403 (Forbidden)
     */
    private function verifyWebhook(Request $request): Response
    {
        // قراءة القيم المُرسلة من Meta
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        // قراءة الرمز السري من ملف .env
        $verifyToken = env('WHATSAPP_VERIFY_TOKEN');

        // التحقق من تطابق الرمز ونوع الطلب
        if ($mode === 'subscribe' && $token === $verifyToken) {
            // تسجيل نجاح التحقق في اللوج
            Log::info('WhatsApp Webhook verified successfully.', [
                'hub_mode' => $mode,
            ]);

            // إرجاع قيمة التحدي كما هي مع HTTP 200
            return response($challenge, 200);
        }

        // تسجيل فشل التحقق في اللوج
        Log::warning('WhatsApp Webhook verification failed.', [
            'hub_mode' => $mode,
            'token_match' => false,
        ]);

        // إرجاع HTTP 403 في حالة عدم التطابق
        return response('Forbidden', 403);
    }

    /**
     * معالجة بيانات الـ Webhook الواردة (POST).
     *
     * عند وصول رسالة أو حدث جديد، يرسل Meta طلب POST يحتوي على
     * بيانات JSON. نقوم بحفظ جميع البيانات في laravel.log ثم نُرجع
     * استجابة JSON ناجحة مع HTTP 200.
     */
    private function processWebhook(Request $request): JsonResponse
    {
        // حفظ جميع بيانات الـ Webhook في laravel.log
        Log::info('WhatsApp Webhook received', [
            'payload' => $request->all(),
        ]);

        // إرجاع استجابة ناجحة لـ Meta مع HTTP 200
        return response()->json([
            'success' => true,
        ], 200);
    }
}
