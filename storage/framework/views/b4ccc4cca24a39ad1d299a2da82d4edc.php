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
     <?php $__env->slot('title', null, []); ?> إدارة المرضى <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> المرضى <?php $__env->endSlot(); ?>

    <div class="card p-0 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/50">
            <form action="<?php echo e(route('patients.index')); ?>" method="GET" class="w-full sm:w-96 relative">
                <input type="text" name="search" value="<?php echo e($searchTerm); ?>" placeholder="ابحث بالاسم، الهاتف، أو الحالة الطبية..." class="form-input pr-10">
                <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </form>
            <a href="<?php echo e(route('patients.create')); ?>" class="btn btn-primary w-full sm:w-auto">
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                إضافة مريض جديد
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>رقم الهاتف</th>
                        <th>العمر / الجنس</th>
                        <th>تاريخ آخر زيارة</th>
                        <th>تنبيهات</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="<?php echo e($patient->is_flagged ? 'bg-red-50/30' : ''); ?>">
                            <td class="font-medium text-gray-900">
                                <a href="<?php echo e(route('patients.show', $patient)); ?>" class="hover:text-blue-600 flex items-center gap-2">
                                    <?php echo e($patient->name); ?>

                                    <?php if($patient->is_flagged): ?>
                                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z" clip-rule="evenodd" /></svg>
                                    <?php endif; ?>
                                </a>
                            </td>
                            <td dir="ltr" class="text-right"><?php echo e($patient->phone); ?></td>
                            <td><?php echo e($patient->age ?? '-'); ?> / <?php echo e($patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : '-')); ?></td>
                            <td><?php echo e($patient->last_visit_date ? $patient->last_visit_date->format('Y-m-d') : 'جديد'); ?></td>
                            <td>
                                <div class="flex gap-1 flex-wrap">
                                    <?php $__currentLoopData = $patient->smart_alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-<?php echo e($alert['level'] === 'critical' ? 'red' : ($alert['level'] === 'warning' ? 'yellow' : 'blue')); ?>-100 cursor-help" title="<?php echo e($alert['message']); ?>">
                                            <?php echo e($alert['icon']); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(empty($patient->smart_alerts)): ?>
                                        <span class="text-gray-400">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <a href="<?php echo e(route('patients.show', $patient)); ?>" class="text-blue-600 hover:underline text-sm">عرض التفاصيل</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">
                                <?php if($searchTerm): ?>
                                    لا توجد نتائج مطابقة لبحثك.
                                <?php else: ?>
                                    لم تقم بإضافة أي مرضى بعد.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($patients->hasPages()): ?>
            <div class="p-4 border-t border-gray-100">
                <?php echo e($patients->links()); ?>

            </div>
        <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/index.blade.php ENDPATH**/ ?>