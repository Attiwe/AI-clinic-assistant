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

    <div class="max-w-7xl mx-auto space-y-8 animate-fadeIn">

        
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-[2rem] p-8 shadow-md relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_50%,rgba(255,255,255,0.08),transparent)] pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div class="space-y-2">
                    <h2 class="text-3xl font-extrabold tracking-tight">سجل المتابعات 💬</h2>
                    <p class="text-blue-100 text-sm max-w-xl leading-relaxed">متابعة التوصيات الطبية لمرضاك بشكل تلقائي وتفاعلي عبر الذكاء الاصطناعي لضمان تحسنهم المستمر دون عناء.</p>
                </div>
                <div class="flex gap-3 shrink-0">
                    <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-md text-white border border-white/20 text-xs font-bold gap-2 shadow-inner">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        مستشار الذكاء الاصطناعي نشط
                    </span>
                </div>
            </div>
        </div>

        
        <audio id="reviewAlertAudio" preload="auto" src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACAgICAgICAgICAgICAf3+AgYGBgYGBgYGBgYGAfn19fX5/gIGCg4SEhISEg4KBf359fHt7fH1+gIGDhIWGh4eHhoWEgoB+fHt6ent8foGDhYeIiYmJiIeFg4F+fHp5eXp7fX+Ch4uOkJKSkpKQjoqGgn56d3Z3eHt/g4iNk5eam5uamJWRjIaAe3d1dHV4fIGIjpWboaSlpaShnpiRiYJ7dnFvcHR6gYmSm6SrsLKysa6ooZiOhXtza2lqbnZ/iZSfqrO6vr6+u7WtpJmNgndtZWNlanuFkZ6qtr/Gy8vKxb2zqJyPgnZrYV5fZG96hp2wvsjR19jX0sq+sqSVhndtYVtZXmp4hpaltb/K1tzc2dPLwLKkk4F0Z1xTUVVfb4GTqLrI09zi4t7Wy7ytoZCAdWlcUk5SXG5/k6e7yNTe5eXh2tHDs6OTgndqX1NPUV1vgJWrvMrV3+bm4tvUxrWlk4N3al1TT1FdcICVq7zK1d/m5+Lb08W0pJKBd2peU09SXXCAlavAzNjg5ubi29PDtaSRgHVqXlNPUl1wgpesv8zX4OXl4drSxLOkkYF1al5UT1JdcIGVq7/M2ODl5eHa0sS0pJKCd2pfVE9SXXCAlavAzNjg5eXh2tLEtKSSgndrX1RPUl1wgJWrwMzY4OXl4drSxLSkkYF1al5UT1JdcIGVq7/M2ODl5eHa0sS0pJKCd2peVE9SXXCAlau/zNjg5eXh2tLEtKSSgndqXlRPUl1w" style="display:none;"></audio>

        <!-- Needs Review Section -->
        <div id="needsReviewSection" class="bg-white rounded-[2rem] border border-rose-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 animate-fadeIn">
            <div class="p-6 bg-gradient-to-r from-rose-500/10 to-orange-500/5 border-b border-rose-100 flex items-center justify-between">
                <h3 class="font-extrabold text-rose-950 flex items-center gap-3">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-rose-500 text-white text-base shadow-md">🔔</span>
                    <span id="needsReviewTitle">ردود عاجلة تحتاج مراجعتك (<?php echo e($unreadCount); ?>)</span>
                </h3>
            </div>
            <div id="needsReviewBody" class="divide-y divide-rose-50/60">
                <?php $__empty_1 = true; $__currentLoopData = $needsReview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-6 transition-colors duration-200 flex flex-col md:flex-row md:items-center justify-between gap-6 <?php echo e($followup->doctor_reviewed_at ? 'bg-slate-50/50 opacity-75 hover:bg-slate-50' : 'hover:bg-rose-50/10'); ?>">
                        <div class="space-y-3 flex-1">
                            <div class="flex items-center gap-3 flex-wrap">
                                <a href="<?php echo e(route('patients.show', $followup->patient)); ?>" class="font-extrabold text-gray-900 hover:text-blue-600 transition-colors text-sm">
                                    <?php echo e($followup->patient->name); ?>

                                </a>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-2xs font-semibold bg-rose-150 text-rose-700 border border-rose-200/30">
                                    <?php echo e($followup->reply_received_at?->diffForHumans()); ?>

                                </span>
                                <?php if($followup->aiConversations->where('escalated_to_human', true)->isNotEmpty()): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 shadow-3xs">
                                        ⚠️ تم تحويل استفسارك للدكتور — سيتواصل معاك قريب
                                    </span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-rose-900 bg-rose-50/40 p-4 rounded-2xl border border-rose-100/40 leading-relaxed font-medium">"<?php echo e($followup->patient_reply); ?>"</p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <a href="<?php echo e(route('follow-ups.show', $followup)); ?>" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer">
                                مراجعة والرد 💬
                            </a>
                            <?php if(!$followup->doctor_reviewed_at): ?>
                                <form action="<?php echo e(route('follow-ups.review', $followup)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-150 text-gray-700 border border-gray-200/85 font-extrabold text-xs shadow-sm hover:shadow transition-all duration-200 cursor-pointer">
                                        تعليم كمقروء
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-3xs">
                                    ✅ تمت المراجعة
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-gray-400 text-sm bg-rose-50/5">
                        <div class="flex flex-col items-center justify-center gap-3 animate-fadeIn">
                            <div class="w-16 h-16 rounded-3xl bg-rose-500/10 flex items-center justify-center border border-rose-200/20 text-rose-500 shadow-inner text-xl">
                                🔔
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد ردود تحتاج مراجعتك</p>
                                <p class="text-xs text-gray-400 mt-1">عندما يقوم المريض بالرد أو تصعيد استفساره، ستظهر الحالات هنا فوراً.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php if($needsReview->hasPages()): ?>
                <div class="p-5 border-t border-rose-100 bg-white">
                    <?php echo e($needsReview->links()); ?>

                </div>
            <?php endif; ?>
        </div>

        <!-- Pending Follow-ups -->
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/30 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-amber-500 text-white text-base shadow-md">📅</span>
                    <h3 class="font-extrabold text-gray-900 text-sm">متابعات مجدولة (قيد الانتظار)</h3>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">المريض</th>
                            <th class="px-6 py-4">موعد الإرسال المجدول</th>
                            <th class="px-6 py-4">تاريخ الزيارة الأصلية</th>
                            <th class="px-6 py-4">حالة المتابعة</th>
                            <th class="px-6 py-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-blue-50/5 transition-colors duration-155">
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
                                        <form action="<?php echo e(route('follow-ups.destroy', $followup)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'إلغاء المتابعة المجدولة', 'هل أنت متأكد من إلغاء هذه المتابعة المجدولة للمريض «<?php echo e($followup->patient->name); ?>»؟')"
                                                    class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-extrabold text-xs border border-rose-100 transition-all duration-200 cursor-pointer shadow-2xs">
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
                                        <div class="w-16 h-16 rounded-3xl bg-blue-50/30 flex items-center justify-center border border-blue-100/20 shadow-inner text-xl">
                                            📅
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
                <div class="p-6 border-t border-gray-100 flex justify-between items-center pagination bg-gray-50/20">
                    <?php echo e($pending->links()); ?>

                </div>
            <?php endif; ?>
        </div>

        <!-- Sent / Active Follow-ups -->
        <?php if($sent->count() > 0): ?>
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/30 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-500 text-white text-base shadow-md">💬</span>
                    <h3 class="font-extrabold text-gray-900 text-sm">متابعات نشطة (تم الإرسال وانتظار الرد)</h3>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">المريض</th>
                            <th class="px-6 py-4">تاريخ الإرسال</th>
                            <th class="px-6 py-4">تاريخ الزيارة الأصلية</th>
                            <th class="px-6 py-4">حالة المتابعة</th>
                            <th class="px-6 py-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $sent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-blue-50/5 transition-colors duration-155">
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
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border bg-blue-50 text-blue-700 border-blue-100 shadow-3xs">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0 bg-blue-500 animate-ping"></span>
                                        تم الإرسال (انتظار الرد)
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="<?php echo e(route('follow-ups.show', $followup)); ?>" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-650 hover:text-white font-extrabold text-xs border border-blue-100 transition-all duration-200 cursor-pointer shadow-3xs">
                                            عرض المحادثة 💬
                                        </a>
                                        <form action="<?php echo e(route('follow-ups.destroy', $followup)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'إلغاء المتابعة', 'هل أنت متأكد من إلغاء هذه المتابعة للمريض «<?php echo e($followup->patient->name); ?>»؟')"
                                                    class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-extrabold text-xs border border-rose-100 transition-all duration-200 cursor-pointer shadow-3xs">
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
                                        <div class="w-16 h-16 rounded-3xl bg-blue-50/30 flex items-center justify-center border border-blue-100/20 shadow-inner text-xl">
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
                <div class="p-6 border-t border-gray-100 flex justify-between items-center pagination bg-gray-50/20">
                    <?php echo e($sent->links()); ?>

                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Replied Follow-ups / Chat History -->
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/30 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-500 text-white text-base shadow-md">💬</span>
                    <h3 class="font-extrabold text-gray-900 text-sm">سجل الردود والمحادثات المستلمة</h3>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">المريض</th>
                            <th class="px-6 py-4">آخر رد من المريض</th>
                            <th class="px-6 py-4">تاريخ استلام الرد</th>
                            <th class="px-6 py-4">حالة المراجعة</th>
                            <th class="px-6 py-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $replied; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-blue-50/5 transition-colors duration-155">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <a href="<?php echo e(route('patients.show', $followup->patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-sm">
                                            <?php echo e($followup->patient->name); ?>

                                        </a>
                                        <span class="text-xs text-gray-400 mt-0.5" dir="ltr"><?php echo e($followup->patient->phone); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-xs text-gray-700 font-medium truncate max-w-xs">"<?php echo e($followup->patient_reply); ?>"</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-750 font-medium">
                                    <?php echo e($followup->reply_received_at?->format('Y-m-d h:i A')); ?>

                                    <span class="text-[10px] text-gray-400 block mt-0.5"><?php echo e($followup->reply_received_at?->diffForHumans()); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($followup->doctor_reviewed_at): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ✅ تمت المراجعة
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border bg-rose-50 text-rose-700 border-rose-100 shadow-3xs animate-pulse">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            غير مقروء
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="<?php echo e(route('follow-ups.show', $followup)); ?>" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-650 hover:text-white font-extrabold text-xs border border-blue-100 transition-all duration-200 cursor-pointer shadow-3xs">
                                            عرض المحادثة والرد 💬
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <div class="w-16 h-16 rounded-3xl bg-blue-50/30 flex items-center justify-center border border-blue-100/20 shadow-inner text-xl">
                                            💬
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-700 text-base">لا توجد ردود مستلمة بعد</p>
                                            <p class="text-xs text-gray-400 mt-1">المحادثات والردود المستلمة من المرضى ستظهر هنا لتتمكن من مراجعتها في أي وقت</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($replied->hasPages()): ?>
                <div class="p-6 border-t border-gray-100 flex justify-between items-center pagination bg-gray-50/20">
                    <?php echo e($replied->links()); ?>

                </div>
            <?php endif; ?>
        </div>

        <!-- Cancelled Follow-ups -->
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden" x-data="{ isOpen: false }">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/20 flex justify-between items-center cursor-pointer select-none" @click="isOpen = !isOpen">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-gray-450 text-white text-base shadow-sm">🗑️</span>
                    <h3 class="font-bold text-gray-900 text-sm">متابعات ملغاة (أرشيف المتابعات)</h3>
                    <span class="bg-gray-100 text-gray-600 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                        <?php echo e($cancelled->total()); ?>

                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400 font-medium" x-text="isOpen ? 'اضغط لإخفاء الجدول' : 'اضغط لعرض الجدول'">اضغط لعرض الجدول</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>

            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-1" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-1">
                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                                <th class="px-6 py-4">المريض</th>
                                <th class="px-6 py-4">تاريخ الإلغاء</th>
                                <th class="px-6 py-4">الحالة قبل الإلغاء</th>
                                <th class="px-6 py-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php $__empty_1 = true; $__currentLoopData = $cancelled; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                                        <?php echo e($followup->deleted_at?->format('Y-m-d h:i A')); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                            $statusClass = match($followup->status) {
                                                'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                                'sent' => 'bg-blue-50 text-blue-700 border-blue-100',
                                                'replied' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                                default => 'bg-gray-50 text-gray-600 border-gray-100'
                                            };
                                            $statusLabel = match($followup->status) {
                                                'pending' => 'مجدولة (قبل الإلغاء)',
                                                'sent' => 'مرسلة (قبل الإلغاء)',
                                                'replied' => 'تم الرد (قبل الإلغاء)',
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
                                            <form action="<?php echo e(route('follow-ups.restore', $followup->id)); ?>" method="POST" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white font-extrabold text-xs shadow-sm transition-all cursor-pointer">
                                                    استعادة المتابعة والدردشة 🔄
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-400 text-sm">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                                🗑️
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700 text-base">لا توجد متابعات ملغاة</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($cancelled->hasPages()): ?>
                    <div class="p-6 border-t border-gray-100 flex justify-between items-center pagination bg-gray-50/20">
                        <?php echo e($cancelled->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>


    
    <script>
    (function() {
        const POLL_INTERVAL = 15000; // 15 seconds
        const POLL_URL = <?php echo json_encode(route('follow-ups.needs-review-json'), 15, 512) ?>;
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content;

        let lastKnownCount = <?php echo e($unreadCount); ?>;
        let lastKnownIds = <?php echo json_encode($needsReview->pluck('id')->toArray(), 15, 512) ?>;

        function playAlertSound() {
            try {
                const audio = document.getElementById('reviewAlertAudio');
                if (audio) {
                    audio.currentTime = 0;
                    audio.play().catch(() => {});
                }
            } catch(e) {}
        }

        function buildItemHtml(item) {
            let escalatedBadge = '';
            if (item.escalated) {
                escalatedBadge = `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 shadow-3xs">⚠️ تم تحويل استفسارك للدكتور — سيتواصل معاك قريب</span>`;
            }

            let reviewAction = '';
            let rowClass = 'hover:bg-rose-50/10';
            if (item.is_reviewed) {
                rowClass = 'bg-slate-50/50 opacity-75 hover:bg-slate-50';
                reviewAction = `<span class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-3xs">✅ تمت المراجعة</span>`;
            } else {
                reviewAction = `
                <form action="${item.review_url}" method="POST" class="inline">
                    <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-150 text-gray-700 border border-gray-200/85 font-extrabold text-xs shadow-sm hover:shadow transition-all duration-200 cursor-pointer">تعليم كمقروء</button>
                </form>`;
            }

            return `
            <div class="p-6 transition-colors duration-200 flex flex-col md:flex-row md:items-center justify-between gap-6 animate-fadeIn ${rowClass}">
                <div class="space-y-3 flex-1">
                    <div class="flex items-center gap-3 flex-wrap">
                        <a href="${item.patient_url}" class="font-extrabold text-gray-900 hover:text-blue-600 transition-colors text-sm">${item.patient_name}</a>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-2xs font-semibold bg-rose-150 text-rose-700 border border-rose-200/30">${item.reply_received_at || ''}</span>
                        ${escalatedBadge}
                    </div>
                    <p class="text-xs text-rose-900 bg-rose-50/40 p-4 rounded-2xl border border-rose-100/40 leading-relaxed font-medium">"${item.patient_reply || ''}"</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="${item.show_url}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer">مراجعة والرد 💬</a>
                    ${reviewAction}
                </div>
            </div>`;
        }

        function buildEmptyHtml() {
            return `
            <div class="p-8 text-center text-gray-400 text-sm bg-rose-50/5">
                <div class="flex flex-col items-center justify-center gap-3 animate-fadeIn">
                    <div class="w-16 h-16 rounded-3xl bg-rose-500/10 flex items-center justify-center border border-rose-200/20 text-rose-500 shadow-inner text-xl">🔔</div>
                    <div>
                        <p class="font-bold text-gray-700 text-base">لا توجد ردود تحتاج مراجعتك</p>
                        <p class="text-xs text-gray-400 mt-1">عندما يقوم المريض بالرد أو تصعيد استفساره، ستظهر الحالات هنا فوراً.</p>
                    </div>
                </div>
            </div>`;
        }

        function pollNeedsReview() {
            fetch(POLL_URL, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                const newIds = data.items.map(i => i.id);
                const hasNewItems = newIds.some(id => !lastKnownIds.includes(id));

                // Only update DOM if something changed
                if (data.count !== lastKnownCount || hasNewItems) {
                    // Update title count
                    const titleEl = document.getElementById('needsReviewTitle');
                    if (titleEl) titleEl.textContent = `ردود عاجلة تحتاج مراجعتك (${data.count})`;

                    // Rebuild body
                    const bodyEl = document.getElementById('needsReviewBody');
                    if (bodyEl) {
                        if (data.count === 0) {
                            bodyEl.innerHTML = buildEmptyHtml();
                        } else {
                            bodyEl.innerHTML = data.items.map(buildItemHtml).join('');
                        }
                    }

                    // Play sound only for genuinely new items
                    if (hasNewItems && data.count > 0) {
                        playAlertSound();
                    }

                    lastKnownCount = data.count;
                    lastKnownIds = newIds;
                }
            })
            .catch(() => {}); // Silently ignore network errors
        }

        // Start polling
        setInterval(pollNeedsReview, POLL_INTERVAL);
    })();
    </script>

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