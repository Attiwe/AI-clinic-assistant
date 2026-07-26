<?php

use App\Exceptions\AIServiceException;
use App\Exceptions\WhatsAppApiException;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\CheckStaffPermission;
use App\Http\Middleware\EnsureBranchBelongsToDoctor;
use App\Http\Middleware\EnsureDoctorApproved;
use App\Http\Middleware\EnsureFeatureAccess;
use App\Http\Middleware\EnsurePharmacyEnabled;
use App\Http\Middleware\PharmacyMiddleware;
use App\Http\Middleware\ServiceProviderMiddleware;
use App\Http\Middleware\StaffTenantScope;
use App\Http\Middleware\SubscriptionCheck;
use App\Http\Middleware\TenantScope;
use App\Models\DoctorNotification;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'webhook/whatsapp',
            'webhook/whatsapp/cloud',
            'whatsapp/webhook',
        ]);

        $middleware->alias([
            'tenant' => TenantScope::class,
            'subscription' => SubscriptionCheck::class,
            'approved' => EnsureDoctorApproved::class,
            'admin' => AdminMiddleware::class,
            'pharmacy' => PharmacyMiddleware::class,
            'pharmacy_enabled' => EnsurePharmacyEnabled::class,
            'service_provider' => ServiceProviderMiddleware::class,
            'branch' => EnsureBranchBelongsToDoctor::class,
            'feature' => EnsureFeatureAccess::class,
            'staff.tenant' => StaffTenantScope::class,
            'staff.can' => CheckStaffPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (ModelNotFoundException $e) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'العنصر المطلوب غير موجود.'], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        $exceptions->renderable(function (WhatsAppApiException $e) {
            Log::channel('whatsapp')->error('WhatsApp API Error', [
                'message' => $e->getMessage(),
                'response' => $e->apiResponse,
            ]);

            if (request()->expectsJson()) {
                return response()->json(['message' => 'فشل إرسال رسالة واتساب.'], 503);
            }

            return back()->with('error', 'فشل إرسال رسالة واتساب. سيتم إعادة المحاولة.');
        });

        $exceptions->renderable(function (AIServiceException $e) {
            Log::channel('ai')->error('AI Service Error', [
                'message' => $e->getMessage(),
            ]);

            if (auth()->check()) {
                DoctorNotification::create([
                    'doctor_id' => auth()->id(),
                    'type' => 'ai_error',
                    'title' => 'خطأ في خدمة الذكاء الاصطناعي',
                    'body' => $e->getMessage(),
                    'priority' => 'high',
                ]);
            }

            if (request()->expectsJson()) {
                return response()->json([
                    'message' => AIServiceException::fallbackResponse(),
                ], 503);
            }

            return back()->with('error', 'خدمة الذكاء الاصطناعي غير متاحة حالياً.');
        });
    })->create();
