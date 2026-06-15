<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> الاشتراك <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إدارة الاشتراك <?php $__env->endSlot(); ?>

    <div class="max-w-5xl mx-auto space-y-8">

        <!-- Current Status -->
        <div class="card flex flex-col md:flex-row items-center justify-between gap-6 border-blue-100 bg-blue-50/20">
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">حالة الاشتراك الحالي</h3>
                <div class="flex items-center gap-3">
                    <?php if($user->isOnTrial()): ?>
                        <span class="badge bg-amber-100 text-amber-800 text-sm px-3 py-1">فترة تجريبية مجانية</span>
                        <span class="text-gray-600 font-medium">متبقي <?php echo e($user->trialDaysRemaining()); ?> يوم</span>
                    <?php else: ?>
                        <span class="badge bg-green-100 text-green-800 text-sm px-3 py-1"><?php echo e($plans[$user->subscription_plan]['name'] ?? $user->subscription_plan); ?></span>
                        <span class="text-gray-600 font-medium">ينتهي في: <?php echo e($user->subscription_ends_at?->format('Y-m-d') ?? 'غير محدد'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="text-left">
                <?php if(!$user->isSubscriptionActive()): ?>
                    <p class="text-red-600 font-bold mb-2">انتهى اشتراكك. يرجى التجديد لتتمكن من استخدام النظام.</p>
                    <?php
                        $adminWhatsapp = '201150629726';
                        $message = rawurlencode("مرحباً، أنا الدكتور " . $user->name . "، انتهى اشتراكي في نظام العيادة الذكي وأرغب في تجديده الآن.");
                        $whatsappUrl = "https://wa.me/{$adminWhatsapp}?text={$message}";
                    ?>
                    <a href="<?php echo e($whatsappUrl); ?>" target="_blank" class="btn btn-primary text-sm px-4 py-2 inline-block text-center">تجديد الاشتراك الآن 📲</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Plans -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($key === 'trial' && !$user->isOnTrial()): ?>
                    <?php continue; ?>
                <?php endif; ?>
                <div class="card relative flex flex-col <?php echo e($plan['highlight'] ? 'border-blue-500 shadow-md' : ''); ?> <?php echo e($key === 'pro' ? 'transform lg:-translate-y-4' : ''); ?>">
                    <?php if($key === 'pro'): ?>
                    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                        <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full">الأكثر شيوعاً</span>
                    </div>
                    <?php endif; ?>

                    <div class="text-center mb-6 <?php echo e($key === 'pro' ? 'mt-4' : ''); ?>">
                        <h3 class="text-lg font-bold <?php echo e($plan['highlight'] ? 'text-blue-600' : 'text-gray-900'); ?>"><?php echo e($plan['name']); ?></h3>
                        <?php if($key === 'trial'): ?>
                            <div class="mt-4 flex items-center justify-center gap-1">
                                <span class="text-3xl font-bold <?php echo e($plan['highlight'] ? 'text-blue-600' : ''); ?>"><?php echo e($plan['price']); ?></span>
                                <span class="text-gray-500 text-sm">/ <?php echo e($plan['period']); ?></span>
                            </div>
                        <?php else: ?>
                            <div class="mt-4 space-y-2 text-right bg-slate-50/70 rounded-2xl p-3 border border-slate-100/50">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>اشتراك شهري:</span>
                                    <span class="text-sm font-black text-slate-800"><?php echo e(number_format($plan['prices']['monthly'])); ?> ج.م</span>
                                </div>
                                <div class="flex items-center justify-between text-xs font-bold text-blue-600 border-t border-dashed border-slate-200 pt-1.5">
                                    <span>عرض 3 أشهر:</span>
                                    <span class="text-sm font-black text-blue-700"><?php echo e(number_format($plan['prices']['quarterly'])); ?> ج.م</span>
                                </div>
                                <?php if(isset($plan['original_prices']) && isset($plan['prices'])): ?>
                                    <div class="text-[9px] font-black text-emerald-600 text-left mt-1">
                                        وفر <?php echo e(number_format($plan['original_prices']['quarterly'] - $plan['prices']['quarterly'])); ?> ج.م عند الدفع ربع السنوي 🎉
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <ul class="space-y-3 mb-8 flex-1">
                        <?php $__currentLoopData = $plan['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <?php echo e($feature); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                    <?php if($plan['badge']): ?>
                        <div class="text-center">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-4 py-2 rounded-full"><?php echo e($plan['badge']); ?></span>
                        </div>
                    <?php elseif($key === 'trial'): ?>
                        <div class="text-center text-sm text-gray-500">الخطة التجريبية نشطة</div>
                    <?php else: ?>
                        <?php
                            $adminWhatsapp = '201150629726';
                            $message = rawurlencode("مرحباً، أنا الدكتور " . $user->name . "، أرغب في ترقية اشتراكي أو تجديد الاشتراك في باقة: " . $plan['name']);
                            $whatsappUrl = "https://wa.me/{$adminWhatsapp}?text={$message}";
                        ?>
                        <a href="<?php echo e($whatsappUrl); ?>" target="_blank" class="btn <?php echo e($key === 'pro' ? 'btn-primary' : 'btn-secondary'); ?> w-full text-center block">
                            <?php if($key === 'clinic'): ?> تواصل معنا <?php else: ?> الترقية إلى <?php echo e($plan['name']); ?> <?php endif; ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/subscription/index.blade.php ENDPATH**/ ?>