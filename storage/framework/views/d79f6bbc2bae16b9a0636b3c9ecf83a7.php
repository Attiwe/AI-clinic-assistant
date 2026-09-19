<div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white min-h-[360px]">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr
                class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                <th class="px-6 py-4 text-center w-12">#</th>
                <th class="px-6 py-4">المريض</th>
                <th class="px-6 py-4">معلومات الاتصال</th>
                <th class="px-6 py-4">آخر حجز / موعد</th>
                <th class="px-6 py-4">حالة الملف</th>
                <th class="px-6 py-4">المالية</th>
                <th class="px-6 py-4">الأشعة والتحاليل</th>
                <th class="px-6 py-4">التنبيهات الطبية</th>
                <th class="px-6 py-4 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php

                    $latestApp = $patient->appointments->sortByDesc('appointment_date')->first();
                    $status = $latestApp ? $latestApp->status : 'new';

                    // Map appointment status to Arabic labels and premium colors
                    $statusColor = match ($status) {
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'scheduled', 'confirmed', 'rescheduled' => 'bg-blue-50 text-blue-700 border-blue-100',
                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-100',
                        'missed' => 'bg-amber-50 text-amber-700 border-amber-100',
                        default => 'bg-slate-50 text-slate-600 border-slate-100',
                    };

                    $statusLabel = match ($status) {
                        'completed' => 'مكتمل',
                        'scheduled', 'confirmed', 'rescheduled' => 'مجدول',
                        'cancelled' => 'ملغي',
                        'missed' => 'فائت',
                        default => 'جديد',
                    };

                    // Dynamic soft colors for avatar circles based on name length
                    $avatarBg = match (strlen($patient->name) % 4) {
                        0 => 'bg-blue-50 text-blue-600',
                        1 => 'bg-emerald-50 text-emerald-600',
                        2 => 'bg-purple-50 text-purple-600',
                        default => 'bg-indigo-50 text-indigo-600',
                    };
                ?>
                <tr
                    class="hover:bg-blue-50/15 transition-all duration-200 group <?php echo e($patient->is_flagged ? 'bg-rose-50/20 hover:bg-rose-50/30' : ($status === 'missed' ? 'bg-amber-50/10 hover:bg-amber-50/20' : '')); ?> <?php echo e($patient->trashed() ? 'bg-gray-50/50 opacity-75' : ''); ?>">

                    <!-- Row number -->
                    <td class="px-6 py-4 text-center whitespace-nowrap">
                        <span
                            class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-gray-400 group-hover:bg-blue-100 group-hover:text-blue-600 font-bold text-xs transition-colors duration-200">
                            <?php echo e($loop->iteration); ?>

                        </span>
                    </td>

                    <!-- Patient & Avatar -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full <?php echo e($avatarBg); ?> flex items-center justify-center font-bold text-sm border border-white/50 shadow-inner shrink-0 transition-transform group-hover:scale-105">
                                <?php echo e(mb_substr($patient->name, 0, 1)); ?>

                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <?php if($patient->trashed()): ?>
                                        <span class="font-bold text-gray-600"><?php echo e($patient->name); ?></span>
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600 border border-gray-200">مؤرشف</span>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('patients.show', $patient)); ?>"
                                            class="font-bold text-gray-900 hover:text-blue-600 transition-colors">
                                            <?php echo e($patient->name); ?>

                                        </a>
                                    <?php endif; ?>

                                    <?php if($patient->is_flagged): ?>
                                        <span
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-50 text-rose-600 border border-rose-100"
                                            title="<?php echo e($patient->flag_reason); ?>">
                                            <svg class="w-3 h-3 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                                            </svg>
                                            <span>هام</span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-xs text-gray-400 mt-0.5">
                                    <?php echo e($patient->age ? $patient->age . ' سنة' : 'العمر غير محدد'); ?> •
                                    <?php echo e($patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : '-')); ?>

                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Contact info -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-semibold" dir="ltr"><?php echo e($patient->phone); ?></span>
                            <?php if($patient->address): ?>
                                <span class="text-xs text-gray-400 max-w-[180px] truncate"
                                    title="<?php echo e($patient->address); ?>"><?php echo e($patient->address); ?></span>
                            <?php endif; ?>

                        </div>
                    </td>

                    <!-- Booking Time / Last Visit -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <div class="flex flex-col gap-0.5">
                            <?php if($latestApp): ?>
                                <span
                                    class="font-medium text-gray-800"><?php echo e($latestApp->appointment_date->format('Y-m-d')); ?></span>
                                <span class="text-xs text-gray-400"
                                    dir="ltr"><?php echo e(\Carbon\Carbon::parse($latestApp->appointment_time)->format('h:i A')); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs italic">لا توجد حجوزات سابقة</span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <!-- File status badge -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($statusColor); ?> shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                            <?php echo e($statusLabel); ?>

                        </span>
                    </td>

                    <!-- Financial status badge -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php
                            $outstanding = $patient->outstanding_balance;
                            $totalPaid = $patient->total_paid;
                        ?>
                        <?php if($outstanding > 0): ?>
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold border border-amber-100 bg-amber-50 text-amber-700 shadow-sm"
                                title="مستحقات غير مدفوعة">
                                <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>مستحق: <?php echo e(number_format($outstanding, 2)); ?> ج.م</span>
                            </span>
                        <?php elseif($totalPaid > 0): ?>
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold border border-emerald-100 bg-emerald-50 text-emerald-700 shadow-sm"
                                title="تم سداد كافة الرسوم">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>مدفوع / خالص</span>
                            </span>
                        <?php else: ?>
                            <span class="text-xs text-gray-400 font-semibold">—</span>
                        <?php endif; ?>
                    </td>

                    <!-- Radiology & Lab Tests -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($patient->radiologies->count() > 0): ?>
                            <a href="<?php echo e(route('radiologies.index', $patient)); ?>"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100 hover:bg-blue-100 transition-colors shadow-sm"
                                title="عرض سجل الأشعة والتحاليل">
                                <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                                <span><?php echo e($patient->radiologies->count()); ?> فحص</span>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('radiologies.create', $patient)); ?>"
                                class="inline-flex items-center gap-1.5 text-xs text-gray-400 hover:text-blue-600 transition-colors font-bold"
                                title="إضافة أشعة أو تحليل جديد">
                                <svg class="w-3.5 h-3.5 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>إضافة فحص</span>
                            </a>
                        <?php endif; ?>
                    </td>

                    <!-- Smart Alerts -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex gap-1.5 flex-wrap">
                            <?php $alerts = $patient->smart_alerts; ?>
                            <?php $__empty_2 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <?php
                                    $badgeColor = match ($alert['level']) {
                                        'critical' => 'bg-red-50 text-red-700 border-red-100/80',
                                        'warning' => 'bg-amber-50 text-amber-700 border-amber-100/80',
                                        default => 'bg-blue-50 text-blue-700 border-blue-100/80',
                                    };
                                ?>
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[10px] font-bold border <?php echo e($badgeColor); ?> shadow-sm cursor-help hover:scale-105 transition-transform"
                                    title="<?php echo e($alert['message']); ?>">
                                    <span><?php echo e($alert['icon']); ?></span>
                                    <span><?php echo e($alert['title'] ?? $alert['message']); ?></span>
                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10px] font-bold border border-gray-100 bg-gray-50/50 text-gray-400">لا
                                    توجد تنبيهات</span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center" x-data="{ open: false }" :class="open ? 'relative z-30' : 'relative'">
                        <?php if($patient->trashed()): ?>
                            <div class="relative inline-block text-right">
                                <button type="button"
                                        @click="open = !open"
                                        @click.away="open = false"
                                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-xs font-bold text-gray-700 shadow-sm transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-gray-300 active:scale-95">
                                    <span>الإجراءات</span>
                                    <svg class="w-3.5 h-3.5 text-gray-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-cloak
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute left-0 <?php echo e($loop->remaining < 2 && $patients->count() > 2 ? 'bottom-full mb-1.5' : 'top-full mt-1.5'); ?> w-48 bg-white rounded-2xl shadow-xl border border-gray-100 p-1.5 z-50 text-right space-y-0.5"
                                     style="display: none;">
                                    <button type="button" 
                                            data-archived-patient="<?php echo e(json_encode([
                                                'id' => $patient->id,
                                                'name' => $patient->name,
                                                'deleted_at' => $patient->deleted_at?->format('Y-m-d H:i'),
                                                'archive_reason' => $patient->archive_reason ?? 'لا يوجد سبب محدد',
                                                'restore_url' => route('patients.restore', $patient->id),
                                                'force_delete_url' => route('patients.force-delete', $patient->id)
                                            ])); ?>"
                                            @click="open = false; $dispatch('open-archived-info', JSON.parse($el.getAttribute('data-archived-patient')))"
                                            class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-xl transition-colors cursor-pointer text-right">
                                        <span class="w-6 h-6 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z" />
                                            </svg>
                                        </span>
                                        <span>عرض بيانات الأرشيف</span>
                                    </button>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="relative inline-block text-right">
                                <button type="button"
                                        @click="open = !open"
                                        @click.away="open = false"
                                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200/90 text-xs font-bold text-gray-700 shadow-sm hover:shadow transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500/20 active:scale-95"
                                        :class="open ? 'bg-gray-50 ring-2 ring-blue-500/20 border-blue-200' : ''">
                                    <span>الإجراءات</span>
                                    <svg class="w-3.5 h-3.5 text-gray-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-cloak
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute left-0 <?php echo e($loop->remaining < 2 && $patients->count() > 2 ? 'bottom-full mb-1.5' : 'top-full mt-1.5'); ?> w-52 bg-white rounded-2xl shadow-xl border border-gray-100 p-1.5 z-50 text-right space-y-0.5 divide-y divide-gray-50"
                                     style="display: none;">
                                    
                                    <div class="space-y-0.5">
                                        <!-- View -->
                                        <a href="<?php echo e(route('patients.show', $patient)); ?>"
                                           class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-blue-600 hover:bg-blue-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </span>
                                            <span>عرض ملف المريض</span>
                                        </a>

                                        <!-- Edit -->
                                        <a href="<?php echo e(route('patients.edit', $patient)); ?>"
                                           class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-amber-600 hover:bg-amber-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </span>
                                            <span>تعديل البيانات</span>
                                        </a>

                                        <!-- Radiologies & Lab -->
                                        <a href="<?php echo e(route('radiologies.index', $patient)); ?>"
                                           class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-teal-600 hover:bg-teal-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                                </svg>
                                            </span>
                                            <span>سجل الأشعة والتحاليل</span>
                                        </a>
                                    </div>

                                    <div class="pt-1 mt-1">
                                        <!-- Archive / Delete -->
                                        <button type="button" 
                                                data-archive-info="<?php echo e(json_encode([
                                                    'id' => $patient->id,
                                                    'name' => $patient->name,
                                                    'action' => route('patients.destroy', $patient)
                                                ])); ?>"
                                                @click="open = false; $dispatch('open-archive-modal', JSON.parse($el.getAttribute('data-archive-info')))"
                                                class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50/70 rounded-xl transition-colors cursor-pointer text-right">
                                            <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </span>
                                            <span>أرشفة ملف المريض</span>
                                        </button>
                                    </div>

                                </div>
                            </div>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center text-gray-400 text-sm">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div
                                class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner text-blue-500">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد نتائج مطابقة</p>
                                <p class="text-xs text-gray-400 mt-1">يرجى تغيير فلاتر البحث للحصول على نتائج أفضل</p>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if($patients->hasPages()): ?>
    <div class="p-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <div class="text-xs font-semibold text-gray-500">
            عرض <span class="text-blue-600"><?php echo e($patients->firstItem()); ?></span> إلى <span
                class="text-blue-600"><?php echo e($patients->lastItem()); ?></span> من أصل <span
                class="text-blue-600"><?php echo e($patients->total()); ?></span> مريض
        </div>

        
        <nav class="flex items-center gap-1.5 pagination" role="navigation" aria-label="Pagination Navigation">
            
            <?php if($patients->onFirstPage()): ?>
                <span
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            <?php else: ?>
                <a href="<?php echo e($patients->appends(['filter' => $filter, 'search' => $searchTerm, 'status' => $appointmentStatus])->previousPageUrl()); ?>"
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            <?php endif; ?>

            
            <?php $__currentLoopData = $patients->appends(['filter' => $filter, 'search' => $searchTerm, 'status' => $appointmentStatus])->getUrlRange(1, $patients->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $patients->currentPage()): ?>
                    <span
                        class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-blue-500/20 border border-blue-600">
                        <?php echo e($page); ?>

                    </span>
                <?php else: ?>
                    <a href="<?php echo e($url); ?>"
                        class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                        <?php echo e($page); ?>

                    </a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($patients->hasMorePages()): ?>
                <a href="<?php echo e($patients->appends(['filter' => $filter, 'search' => $searchTerm, 'status' => $appointmentStatus])->nextPageUrl()); ?>"
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            <?php else: ?>
                <span
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            <?php endif; ?>
        </nav>
    </div>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/partials/table.blade.php ENDPATH**/ ?>