<div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                <th class="px-6 py-4">المريض</th>
                <th class="px-6 py-4">معلومات الاتصال</th>
                <th class="px-6 py-4">آخر حجز / موعد</th>
                <th class="px-6 py-4">حالة الملف</th>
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
                    $statusColor = match($status) {
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'scheduled', 'confirmed', 'rescheduled' => 'bg-blue-50 text-blue-700 border-blue-100',
                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-100',
                        'missed' => 'bg-amber-50 text-amber-700 border-amber-100',
                        default => 'bg-slate-50 text-slate-600 border-slate-100',
                    };

                    $statusLabel = match($status) {
                        'completed' => 'مكتمل',
                        'scheduled', 'confirmed', 'rescheduled' => 'مجدول',
                        'cancelled' => 'ملغي',
                        'missed' => 'فائت',
                        default => 'جديد',
                    };

                    // Dynamic soft colors for avatar circles based on name length
                    $avatarBg = match(strlen($patient->name) % 4) {
                        0 => 'bg-blue-50 text-blue-600',
                        1 => 'bg-emerald-50 text-emerald-600',
                        2 => 'bg-purple-50 text-purple-600',
                        default => 'bg-indigo-50 text-indigo-600',
                    };
                ?>
                <tr class="hover:bg-blue-50/15 transition-all duration-200 group <?php echo e($patient->is_flagged ? 'bg-rose-50/20 hover:bg-rose-50/30' : ''); ?> <?php echo e($patient->trashed() ? 'bg-gray-50/50 opacity-75' : ''); ?>">
                    
                    <!-- Patient & Avatar -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full <?php echo e($avatarBg); ?> flex items-center justify-center font-bold text-sm border border-white/50 shadow-inner shrink-0 transition-transform group-hover:scale-105">
                                <?php echo e(mb_substr($patient->name, 0, 1)); ?>

                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <?php if($patient->trashed()): ?>
                                        <span class="font-bold text-gray-600"><?php echo e($patient->name); ?></span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600 border border-gray-200">مؤرشف</span>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('patients.show', $patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors">
                                            <?php echo e($patient->name); ?>

                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if($patient->is_flagged): ?>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-50 text-rose-600 border border-rose-100" title="<?php echo e($patient->flag_reason); ?>">
                                            🚩 هام
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-xs text-gray-400 mt-0.5">
                                    <?php echo e($patient->age ? $patient->age . ' سنة' : 'العمر غير محدد'); ?> • <?php echo e($patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : '-')); ?>

                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Contact info -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-semibold" dir="ltr"><?php echo e($patient->phone); ?></span>
                            <?php if($patient->address): ?>
                                <span class="text-xs text-gray-400 max-w-[180px] truncate" title="<?php echo e($patient->address); ?>"><?php echo e($patient->address); ?></span>
                            <?php else: ?>
                                <span class="text-xs text-gray-300">-</span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <!-- Booking Time / Last Visit -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <div class="flex flex-col gap-0.5">
                            <?php if($latestApp): ?>
                                <span class="font-medium text-gray-800"><?php echo e($latestApp->appointment_date->format('Y-m-d')); ?></span>
                                <span class="text-xs text-gray-400" dir="ltr"><?php echo e(\Carbon\Carbon::parse($latestApp->appointment_time)->format('h:i A')); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs italic">لا توجد حجوزات سابقة</span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <!-- File status badge -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($statusColor); ?> shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                            <?php echo e($statusLabel); ?>

                        </span>
                    </td>

                    <!-- Smart Alerts -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex gap-1.5 flex-wrap">
                            <?php $alerts = $patient->smart_alerts; ?>
                            <?php $__empty_2 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-xl bg-<?php echo e($alert['level'] === 'critical' ? 'red' : ($alert['level'] === 'warning' ? 'amber' : 'blue')); ?>-50 text-sm cursor-pointer hover:scale-110 transition-transform relative" 
                                      title="<?php echo e($alert['message']); ?>">
                                    <?php echo e($alert['icon']); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span class="text-gray-300 text-xs">-</span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                        <?php if($patient->trashed()): ?>
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" 
                                        @click="$dispatch('open-archived-info', {
                                            id: '<?php echo e($patient->id); ?>',
                                            name: '<?php echo e(addslashes($patient->name)); ?>',
                                            deleted_at: '<?php echo e($patient->deleted_at?->format('Y-m-d H:i')); ?>',
                                            archive_reason: '<?php echo e(addslashes($patient->archive_reason ?? 'لا يوجد سبب محدد')); ?>',
                                            restore_url: '<?php echo e(route('patients.restore', $patient->id)); ?>',
                                            force_delete_url: '<?php echo e(route('patients.force-delete', $patient->id)); ?>'
                                        })"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-gray-50 border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors shadow-sm cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z" /></svg>
                                    <span>عرض الأرشيف</span>
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="flex items-center justify-center gap-1.5 opacity-90 group-hover:opacity-100 transition-opacity">
                                
                                <!-- View -->
                                <a href="<?php echo e(route('patients.show', $patient)); ?>" 
                                   class="p-2 rounded-xl bg-blue-50/50 hover:bg-blue-100 border border-blue-100/50 text-blue-600 transition-colors shadow-sm cursor-pointer"
                                   title="عرض ملف المريض">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>

                                <!-- Edit -->
                                <button type="button" 
                                        @click="$dispatch('open-edit-modal', {
                                            id: '<?php echo e($patient->id); ?>',
                                            name: '<?php echo e(addslashes($patient->name)); ?>',
                                            phone: '<?php echo e($patient->phone); ?>',
                                            age: '<?php echo e($patient->age); ?>',
                                            gender: '<?php echo e($patient->gender); ?>',
                                            blood_type: '<?php echo e($patient->blood_type); ?>',
                                            national_id: '<?php echo e($patient->national_id); ?>',
                                            address: '<?php echo e(addslashes($patient->address)); ?>',
                                            emergency_contact_name: '<?php echo e(addslashes($patient->emergency_contact_name)); ?>',
                                            emergency_contact_phone: '<?php echo e($patient->emergency_contact_phone); ?>',
                                            notes: '<?php echo e(addslashes(preg_replace('/\s+/', ' ', $patient->notes ?? ''))); ?>',
                                            chronic_disease: '<?php echo e($patient->conditions->where('type', 'chronic_disease')->pluck('value')->implode('، ')); ?>',
                                            allergies: '<?php echo e(is_array($patient->medicalInfo?->allergies) ? implode('، ', $patient->medicalInfo->allergies) : ($patient->medicalInfo?->allergies ?? '')); ?>'
                                        })"
                                        class="p-2 rounded-xl bg-amber-50/50 hover:bg-amber-100 border border-amber-100/50 text-amber-600 transition-colors shadow-sm cursor-pointer"
                                        title="تعديل البيانات">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </button>

                                <!-- Archive / Delete -->
                                <button type="button"
                                        @click="$dispatch('open-archive-modal', {
                                            id: '<?php echo e($patient->id); ?>',
                                            name: '<?php echo e(addslashes($patient->name)); ?>',
                                            action: '<?php echo e(route('patients.destroy', $patient)); ?>'
                                        })"
                                        class="p-2 rounded-xl bg-rose-50/50 hover:bg-rose-100 border border-rose-100/50 text-rose-600 transition-colors shadow-sm cursor-pointer"
                                        title="نقل المريض للأرشيف">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>

                            </div>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                📂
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
    <div class="p-6 border-t border-gray-100 flex items-center justify-between pagination">
        <?php echo e($patients->appends(['filter' => $filter, 'search' => $searchTerm, 'status' => $appointmentStatus])->links()); ?>

    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/partials/table.blade.php ENDPATH**/ ?>