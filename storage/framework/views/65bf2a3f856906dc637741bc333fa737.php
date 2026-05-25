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
     <?php $__env->slot('title', null, []); ?> تفاصيل الموعد <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تفاصيل الموعد <?php $__env->endSlot(); ?>

    <div class="card max-w-4xl mx-auto">
        <div class="flex justify-between items-start mb-6 border-b pb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">موعد لـ: <a href="<?php echo e(route('patients.show', $appointment->patient)); ?>" class="text-blue-600 hover:underline"><?php echo e($appointment->patient->name); ?></a></h2>
                <div class="flex gap-3 text-sm text-gray-500">
                    <span dir="ltr">📅 <?php echo e($appointment->appointment_date->format('Y-m-d')); ?></span>
                    <span dir="ltr">⏰ <?php echo e(\Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')); ?></span>
                </div>
            </div>
            <div>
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
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-4">
                <h3 class="font-bold text-gray-900">تفاصيل الزيارة</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><span class="font-medium text-gray-900 block mb-1">نوع الزيارة:</span> <?php echo e($appointment->type_label); ?></li>
                    <li>
                        <span class="font-medium text-gray-900 block mb-1">الشكوى الرئيسية:</span> 
                        <span class="bg-gray-50 p-2 block rounded"><?php echo e($appointment->chief_complaint ?? 'لم تسجل'); ?></span>
                    </li>
                </ul>
            </div>

            <div class="space-y-4">
                <h3 class="font-bold text-gray-900">التشخيص</h3>
                <?php if($appointment->status === 'completed'): ?>
                    <div class="bg-green-50/50 border border-green-100 rounded p-4">
                        <p class="text-green-900 text-sm leading-relaxed"><?php echo e($appointment->diagnosis ?? 'لم يسجل تشخيص.'); ?></p>
                    </div>
                <?php else: ?>
                    <div class="bg-yellow-50/50 border border-yellow-100 rounded p-4 text-sm text-yellow-800">
                        هذا الموعد لم يكتمل بعد.
                    </div>
                    
                    <?php if($appointment->status === 'scheduled'): ?>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <form action="<?php echo e(route('appointments.complete', $appointment)); ?>" method="POST" class="space-y-3">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label class="form-label text-sm">أدخل التشخيص وملاحظات الزيارة:</label>
                                    <textarea name="diagnosis" required class="form-input" rows="3"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-full">إكمال الموعد وحفظ التشخيص</button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Prescriptions Section -->
            <div class="space-y-4 pt-6 border-t border-gray-100">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        الروشتة (الأدوية)
                    </h3>
                    <?php if($appointment->status !== 'cancelled'): ?>
                        <button onclick="document.getElementById('prescription-form').classList.toggle('hidden')" class="text-blue-600 text-sm font-medium hover:underline">+ إضافة دواء</button>
                    <?php endif; ?>
                </div>

                <div id="prescription-form" class="hidden bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <form action="<?php echo e(route('prescriptions.store', $appointment)); ?>" method="POST" class="space-y-3">
                        <?php echo csrf_field(); ?>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="col-span-2">
                                <label class="text-xs font-bold text-gray-500">اسم الدواء</label>
                                <input type="text" name="medication_name" required class="form-input py-1.5 text-sm" placeholder="مثل: Panadol 500mg">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-500">الجرعة</label>
                                <input type="text" name="dosage" required class="form-input py-1.5 text-sm" placeholder="قرص واحد">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-500">التكرار</label>
                                <input type="text" name="frequency" required class="form-input py-1.5 text-sm" placeholder="3 مرات يومياً">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-full">إضافة للدواء</button>
                    </form>
                </div>

                <?php if($appointment->prescriptions->isEmpty()): ?>
                    <p class="text-sm text-gray-500 italic">لا توجد أدوية مسجلة في هذه الروشتة.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php $__currentLoopData = $appointment->prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prescription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex justify-between items-center p-3 bg-white border border-gray-100 rounded shadow-sm">
                                <div>
                                    <div class="font-bold text-gray-900 text-sm"><?php echo e($prescription->medication_name); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo e($prescription->dosage); ?> - <?php echo e($prescription->frequency); ?></div>
                                </div>
                                <form action="<?php echo e(route('prescriptions.destroy', $prescription)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-400 hover:text-red-600">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="mt-8 flex gap-3">
            <a href="<?php echo e(route('appointments.index')); ?>" class="btn btn-secondary">العودة للجدول</a>
            
            <?php if($appointment->status === 'scheduled'): ?>
                <button onclick="document.getElementById('reschedule-form').classList.toggle('hidden')" class="btn btn-secondary text-blue-600 border-blue-200">إعادة جدولة</button>
                
                <form action="<?php echo e(route('appointments.cancel', $appointment)); ?>" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الموعد؟');">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="reason" value="تم الإلغاء">
                    <button type="submit" class="btn btn-secondary text-red-600 border-red-200">إلغاء الموعد</button>
                </form>
            <?php endif; ?>
        </div>

        <div id="reschedule-form" class="hidden mt-6 bg-blue-50 p-6 rounded-xl border border-blue-100">
            <h4 class="font-bold text-blue-900 mb-4">اختيار ميعاد جديد</h4>
            <form action="<?php echo e(route('appointments.reschedule', $appointment)); ?>" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="patient_id" value="<?php echo e($appointment->patient_id); ?>">
                <input type="hidden" name="type" value="<?php echo e($appointment->type); ?>">
                <input type="hidden" name="chief_complaint" value="<?php echo e($appointment->chief_complaint); ?>">
                
                <div>
                    <label class="text-xs font-bold text-gray-500">التاريخ الجديد</label>
                    <input type="date" name="appointment_date" required class="form-input py-1.5" min="<?php echo e(date('Y-m-d')); ?>" dir="ltr">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500">الوقت الجديد</label>
                    <input type="time" name="appointment_time" required class="form-input py-1.5" dir="ltr">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn btn-primary w-full py-1.5">تأكيد الميعاد الجديد</button>
                </div>
            </form>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/appointments/show.blade.php ENDPATH**/ ?>