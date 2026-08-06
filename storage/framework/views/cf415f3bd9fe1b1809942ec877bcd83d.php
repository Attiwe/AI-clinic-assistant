<div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                <th class="px-6 py-4">المريض</th>
                <th class="px-6 py-4">التنبيهات الطبية</th>
                <th class="px-6 py-4">التاريخ واليوم</th>
                <th class="px-6 py-4">الوقت</th>
                <th class="px-6 py-4">نوع الزيارة</th>
                <th class="px-6 py-4">الحالة</th>
                <th class="px-6 py-4">الدفع</th>
                <th class="px-6 py-4 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    // Dynamic soft colors for patient avatars
                    $avatarBg = match(strlen($apt->patient?->name ?? '') % 4) {
                        0 => 'bg-blue-50 text-blue-600',
                        1 => 'bg-emerald-50 text-emerald-600',
                        2 => 'bg-purple-50 text-purple-600',
                        default => 'bg-indigo-50 text-indigo-600',
                    };

                    // Appointment Type Badges
                    $typeColor = match($apt->type) {
                        'first_visit' => 'bg-purple-50 text-purple-700 border-purple-100',
                        'follow_up' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                        'emergency' => 'bg-rose-50 text-rose-700 border-rose-100',
                        'routine_check' => 'bg-teal-50 text-teal-700 border-teal-100',
                        default => 'bg-slate-50 text-slate-600 border-slate-100',
                    };

                    // Appointment Status Badges
                    $statusColor = match($apt->status) {
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'scheduled', 'confirmed' => 'bg-blue-50 text-blue-700 border-blue-100',
                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-100',
                        'missed' => 'bg-amber-50 text-amber-700 border-amber-100',
                        'rescheduled' => 'bg-purple-50 text-purple-700 border-purple-100',
                        default => 'bg-slate-50 text-slate-600 border-slate-100',
                    };

                    // Detect appointments about to be auto-marked as missed (within 30-min grace window)
                    $isAboutToBeMissed = false;
                    $minutesUntilMissed = null;
                    if (
                        in_array($apt->status, ['scheduled', 'confirmed']) &&
                        $apt->appointment_date->isToday()
                    ) {
                        $aptDateTime = \Carbon\Carbon::parse(
                            $apt->appointment_date->toDateString() . ' ' . $apt->appointment_time
                        );
                        $diffMins = now()->diffInMinutes($aptDateTime, false); // negative = past
                        // Warning zone: appointment time has passed but within the 30-min grace period
                        if ($diffMins <= 0 && $diffMins > -30) {
                            $isAboutToBeMissed = true;
                            $minutesUntilMissed = 30 + $diffMins; // remaining grace minutes
                        }
                        // Also warn if appointment is in the next 10 minutes (upcoming warning)
                        if ($diffMins > 0 && $diffMins <= 10) {
                            $isAboutToBeMissed = true;
                            $minutesUntilMissed = null; // upcoming, not yet past
                        }
                    }
                ?>
                <tr class="hover:bg-blue-50/15 transition-all duration-200 group <?php echo e($apt->trashed() ? 'bg-gray-50/50 opacity-75' : ''); ?> <?php echo e($apt->status === 'missed' ? 'bg-amber-50/20 hover:bg-amber-50/30' : ''); ?> <?php echo e($isAboutToBeMissed ? 'bg-orange-50/40 hover:bg-orange-50/60' : ''); ?>">
                    
                    <!-- Patient Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full <?php echo e($avatarBg); ?> flex items-center justify-center font-bold text-sm border border-white/50 shadow-inner shrink-0 transition-transform group-hover:scale-105">
                                <?php echo e(mb_substr($apt->patient?->name ?? '?', 0, 1)); ?>

                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <?php if(!$apt->patient || $apt->trashed()): ?>
                                        <span class="font-bold text-gray-600"><?php echo e($apt->patient?->name ?? 'مريض محذوف'); ?></span>
                                        <?php if($apt->trashed()): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600 border border-gray-200">مؤرشف</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('patients.show', $apt->patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors">
                                            <?php echo e($apt->patient->name); ?>

                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if($apt->patient?->is_flagged): ?>
                                        <span class="text-xs" title="تنبيه طبي نشط">🚩</span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-xs text-gray-400 mt-0.5" dir="ltr">
                                    <?php echo e($apt->patient?->phone); ?>

                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Medical Alerts Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex gap-1.5 flex-wrap">
                            <?php $alerts = $apt->patient?->smart_alerts ?? []; ?>
                            <?php $__empty_2 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <?php
                                    $badgeColor = match($alert['level']) {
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
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10px] font-bold border border-gray-100 bg-gray-50/50 text-gray-400">لا توجد تنبيهات</span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <!-- Date Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-bold text-gray-800"><?php echo e($apt->appointment_date->format('Y-m-d')); ?></span>
                            <span class="text-xs text-gray-400">
                                <?php
                                    $daysAr = [
                                        'Monday' => 'الأثنين', 'Tuesday' => 'الثلاثاء', 'Wednesday' => 'الأربعاء',
                                        'Thursday' => 'الخميس', 'Friday' => 'الجمعة', 'Saturday' => 'السبت', 'Sunday' => 'الأحد'
                                    ];
                                    $dayEnglish = $apt->appointment_date->format('l');
                                    echo $daysAr[$dayEnglish] ?? $dayEnglish;
                                ?>
                            </span>
                        </div>
                    </td>

                    <!-- Time Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                        <div class="flex flex-col items-end gap-1">
                            <div class="flex items-center justify-end gap-1.5" dir="ltr">
                                <svg class="w-4 h-4 <?php echo e($isAboutToBeMissed ? 'text-orange-400' : 'text-gray-400'); ?> shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span class="<?php echo e($isAboutToBeMissed ? 'text-orange-600 font-bold' : ''); ?>"><?php echo e(\Carbon\Carbon::parse($apt->appointment_time)->format('h:i A')); ?></span>
                            </div>
                            <?php if($isAboutToBeMissed): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-orange-700 border border-orange-200 animate-pulse">
                                    ⚠️
                                    <?php if($minutesUntilMissed !== null): ?>
                                        سيُلغى خلال <?php echo e($minutesUntilMissed); ?> د
                                    <?php else: ?>
                                        موعد قريب جداً
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <!-- Type Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-semibold border <?php echo e($typeColor); ?> shadow-sm">
                            <?php echo e($apt->type_label); ?>

                        </span>
                    </td>

                    <!-- Status Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($apt->trashed()): ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border bg-rose-50 text-rose-700 border-rose-100 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600 shrink-0"></span>
                                محذوف
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($statusColor); ?> shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                                <?php echo e($apt->status_label); ?>

                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- Payment Status Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <?php if($apt->trashed()): ?>
                            <span class="text-gray-400">—</span>
                        <?php else: ?>
                            <?php
                                $payStatus = $apt->payment_status ?? 'unpaid';
                                $payStatusColor = match($payStatus) {
                                    'paid' => 'text-emerald-600 bg-emerald-50 border-emerald-100 hover:bg-emerald-100/80',
                                    'partial' => 'text-amber-600 bg-amber-50 border-amber-100 hover:bg-amber-100/80',
                                    default => 'text-gray-400 bg-gray-50 border-gray-200 hover:bg-gray-100/80',
                                };
                                $payIcon = match($payStatus) {
                                    'paid' => '💰',
                                    'partial' => '⏳',
                                    default => '💵',
                                };
                            ?>
                            <button type="button" 
                                    @click="$dispatch('open-payment-modal', {
                                        action: '<?php echo e(route('appointments.payment', $apt)); ?>',
                                        patient_name: '<?php echo e(addslashes($apt->patient?->name ?? "مريض محذوف")); ?>',
                                        fee: '<?php echo e($apt->fee ?? 0); ?>',
                                        paid_amount: '<?php echo e($apt->paid_amount ?? 0); ?>',
                                        payment_method: '<?php echo e($apt->payment_method ?? 'cash'); ?>'
                                    })"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold border transition-all cursor-pointer <?php echo e($payStatusColor); ?>"
                                    title="تعديل تفاصيل الدفع (<?php echo e($apt->payment_status_label); ?>)">
                                <span><?php echo e($payIcon); ?></span>
                                <span><?php echo e($apt->payment_status_label); ?></span>
                            </button>
                        <?php endif; ?>
                    </td>

                    <!-- Actions Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                        <?php if($apt->trashed()): ?>
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" 
                                        @click="$dispatch('open-archived-apt-info', {
                                            id: '<?php echo e($apt->id); ?>',
                                            patient_name: '<?php echo e(addslashes($apt->patient?->name ?? "مريض محذوف")); ?>',
                                            date: '<?php echo e($apt->appointment_date->format('Y-m-d')); ?>',
                                            time: '<?php echo e(\Carbon\Carbon::parse($apt->appointment_time)->format('h:i A')); ?>',
                                            type: '<?php echo e($apt->type_label); ?>',
                                            status: '<?php echo e($apt->status_label); ?>',
                                            notes: '<?php echo e(addslashes(preg_replace('/\s+/', ' ', $apt->notes ?? 'لا توجد'))); ?>',
                                            cancellation_reason: '<?php echo e(addslashes(preg_replace('/\s+/', ' ', $apt->cancellation_reason ?? 'لا يوجد سبب محدد'))); ?>',
                                            restore_url: '<?php echo e(route('appointments.restore', $apt->id)); ?>',
                                            force_delete_url: '<?php echo e(route('appointments.force-delete', $apt->id)); ?>'
                                        })"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-gray-50 border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors shadow-sm cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z" /></svg>
                                    <span>عرض الأرشيف</span>
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="flex items-center justify-center gap-1.5 opacity-90 group-hover:opacity-100 transition-opacity">
                                
                                <!-- Show details -->
                                <a href="<?php echo e(route('appointments.show', $apt)); ?>" 
                                   class="p-2 rounded-xl bg-blue-50/50 hover:bg-blue-100 border border-blue-100/50 text-blue-600 transition-colors shadow-sm cursor-pointer"
                                   title="عرض تفاصيل الموعد">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>

                                <!-- Record payment -->
                                <button type="button" 
                                        @click="$dispatch('open-payment-modal', {
                                            action: '<?php echo e(route('appointments.payment', $apt)); ?>',
                                            patient_name: '<?php echo e(addslashes($apt->patient?->name ?? "مريض محذوف")); ?>',
                                            fee: '<?php echo e($apt->fee ?? 0); ?>',
                                            paid_amount: '<?php echo e($apt->paid_amount ?? 0); ?>',
                                            payment_method: '<?php echo e($apt->payment_method ?? 'cash'); ?>'
                                        })"
                                        class="p-2 rounded-xl bg-violet-50/50 hover:bg-violet-100 border border-violet-100/50 text-violet-600 transition-colors shadow-sm cursor-pointer"
                                        title="تسجيل الدفع والرسوم">
                                    <span>💵</span>
                                </button>

                                <!-- Edit appointment -->
                                <a href="<?php echo e(route('appointments.edit', $apt)); ?>" 
                                   class="p-2 rounded-xl bg-amber-50/50 hover:bg-amber-100 border border-amber-100/50 text-amber-600 transition-colors shadow-sm cursor-pointer"
                                   title="تعديل الموعد">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>

                                <!-- Cancel appointment (custom modal) -->
                                <?php if($apt->status !== 'completed' && $apt->status !== 'cancelled'): ?>
                                    <button type="button" 
                                            @click="$dispatch('open-cancel-apt-modal', {
                                                id: '<?php echo e($apt->id); ?>',
                                                patient_name: '<?php echo e(addslashes($apt->patient?->name ?? "مريض محذوف")); ?>',
                                                action: '<?php echo e(route('appointments.cancel', $apt)); ?>'
                                            })"
                                            class="p-2 rounded-xl bg-orange-50/50 hover:bg-orange-100 border border-orange-100/50 text-orange-600 transition-colors shadow-sm cursor-pointer"
                                            title="إلغاء الحجز">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                    </button>
                                <?php endif; ?>

                                <!-- Delete/Archive appointment -->
                                <button type="button" 
                                        @click="$dispatch('open-archive-apt-modal', {
                                            id: '<?php echo e($apt->id); ?>',
                                            patient_name: '<?php echo e(addslashes($apt->patient?->name ?? "مريض محذوف")); ?>',
                                            date: '<?php echo e($apt->appointment_date->format('Y-m-d')); ?>',
                                            action: '<?php echo e(route('appointments.destroy', $apt)); ?>'
                                        })"
                                        class="p-2 rounded-xl bg-rose-50/50 hover:bg-rose-100 border border-rose-100/50 text-rose-600 transition-colors shadow-sm cursor-pointer"
                                        title="أرشفة الموعد">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>

                            </div>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-400 text-sm">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                📅
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد مواعيد متاحة</p>
                                <p class="text-xs text-gray-400 mt-1">تأكد من اختيار فلاتر التصفية الصحيحة</p>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if($appointments->hasPages()): ?>
    <div class="p-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <div class="text-xs font-semibold text-gray-500">
            عرض <span class="text-blue-600"><?php echo e($appointments->firstItem()); ?></span> إلى <span
                class="text-blue-600"><?php echo e($appointments->lastItem()); ?></span> من أصل <span
                class="text-blue-600"><?php echo e($appointments->total()); ?></span> موعد
        </div>

        
        <nav class="flex items-center gap-1.5 pagination" role="navigation" aria-label="Pagination Navigation">
            
            <?php if($appointments->onFirstPage()): ?>
                <span
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            <?php else: ?>
                <a href="<?php echo e($appointments->appends(['filter' => $filter, 'search' => $search ?? ''])->previousPageUrl()); ?>"
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            <?php endif; ?>

            
            <?php $__currentLoopData = $appointments->appends(['filter' => $filter, 'search' => $search ?? ''])->getUrlRange(1, $appointments->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $appointments->currentPage()): ?>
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

            
            <?php if($appointments->hasMorePages()): ?>
                <a href="<?php echo e($appointments->appends(['filter' => $filter, 'search' => $search ?? ''])->nextPageUrl()); ?>"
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/appointments/partials/table.blade.php ENDPATH**/ ?>