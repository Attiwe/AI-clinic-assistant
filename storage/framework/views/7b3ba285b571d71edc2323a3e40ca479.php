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

    <div class="max-w-7xl mx-auto space-y-6">

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">سجل المتابعات المجدولة</h2>
                <p class="text-sm text-gray-500 mt-1">إرسال ومتابعة التوصيات الطبية تلقائياً لمرضاك لضمان تحسنهم المستمر</p>
            </div>
        </div>

        <!-- Needs Review Section -->
        <?php if($needsReview->count() > 0): ?>
        <div class="bg-white rounded-3xl border border-red-150 overflow-hidden shadow-sm mb-6 animate-fadeIn">
            <div class="p-4 bg-red-50/50 border-b border-red-100 flex items-center justify-between">
                <h3 class="font-bold text-red-900 flex items-center gap-2">
                    <span class="text-lg">🔔</span>
                    ردود تحتاج مراجعتك (<?php echo e($needsReview->total()); ?>)
                </h3>
            </div>
            <div class="divide-y divide-red-100">
                <?php $__currentLoopData = $needsReview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-5 hover:bg-red-50/10 transition-colors flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-2 flex-1">
                            <div class="flex items-center gap-3">
                                <a href="<?php echo e(route('patients.show', $followup->patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-sm"><?php echo e($followup->patient->name); ?></a>
                                <span class="text-xs text-gray-400 font-medium"><?php echo e($followup->reply_received_at?->diffForHumans()); ?></span>
                            </div>
                            <p class="text-xs text-red-800 bg-red-50/40 p-3.5 rounded-2xl border border-red-100/40 leading-relaxed font-medium">"<?php echo e($followup->patient_reply); ?>"</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="<?php echo e(route('follow-ups.show', $followup)); ?>" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-sm hover:shadow transition-all cursor-pointer">
                                مراجعة والرد 💬
                            </a>
                            <form action="<?php echo e(route('follow-ups.review', $followup)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-extrabold text-xs shadow-sm transition-all cursor-pointer">
                                    تعليم كمقروء
                                </button>
                            </form>
                        </div>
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
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/20 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <span class="text-xl">📅</span>
                    <h3 class="font-bold text-gray-900 text-sm">متابعات مجدولة (قيد الانتظار)</h3>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">المريض</th>
                            <th class="px-6 py-4">موعد الإرسال المجدول</th>
                            <th class="px-6 py-4">تاريخ الزيارة الأصلية</th>
                            <th class="px-6 py-4">حالة المتابعة</th>
                            <th class="px-6 py-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-blue-50/10 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <a href="<?php echo e(route('patients.show', $followup->patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-sm">
                                            <?php echo e($followup->patient->name); ?>

                                        </a>
                                        <span class="text-xs text-gray-400 mt-0.5" dir="ltr"><?php echo e($followup->patient->phone); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="<?php echo e(route('follow-ups.reschedule', $followup)); ?>" method="POST" class="flex items-center gap-2 flex-wrap max-w-sm">
                                        <?php echo csrf_field(); ?>
                                        <input type="datetime-local" name="scheduled_at" value="<?php echo e($followup->scheduled_at->format('Y-m-d\TH:i')); ?>" class="rounded-xl border border-gray-200/80 px-3 py-1.5 text-xs focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white font-medium text-gray-700" dir="ltr">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-xs font-bold transition-all shrink-0 cursor-pointer">تحديث</button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                                    <?php echo e($followup->appointment->appointment_date->format('Y-m-d')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                        // Status design matching statuses
                                        $statusClass = match($followup->status) {
                                            'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                            'sent' => 'bg-blue-50 text-blue-700 border-blue-100',
                                            'replied' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                            default => 'bg-gray-50 text-gray-600 border-gray-100'
                                        };
                                        $statusLabel = match($followup->status) {
                                            'pending' => 'مجدولة',
                                            'sent' => 'تم الإرسال',
                                            'replied' => 'تم الرد',
                                            default => $followup->status
                                        };
                                    ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($statusClass); ?>">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                                        <?php echo e($statusLabel); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <?php if($followup->status === 'pending'): ?>
                                            <form action="<?php echo e(route('follow-ups.send', $followup)); ?>" method="POST" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white text-xs font-bold transition-all cursor-pointer">
                                                    إرسال الآن
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form action="<?php echo e(route('follow-ups.destroy', $followup)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'إلغاء المتابعة المجدولة', 'هل أنت متأكد من إلغاء هذه المتابعة المجدولة للمريض «<?php echo e($followup->patient->name); ?>»؟')"
                                                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition-all cursor-pointer">
                                                إلغاء المتابعة
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                            📂
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-700 text-base">لا توجد رسائل متابعة مجدولة</p>
                                            <p class="text-xs text-gray-400 mt-1">سيتم جدولة رسائل المتابعة تلقائياً عند إتمام المواعيد</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if($pending->hasPages()): ?>
                <div class="p-6 border-t border-gray-100 flex justify-between items-center pagination">
                    <?php echo e($pending->links()); ?>

                </div>
            <?php endif; ?>
        </div>

        <!-- Sent / Active Follow-ups -->
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/20 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <span class="text-xl">💬</span>
                    <h3 class="font-bold text-gray-900 text-sm">متابعات نشطة (تم الإرسال وانتظار الرد)</h3>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">المريض</th>
                            <th class="px-6 py-4">تاريخ الإرسال</th>
                            <th class="px-6 py-4">تاريخ الزيارة الأصلية</th>
                            <th class="px-6 py-4">حالة المتابعة</th>
                            <th class="px-6 py-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $sent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-blue-50/10 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <a href="<?php echo e(route('patients.show', $followup->patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-sm">
                                            <?php echo e($followup->patient->name); ?>

                                        </a>
                                        <span class="text-xs text-gray-400 mt-0.5" dir="ltr"><?php echo e($followup->patient->phone); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-700 font-medium">
                                    <?php echo e($followup->sent_at?->format('Y-m-d h:i A')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                                    <?php echo e($followup->appointment->appointment_date->format('Y-m-d')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border bg-blue-50 text-blue-700 border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                                        تم الإرسال (انتظار المريض)
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="<?php echo e(route('follow-ups.show', $followup)); ?>" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white text-xs font-bold transition-all cursor-pointer">
                                            عرض المحادثة 💬
                                        </a>
                                        <form action="<?php echo e(route('follow-ups.destroy', $followup)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'إلغاء المتابعة', 'هل أنت متأكد من إلغاء هذه المتابعة للمريض «<?php echo e($followup->patient->name); ?>»؟')"
                                                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition-all cursor-pointer">
                                                إلغاء المتابعة
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                            💬
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-700 text-base">لا توجد متابعات نشطة مرسلة</p>
                                            <p class="text-xs text-gray-400 mt-1">المتابعات التي يتم إرسالها وتنتظر رد المريض ستظهر هنا</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if($sent->hasPages()): ?>
                <div class="p-6 border-t border-gray-100 flex justify-between items-center pagination">
                    <?php echo e($sent->links()); ?>

                </div>
            <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/follow-ups/index.blade.php ENDPATH**/ ?>