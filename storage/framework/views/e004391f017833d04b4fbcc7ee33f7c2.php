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
     <?php $__env->slot('title', null, []); ?> مراجعة المتابعة <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> مراجعة رد المريض <?php $__env->endSlot(); ?>

    <div class="card max-w-3xl mx-auto">
        <div class="flex items-center gap-4 border-b pb-4 mb-6">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl font-bold">
                <?php echo e(mb_substr($followUp->patient->name, 0, 1)); ?>

            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900"><?php echo e($followUp->patient->name); ?></h2>
                <p class="text-sm text-gray-500">موعد الإرسال: <?php echo e($followUp->scheduled_at->format('Y-m-d h:i A')); ?></p>
            </div>
            <div class="mr-auto">
                <span class="badge bg-<?php echo e($followUp->risk_level === 'critical' ? 'red' : ($followUp->risk_level === 'warning' ? 'yellow' : 'green')); ?>-100 text-<?php echo e($followUp->risk_level === 'critical' ? 'red' : ($followUp->risk_level === 'warning' ? 'yellow' : 'green')); ?>-800">
                    مستوى الخطورة: <?php echo e($followUp->risk_level_label); ?>

                </span>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 relative">
                <span class="text-xs font-bold text-gray-400 absolute -top-2 bg-white px-2 right-4">الرسالة المرسلة للمريض</span>
                <p class="text-gray-700 text-sm mt-2"><?php echo e($followUp->message_sent ?? 'رسالة متابعة تلقائية...'); ?></p>
            </div>

            <?php if($followUp->status === 'replied'): ?>
                <div class="bg-blue-50/50 p-4 rounded-lg border border-blue-100 relative">
                    <span class="text-xs font-bold text-blue-500 absolute -top-2 bg-white px-2 right-4">رد المريض</span>
                    <p class="text-gray-900 font-medium mt-2">"<?php echo e($followUp->patient_reply); ?>"</p>
                    <span class="text-xs text-gray-400 block mt-2"><?php echo e($followUp->reply_received_at?->diffForHumans()); ?></span>
                </div>

                <?php if($followUp->ai_analysis): ?>
                    <?php
                        $analysis = is_string($followUp->ai_analysis) ? json_decode($followUp->ai_analysis, true) : $followUp->ai_analysis;
                    ?>
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-100 mt-4">
                        <h4 class="font-bold text-purple-900 mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            تحليل الذكاء الاصطناعي
                        </h4>
                        <p class="text-purple-800 text-sm"><?php echo e($analysis['analysis'] ?? 'لا يوجد تحليل مفصل متاح.'); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="mt-8 flex gap-3 pt-4 border-t">
            <?php if($followUp->requires_doctor_review): ?>
                <form action="<?php echo e(route('follow-ups.review', $followUp)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-primary px-8">تعليم كمقروء (تمت المراجعة)</button>
                </form>
            <?php endif; ?>
            <a href="<?php echo e(route('patients.show', $followUp->patient)); ?>" class="btn btn-secondary">فتح ملف المريض</a>
            <a href="<?php echo e(route('follow-ups.index')); ?>" class="btn btn-secondary border-transparent">العودة</a>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/follow-ups/show.blade.php ENDPATH**/ ?>