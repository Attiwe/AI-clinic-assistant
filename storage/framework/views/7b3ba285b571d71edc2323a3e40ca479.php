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
     <?php $__env->slot('title', null, []); ?> المتابعات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> المتابعات عبر واتساب <?php $__env->endSlot(); ?>

    <!-- Needs Review Section -->
    <?php if($needsReview->count() > 0): ?>
    <div class="card p-0 overflow-hidden border-red-100 shadow-sm shadow-red-100 mb-8">
        <div class="p-4 bg-red-50 border-b border-red-100 flex items-center justify-between">
            <h3 class="font-bold text-red-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                ردود تحتاج مراجعتك (<?php echo e($needsReview->total()); ?>)
            </h3>
        </div>
        <div class="divide-y divide-red-100">
            <?php $__currentLoopData = $needsReview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-4 bg-white hover:bg-red-50/30 transition-colors flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <a href="<?php echo e(route('patients.show', $followup->patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600"><?php echo e($followup->patient->name); ?></a>
                            <span class="text-xs text-gray-500"><?php echo e($followup->reply_received_at?->diffForHumans()); ?></span>
                        </div>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100">"<?php echo e($followup->patient_reply); ?>"</p>
                    </div>
                    <form action="<?php echo e(route('follow-ups.review', $followup)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-primary btn-sm whitespace-nowrap">تعليم كمقروء</button>
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if($needsReview->hasPages()): ?>
            <div class="p-4 border-t border-red-100 bg-white">
                <?php echo e($needsReview->links()); ?>

            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Pending Follow-ups -->
    <div class="card p-0 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-900">متابعات مجدولة (قيد الانتظار)</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>المريض</th>
                        <th>موعد الإرسال</th>
                        <th>تاريخ الزيارة</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="font-medium">
                                <a href="<?php echo e(route('patients.show', $followup->patient)); ?>" class="text-gray-900 hover:text-blue-600"><?php echo e($followup->patient->name); ?></a>
                            </td>
                            <td>
                                <form action="<?php echo e(route('follow-ups.reschedule', $followup)); ?>" method="POST" class="flex items-center gap-2">
                                    <?php echo csrf_field(); ?>
                                    <input type="datetime-local" name="scheduled_at" value="<?php echo e($followup->scheduled_at->format('Y-m-d\TH:i')); ?>" class="form-input text-xs py-1 px-2 border rounded w-44" dir="ltr">
                                    <button type="submit" class="btn btn-primary btn-sm py-1 px-2 text-xs">تحديث</button>
                                </form>
                            </td>
                            <td><?php echo e($followup->appointment->appointment_date->format('Y-m-d')); ?></td>
                            <td>
                                <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $followup->status,'label' => $followup_label ?? $followup->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($followup->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($followup_label ?? $followup->status_label)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                            </td>
                            <td>
                                <?php if($followup->status === 'pending'): ?>
                                    <form action="<?php echo e(route('follow-ups.send', $followup)); ?>" method="POST" class="inline mr-3">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="text-green-600 hover:text-green-700 font-bold text-xs ml-2">
                                            إرسال الآن
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form action="<?php echo e(route('follow-ups.destroy', $followup)); ?>" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء هذه المتابعة المجدولة؟');" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-xs">
                                        إلغاء المتابعة
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-500">لا توجد رسائل متابعة مجدولة.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($pending->hasPages()): ?>
            <div class="p-4 border-t border-gray-100">
                <?php echo e($pending->links()); ?>

            </div>
        <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/follow-ups/index.blade.php ENDPATH**/ ?>