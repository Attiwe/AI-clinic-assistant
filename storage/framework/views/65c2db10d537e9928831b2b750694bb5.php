<?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> ملف الطبيب - <?php echo e($doctor->name); ?> <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-24 h-24 bg-blue-600 text-white rounded-3xl mx-auto flex items-center justify-center text-4xl font-bold shadow-xl shadow-blue-200 mb-4">
                    <?php echo e(mb_substr($doctor->name, 0, 1)); ?>

                </div>
                <h3 class="text-xl font-bold text-gray-900"><?php echo e($doctor->name); ?></h3>
                <p class="text-gray-500 text-sm"><?php echo e($doctor->specialty); ?></p>
                <div class="mt-4 flex justify-center gap-2 flex-wrap">
                    <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($doctor->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?>">
                        <?php echo e($doctor->is_active ? 'حساب نشط' : 'حساب معطل'); ?>

                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($doctor->pharmacy_enabled ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'); ?>">
                        <?php echo e($doctor->pharmacy_enabled ? 'الصيدلية مفعلة' : 'الصيدلية معطلة'); ?>

                    </span>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h4 class="font-bold text-gray-900 border-b pb-2 mb-4">تفاصيل العيادة</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex justify-between"><span class="text-gray-500">اسم العيادة:</span> <span class="font-medium"><?php echo e($doctor->clinic_name); ?></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">العنوان:</span> <span class="font-medium"><?php echo e($doctor->clinic_address); ?></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">الهاتف:</span> <span class="font-medium" dir="ltr"><?php echo e($doctor->phone); ?></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">تاريخ الانضمام:</span> <span class="font-medium"><?php echo e($doctor->created_at->format('Y-m-d')); ?></span></li>
                </ul>
            </div>
        </div>

        <!-- Management & Stats -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($doctor->patients_count); ?></div>
                    <div class="text-[10px] text-gray-400 uppercase">مريض</div>
                </div>
                <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($doctor->appointments_count); ?></div>
                    <div class="text-[10px] text-gray-400 uppercase">موعد</div>
                </div>
                <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($doctor->follow_ups_count); ?></div>
                    <div class="text-[10px] text-gray-400 uppercase">متابعة</div>
                </div>
                <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($doctor->whatsapp_messages_count); ?></div>
                    <div class="text-[10px] text-gray-400 uppercase">رسالة WA</div>
                </div>
                <div class="bg-white p-4 rounded-xl border border-gray-100 text-center">
                    <div class="text-2xl font-bold text-gray-900"><?php echo e(count($doctor->default_pharmacy_ids ?? [])); ?></div>
                    <div class="text-[10px] text-gray-400 uppercase">صيدلية مرتبطة</div>
                </div>
            </div>

            <!-- Subscription Management -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h4 class="font-bold text-lg text-gray-900 mb-6">إدارة الاشتراك</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Current Plan -->
                    <div class="p-6 bg-gray-50 rounded-2xl border border-gray-100">
                        <span class="text-xs font-bold text-gray-400 block mb-2">الباقة الحالية</span>
                        <div class="flex items-center gap-4">
                            <div class="text-3xl font-black text-blue-600 uppercase"><?php echo e($doctor->subscription_plan); ?></div>
                            <div class="text-xs text-gray-500">
                                تنتهي في: <?php echo e($doctor->subscription_ends_at?->format('Y-m-d') ?? 'N/A'); ?>

                            </div>
                        </div>
                        <form action="<?php echo e(route('admin.doctors.update-plan', $doctor)); ?>" method="POST" class="mt-4 flex gap-2">
                            <?php echo csrf_field(); ?>
                            <select name="plan" class="bg-white border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none">
                                <option value="trial" <?php echo e($doctor->subscription_plan === 'trial' ? 'selected' : ''); ?>>تجريبي</option>
                                <option value="basic" <?php echo e($doctor->subscription_plan === 'basic' ? 'selected' : ''); ?>>أساسي</option>
                                <option value="pro" <?php echo e($doctor->subscription_plan === 'pro' ? 'selected' : ''); ?>>احترافي</option>
                                <option value="clinic" <?php echo e($doctor->subscription_plan === 'clinic' ? 'selected' : ''); ?>>عيادة متكاملة</option>
                            </select>
                            <button type="submit" class="bg-slate-800 text-white px-4 py-1.5 rounded-lg text-sm font-bold">تغيير</button>
                        </form>
                    </div>

                    <!-- Extend Trial -->
                    <div class="p-6 bg-blue-50 rounded-2xl border border-blue-100">
                        <span class="text-xs font-bold text-blue-400 block mb-2">تمديد الفترة</span>
                        <p class="text-sm text-blue-800 mb-4 font-medium">إضافة أيام إضافية لصلاحية الحساب الحالي.</p>
                        <form action="<?php echo e(route('admin.doctors.extend-trial', $doctor)); ?>" method="POST" class="flex gap-2">
                            <?php echo csrf_field(); ?>
                            <input type="number" name="days" value="7" min="1" class="w-20 bg-white border border-blue-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-bold">تمديد</button>
                        </form>
                    </div>

                    <!-- Clinic Pharmacy Access -->
                    <div class="p-6 bg-emerald-50/80 rounded-2xl border border-emerald-100 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-bold text-emerald-600 block mb-2">صيدلية العيادة</span>
                            <p class="text-xs text-emerald-800 mb-4 font-medium">تمكين إدارة الأدوية وسجل المبيعات والفواتير لهذا الحساب.</p>
                        </div>
                        <form action="<?php echo e(route('admin.doctors.toggle-pharmacy', $doctor)); ?>" method="POST" class="mt-auto">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full py-2 px-4 rounded-lg text-xs font-bold transition-all <?php echo e($doctor->pharmacy_enabled ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' : 'bg-gray-250 hover:bg-gray-300 text-gray-700 border border-gray-300/50 shadow-sm'); ?>">
                                <?php echo e($doctor->pharmacy_enabled ? 'تعطيل الصيدلية' : 'تفعيل الصيدلية'); ?>

                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-100 flex gap-4">
                    <form action="<?php echo e(route('admin.doctors.toggle', $doctor)); ?>" method="POST" class="flex-1">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full py-4 rounded-2xl font-bold transition-all <?php echo e($doctor->is_active ? 'bg-red-50 text-red-600 border border-red-100 hover:bg-red-100' : 'bg-green-50 text-green-600 border border-green-100 hover:bg-green-100'); ?>">
                            <?php echo e($doctor->is_active ? 'تعطيل الحساب فوراً' : 'تفعيل الحساب الآن'); ?>

                        </button>
                    </form>
                </div>
            </div>

            <!-- Linked Pharmacies Details Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h4 class="font-bold text-lg text-gray-900 mb-6 flex items-center gap-2">
                    <span>🏥</span> الصيدليات المرتبطة الحالية
                </h4>
                <?php
                    $linkedPharmacies = \App\Models\Pharmacy::whereIn('id', $doctor->default_pharmacy_ids ?? [])->get();
                ?>
                <?php if($linkedPharmacies->isEmpty()): ?>
                    <p class="text-xs text-gray-400 italic">هذا الطبيب غير مرتبط بأي صيدليات حالياً.</p>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php $__currentLoopData = $linkedPharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-4 bg-gray-50/50 rounded-2xl border border-gray-150 flex items-center justify-between">
                                <div class="text-right">
                                    <span class="font-bold text-gray-900 block text-sm"><?php echo e($pharmacy->name); ?></span>
                                    <span class="text-[11px] text-gray-400 mt-1 block"><?php echo e($pharmacy->address ?? 'بدون عنوان'); ?></span>
                                </div>
                                <div class="text-left shrink-0">
                                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg" dir="ltr"><?php echo e($pharmacy->phone ?? '-'); ?></span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/admin/doctors/show.blade.php ENDPATH**/ ?>