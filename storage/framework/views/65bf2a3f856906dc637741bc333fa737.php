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
     <?php $__env->slot('title', null, []); ?> تفاصيل الموعد - <?php echo e($appointment->patient?->name ?? 'مريض غير معروف'); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> تفاصيل الموعد - <?php echo e($appointment->patient?->name ?? 'مريض غير معروف'); ?> <?php $__env->endSlot(); ?>

    
    <div class="mb-6 bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                    موعد المريض:
                    <?php if($appointment->patient): ?>
                        <a href="<?php echo e(route('patients.show', $appointment->patient)); ?>"
                            class="text-blue-600 hover:underline"><?php echo e($appointment->patient->name); ?></a>
                    <?php else: ?>
                        <span class="text-gray-600">مريض غير معروف</span>
                    <?php endif; ?>
                </h2>
                <div class="flex flex-wrap gap-3 text-sm text-gray-500 mt-1">
                    <span dir="ltr">📅 <?php echo e($appointment->appointment_date->format('Y-m-d')); ?></span>
                    <span dir="ltr">⏰
                        <?php echo e(\Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')); ?></span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
                <?php if($appointment->patient): ?>
                    <a href="<?php echo e(route('patients.show', $appointment->patient)); ?>"
                        class="btn btn-primary justify-center w-full sm:w-auto">👤 الملف الطبي للمريض</a>
                <?php endif; ?>

                <div class="w-full sm:w-auto flex justify-center">
                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $appointment->status,'label' => $appointment->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($appointment->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($appointment->status_label)]); ?>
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

                <a href="<?php echo e(route('appointments.index')); ?>"
                    class="btn btn-secondary justify-center w-full sm:w-auto">العودة للجدول</a>

                <a href="<?php echo e(route('appointments.edit', $appointment)); ?>"
                    class="btn btn-secondary text-amber-600 border-amber-200 hover:bg-amber-50 justify-center w-full sm:w-auto">تعديل الموعد</a>

                <?php if($appointment->status === 'scheduled'): ?>
                    <button onclick="document.getElementById('reschedule-form').classList.toggle('hidden')"
                        class="btn btn-secondary text-blue-600 border-blue-200 justify-center w-full sm:w-auto">إعادة جدولة</button>

                    <form action="<?php echo e(route('appointments.cancel', $appointment)); ?>" method="POST" class="w-full sm:w-auto">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="reason" value="تم الإلغاء">
                        <button type="button"
                            onclick="openDeleteModal(this.closest('form'), 'إلغاء الموعد', 'هل أنت متأكد من رغبتك في إلغاء هذا الموعد للمريض «<?php echo e($appointment->patient?->name ?? 'غير محدد'); ?>»؟ لن يمكن الرجوع عن الإلغاء وسيتم شطبه من جدول اليوم.')"
                            class="btn btn-secondary text-red-600 border-red-200 hover:bg-red-50 cursor-pointer w-full justify-center">إلغاء
                            الموعد</button>
                    </form>
                <?php endif; ?>

                <form action="<?php echo e(route('appointments.destroy', $appointment)); ?>" method="POST" class="inline w-full sm:w-auto">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="button"
                        onclick="openDeleteModal(this.closest('form'), 'أرشفة الموعد', 'هل أنت متأكد من نقل هذا الموعد وتفاصيل الروشتة للمريض «<?php echo e($appointment->patient?->name ?? 'غير محدد'); ?>» إلى الأرشيف السري؟')"
                        class="btn btn-secondary text-red-600 border-red-200 hover:bg-red-50 cursor-pointer w-full justify-center">أرشفة
                        الموعد</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Reschedule Panel (Toggles) -->
    <div id="reschedule-form" class="hidden card mb-6 bg-blue-50/50 border-blue-100">
        <h3 class="font-bold text-blue-900 border-b border-blue-200 pb-2 mb-4">اختيار ميعاد جديد</h3>
        <form action="<?php echo e(route('appointments.reschedule', $appointment)); ?>" method="POST"
            class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="patient_id" value="<?php echo e($appointment->patient_id); ?>">
            <input type="hidden" name="type" value="<?php echo e($appointment->type); ?>">
            <input type="hidden" name="chief_complaint" value="<?php echo e($appointment->chief_complaint); ?>">

            <div>
                <label class="form-label text-xs font-bold">التاريخ الجديد</label>
                <input type="date" name="appointment_date" required class="form-input py-2 text-sm"
                    min="<?php echo e(date('Y-m-d')); ?>" dir="ltr">
            </div>
            <div>
                <label class="form-label text-xs font-bold">الوقت الجديد</label>
                <input type="time" name="appointment_time" required class="form-input py-2 text-sm" dir="ltr">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn btn-primary w-full py-2">تأكيد الميعاد الجديد</button>
            </div>
        </form>
    </div>

    <!-- Main Grid Columns (System Aligned) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Right Sidebar Column: Patient info (lg:col-span-1) -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Patient Personal Info -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الشخصية للمريض</h3>
                <?php if($appointment->patient): ?>
                    <ul class="space-y-3 text-sm">
                        <li class="flex justify-between"><span class="text-gray-500">الاسم الكامل:</span> <a
                                href="<?php echo e(route('patients.show', $appointment->patient)); ?>"
                                class="font-bold text-blue-600 hover:underline"><?php echo e($appointment->patient->name); ?></a></li>
                        <li class="flex justify-between"><span class="text-gray-500">العمر:</span> <span
                                class="font-medium text-gray-900"><?php echo e($appointment->patient->age ?? '-'); ?> سنة</span></li>
                        <li class="flex justify-between"><span class="text-gray-500">الجنس:</span> <span
                                class="font-medium text-gray-900"><?php echo e($appointment->patient->gender === 'male' ? 'ذكر' : ($appointment->patient->gender === 'female' ? 'أنثى' : '-')); ?></span>
                        </li>
                        <li class="flex justify-between"><span class="text-gray-500">فصيلة الدم:</span> <span
                                class="font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded"
                                dir="ltr"><?php echo e($appointment->patient->blood_type ?? '-'); ?></span></li>
                        <li class="flex justify-between items-center"><span class="text-gray-500">رقم الهاتف:</span>
                            <div class="flex items-center gap-1.5">
                                <span class="font-medium text-gray-900 font-mono"
                                    dir="ltr"><?php echo e($appointment->patient->phone ?? '-'); ?></span>
                                <?php if($appointment->patient->phone): ?>
                                    <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $appointment->patient->phone)); ?>"
                                        target="_blank" class="text-emerald-600 hover:text-emerald-800" title="مراسلة واتساب">
                                        <svg class="w-4 h-4 inline" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.966a9.78 9.78 0 00-6.925-2.879c-5.443 0-9.866 4.372-9.87 9.802 0 1.714.452 3.393 1.312 4.869l-.98 3.58 3.663-.958zm13.016-8.228c-.31-.156-1.83-.901-2.112-1.004-.282-.103-.489-.156-.696.156-.206.312-.8.1.997-.37.282.804.834 1.102 1.134.3.3.155.602.079.804-.078.201-.156 1.004-.37 1.83-.901.826-.53 1.033-.679 1.102-.596.07.085.07.491-.103.834-.172.343-1.004.901-1.004.901a2.11 2.11 0 01-1.022.569c-.31.082-.628.082-.938-.004-.156-.041-1.393-.515-2.653-1.638-1.004-.897-1.687-2.007-1.887-2.348-.2-.343-.021-.53.15-.7.156-.156.31-.343.464-.515.156-.172.206-.292.31-.489.103-.201.051-.37-.026-.53-.078-.156-.696-1.678-.954-2.302-.25-.602-.505-.515-.696-.515h-.595c-.206 0-.543.078-.826.37-.282.31-1.077 1.051-1.077 2.562 0 1.514 1.102 2.981 1.25 3.19.15.206 2.17 3.31 5.258 4.638.734.31 1.312.502 1.761.643.734.232 1.4.201 1.93.124.59-.088 1.83-.748 2.086-1.472.257-.721.257-1.343.18-1.472-.076-.129-.283-.206-.593-.362z" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </li>
                    </ul>
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <a href="<?php echo e(route('patients.show', $appointment->patient)); ?>"
                            class="btn btn-primary w-full text-xs font-bold py-2 flex items-center justify-center gap-1.5 shadow-sm">
                            👤 فتح الملف الطبي الكامل للمريض
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-gray-500 italic">بيانات المريض غير متوفرة أو تمت إزالتها.</p>
                <?php endif; ?>
            </div>

            <!-- Patient Medical History (Displaying chronic diseases and conditions) -->
            <div class="card bg-blue-50/50 border-blue-100">
                <h3 class="font-bold text-blue-900 border-b border-blue-200 pb-2 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    التاريخ المرضي للمريض
                </h3>

                <div class="space-y-4">
                    <?php
                        $chronicDiseases = $appointment->patient?->all_chronic_diseases ?? [];
                        $allergies = $appointment->patient?->all_allergies ?? [];
                    ?>

                    <?php if(count($chronicDiseases) > 0): ?>
                        <div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">الأمراض المزمنة / الحالات</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $chronicDiseases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disease): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="bg-white border border-gray-200 text-gray-800 text-xs px-2.5 py-1 rounded shadow-sm font-semibold">
                                        <?php echo e($disease); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if(count($allergies) > 0): ?>
                        <div>
                            <span class="text-xs font-bold text-red-500 uppercase tracking-wider block mb-2">الحساسية المعروفة</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $allergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allergy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="bg-red-50 border border-red-100 text-red-700 text-xs px-2.5 py-1 rounded font-bold shadow-sm">
                                        <?php echo e($allergy); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if(empty($chronicDiseases) && empty($allergies)): ?>
                        <p class="text-sm text-gray-500 italic">لا يوجد تاريخ مرضي مسجل.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Smart AI Alerts (Clean System Box style) -->
            <?php if($appointment->patient && count($appointment->patient->smart_alerts) > 0): ?>
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-1.5">
                        <span>🤖</span> تنبيهات المساعد الذكي
                    </h3>
                    <div class="space-y-2">
                        <?php $__currentLoopData = $appointment->patient->smart_alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $alertClasses = [
                                    'critical' => 'alert-error',
                                    'warning' => 'alert-warning',
                                    'info' => 'alert-info',
                                ][$alert['level']] ?? 'alert-info';
                            ?>
                            <div class="alert <?php echo e($alertClasses); ?> rounded-lg text-xs leading-relaxed shadow-sm">
                                <span><?php echo e($alert['icon']); ?></span>
                                <span><?php echo e($alert['message']); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Left Column: Core clinical details (lg:col-span-2) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Visit & Clinical Details -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4">تفاصيل الزيارة الطبية</h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">نوع الزيارة:</span>
                            <span
                                class="font-bold text-gray-800 text-sm bg-gray-50 border px-3 py-1.5 rounded-lg inline-block"><?php echo e($appointment->type_label); ?></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">الشكوى الرئيسية (Chief Complaint):</span>
                            <span
                                class="font-medium text-gray-950 text-sm bg-gray-50/50 p-2.5 block rounded-lg border border-dashed border-gray-200"><?php echo e($appointment->chief_complaint ?? 'لم تسجل شكوى.'); ?></span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <span class="text-sm font-bold text-gray-900 block mb-2">التشخيص وملاحظات الطبيب:</span>

                        <?php if($appointment->status === 'completed'): ?>
                            <div class="bg-green-50/30 border border-green-100 rounded-lg p-4 space-y-3">
                                <div>
                                    <span class="text-xs font-bold text-green-800 block mb-0.5">التشخيص الطبي:</span>
                                    <p class="text-sm font-semibold text-gray-900 leading-relaxed">
                                        <?php echo e($appointment->diagnosis ?? 'لم يسجل تشخيص.'); ?></p>
                                </div>
                                <?php if($appointment->doctor_notes): ?>
                                    <div class="pt-2 border-t border-green-100/50">
                                        <span class="text-xs font-bold text-green-800 block mb-0.5">ملاحظات الزيارة:</span>
                                        <p class="text-sm font-medium text-gray-700 leading-relaxed">
                                            <?php echo e($appointment->doctor_notes); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning text-xs font-bold leading-normal mb-4">
                                <span>⏳</span> هذا الموعد لا يزال مجدولاً ولم يكتمل تسجيل بياناته الطبية بعد.
                            </div>

                            <?php if($appointment->status === 'scheduled'): ?>
                                <form action="<?php echo e(route('appointments.complete', $appointment)); ?>" method="POST"
                                    class="space-y-4 pt-2">
                                    <?php echo csrf_field(); ?>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="form-label text-xs font-bold">أدخل التشخيص الطبي *</label>
                                            <textarea name="diagnosis" required class="form-input text-xs" rows="3"
                                                placeholder="التشخيص الطبي التفصيلي..."></textarea>
                                        </div>
                                        <div>
                                            <label class="form-label text-xs font-bold">ملاحظات الطبيب (اختياري)</label>
                                            <textarea name="notes" class="form-input text-xs" rows="3"
                                                placeholder="ملاحظات الزيارة أو تعليمات المريض..."></textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-full py-2.5 font-bold shadow-sm">إكمال الموعد
                                        وحفظ التشخيص والملاحظات</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- E-Prescription & AI Safety Panel -->
            <div class="card">
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        الروشتة الدوائية ←
                    </h3>
                    <?php if($appointment->status !== 'cancelled'): ?>
                        <button
                            onclick="document.getElementById('prescription-form').classList.toggle('hidden'); setTimeout(() => document.getElementById('medication-name-input-0').focus(), 50);"
                            class="btn btn-secondary btn-sm text-blue-700 bg-blue-50/80 border-blue-200 hover:bg-blue-100 flex items-center gap-1.5 font-bold shadow-sm py-1.5 px-3.5 text-xs rounded-lg">
                            <span>➕</span> وصف دواء جديد
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Patient Medical Warning Banner (If allergies/chronic illnesses exist) -->
                <?php
                    $warnAllergies = $appointment->patient?->all_allergies ?? [];
                    $warnChronic = $appointment->patient?->all_chronic_diseases ?? [];
                ?>
                <?php if(count($warnAllergies) > 0 || count($warnChronic) > 0): ?>
                    <div class="alert alert-error text-xs leading-normal mb-4 rounded-xl">
                        <div class="flex items-start gap-2.5">
                            <span class="text-base shrink-0">⚠️</span>
                            <div>
                                <span class="font-bold block mb-1">تنبيه طبي هام عند الوصف:</span>
                                <div class="flex flex-wrap gap-1.5 mt-1">
                                    <?php $__currentLoopData = $warnAllergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allergy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span
                                            class="bg-red-100/80 text-red-900 text-[9px] font-bold px-2 py-0.5 rounded border border-red-200/40">حساسية:
                                            <?php echo e($allergy); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php $__currentLoopData = $warnChronic; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disease): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span
                                            class="bg-orange-100/80 text-orange-900 text-[9px] font-bold px-2 py-0.5 rounded border border-orange-200/40"><?php echo e($disease); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Add Prescription Form (Collapsible) -->
                <div id="prescription-form"
                    class="hidden bg-gray-50 border border-gray-200 rounded-xl p-4 mb-4 shadow-inner">
                    <form id="prescription-submit-form" action="<?php echo e(route('prescriptions.store', $appointment)); ?>"
                        method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>

                        <div id="medications-container" class="space-y-4">
                            <!-- First Medication Row (Default) -->
                            <div class="medication-row bg-white border border-gray-200 rounded-xl p-4 relative shadow-sm"
                                data-index="0">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label class="text-xs font-bold text-gray-500 block mb-1">اسم الدواء</label>
                                        <div class="flex gap-2">
                                            <input type="text" name="medications[0][medication_name]"
                                                id="medication-name-input-0" required
                                                class="medication-name-input form-input py-2 text-xs flex-1"
                                                placeholder="مثل: Panadol 500mg, Augmentin 1g...">
                                            <button type="button" onclick="checkMedicationSafetyRow(0)"
                                                id="check-safety-btn-0"
                                                class="check-safety-btn btn btn-secondary btn-sm text-purple-700 bg-purple-50 hover:bg-purple-100 border border-purple-200/60 shadow-sm whitespace-nowrap flex items-center gap-1 font-bold shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                </svg>
                                                فحص الأمان
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-gray-500 block mb-1">الجرعة</label>
                                        <input type="text" name="medications[0][dosage]" required
                                            class="form-input py-2 text-xs" placeholder="قرص واحد">
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-gray-500 block mb-1">التكرار والمدة</label>
                                        <input type="text" name="medications[0][frequency]" required
                                            class="form-input py-2 text-xs" placeholder="3 مرات يومياً">
                                    </div>
                                </div>

                                <!-- Dynamic Safety Check Results for this row -->
                                <div id="safety-check-results-0" class="hidden mt-3"></div>

                                <!-- Delete Row Button (Hidden for row 0) -->
                                <button type="button" onclick="removeMedicationRow(this)"
                                    class="remove-btn absolute top-2 left-2 w-7 h-7 rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 flex items-center justify-center transition-colors hidden"
                                    title="إزالة الدواء من القائمة">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Select Pharmacies Section -->
                        <div class="border-t border-gray-200/60 pt-4 mt-4">
                            <label class="text-xs font-bold text-gray-700 block mb-2">إرسال الروشتة إلى الصيدليات
                                (اختياري)</label>
                            <?php if($pharmacies->isEmpty()): ?>
                                <p class="text-xs text-gray-400 italic">لا توجد صيدليات مضافة في النظام حالياً.</p>
                            <?php else: ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-40 overflow-y-auto p-1">
                                    <?php $__currentLoopData = $pharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label
                                            class="relative flex items-start p-3 rounded-xl border border-gray-200 hover:bg-gray-50/50 cursor-pointer transition-all duration-200">
                                            <div class="flex items-center h-5">
                                                <input type="checkbox" name="pharmacy_ids[]" value="<?php echo e($pharmacy->id); ?>" <?php echo e(in_array($pharmacy->id, auth()->user()->default_pharmacy_ids ?? []) ? 'checked' : ''); ?>

                                                    class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-600">
                                            </div>
                                            <div class="mr-3 text-xs">
                                                <span class="font-bold text-gray-900 block"><?php echo e($pharmacy->name); ?></span>
                                                <span
                                                    class="text-gray-500 block mt-0.5"><?php echo e($pharmacy->address ?? 'بدون عنوان'); ?>

                                                    - <?php echo e($pharmacy->phone ?? 'بدون هاتف'); ?></span>
                                            </div>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3 pt-2">
                            <button type="button" onclick="addMedicationRow()"
                                class="btn btn-secondary btn-sm text-blue-700 bg-blue-50 border-blue-200 hover:bg-blue-100 flex items-center justify-center gap-1 font-bold py-2">
                                <span>➕</span> إضافة دواء إضافي للروشتة
                            </button>
                            <button type="submit" id="submit-prescription-btn"
                                class="btn btn-primary btn-sm py-2 px-6 font-bold shadow-sm">
                                💾 حفظ وإضافة الروشتة بالكامل
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Current Medication list -->
                <?php if($appointment->prescriptions->isEmpty()): ?>
                    <p class="text-sm text-gray-500 italic text-center p-4">لا توجد أدوية مسجلة في هذه الروشتة.</p>
                <?php else: ?>
                    <div x-data="{ 
                            editingPrescription: null, 
                            editMedicationName: '', 
                            editDosage: '', 
                            editFrequency: '', 
                            editDuration: '', 
                            editInstructions: '', 
                            editUrl: '',
                            deletingPrescription: null,
                            deleteMedicationName: '',
                            deleteUrl: ''
                        }">
                        <div class="space-y-3 font-sans">
                            <?php $__currentLoopData = $appointment->prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prescription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div
                                    class="flex justify-between items-center p-3.5 bg-white border border-gray-100 rounded-xl shadow-sm hover:bg-gray-50/50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <span class="text-lg">💊</span>
                                        <div>
                                            <div class="font-bold text-gray-900 text-sm tracking-tight">
                                                <?php echo e($prescription->medication_name); ?></div>
                                            <div class="text-xs text-gray-500 mt-0.5 font-semibold"><?php echo e($prescription->dosage); ?>

                                                - <?php echo e($prescription->frequency); ?></div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <!-- Edit Button -->
                                        <button type="button" @click="
                                                    editingPrescription = <?php echo e($prescription->id); ?>;
                                                    editMedicationName = '<?php echo e(addslashes($prescription->medication_name)); ?>';
                                                    editDosage = '<?php echo e(addslashes($prescription->dosage)); ?>';
                                                    editFrequency = '<?php echo e(addslashes($prescription->frequency)); ?>';
                                                    editDuration = '<?php echo e(addslashes($prescription->duration ?? '')); ?>';
                                                    editInstructions = '<?php echo e(addslashes($prescription->instructions ?? '')); ?>';
                                                    editUrl = '<?php echo e(route('prescriptions.update', $prescription)); ?>';
                                                "
                                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors"
                                            title="تعديل الدواء">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <!-- Custom Delete Confirmation Trigger -->
                                        <button type="button" @click="
                                                    deletingPrescription = <?php echo e($prescription->id); ?>;
                                                    deleteMedicationName = '<?php echo e(addslashes($prescription->medication_name)); ?>';
                                                    deleteUrl = '<?php echo e(route('prescriptions.destroy', $prescription)); ?>';
                                                "
                                            class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center transition-colors"
                                            title="حذف الدواء">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <!-- Edit Prescription Modal (AlpineJS) -->
                        <div x-show="editingPrescription !== null"
                            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
                            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                            style="display: none;">

                            <!-- Backdrop -->
                            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity"
                                @click="editingPrescription = null"></div>

                            
                            <div x-show="editingPrescription !== null"
                                x-transition:enter="transition ease-out duration-300 transform"
                                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-200 transform"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                                class="relative bg-white w-full max-w-3xl rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right z-10">

                                
                                <button type="button" @click="editingPrescription = null"
                                    class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                                    <div
                                        class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                                        💊
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900 font-sans">تعديل الروشتة العلاجية</h2>
                                        <p class="text-xs text-gray-400 mt-1">تحديث اسم الدواء وجرعته وملاحظات الاستخدام
                                            بدقة</p>
                                    </div>
                                </div>

                                <form :action="editUrl" method="POST" class="space-y-4 text-right">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>

                                    <div>
                                        <label class="text-xs font-bold text-gray-700 block mb-2">اسم الدواء *</label>
                                        <input type="text" name="medication_name" x-model="editMedicationName" required
                                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                                            placeholder="مثال: Panadol 500mg">
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="text-xs font-bold text-gray-700 block mb-2">الجرعة *</label>
                                            <input type="text" name="dosage" x-model="editDosage" required
                                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                                                placeholder="مثال: قرص واحد">
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-gray-700 block mb-2">التكرار *</label>
                                            <input type="text" name="frequency" x-model="editFrequency" required
                                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                                                placeholder="مثال: 3 مرات يومياً">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="text-xs font-bold text-gray-700 block mb-2">المدة
                                                (اختياري)</label>
                                            <input type="text" name="duration" x-model="editDuration"
                                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                                                placeholder="مثال: 5 أيام">
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-gray-700 block mb-2">تعليمات إضافية
                                                (اختياري)</label>
                                            <input type="text" name="instructions" x-model="editInstructions"
                                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                                                placeholder="مثال: بعد الأكل">
                                        </div>
                                    </div>

                                    <div class="pt-6 flex justify-end gap-3 border-t border-gray-100 mt-6">
                                        <button type="button" @click="editingPrescription = null"
                                            class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span>إلغاء</span>
                                        </button>
                                        <button type="submit"
                                            class="px-7 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-indigo-600/15 hover:shadow-lg transition-all cursor-pointer">
                                            <span>حفظ التعديلات</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Delete Confirmation Modal (AlpineJS) -->
                        <div x-show="deletingPrescription !== null"
                            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
                            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                            style="display: none;">

                            <!-- Backdrop -->
                            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity"
                                @click="deletingPrescription = null"></div>

                            
                            <div x-show="deletingPrescription !== null"
                                x-transition:enter="transition ease-out duration-300 transform"
                                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-200 transform"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                                class="relative bg-white w-full max-w-md rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right z-10">

                                
                                <button type="button" @click="deletingPrescription = null"
                                    class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                                <div class="bg-white">
                                    <div class="flex flex-col items-center text-center">
                                        <!-- Warning Badge -->
                                        <div
                                            class="w-14 h-14 rounded-full bg-red-50 text-red-500 flex items-center justify-center text-2xl mb-4 animate-pulse shadow-inner shrink-0">
                                            ⚠️
                                        </div>

                                        <h4 class="text-xl font-bold text-gray-900 mb-2">تأكيد حذف الدواء</h4>
                                        <p class="text-xs text-gray-500 mb-4 leading-relaxed font-semibold">
                                            هل أنت متأكد من رغبتك في إزالة الدواء <span
                                                class="font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded"
                                                x-text="deleteMedicationName"></span> من هذه الروشتة؟ لا يمكن التراجع عن هذا
                                            الإجراء بعد التنفيذ.
                                        </p>
                                    </div>

                                    <form :action="deleteUrl" method="POST"
                                        class="flex justify-center gap-3 pt-6 border-t border-gray-100 mt-6">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="button" @click="deletingPrescription = null"
                                            class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                                            إلغاء
                                        </button>

                                        <button type="submit"
                                            class="px-7 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-red-600/15 hover:shadow-lg transition-all cursor-pointer">
                                            نعم، حذف الدواء
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php
                    // Secure share link for patient digital prescription
                    $shareUrl = route('prescriptions.share', [$appointment, $appointment->share_token]);

                    $whatsappText = "🏥 *عيادة الرعاية الطبية الذكية*\n";
                    $whatsappText .= "=============================\n\n";
                    $whatsappText .= "👤 *بيانات المريض والزيارة:*\n";
                    $whatsappText .= "▪️ *الاسم:* " . ($appointment->patient?->name ?? 'غير محدد') . "\n";
                    $whatsappText .= "▪️ *تاريخ الزيارة:* " . $appointment->appointment_date->format('Y-m-d') . "\n\n";

                    if ($appointment->diagnosis) {
                        $whatsappText .= "📋 *التشخيص الطبي للزيارة:*\n";
                        $whatsappText .= "👈 " . $appointment->diagnosis . "\n\n";
                    }

                    $whatsappText .= "💊 *الروشتة العلاجية الموصوفة (Rx):*\n";
                    $whatsappText .= "-----------------------------\n";
                    if ($appointment->prescriptions->isEmpty()) {
                        $whatsappText .= "  _لا توجد أدوية مسجلة حالياً._\n";
                    } else {
                        $numberEmojis = ['1️⃣', '2️⃣', '3️⃣', '4️⃣', '5️⃣', '6️⃣', '7️⃣', '8️⃣', '9️⃣', '🔟'];
                        foreach ($appointment->prescriptions as $index => $presc) {
                            $emoji = $numberEmojis[$index] ?? '💊';
                            $whatsappText .= $emoji . " *" . $presc->medication_name . "*\n";
                            $whatsappText .= "   🔹 *الجرعة:* " . $presc->dosage . "\n";
                            $whatsappText .= "   🔹 *التكرار والمدة:* " . $presc->frequency . "\n";
                            $whatsappText .= "-----------------------------\n";
                        }
                    }

                    if ($appointment->doctor_notes) {
                        $whatsappText .= "\n📝 *تعليمات وإرشادات الطبيب المعتمدة:*\n";
                        $whatsappText .= "👈 " . $appointment->doctor_notes . "\n";
                    }

                    $whatsappText .= "\n💻 *لعرض الروشتة الرقمية الملونة والطباعة:*\n";
                    $whatsappText .= "👈 " . $shareUrl . "\n";

                    $whatsappText .= "\n✨ *مع تمنياتنا لك بالشفاء العاجل والدوام على الصحة!* ✨\n";
                    $whatsappText .= "👨‍⚕️ *دكتور / " . auth()->user()->name . "*";

                    $encodedWhatsappText = rawurlencode($whatsappText);
                    $rawPhone = preg_replace('/[^0-9]/', '', $appointment->patient?->phone ?? '');
                    if (str_starts_with($rawPhone, '00')) {
                        $rawPhone = substr($rawPhone, 2);
                    }
                    if (str_starts_with($rawPhone, '0') && strlen($rawPhone) === 11) {
                        $rawPhone = '2' . $rawPhone;
                    } elseif (!str_starts_with($rawPhone, '2') && strlen($rawPhone) === 10) {
                        $rawPhone = '20' . $rawPhone;
                    }
                    $phone = $rawPhone;
                ?>

                <div x-data="{ sendingToPharmacies: false }"
                    class="mt-6 pt-5 border-t border-gray-100 flex flex-col sm:flex-row gap-4 relative">
                    <button type="button" @click="sendingToPharmacies = true"
                        class="btn text-blue-700 bg-blue-50/80 hover:bg-blue-100/90 border border-blue-200 flex-1 flex items-center justify-center gap-2 font-bold py-3 px-4 rounded-xl shadow-sm hover:shadow transition-all transform hover:-translate-y-0.5 active:translate-y-0 duration-150 text-xs cursor-pointer text-center">
                        🏥 إرسال الروشتة إلى الصيدلية
                    </button>

                    <!-- Dispatch to Pharmacies Modal -->
                    <div x-show="sendingToPharmacies"
                        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
                        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                        style="display: none;">

                        <!-- Backdrop -->
                        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="sendingToPharmacies = false">
                        </div>

                        <!-- Modal Body -->
                        <div
                            class="relative bg-white w-full max-w-lg rounded-[2rem] border border-gray-100 shadow-2xl p-6 text-right z-10">
                            
                            <button type="button" @click="sendingToPharmacies = false"
                                class="absolute top-4 left-4 w-8 h-8 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <div class="flex items-center gap-3 pb-4 border-b border-gray-100 mb-4">
                                <span class="text-xl">🏥</span>
                                <div>
                                    <h4 class="text-base font-bold text-gray-900">توجيه الروشتة إلى الصيدليات</h4>
                                    <p class="text-[11px] text-gray-400 mt-0.5">اختر الصيدليات المراد إرسال الروشتة
                                        الحالية إليها فوراً</p>
                                </div>
                            </div>

                            <form action="<?php echo e(route('prescriptions.dispatch', $appointment)); ?>" method="POST"
                                class="space-y-4 text-right">
                                <?php echo csrf_field(); ?>

                                <?php if($pharmacies->isEmpty()): ?>
                                    <p class="text-xs text-gray-400 italic py-4 text-center">لا توجد صيدليات مضافة في النظام
                                        حالياً.</p>
                                <?php else: ?>
                                    <div class="space-y-2.5 max-h-60 overflow-y-auto p-1">
                                        <?php $__currentLoopData = $pharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <label
                                                class="relative flex items-start p-3 rounded-xl border border-gray-150 hover:bg-gray-50/50 cursor-pointer transition-all duration-200">
                                                <div class="flex items-center h-5">
                                                    <input type="checkbox" name="pharmacy_ids[]" value="<?php echo e($pharmacy->id); ?>" <?php echo e(in_array($pharmacy->id, auth()->user()->default_pharmacy_ids ?? []) ? 'checked' : ''); ?>

                                                        class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-600">
                                                </div>
                                                <div class="mr-3 text-xs">
                                                    <span class="font-bold text-gray-900 block"><?php echo e($pharmacy->name); ?></span>
                                                    <span
                                                        class="text-gray-400 block mt-0.5 text-[10px]"><?php echo e($pharmacy->address ?? 'بدون عنوان'); ?></span>
                                                </div>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="pt-4 border-t border-gray-100 flex justify-end gap-2.5 mt-4">
                                    <button type="button" @click="sendingToPharmacies = false"
                                        class="px-4 py-2 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-1.5 font-bold text-xs transition-all cursor-pointer">
                                        إلغاء
                                    </button>
                                    <?php if($pharmacies->isNotEmpty()): ?>
                                        <button type="submit"
                                            class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center gap-1.5 font-bold text-xs shadow-md shadow-blue-600/10 transition-all cursor-pointer">
                                            🚀 إرسال الروشتة الآن
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>

                    <a href="<?php echo e(route('prescriptions.share', [$appointment, $appointment->share_token])); ?>"
                        target="_blank"
                        class="btn text-indigo-700 bg-indigo-50/80 hover:bg-indigo-100/90 border border-indigo-200 flex-1 flex items-center justify-center gap-2 font-bold py-3 px-4 rounded-xl shadow-sm hover:shadow transition-all transform hover:-translate-y-0.5 active:translate-y-0 duration-150 text-xs cursor-pointer text-center">
                        👁️ معاينة الروشتة الملونة للمريض
                    </a>

                    <?php if($appointment->patient?->phone): ?>
                        <button type="button" onclick="sharePrescriptionWhatsApp()" id="share-whatsapp-btn"
                            class="btn text-emerald-700 bg-emerald-50/80 hover:bg-emerald-100/90 border border-emerald-200 flex-1 flex items-center justify-center gap-2 font-bold py-3 px-4 rounded-xl shadow-sm hover:shadow transition-all transform hover:-translate-y-0.5 active:translate-y-0 duration-150 text-xs cursor-pointer">
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.966a9.78 9.78 0 00-6.925-2.879c-5.443 0-9.866 4.372-9.87 9.802 0 1.714.452 3.393 1.312 4.869l-.98 3.58 3.663-.958zm13.016-8.228c-.31-.156-1.83-.901-2.112-1.004-.282-.103-.489-.156-.696.156-.206.312-.8.1.997-.37.282.804.834 1.102 1.134.3.3.155.602.079.804-.078.201-.156 1.004-.37 1.83-.901.826-.53 1.033-.679 1.102-.596.07.085.07.491-.103.834-.172.343-1.004.901-1.004.901a2.11 2.11 0 01-1.022.569c-.31.082-.628.082-.938-.004-.156-.041-1.393-.515-2.653-1.638-1.004-.897-1.687-2.007-1.887-2.348-.2-.343-.021-.53.15-.7.156-.156.31-.343.464-.515.156-.172.206-.292.31-.489.103-.201.051-.37-.026-.53-.078-.156-.696-1.678-.954-2.302-.25-.602-.505-.515-.696-.515h-.595c-.206 0-.543.078-.826.37-.282.31-1.077 1.051-1.077 2.562 0 1.514 1.102 2.981 1.25 3.19.15.206 2.17 3.31 5.258 4.638.734.31 1.312.502 1.761.643.734.232 1.4.201 1.93.124.59-.088 1.83-.748 2.086-1.472.257-.721.257-1.343.18-1.472-.076-.129-.283-.206-.593-.362z" />
                            </svg>
                            ارسال التقرير والروشتة بالواتساب
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

            
            
            
            <?php if($appointment->patient): ?>
                <?php
                    $latestReport = $riskReports->first();
                    $hasRecentReport = $latestReport && $latestReport->created_at->diffInHours(now()) < 24;
                ?>
                <div class="card bg-slate-900 border-slate-700 text-white relative overflow-hidden">
                    
                    <div class="absolute -top-10 -right-10 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10">
                        
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-slate-700 pb-3 mb-4">
                            <div>
                                <h3 class="font-bold text-white flex items-center gap-2 text-sm">
                                    <span class="w-7 h-7 bg-amber-500/20 border border-amber-500/40 rounded-lg flex items-center justify-center text-base shrink-0">⚠️</span>
                                    رصد عوامل الخطر الصحية
                                    <span class="text-[10px] font-bold text-amber-400 bg-amber-500/10 border border-amber-500/20 px-2 py-0.5 rounded-full">Clinical Decision Support</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1 mr-9">أداة مساعدة سريرية لدعم القرار الطبي — تُعرض للدكتور فقط ولا يتم إرسال أي نص تلقائياً.</p>
                            </div>

                            <form action="<?php echo e(route('health-risk.analyze', $appointment->patient)); ?>" method="POST" class="shrink-0 w-full sm:w-auto" onsubmit="const b=this.querySelector('#btn-analyze-risk'); if(b){ b.disabled=true; b.innerText='⏳ جاري التحليل...'; }">
                                <?php echo csrf_field(); ?>
                                <?php if($hasRecentReport): ?>
                                    <input type="hidden" name="force" value="1">
                                <?php endif; ?>
                                <button type="submit" id="btn-analyze-risk"
                                    class="btn bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 shadow-lg shadow-amber-500/10 transition-all cursor-pointer w-full sm:w-auto">
                                    ⚡ <?php echo e($hasRecentReport ? 'إعادة تحليل المخاطر' : 'طلب تحليل AI للمخاطر'); ?>

                                </button>
                            </form>
                        </div>

                        
                        <?php if($latestReport): ?>
                            <?php
                                $reportText = $latestReport->edited_message_ar ?? $latestReport->formatted_message_ar;
                                $statusColor = match($latestReport->status) {
                                    \App\Enums\RiskReportStatus::Draft => 'text-amber-400 bg-amber-500/10 border-amber-500/30',
                                    \App\Enums\RiskReportStatus::ReviewedApproved => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/30',
                                    \App\Enums\RiskReportStatus::ReviewedEdited => 'text-blue-400 bg-blue-500/10 border-blue-500/30',
                                    \App\Enums\RiskReportStatus::Rejected => 'text-red-400 bg-red-500/10 border-red-500/30',
                                    \App\Enums\RiskReportStatus::Sent => 'text-purple-400 bg-purple-500/10 border-purple-500/30',
                                };
                            ?>

                            <div class="space-y-4">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold <?php echo e($statusColor); ?> border px-2.5 py-1 rounded-full">
                                        <?php echo e($latestReport->status->icon()); ?> <?php echo e($latestReport->status->label()); ?>

                                    </span>
                                    <span class="text-xs text-slate-500" dir="ltr">
                                        تاريخ التحليل: <?php echo e($latestReport->created_at->format('Y-m-d H:i')); ?>

                                    </span>
                                </div>

                                
                                <?php if(!empty($latestReport->raw_findings)): ?>
                                    <div class="bg-slate-800/60 border border-slate-700 rounded-xl p-3">
                                        <div class="flex flex-wrap gap-2">
                                            <?php $__currentLoopData = $latestReport->raw_findings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finding): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $severityValue = $finding['severity_level'] ?? $finding['severity'] ?? 'medium';
                                                    $chipColor = match($severityValue) {
                                                        'high', 'critical' => 'bg-red-500/15 border-red-500/30 text-red-300',
                                                        'medium', 'warning' => 'bg-amber-500/15 border-amber-500/30 text-amber-300',
                                                        default => 'bg-blue-500/15 border-blue-500/30 text-blue-300',
                                                    };
                                                ?>
                                                <span class="text-[11px] font-semibold <?php echo e($chipColor); ?> border px-2 py-0.5 rounded-lg">
                                                    <?php echo e($finding['finding_text_ar'] ?? $finding['message'] ?? $finding['description'] ?? ''); ?>

                                                </span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <?php
                                        $reportText = $latestReport->edited_message_ar ?? $latestReport->formatted_message_ar;
                                        $isNoDataCase = str_contains($reportText ?? '', 'لا توجد بيانات طبية كافية');
                                        $aptPatient = $appointment->patient;
                                        $patientNowHasData = $aptPatient->prescriptions()->exists()
                                            || $aptPatient->conditions()->exists()
                                            || $aptPatient->medicalInfo()->exists()
                                            || $aptPatient->appointments()->whereNotNull('diagnosis')->where('diagnosis', '!=', '')->exists()
                                            || $aptPatient->radiologies()->exists()
                                            || $aptPatient->medicalRequests()->exists();
                                    ?>
                                    <?php if($isNoDataCase): ?>
                                        <div class="bg-amber-500/10 border border-amber-500/20 rounded-xl px-3 py-2 text-xs font-semibold text-amber-400 space-y-1">
                                            <?php if($patientNowHasData): ?>
                                                <p>🔄 التقرير السابق قديم — يوجد بيانات طبية جديدة للمريض</p>
                                                <p class="text-[10px] text-amber-300/60 font-normal">أدوية أو تشخيصات مُسجّلة منذ آخر تحليل — أعد التحليل لتحديث النتائج.</p>
                                            <?php else: ?>
                                                <p>⚠️ لا توجد بيانات طبية كافية مسجلة لهذا المريض</p>
                                                <p class="text-[10px] text-amber-300/60 font-normal">يُرجى استكمال الملف الطبي أولاً (أمراض مزمنة / أدوية / حساسيات) ثم إعادة التحليل.</p>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl px-3 py-2 text-xs font-semibold text-emerald-400">
                                            ✅ لم يتم رصد أي عوامل خطر مسجلة وفق القواعد المعتمدة لهذه الحالة
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                
                                <?php if($latestReport->status === \App\Enums\RiskReportStatus::Draft || $latestReport->status === \App\Enums\RiskReportStatus::ReviewedEdited): ?>
                                    <div>
                                        <span class="text-xs font-bold text-slate-300 block mb-1.5">النص النهائي للتقرير (قابل للتعديل قبل الإرسال):</span>
                                        <form action="<?php echo e(route('health-risk.edit', [$appointment->patient, $latestReport])); ?>" method="POST" id="edit-risk-form">
                                            <?php echo csrf_field(); ?>
                                            <textarea name="edited_message_ar" rows="4"
                                                class="w-full bg-slate-800 border border-slate-600 text-slate-100 text-xs rounded-xl p-3 resize-y focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500/60 leading-relaxed"
                                                dir="rtl"><?php echo e($reportText); ?></textarea>

                                            <div class="flex flex-wrap gap-2 mt-2 justify-end">
                                                
                                                <form action="<?php echo e(route('health-risk.reject', [$appointment->patient, $latestReport])); ?>" method="POST" class="inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn bg-red-600/80 hover:bg-red-600 text-white font-bold text-xs py-2 px-4 rounded-xl flex items-center gap-1.5 cursor-pointer">
                                                        ✖ رفض
                                                    </button>
                                                </form>

                                                
                                                <button type="submit" form="edit-risk-form" class="btn bg-blue-600/80 hover:bg-blue-600 text-white font-bold text-xs py-2 px-4 rounded-xl flex items-center gap-1.5 cursor-pointer">
                                                    ✏️ حفظ التعديلات
                                                </button>

                                                
                                                <form action="<?php echo e(route('health-risk.approve', [$appointment->patient, $latestReport])); ?>" method="POST" class="inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn bg-emerald-600/80 hover:bg-emerald-600 text-white font-bold text-xs py-2 px-4 rounded-xl flex items-center gap-1.5 cursor-pointer">
                                                        ✅ اعتماد التقرير
                                                    </button>
                                                </form>
                                            </div>
                                        </form>
                                    </div>
                                <?php elseif($latestReport->status === \App\Enums\RiskReportStatus::ReviewedApproved || $latestReport->status === \App\Enums\RiskReportStatus::Sent): ?>
                                    <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-3">
                                        <p class="text-xs text-slate-300 leading-relaxed whitespace-pre-line"><?php echo e($reportText); ?></p>
                                    </div>

                                    <?php if($latestReport->status === \App\Enums\RiskReportStatus::ReviewedApproved): ?>
                                        
                                        <form action="<?php echo e(route('health-risk.send', [$appointment->patient, $latestReport])); ?>" method="POST"
                                            class="flex flex-wrap items-center gap-3 pt-2">
                                            <?php echo csrf_field(); ?>
                                            <select name="sent_channel" class="bg-slate-800 border border-slate-600 text-slate-200 text-xs rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500/50">
                                                <option value="portal">🌐 بوابة المريض</option>
                                                <option value="whatsapp">💬 واتساب</option>
                                                <option value="both">🚀 كليهما</option>
                                            </select>
                                            <button type="submit" class="btn bg-purple-600/80 hover:bg-purple-600 text-white font-bold text-xs py-2 px-4 rounded-xl flex items-center gap-1.5 cursor-pointer">
                                                🚀 إرسال التقرير للمريض
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                <?php elseif($latestReport->status === \App\Enums\RiskReportStatus::Rejected): ?>
                                    <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-3 text-xs text-red-400 font-semibold">
                                        ❌ تم رفض هذا التقرير — يمكنك طلب تحليل جديد في أي وقت.
                                    </div>
                                <?php endif; ?>

                                
                                <?php if($riskReports->count() > 1 || ($riskReports->count() === 1)): ?>
                                    <div class="pt-3 border-t border-slate-700/60">
                                        <details class="group">
                                            <summary class="text-xs font-bold text-slate-400 cursor-pointer hover:text-slate-200 transition-colors flex items-center gap-1.5 select-none">
                                                <span class="group-open:rotate-90 transition-transform inline-block">▶</span>
                                                📋 سجل التاريخ السريري لجميع التحاليل السابقة (Audit Log):
                                            </summary>
                                            <div class="mt-3 overflow-x-auto rounded-xl border border-slate-700">
                                                <table class="w-full text-xs text-slate-300">
                                                    <thead class="bg-slate-800 text-slate-400 uppercase tracking-wide">
                                                        <tr>
                                                            <th class="px-3 py-2 text-right font-bold">#</th>
                                                            <th class="px-3 py-2 text-right font-bold">التاريخ</th>
                                                            <th class="px-3 py-2 text-right font-bold">الحالة</th>
                                                            <th class="px-3 py-2 text-right font-bold">بواسطة</th>
                                                            <th class="px-3 py-2 text-right font-bold">المراجع</th>
                                                            <th class="px-3 py-2 text-right font-bold">قناة الإرسال</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-slate-700/50">
                                                        <?php $__currentLoopData = $riskReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="hover:bg-slate-800/40 transition-colors">
                                                                <td class="px-3 py-2 font-mono text-slate-500">#<?php echo e($riskReports->count() - $idx); ?></td>
                                                                <td class="px-3 py-2 font-mono text-slate-400" dir="ltr"><?php echo e($report->created_at->format('Y-m-d H:i')); ?></td>
                                                                <td class="px-3 py-2">
                                                                    <?php
                                                                        $badgeColor = match($report->status) {
                                                                            \App\Enums\RiskReportStatus::Draft => 'bg-amber-500/20 text-amber-300',
                                                                            \App\Enums\RiskReportStatus::ReviewedApproved => 'bg-emerald-500/20 text-emerald-300',
                                                                            \App\Enums\RiskReportStatus::ReviewedEdited => 'bg-blue-500/20 text-blue-300',
                                                                            \App\Enums\RiskReportStatus::Rejected => 'bg-red-500/20 text-red-300',
                                                                            \App\Enums\RiskReportStatus::Sent => 'bg-purple-500/20 text-purple-300',
                                                                        };
                                                                    ?>
                                                                    <span class="text-[10px] font-bold <?php echo e($badgeColor); ?> px-2 py-0.5 rounded-full"><?php echo e($report->status->label()); ?></span>
                                                                </td>
                                                                <td class="px-3 py-2 text-slate-400"><?php echo e($report->generatedBy?->name ?? '-'); ?></td>
                                                                <td class="px-3 py-2 text-slate-400"><?php echo e($report->reviewedBy?->name ?? '-'); ?></td>
                                                                <td class="px-3 py-2 text-slate-400"><?php echo e($report->sent_channel?->label() ?? '-'); ?></td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </details>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-6 text-slate-500">
                                <p class="text-sm font-semibold mb-1">لم يتم إجراء أي تحليل بعد</p>
                                <p class="text-xs">اضغط على الزر أعلاه لتشغيل محرك رصد المخاطر الصحية بالذكاء الاصطناعي.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>


    <script>
        let rowCount = 1;
        let safetyCheckStates = { 0: false };

        function addMedicationRow() {
            const container = document.getElementById('medications-container');
            const newIndex = rowCount++;

            const newRow = document.createElement('div');
            newRow.className = 'medication-row bg-white border border-gray-200 rounded-xl p-4 relative shadow-sm mt-4 animate-fadeIn';
            newRow.setAttribute('data-index', newIndex);

            newRow.innerHTML = `
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="text-xs font-bold text-gray-500 block mb-1">اسم الدواء</label>
                    <div class="flex gap-2">
                        <input type="text" name="medications[${newIndex}][medication_name]" id="medication-name-input-${newIndex}" required class="medication-name-input form-input py-2 text-xs flex-1" placeholder="مثل: Panadol 500mg, Augmentin 1g...">
                        <button type="button" onclick="checkMedicationSafetyRow(${newIndex})" id="check-safety-btn-${newIndex}" class="check-safety-btn btn btn-secondary btn-sm text-purple-700 bg-purple-50 hover:bg-purple-100 border border-purple-200/60 shadow-sm whitespace-nowrap flex items-center gap-1 font-bold shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            فحص الأمان
                        </button>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 block mb-1">الجرعة</label>
                    <input type="text" name="medications[${newIndex}][dosage]" required class="form-input py-2 text-xs" placeholder="قرص واحد">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 block mb-1">التكرار والمدة</label>
                    <input type="text" name="medications[${newIndex}][frequency]" required class="form-input py-2 text-xs" placeholder="3 مرات يومياً">
                </div>
            </div>
            
            <div id="safety-check-results-${newIndex}" class="hidden mt-3"></div>
            
            <button type="button" onclick="removeMedicationRow(this)" class="remove-btn absolute top-2 left-2 w-7 h-7 rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 flex items-center justify-center transition-colors" title="إزالة الدواء من القائمة">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
            </button>
        `;

            container.appendChild(newRow);
            updateDeleteButtons();
            safetyCheckStates[newIndex] = false;
            document.getElementById(`medication-name-input-${newIndex}`).focus();
        }

        function removeMedicationRow(button) {
            const row = button.closest('.medication-row');
            const index = row.getAttribute('data-index');
            row.remove();
            delete safetyCheckStates[index];
            updateDeleteButtons();
        }

        function updateDeleteButtons() {
            const rows = document.querySelectorAll('.medication-row');
            rows.forEach((row) => {
                const btn = row.querySelector('.remove-btn');
                if (btn) {
                    if (rows.length > 1) {
                        btn.classList.remove('hidden');
                    } else {
                        btn.classList.add('hidden');
                    }
                }
            });
        }

        async function checkMedicationSafetyRow(index) {
            const medicationName = document.getElementById(`medication-name-input-${index}`).value.trim();
            const resultsDiv = document.getElementById(`safety-check-results-${index}`);
            const checkBtn = document.getElementById(`check-safety-btn-${index}`);

            if (!medicationName) {
                alert('يرجى إدخال اسم الدواء أولاً');
                return;
            }

            // Show loading state
            checkBtn.disabled = true;
            checkBtn.innerHTML = `
            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            جاري الفحص...
        `;
            resultsDiv.classList.remove('hidden');
            resultsDiv.innerHTML = `
            <div class="alert alert-info rounded-lg text-xs leading-normal animate-pulse shadow-sm">
                <span>🤖</span>
                <span class="font-semibold text-blue-900">جاري فحص سلامة وتداخلات الدواء عبر المساعد الذكي...</span>
            </div>
        `;

            try {
                const response = await fetch("<?php echo e(route('prescriptions.check-safety')); ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        medication_name: medicationName,
                        patient_id: <?php echo e($appointment->patient_id); ?>,
                    }),
                });

                const data = await response.json();
                renderSafetyResultsRow(data, medicationName, index);
            } catch (error) {
                resultsDiv.innerHTML = `
                <div class="alert alert-warning text-xs font-bold leading-normal shadow-sm">
                    ⚠️ فشل فحص الأمان بالذكاء الاصطناعي. يرجى مراجعة موانع الاستعمال يدوياً ومتابعة الوصف.
                </div>
            `;
                safetyCheckStates[index] = true;
            } finally {
                checkBtn.disabled = false;
                checkBtn.innerHTML = `
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                فحص الأمان
            `;
            }
        }

        function renderSafetyResultsRow(data, medicationName, index) {
            const resultsDiv = document.getElementById(`safety-check-results-${index}`);

            if (data.risk_level === 'safe') {
                safetyCheckStates[index] = true;
                resultsDiv.innerHTML = `
                <div class="alert alert-success rounded-xl text-xs leading-normal shadow-sm border animate-fadeIn">
                    <div class="flex items-start gap-2.5">
                        <span class="text-base shrink-0">✅</span>
                        <div>
                            <span class="font-bold block text-green-900 mb-0.5">الدواء آمن وملائم للمريض</span>
                            ${data.notes ? `<p class="text-xs text-green-800 leading-relaxed font-medium">${data.notes}</p>` : ''}
                        </div>
                    </div>
                </div>
            `;
                return;
            }

            // Warning or Critical
            const isCritical = data.risk_level === 'critical';
            const alertClass = isCritical ? 'alert-error' : 'alert-warning';
            const titleColor = isCritical ? 'text-red-900' : 'text-amber-900';
            const isCriticalLabel = isCritical ? '⛔ تعارض خطير! هذا الدواء ممنوع للمريض' : '⚠️ تحذير طبي هام — يرجى مراجعة تداخلات الدواء';

            safetyCheckStates[index] = false;

            let alertsHtml = '';
            if (data.alerts && data.alerts.length > 0) {
                alertsHtml = data.alerts.map(alert => {
                    const badgeBg = alert.severity === 'critical' ? 'bg-red-600 text-white' : 'bg-amber-500 text-white';
                    const containerStyle = alert.severity === 'critical' ? 'border-red-100 bg-red-50/50 text-red-900' : 'border-amber-100 bg-amber-50/50 text-amber-900';

                    const typeLabel = {
                        allergy: '🚫 حساسية',
                        disease_interaction: '🏥 تعارض مرضى',
                        drug_interaction: '💊 تفاعل دوائي',
                    }[alert.type] || '⚠️ تحذير';

                    return `
                    <div class="flex items-start gap-2 p-2 rounded-lg border border-dashed text-[11px] leading-relaxed font-semibold ${containerStyle}">
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded ${badgeBg} whitespace-nowrap shrink-0 mt-0.5">${typeLabel}</span>
                        <span>${alert.message}</span>
                    </div>
                `;
                }).join('');
            }

            let alternativesHtml = '';
            if (data.alternatives && data.alternatives.length > 0) {
                alternativesHtml = `
                <div class="mt-3 bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <div class="text-[11px] font-bold text-blue-900 mb-1.5">💡 بدائل علاجية آمنة مقترحة (اضغط لاختيار البديل):</div>
                    <div class="flex flex-wrap gap-1.5">
                        ${data.alternatives.map(alt => `<button type="button" onclick="selectAlternativeRow('${alt.replace(/'/g, "\\'")}', ${index})" class="bg-blue-100 hover:bg-blue-200 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded border border-blue-200/50 shadow-sm cursor-pointer transition-colors" title="نقرة واحدة لاختيار البديل">${alt}</button>`).join('')}
                    </div>
                </div>
            `;
            }

            resultsDiv.innerHTML = `
            <div class="alert ${alertClass} rounded-xl text-xs leading-normal border shadow-sm space-y-3 p-4 animate-fadeIn">
                <div class="flex items-start gap-2.5">
                    <span class="text-base shrink-0">${isCritical ? '⛔' : '⚠️'}</span>
                    <div class="flex-1">
                        <span class="font-bold block ${titleColor} mb-2">${isCriticalLabel}</span>
                        <div class="space-y-2 mb-2">${alertsHtml}</div>
                        ${data.notes ? `<p class="text-xs text-gray-700 bg-white/40 p-2.5 rounded-lg border border-white/50 mb-2">📝 ${data.notes}</p>` : ''}
                        ${alternativesHtml}
                        <div class="mt-3 pt-3 border-t border-dashed border-gray-300 flex items-center justify-between">
                            <button type="button" onclick="overrideSafetyCheckRow(${index})" class="text-[11px] font-bold underline text-gray-800 hover:text-gray-900 transition-colors">
                                ${isCritical ? '⚠️ أتفهم المخاطر بالكامل وأريد تجاوز التحذير' : '✓ تم فهم التحذير ومتابعة الوصف'}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        }

        function selectAlternativeRow(medName, index) {
            const input = document.getElementById(`medication-name-input-${index}`);
            if (input) {
                input.value = medName;
                input.focus();
                checkMedicationSafetyRow(index);
            }
        }

        function selectAlternative(medName) {
            selectAlternativeRow(medName, 0);
        }

        function overrideSafetyCheckRow(index) {
            safetyCheckStates[index] = true;
            const resultsDiv = document.getElementById(`safety-check-results-${index}`);
            resultsDiv.innerHTML = `
            <div class="alert alert-warning rounded-xl text-xs leading-normal border shadow-sm p-3 bg-amber-50 text-amber-900 border-amber-200 animate-fadeIn">
                <span>⚠️</span>
                <span class="font-bold">تم تجاوز التحذير بناءً على مسؤولية الطبيب.</span>
            </div>
        `;
        }

        async function sharePrescriptionWhatsApp() {
            const shareBtn = document.getElementById('share-whatsapp-btn');
            if (!shareBtn) return;

            // Open a blank window immediately (synchronously, within user gesture) to bypass popup blockers
            const waWindow = window.open('', '_blank');

            const originalHtml = shareBtn.innerHTML;
            shareBtn.disabled = true;
            shareBtn.innerHTML = `
                <svg class="w-4 h-4 animate-spin inline-block ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري التحضير...
            `;

            const card = document.getElementById('prescription-capture-card');

            try {
                // Render card to canvas
                const canvas = await html2canvas(card, {
                    scale: 3, // Ultra-high resolution quality
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    logging: false,
                    allowTaint: true
                });

                // Bypass navigator.share to directly send to WhatsApp contact (even if unsaved)
                await triggerWhatsAppFallback(canvas, waWindow);
            } catch (error) {
                console.error("Error generating image for share:", error);
                // Fallback: open WhatsApp with text only if image fails
                if (confirm("حدث خطأ أثناء إعداد الصورة. هل تريد إرسال النص فقط عبر الواتساب؟")) {
                    const waUrl = "https://wa.me/<?php echo e($phone); ?>?text=<?php echo e($encodedWhatsappText); ?>";
                    if (waWindow) {
                        waWindow.location.href = waUrl;
                    } else {
                        window.open(waUrl, '_blank');
                    }
                } else {
                    if (waWindow) waWindow.close();
                }
            } finally {
                shareBtn.disabled = false;
                shareBtn.innerHTML = originalHtml;
            }
        }

        async function triggerWhatsAppFallback(canvas, waWindow) {
            // 1. Try to copy the image to clipboard for easy pasting (Ctrl+V)
            let copiedToClipboard = false;
            try {
                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
                if (blob && navigator.clipboard && window.ClipboardItem) {
                    await navigator.clipboard.write([
                        new ClipboardItem({ [blob.type]: blob })
                    ]);
                    copiedToClipboard = true;
                }
            } catch (err) {
                console.warn("Clipboard copy not supported or failed:", err);
            }

            // 2. Download the image automatically
            const link = document.createElement('a');
            const patientName = "<?php echo e($appointment->patient?->name ?? 'مريض'); ?>".replace(/\s+/g, '_');
            const dateStr = "<?php echo e($appointment->appointment_date->format('Y-m-d')); ?>";
            link.download = `روشتة_${patientName}_${dateStr}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();

            // 3. Open WhatsApp Web/App with the patient's number and prefilled text
            const waUrl = "https://wa.me/<?php echo e($phone); ?>?text=<?php echo e($encodedWhatsappText); ?>";
            
            if (waWindow) {
                waWindow.location.href = waUrl;
            } else {
                window.open(waUrl, '_blank');
            }

            // Show alert AFTER triggering the navigation, so it doesn't block the redirect or window opening
            setTimeout(() => {
                if (copiedToClipboard) {
                    alert("تم تحميل صورة الروشتة الملونة ونسخها إلى الحافظة بنجاح! سيتم فتح محادثة الواتساب للمريض مباشرة. يمكنك لصق الصورة مباشرة (Ctrl+V) أو إرفاق الملف المحمل.");
                } else {
                    alert("تم تحميل صورة الروشتة الملونة بنجاح على جهازك! سيتم فتح محادثة الواتساب للمريض مباشرة، يرجى إرفاق الصورة المحملة.");
                }
            }, 500);
        }

    </script>

    <!-- Hidden Off-screen Prescription Card for html2canvas Rendering -->
    <div style="position: absolute; left: -9999px; top: -9999px; width: 800px; z-index: -100;">
        <div id="prescription-capture-card" class="bg-white border-4 border-blue-600 overflow-hidden relative flex flex-col justify-between" style="width: 800px; min-height: 1000px; padding: 40px; box-sizing: border-box; font-family: 'Cairo', sans-serif;">
            <!-- Background Decorative Watermark (Rx) -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none opacity-[0.03] overflow-hidden">
                <span class="text-[320px] font-black tracking-tighter text-blue-600" style="text-shadow: none !important;">R𝘹</span>
            </div>

            <div class="relative z-10 space-y-8 flex-1" style="direction: rtl;">
                <!-- Header Section -->
                <div class="flex justify-between items-center gap-6 border-b-2 border-slate-100 pb-6" style="display: flex; justify-content: space-between; align-items: center;">
                    <div class="flex items-center gap-4" style="display: flex; align-items: center;">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl flex items-center justify-center text-3xl shadow-md" style="width: 56px; height: 56px; border-radius: 1rem; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #2563eb, #4338ca);">
                            🏥
                        </div>
                        <div>
                            <h1 class="text-xl font-black text-slate-900" style="font-size: 1.25rem; font-weight: 900; color: #0f172a;"><?php echo e(auth()->user()->clinic_name ?: 'عيادة الرعاية الطبية الذكية'); ?></h1>
                            <p class="text-xs text-slate-500 font-bold mt-0.5" style="font-size: 0.75rem; color: #64748b; font-weight: 700;">صحتكم ورعايتكم هي أولويتنا القصوى</p>
                        </div>
                    </div>
                    <div style="text-align: left; direction: ltr;">
                        <h2 class="text-lg font-extrabold text-blue-900" style="font-size: 1.125rem; font-weight: 800; color: #1e3a8a;">دكتور / <?php echo e($appointment->doctor->name); ?></h2>
                        <p class="text-xs text-slate-500 font-semibold mt-0.5" style="font-size: 0.75rem; color: #64748b; font-weight: 600;">تخصص / <?php echo e($appointment->doctor->specialization); ?></p>
                        <p class="text-[10px] text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-2 border border-blue-100 font-bold font-mono" style="font-size: 10px; color: #2563eb; background-color: #eff6ff; border: 1px solid #dbeafe; padding: 2px 8px; border-radius: 9999px; display: inline-block; font-family: monospace;">Reg ID: #DOC-<?php echo e($appointment->doctor->id); ?></p>
                    </div>
                </div>

                <!-- Patient Information Card -->
                <div class="bg-gradient-to-br from-blue-50/50 to-indigo-50/30 border border-blue-100 rounded-2xl p-6 shadow-sm" style="background: linear-gradient(135deg, rgba(239, 246, 255, 0.5), rgba(238, 242, 255, 0.3)); border: 1px solid #dbeafe; border-radius: 1rem; padding: 24px;">
                    <h3 class="text-xs font-black text-blue-800 uppercase tracking-wider mb-3 flex items-center gap-1.5" style="font-size: 0.75rem; font-weight: 900; color: #1e40af; margin-bottom: 12px; display: flex; align-items: center;">
                        <span>👤</span> معلومات المريض الطبية:
                    </h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 0.875rem; font-weight: 600; color: #334155; text-align: right; direction: rtl;">
                        <div>
                            <span style="color: #94a3b8;">اسم المريض:</span>
                            <span style="color: #0f172a; font-weight: 700;"><?php echo e($appointment->patient?->name ?? 'مريض غير معروف'); ?></span>
                        </div>
                        <div>
                            <span style="color: #94a3b8;">تاريخ الزيارة:</span>
                            <span style="color: #0f172a; font-family: monospace;"><?php echo e($appointment->appointment_date->format('Y-m-d')); ?></span>
                        </div>
                        <div>
                            <span style="color: #94a3b8;">العمر:</span>
                            <span style="color: #0f172a;"><?php echo e($appointment->patient?->age ?? '-'); ?> سنة</span>
                        </div>
                        <div>
                            <span style="color: #94a3b8;">الجنس:</span>
                            <span style="color: #0f172a;"><?php echo e(($appointment->patient?->gender === 'male') ? 'ذكر' : ($appointment->patient?->gender === 'female' ? 'أنثى' : '-')); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Diagnosis Section -->
                <?php if($appointment->diagnosis): ?>
                    <div class="bg-emerald-50/40 border border-emerald-100 rounded-2xl p-6 shadow-sm" style="background-color: rgba(236, 253, 245, 0.4); border: 1px solid #a7f3d0; border-radius: 1rem; padding: 24px;">
                        <h3 class="text-xs font-black text-emerald-800 uppercase tracking-wider mb-2 flex items-center gap-1.5" style="font-size: 0.75rem; font-weight: 900; color: #065f46; margin-bottom: 8px; display: flex; align-items: center;">
                            <span>📋</span> التشخيص الطبي المعتمد:
                        </h3>
                        <p style="color: #0f172a; font-size: 0.875rem; font-weight: 700; line-height: 1.625; margin: 0; text-align: right;"><?php echo e($appointment->diagnosis); ?></p>
                    </div>
                <?php endif; ?>

                <!-- E-Prescription & Medications List -->
                <div class="space-y-4" style="margin-top: 24px;">
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-2" style="display: flex; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 16px;">
                        <span style="font-size: 1.875rem; font-weight: 900; color: #2563eb; user-select: none;">R𝘹</span>
                        <span style="font-size: 0.875rem; font-weight: 900; color: #0f172a; margin-right: 8px;">الروشتة الدوائية الموصوفة:</span>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php $__empty_1 = true; $__currentLoopData = $appointment->prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $prescription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex justify-between items-center p-4 bg-slate-50/50 border border-slate-200/80 rounded-2xl shadow-sm" style="display: flex; justify-content: space-between; align-items: center; padding: 16px; bg-color: rgba(248, 250, 252, 0.5); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 1rem;">
                                <div class="flex items-center gap-4" style="display: flex; align-items: center;">
                                    <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center text-xl font-bold font-mono" style="width: 40px; height: 40px; background-color: #dbeafe; color: #1d4ed8; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-weight: 700; font-family: monospace;">
                                        <?php echo e($index + 1); ?>

                                    </div>
                                    <div style="margin-right: 16px; text-align: right;">
                                        <div style="font-weight: 800; color: #0f172a; font-size: 1rem; letter-spacing: -0.025em;"><?php echo e($prescription->medication_name); ?></div>
                                        <div style="font-size: 0.75rem; color: #64748b; font-weight: 600; margin-top: 4px; display: flex; align-items: center; gap: 6px;">
                                            <span>🥄 الجرعة:</span>
                                            <span style="color: #334155; background-color: #ffffff; border: 1px solid #f1f5f9; padding: 2px 8px; border-radius: 6px;"><?php echo e($prescription->dosage); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div style="background-color: #ecfdf5; color: #065f46; border: 1px solid rgba(167, 243, 208, 0.8); padding: 8px 16px; border-radius: 0.75rem; font-size: 0.75rem; font-weight: 900;">
                                    🔁 <?php echo e($prescription->frequency); ?>

                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p style="font-size: 0.875rem; color: #94a3b8; font-style: italic; text-align: center; padding: 24px; background-color: rgba(248, 250, 252, 0.3); border-radius: 1rem; border: 1px dashed #e2e8f0;">لم يتم تسجيل أدوية في هذه الروشتة.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Doctor Notes & Instructions -->
                <?php if($appointment->doctor_notes): ?>
                    <div class="bg-amber-50/30 border border-amber-100 rounded-2xl p-6 shadow-sm" style="background-color: rgba(254, 243, 199, 0.3); border: 1px solid #fde68a; border-radius: 1rem; padding: 24px; margin-top: 24px;">
                        <h3 class="text-xs font-black text-amber-800 uppercase tracking-wider mb-2 flex items-center gap-1.5" style="font-size: 0.75rem; font-weight: 900; color: #92400e; margin-bottom: 8px; display: flex; align-items: center;">
                            <span>📝</span> تعليمات وإرشادات الطبيب للمريض:
                        </h3>
                        <p style="color: #1e293b; font-size: 0.875rem; font-weight: 600; line-height: 1.625; margin: 0; white-space: pre-line; text-align: right;"><?php echo e($appointment->doctor_notes); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Footer / Signature -->
            <div class="p-6 bg-slate-50 border-t border-slate-100 mt-8" style="background-color: #f8fafc; border-top: 1px solid #f1f5f9; padding: 24px; margin-top: 32px;">
                <div class="flex justify-between items-end gap-6" style="display: flex; justify-content: space-between; align-items: flex-end;">
                    <div style="color: #94a3b8; font-size: 10px; font-weight: 700; line-height: 1.5; text-align: right;">
                        <p style="margin: 0;">🏥 <?php echo e(auth()->user()->clinic_name ?: 'عيادة الرعاية الطبية الذكية'); ?></p>
                        <p style="margin: 4px 0 0 0;">📞 هاتف التواصل والدعم: <?php echo e($appointment->doctor->doctor_phone ?? '01012345678'); ?></p>
                        <p style="margin: 4px 0 0 0;">🕒 تم الإنشاء تلقائياً عبر نظام المساعد الطبي الذكي بتاريخ <?php echo e(now()->format('Y-m-d H:i')); ?></p>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: flex-end; text-align: right;">
                        <div style="width: 192px; border-top: 1px dashed #cbd5e1; padding-top: 12px;">
                            <div style="height: 40px; font-size: 0.75rem; color: #cbd5e1; font-style: italic; display: flex; align-items: center; justify-content: center;">توقيع معتمد إلكترونياً</div>
                            <p style="font-size: 0.75rem; font-weight: 900; color: #334155; margin: 0;">توقيع دكتور / <?php echo e($appointment->doctor->name); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include local html2canvas-pro library -->
    <script src="<?php echo e(asset('html2canvas-pro.js')); ?>"></script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/appointments/show.blade.php ENDPATH**/ ?>