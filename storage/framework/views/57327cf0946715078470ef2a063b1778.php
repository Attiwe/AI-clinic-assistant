<?php
    $adherenceService = app(\App\Services\MedicationAdherenceService::class);
    $adherence = $adherenceService->getSummaryForPatient($patient);
    $schedules = $patient->medicationSchedules()->with(['doseLogs' => function($q) {
        $q->latest('scheduled_at')->take(5);
    }])->latest()->get();
?>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl shadow-inner">
                💊
            </div>
            <div>
                <h3 class="text-sm font-bold text-gray-900">معدل الالتزام الدوائي وتذكيرات الجرعات</h3>
                <p class="text-xs text-gray-500 mt-0.5">متابعة دقة تناول المريض للأدوية المقررة ومواعيد الجرعات</p>
            </div>
        </div>

        <?php if(staff_can('prescriptions.manage')): ?>
            <a href="<?php echo e(route('medication-schedules.create', $patient)); ?>" class="px-3.5 py-1.5 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold hover:bg-indigo-100 transition-all flex items-center gap-1">
                <span>+ إضافة جدول دواء جديد</span>
            </a>
        <?php endif; ?>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 my-5">
        
        <div class="p-4 rounded-xl border <?php echo e($adherence['warning'] ? 'bg-amber-50/60 border-amber-200' : 'bg-gray-50/60 border-gray-100'); ?> flex items-center gap-4">
            <div class="relative w-14 h-14 flex items-center justify-center">
                <svg class="w-14 h-14 transform -rotate-90" viewBox="0 0 36 36">
                    <path class="text-gray-200" stroke-width="3.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    <?php if($adherence['overall_percentage'] !== null): ?>
                        <path class="<?php echo e($adherence['warning'] ? 'text-amber-500' : 'text-emerald-500'); ?>" stroke-dasharray="<?php echo e($adherence['overall_percentage']); ?>, 100" stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    <?php endif; ?>
                </svg>
                <span class="absolute text-xs font-bold text-gray-900">
                    <?php echo e($adherence['overall_percentage'] !== null ? round($adherence['overall_percentage']).'%' : '—'); ?>

                </span>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800">معدل الالتزام العام</p>
                <?php if($adherence['warning']): ?>
                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 mt-0.5">
                        ⚠️ أقل من الحد المستهدف (<?php echo e(round($adherence['threshold'])); ?>%)
                    </span>
                <?php elseif($adherence['overall_percentage'] !== null): ?>
                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 mt-0.5">
                        ✅ التزام ممتاز
                    </span>
                <?php else: ?>
                    <span class="text-[11px] text-gray-400">لا توجد بيانات جرعات سابقة</span>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="p-4 rounded-xl border border-gray-100 bg-gray-50/40 flex flex-col justify-center">
            <span class="text-[11px] text-gray-500 font-medium">إجمالي الجرعات المستحقة</span>
            <span class="text-lg font-bold text-gray-900 mt-1"><?php echo e($adherence['total_doses']); ?></span>
        </div>

        
        <div class="p-4 rounded-xl border border-emerald-100 bg-emerald-50/40 flex flex-col justify-center">
            <span class="text-[11px] text-emerald-700 font-medium">جرعات تم تناولها</span>
            <span class="text-lg font-bold text-emerald-700 mt-1"><?php echo e($adherence['taken_doses']); ?></span>
        </div>

        
        <div class="p-4 rounded-xl border border-rose-100 bg-rose-50/40 flex flex-col justify-center">
            <span class="text-[11px] text-rose-700 font-medium">جرعات تم تخطيها</span>
            <span class="text-lg font-bold text-rose-700 mt-1"><?php echo e($adherence['skipped_doses']); ?></span>
        </div>
    </div>

    
    <?php if($schedules->isNotEmpty()): ?>
        <div x-data="{ open: false }" class="mt-4 border border-gray-200/80 rounded-2xl overflow-hidden bg-white shadow-2xs hover:border-gray-300 transition-all">
            <button type="button" @click="open = !open"
                class="w-full p-3.5 sm:p-4 bg-gray-50/80 hover:bg-indigo-50/40 flex items-center justify-between gap-3 text-right cursor-pointer transition-colors border-b border-gray-100 group">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        📋
                    </span>
                    <div class="min-w-0">
                        <h4 class="text-xs sm:text-sm font-bold text-gray-800 group-hover:text-indigo-800 transition-colors">
                            جداول الأدوية النشطة
                        </h4>
                        <p class="text-[10px] text-gray-500 font-normal">عرض ومتابعة جداول التذكير والجرعات المحددة</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                        <?php echo e($schedules->count()); ?> <?php echo e($schedules->count() === 1 ? 'جدول' : 'جداول'); ?>

                    </span>
                    <div class="w-7 h-7 rounded-lg bg-white border border-gray-200/80 flex items-center justify-center text-gray-400 group-hover:text-indigo-600 group-hover:border-indigo-200 shadow-2xs transition-all">
                        <svg class="w-4 h-4 transform transition-transform duration-300"
                            :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </button>

            <div x-show="open" style="display: none;" class="p-3.5 sm:p-4 bg-slate-50/30">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <?php $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sched): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $schedAdherence = $sched->adherencePercentage();
                            $schedWarning = $schedAdherence !== null && $schedAdherence < $adherence['threshold'];
                        ?>
                        <div class="p-4 rounded-xl border <?php echo e($sched->is_active ? 'border-gray-200 bg-white' : 'border-gray-100 bg-gray-50 opacity-60'); ?> space-y-2 shadow-2xs">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h5 class="text-sm font-bold text-gray-900"><?php echo e($sched->medication_name); ?></h5>
                                    <?php if($sched->dosage): ?>
                                        <span class="text-xs text-indigo-600 font-semibold"><?php echo e($sched->dosage); ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full <?php echo e($sched->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600'); ?>">
                                    <?php echo e($sched->is_active ? 'نشط' : 'متوقف'); ?>

                                </span>
                            </div>

                            <div class="text-xs text-gray-500 space-y-0.5">
                                <p><strong>التكرار:</strong> <?php echo e(is_object($sched->frequency_type) ? $sched->frequency_type->label() : $sched->frequency_type); ?></p>
                                <?php if(!empty($sched->dose_times)): ?>
                                    <p><strong>المواعيد:</strong> <?php echo e(implode('، ', $sched->dose_times)); ?></p>
                                <?php endif; ?>
                                <?php if($sched->instructions): ?>
                                    <p class="text-gray-600 line-clamp-1"><strong>التعليمات:</strong> <?php echo e($sched->instructions); ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div class="pt-2 border-t border-gray-100 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] text-gray-500 font-medium">الالتزام:</span>
                                    <span class="text-xs font-bold <?php echo e($schedWarning ? 'text-amber-600' : 'text-emerald-600'); ?>">
                                        <?php echo e($schedAdherence !== null ? $schedAdherence.'%' : 'قيد البدء'); ?>

                                    </span>
                                </div>

                                <?php if(staff_can('prescriptions.manage')): ?>
                                    <div class="flex items-center gap-1.5">
                                        <a href="<?php echo e(route('medication-schedules.edit', [$patient, $sched])); ?>" class="text-xs text-gray-500 hover:text-indigo-600 font-bold px-2 py-1 rounded-lg hover:bg-indigo-50">
                                            تعديل
                                        </a>
                                        <form method="POST" action="<?php echo e(route('medication-schedules.destroy', [$patient, $sched])); ?>" onsubmit="return confirm('هل تريد بالتأكيد إيقاف جدول هذا الدواء؟');" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 font-bold px-2 py-1 rounded-lg hover:bg-rose-50">
                                                إيقاف
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-6 border border-dashed border-gray-200 rounded-xl">
            <p class="text-xs text-gray-500">لا يوجد جداول تذكير بالأدوية محددة لهذا المريض حتى الآن.</p>
            <?php if(staff_can('prescriptions.manage')): ?>
                <a href="<?php echo e(route('medication-schedules.create', $patient)); ?>" class="inline-block mt-2 text-xs font-bold text-indigo-600 hover:text-indigo-800">
                    + إنشاء أول جدول مواعيد دواء
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/partials/adherence-summary.blade.php ENDPATH**/ ?>