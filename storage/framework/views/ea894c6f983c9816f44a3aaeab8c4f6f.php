<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حسابك قيد المراجعة — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>

    <style>
        .pulse-ring {
            animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse-ring {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.5;
                transform: scale(1.05);
            }
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-lg text-center">

        
        <div class="mb-8">
            <div
                class="w-24 h-24 mx-auto bg-gradient-to-br from-amber-400 to-orange-500 rounded-3xl flex items-center justify-center shadow-lg shadow-amber-500/30 pulse-ring">
                <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        
        <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
            <h1 class="text-2xl font-bold text-gray-900 mb-3">
                حسابك قيد المراجعة
            </h1>

            <p class="text-gray-500 leading-relaxed mb-6">
                شكراً لتسجيلك في مساعد العيادة الذكي! 🎉
                <br>
                يقوم فريق الإدارة حالياً بمراجعة طلب تسجيلك وسيتم إعلامك عبر البريد الإلكتروني فور اتخاذ القرار.
            </p>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                <div class="flex items-center gap-3 justify-center text-amber-700">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm font-medium">
                        عادةً ما تتم المراجعة خلال 24 ساعة
                    </span>
                </div>
            </div>

            <div class="space-y-3 text-sm text-gray-500">
                <div class="flex items-center gap-2 justify-center">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>تم إنشاء حسابك بنجاح</span>
                </div>

                <div class="flex items-center gap-2 justify-center">
                    <div
                        class="w-4 h-4 border-2 border-amber-400 rounded-full animate-spin border-t-transparent">
                    </div>
                    <span>في انتظار موافقة الإدارة</span>
                </div>

                <div class="flex items-center gap-2 justify-center text-gray-300">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>الوصول إلى لوحة التحكم</span>
                </div>
            </div>

            
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-5">
                <div class="flex flex-col items-center gap-3">

                    <div
                        class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M2 3.5A1.5 1.5 0 013.5 2h13A1.5 1.5 0 0118 3.5v13a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 012 16.5v-13zM6 5a1 1 0 000 2h8a1 1 0 100-2H6zm0 4a1 1 0 000 2h5a1 1 0 100-2H6z" />
                        </svg>
                    </div>

                    <h3 class="font-bold text-blue-900">
                        تحتاج إلى تفعيل حسابك بشكل أسرع؟
                    </h3>

                    <p class="text-sm text-blue-700 leading-relaxed">
                        تواصل مع فريق الدعم لمتابعة طلب التسجيل والإجابة على جميع استفساراتك.
                    </p>

                    <a href="tel:01207391561"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-3 rounded-xl transition-all duration-200 shadow-lg">
                        📞 01207391561
                    </a>
                </div>
            </div>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>

        <p class="mt-6 text-sm text-gray-500">
            <a href="<?php echo e(route('login')); ?>"
                class="text-blue-600 font-semibold hover:underline">
                العودة لتسجيل الدخول
            </a>
        </p>

    </div>
</body>
</html>
 <?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/auth/pending-approval.blade.php ENDPATH**/ ?>