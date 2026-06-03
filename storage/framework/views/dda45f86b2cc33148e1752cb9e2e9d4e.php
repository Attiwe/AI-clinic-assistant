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
     <?php $__env->slot('title', null, []); ?> ملف المريض - <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                    <?php echo e($patient->name); ?>

                    <?php if($patient->is_flagged): ?>
                        <span class="badge bg-red-100 text-red-800 border border-red-200">
                            <svg class="w-4 h-4 mr-1 inline" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z"
                                    clip-rule="evenodd" />
                            </svg>
                            حالة حرجة (تتطلب متابعة)
                        </span>
                    <?php endif; ?>
                </h2>
                <p class="text-gray-500 mt-1">رقم الملف: #<?php echo e($patient->id); ?> | آخر زيارة:
                    <?php echo e($patient->last_visit_date?->format('Y-m-d') ?? 'جديد'); ?></p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="button" @click="$dispatch('open-booking-modal', { patientId: '<?php echo e($patient->id); ?>' })"
                    class="btn btn-primary cursor-pointer">حجز موعد جديد</button>

                <?php if($patient->appointments->isNotEmpty()): ?>
                    <?php $latestApt = $patient->appointments->first(); ?>
                    <a href="<?php echo e(route('appointments.show', $latestApt)); ?>"
                        class="btn btn-secondary text-blue-700 bg-blue-50 border-blue-200 hover:bg-blue-100 flex items-center gap-1">
                        📅 الموعد الحالي والروشتة
                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('patients.edit', $patient)); ?>"
                    class="btn btn-secondary text-amber-600 border-amber-200 hover:bg-amber-50">تعديل البيانات</a>

                <?php if($patient->is_flagged): ?>
                    <form action="<?php echo e(route('patients.unflag', $patient)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-secondary text-gray-600 hover:text-gray-900">إلغاء
                            التنبيه</button>
                    </form>
                <?php else: ?>
                    <form action="<?php echo e(route('patients.flag', $patient)); ?>" method="POST"
                        onsubmit="return (reason = prompt('سبب المتابعة الحرجة:')) ? (this.querySelector('input[name=reason]').value = reason) : false;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="reason" value="متابعة دقيقة">
                        <button type="submit"
                            class="btn btn-secondary text-red-600 hover:text-red-900 hover:bg-red-50 border-red-200">تحديد
                            كحالة حرجة</button>
                    </form>
                <?php endif; ?>

                <form action="<?php echo e(route('patients.destroy', $patient)); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="button"
                        onclick="openDeleteModal(this.closest('form'), 'أرشفة المريض', 'هل أنت متأكد من نقل ملف المريض «<?php echo e($patient->name); ?>» إلى الأرشيف؟ سيتم حفظ كافة سجلاته الطبية وبياناته للرجوع إليها لاحقاً.')"
                        class="btn btn-secondary text-red-600 border-red-200 hover:bg-red-50 cursor-pointer">أرشفة
                        المريض</button>
                </form>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left Column: Patient Info & Medical History -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Basic Info -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الشخصية</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex justify-between"><span class="text-gray-500">العمر:</span> <span
                            class="font-medium text-gray-900"><?php echo e($patient->age ?? '-'); ?> سنة</span></li>
                    <li class="flex justify-between"><span class="text-gray-500">الجنس:</span> <span
                            class="font-medium text-gray-900"><?php echo e($patient->gender === 'male' ? 'ذكر' : 'أنثى'); ?></span>
                    </li>
                    <li class="flex justify-between"><span class="text-gray-500">فصيلة الدم:</span> <span
                            class="font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded"
                            dir="ltr"><?php echo e($patient->blood_type ?? '-'); ?></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">رقم الهاتف:</span> <span
                            class="font-medium text-gray-900" dir="ltr"><?php echo e($patient->phone); ?></span></li>
                </ul>

                <?php if($patient->appointments->isNotEmpty()): ?>
                    <?php $latestApt = $patient->appointments->first(); ?>
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <a href="<?php echo e(route('appointments.show', $latestApt)); ?>"
                            class="btn btn-primary w-full text-xs font-bold py-2.5 flex items-center justify-center gap-1.5 shadow-sm">
                            📅 الذهاب للموعد الحالي والروشتة
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Medical Summary (AI/Conditions) -->
            <div class="card bg-blue-50/50 border-blue-100">
                <h3 class="font-bold text-blue-900 border-b border-blue-200 pb-2 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    التاريخ المرضي
                </h3>

                <div class="space-y-4">
                    <?php
                        $hasConditions = $patient->conditions && $patient->conditions->isNotEmpty();
                        $hasChronicDiseases = $patient->medicalInfo && !empty($patient->medicalInfo->chronic_diseases);
                    ?>

                    <?php if($hasConditions || $hasChronicDiseases): ?>
                        <div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">الأمراض
                                المزمنة / الحالات</span>
                            <div class="flex flex-wrap gap-2">
                                <?php if($hasChronicDiseases): ?>
                                    <?php $__currentLoopData = $patient->medicalInfo->chronic_diseases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disease): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span
                                            class="bg-white border border-gray-200 text-gray-800 text-xs px-2.5 py-1 rounded shadow-sm font-semibold">
                                            <?php echo e($disease); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                <?php if($hasConditions): ?>
                                    <?php $__currentLoopData = $patient->conditions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $condition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span
                                            class="bg-white border border-gray-200 text-gray-800 text-xs px-2.5 py-1 rounded shadow-sm">
                                            <?php echo e($condition->value); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if($patient->medicalInfo && !empty($patient->medicalInfo->allergies)): ?>
                        <div>
                            <span class="text-xs font-bold text-red-500 uppercase tracking-wider block mb-2">الحساسية
                                المفرطة</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $patient->medicalInfo->allergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allergy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        class="bg-red-50 border border-red-100 text-red-700 text-xs px-2.5 py-1 rounded font-bold shadow-sm">
                                        <?php echo e($allergy); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if(!$hasConditions && !$hasChronicDiseases && empty($patient->medicalInfo?->allergies)): ?>
                        <p class="text-sm text-gray-500 italic">لا يوجد تاريخ مرضي مسجل.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Medications History -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    سجل الأدوية
                </h3>
                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $patient->prescriptions()->latest()->take(10)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $presc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="text-sm border-b border-gray-50 pb-2 last:border-0">
                            <div class="font-bold text-gray-900"><?php echo e($presc->medication_name); ?></div>
                            <div class="text-xs text-gray-500"><?php echo e($presc->dosage); ?> - <?php echo e($presc->frequency); ?></div>
                            <div class="text-[10px] text-gray-400 mt-1">وصف بتاريخ:
                                <?php echo e($presc->prescription_date->format('Y-m-d')); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 italic">لا توجد أدوية مسجلة سابقاً.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Radiology & Lab Tests -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-lg">🩻</span>
                    الأشعة والتحاليل
                </h3>
                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $patient->radiologies()->with('files')->latest('radiology_date')->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="text-sm border-b border-gray-50 pb-2 last:border-0">
                            <div class="flex items-center justify-between">
                                <a href="<?php echo e(route('radiologies.show', $rad)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors flex items-center gap-1.5">
                                    <span><?php echo e($rad->type_icon); ?></span>
                                    <?php echo e($rad->title); ?>

                                </a>
                                <?php
                                    $statusClass = match($rad->status->value) {
                                        'normal' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                        'abnormal' => 'bg-red-50 text-red-700 border-red-100',
                                        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                        default => 'bg-gray-50 text-gray-600 border-gray-100'
                                    };
                                ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border <?php echo e($statusClass); ?>">
                                    <?php echo e($rad->status_label); ?>

                                </span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                <?php echo e($rad->type_label); ?> — <?php echo e($rad->radiology_date->format('Y-m-d')); ?>

                                <?php if($rad->files->count() > 0): ?>
                                    <span class="text-gray-400">• <?php echo e($rad->files->count()); ?> ملف</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 italic">لا توجد أشعة أو تحاليل مسجلة.</p>
                    <?php endif; ?>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2">
                    <a href="<?php echo e(route('radiologies.index', $patient)); ?>"
                        class="btn btn-secondary w-full text-xs font-bold py-2 text-center text-blue-600 border-blue-200 hover:bg-blue-50">
                        📋 عرض كل الأشعة والتحاليل
                    </a>
                    <a href="<?php echo e(route('radiologies.create', $patient)); ?>"
                        class="btn btn-primary w-full text-xs font-bold py-2 text-center">
                        + إضافة أشعة
                    </a>
                </div>
            </div>

        </div>

        <!-- Right Column: Appointments & Follow-ups -->
        <div class="lg:col-span-2 space-y-6">

            <!-- AI Smart Summary -->
            <div
                class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl shadow-xl p-6 text-white overflow-hidden relative border border-slate-700">
                <div class="relative z-10">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-lg flex items-center gap-2">
                            <span class="p-1.5 bg-blue-500 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </span>
                            الملخص الذكي (AI Insight)
                        </h3>
                        <div class="flex items-center gap-3">
                            <?php if($aiSummary): ?>
                                <span class="text-[10px] text-slate-400 font-medium tracking-widest uppercase">آخر تحديث:
                                    <?php echo e($aiSummary->created_at->diffForHumans()); ?></span>
                                <form action="<?php echo e(route('patients.ai-summary.send', $patient)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                        class="p-1.5 bg-green-600 hover:bg-green-500 rounded-lg transition-colors text-white"
                                        title="إرسال عبر واتساب">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.445 0 .081 5.363.079 11.966c0 2.113.543 4.178 1.577 6.045L0 24l6.15-1.612a11.834 11.834 0 005.891 1.579h.005c6.59 0 11.97-5.367 11.973-11.971 0-3.202-1.248-6.212-3.513-8.473" />
                                        </svg>
                                    </button>
                                </form>
                            <?php endif; ?>
                            <form action="<?php echo e(route('patients.ai-summary.refresh', $patient)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="p-1.5 bg-slate-700 hover:bg-slate-600 rounded-lg transition-colors text-slate-300"
                                    title="تحديث الملخص">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="prose prose-invert max-w-none">
                        <?php if($aiSummary): ?>
                            <p class="text-slate-200 leading-relaxed text-sm">
                                <?php echo nl2br(e($aiSummary->summary)); ?>

                            </p>

                            
                            <?php if(!empty($aiSummary->risk_factors)): ?>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <?php $__currentLoopData = $aiSummary->risk_factors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $risk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span
                                            class="bg-red-500/20 text-red-400 text-[10px] font-bold px-2 py-1 rounded border border-red-500/30">⚠️
                                            <?php echo e($risk); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>

                            
                            <?php if(!empty($aiSummary->contraindicated_medications)): ?>
                                <div class="mt-5 bg-red-900/30 border border-red-500/40 rounded-xl p-4">
                                    <h4 class="text-red-400 font-bold text-sm flex items-center gap-2 mb-3">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                        </svg>
                                        ⛔ أدوية ممنوعة / خطرة على هذا المريض
                                    </h4>
                                    <div class="space-y-2">
                                        <?php $__currentLoopData = $aiSummary->contraindicated_medications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div
                                                class="flex items-start gap-3 p-2.5 rounded-lg <?php echo e(($med['severity'] ?? 'warning') === 'critical' ? 'bg-red-800/30 border border-red-600/30' : 'bg-yellow-800/20 border border-yellow-600/30'); ?>">
                                                <span
                                                    class="shrink-0 mt-0.5 text-xs font-bold px-1.5 py-0.5 rounded <?php echo e(($med['severity'] ?? 'warning') === 'critical' ? 'bg-red-600 text-white' : 'bg-yellow-600 text-white'); ?>">
                                                    <?php echo e(($med['severity'] ?? 'warning') === 'critical' ? '🔴 ممنوع' : '🟡 تحذير'); ?>

                                                </span>
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-bold text-white text-sm"><?php echo e($med['medication'] ?? 'غير محدد'); ?>

                                                    </div>
                                                    <div class="text-xs text-slate-300 mt-0.5"><?php echo e($med['reason'] ?? ''); ?></div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            
                            <?php if(!empty($aiSummary->warnings)): ?>
                                <div class="mt-4 bg-yellow-900/20 border border-yellow-500/30 rounded-xl p-4">
                                    <h4 class="text-yellow-400 font-bold text-sm flex items-center gap-2 mb-3">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        ⚠️ تحذيرات مهمة
                                    </h4>
                                    <ul class="space-y-1.5">
                                        <?php $__currentLoopData = $aiSummary->warnings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="text-xs text-yellow-200 flex items-start gap-2">
                                                <span class="text-yellow-500 mt-0.5">•</span>
                                                <?php echo e($warning); ?>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            
                            <?php if(!empty($aiSummary->recommendations)): ?>
                                <div class="mt-4 bg-blue-900/20 border border-blue-500/30 rounded-xl p-4">
                                    <h4 class="text-blue-400 font-bold text-sm flex items-center gap-2 mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                        </svg>
                                        💡 توصيات AI
                                    </h4>
                                    <p class="text-xs text-blue-200 leading-relaxed">
                                        <?php echo nl2br(e($aiSummary->recommendations)); ?>

                                    </p>
                                </div>
                            <?php endif; ?>

                        <?php else: ?>
                            <div class="flex flex-col items-center justify-center py-4 text-slate-500">
                                <svg class="w-12 h-12 mb-2 opacity-20" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                                <p class="text-xs">جاري جمع البيانات لإنشاء ملخص ذكي...</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Background decoration -->
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
            </div>

            <div class="card p-0 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-900">سجل الزيارات والمواعيد</h3>
                </div>

                <div class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $patient->appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-3">
                                    <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                        class="font-bold text-blue-600 hover:underline hover:text-blue-800 flex items-center gap-1.5"
                                        dir="ltr">
                                        <span>📅</span> <?php echo e($apt->appointment_date->format('Y-m-d')); ?>

                                    </a>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $apt->status,'label' => $apt->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status_label)]); ?>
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
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-500"><?php echo e($apt->type_label); ?></span>
                                    <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                        class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline shrink-0 flex items-center gap-0.5">
                                        <span>🔍</span> تفاصيل الزيارة
                                    </a>
                                </div>
                            </div>

                            <?php if($apt->chief_complaint): ?>
                                <p class="text-sm text-gray-700 mb-2"><span class="font-semibold">الشكوى:</span>
                                    <?php echo e($apt->chief_complaint); ?></p>
                            <?php endif; ?>

                            <?php if($apt->diagnosis): ?>
                                <div class="bg-green-50/50 border border-green-100 rounded p-3 mt-2 text-sm">
                                    <span class="font-bold text-green-800 block mb-1">التشخيص:</span>
                                    <p class="text-green-900"><?php echo e($apt->diagnosis); ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="mt-3 flex gap-2 flex-wrap">
                                <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                    class="btn btn-secondary btn-sm text-blue-600 border-blue-200 hover:bg-blue-50/50 flex items-center gap-1 font-bold">
                                    👁️ تفاصيل الموعد والروشتة
                                </a>
                                <?php if($apt->status === 'scheduled'): ?>
                                    <form action="<?php echo e(route('appointments.complete', $apt)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="diagnosis" value="تم الفحص بنجاح">
                                        <button
                                            class="btn btn-secondary btn-sm text-green-600 hover:text-green-700 hover:bg-green-50 border-green-200">إكمال
                                            الزيارة</button>
                                    </form>
                                    <form action="<?php echo e(route('appointments.cancel', $apt)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="reason" value="تم الإلغاء بناء على طلب المريض">
                                        <button
                                            class="btn btn-secondary btn-sm text-red-600 hover:text-red-700 hover:bg-red-50 border-red-200">إلغاء
                                            الموعد</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-8 text-center text-gray-500">
                            لا يوجد سجل زيارات سابق لهذا المريض.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/show.blade.php ENDPATH**/ ?>