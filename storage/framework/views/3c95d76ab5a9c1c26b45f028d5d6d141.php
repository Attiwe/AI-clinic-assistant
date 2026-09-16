<?php if (isset($component)) { $__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7 = $attributes; } ?>
<?php $component = App\View\Components\PharmacyLayout::resolve(['pharmacy' => $pharmacy] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pharmacy-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\PharmacyLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> تفاصيل الروشتة الطبية #<?php echo e($prescription->id); ?> <?php $__env->endSlot(); ?>

    <div class="max-w-4xl mx-auto space-y-6">
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
            <a href="<?php echo e(route('pharmacy.dashboard')); ?>" class="w-full sm:w-auto inline-flex items-center justify-center sm:justify-start gap-2 text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7" />
                </svg>
                العودة للوحة التحكم
            </a>
            
            <?php if($prescription->pivot->status !== 'completed'): ?>
            <form method="POST" action="<?php echo e(route('pharmacy.prescriptions.complete', $prescription->id)); ?>" class="w-full sm:w-auto">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-xl shadow-lg shadow-emerald-600/20 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    تحديد كمكتمل وصرف العلاج
                </button>
            </form>
            <?php else: ?>
            <span class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                تم صرف هذا العلاج بنجاح
            </span>
            <?php endif; ?>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider">بيانات المريض</h4>
                <div class="space-y-3">
                    <div>
                        <div class="text-xs text-gray-400">الاسم بالكامل</div>
                        <div class="text-base font-bold text-gray-900 mt-0.5"><?php echo e($prescription->patient->name); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">رقم الهاتف</div>
                        <div class="text-sm font-semibold text-gray-700 mt-0.5" dir="ltr"><?php echo e($prescription->patient->phone); ?></div>
                    </div>
                    <?php if($prescription->patient->birth_date): ?>
                    <div>
                        <div class="text-xs text-gray-400">العمر</div>
                        <div class="text-sm font-semibold text-gray-700 mt-0.5"><?php echo e($prescription->patient->birth_date->age); ?> سنة</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider">جهة الإصدار</h4>
                <div class="space-y-3">
                    <div>
                        <div class="text-xs text-gray-400">الطبيب المعالج</div>
                        <div class="text-base font-bold text-gray-900 mt-0.5"><?php echo e($prescription->doctor->name); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">العيادة</div>
                        <div class="text-sm font-semibold text-gray-700 mt-0.5"><?php echo e($prescription->doctor->clinic_name ?? 'العيادة العامة'); ?></div>
                    </div>
                    <?php if($prescription->doctor->phone): ?>
                    <div>
                        <div class="text-xs text-gray-400">هاتف التواصل</div>
                        <div class="text-sm font-semibold text-gray-700 mt-0.5" dir="ltr"><?php echo e($prescription->doctor->phone); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider">تفاصيل الروشتة</h4>
                <div class="space-y-3">
                    <div>
                        <div class="text-xs text-gray-400">تاريخ الكتابة</div>
                        <div class="text-base font-bold text-gray-900 mt-0.5"><?php echo e($prescription->prescription_date->format('Y-m-d')); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">حالة الصرف لديك</div>
                        <div class="mt-1">
                            <?php if(in_array($prescription->pivot->status, ['pending', 'sent'])): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                    قيد الانتظار
                                </span>
                            <?php elseif($prescription->pivot->status === 'viewed'): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                    قيد المراجعة
                                </span>
                            <?php elseif($prescription->pivot->status === 'completed'): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    مكتملة ومصروفة
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-900">الأدوية والعلاجات الموصوفة</h3>
            </div>
            
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="text-xs text-gray-400">اسم الدواء / المادة الفعالة</div>
                        <div class="text-lg font-bold text-emerald-700 mt-1"><?php echo e($prescription->medication_name); ?></div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-400">الجرعة الموصوفة</div>
                        <div class="text-base font-semibold text-gray-800 mt-1"><?php echo e($prescription->dosage ?? 'غير محدد'); ?></div>
                    </div>

                    <div>
                        <div class="text-xs text-gray-400">التكرار / الأوقات</div>
                        <div class="text-base font-semibold text-gray-800 mt-1"><?php echo e($prescription->frequency ?? 'غير محدد'); ?></div>
                    </div>

                    <div>
                        <div class="text-xs text-gray-400">مدة العلاج</div>
                        <div class="text-base font-semibold text-gray-800 mt-1"><?php echo e($prescription->duration ?? 'غير محدد'); ?></div>
                    </div>
                </div>

                <?php if($prescription->instructions): ?>
                <div class="pt-4 border-t border-gray-100">
                    <div class="text-xs text-gray-400 mb-1.5 font-semibold">تعليمات وإرشادات الطبيب للمريض</div>
                    <div class="bg-gray-50 p-4 rounded-xl text-gray-700 text-sm leading-relaxed whitespace-pre-line border border-gray-100">
                        <?php echo e($prescription->instructions); ?>

                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7)): ?>
<?php $attributes = $__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7; ?>
<?php unset($__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7)): ?>
<?php $component = $__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7; ?>
<?php unset($__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/pharmacy/prescriptions/show.blade.php ENDPATH**/ ?>