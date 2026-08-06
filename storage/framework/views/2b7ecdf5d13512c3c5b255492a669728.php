<div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                <?php if(empty($patient)): ?>
                    <th class="px-6 py-4">المريض</th>
                <?php endif; ?>
                <th class="px-6 py-4">النوع</th>
                <th class="px-6 py-4">العنوان</th>
                <th class="px-6 py-4">المنطقة</th>
                <th class="px-6 py-4">التاريخ</th>
                <th class="px-6 py-4">الحالة</th>
                <th class="px-6 py-4">الملفات</th>
                <th class="px-6 py-4 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php $__empty_1 = true; $__currentLoopData = $radiologies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $radiology): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-blue-50/15 transition-all duration-200 group">
                    <?php if(empty($patient)): ?>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if($radiology->patient): ?>
                                <a href="<?php echo e(route('patients.show', $radiology->patient)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors">
                                    <?php echo e($radiology->patient->name); ?>

                                </a>
                            <?php else: ?>
                                <span class="text-xs font-semibold text-gray-400">مريض محذوف</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span class="text-lg"><?php echo e($radiology->type_icon); ?></span>
                            <span class="text-xs font-bold text-gray-700"><?php echo e($radiology->type_label); ?></span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <a href="<?php echo e(route('radiologies.show', $radiology)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-sm">
                            <?php echo e($radiology->title); ?>

                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                        <?php echo e($radiology->body_part ?? '—'); ?>

                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium" dir="ltr">
                        <?php echo e($radiology->radiology_date->format('Y-m-d')); ?>

                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php
                            $statusClass = match($radiology->status->value) {
                                'normal' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'abnormal' => 'bg-red-50 text-red-700 border-red-100',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                default => 'bg-gray-50 text-gray-600 border-gray-100'
                            };
                        ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($statusClass); ?>">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                            <?php echo e($radiology->status_label); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                        <?php echo e($radiology->files->count()); ?> <?php echo e($radiology->files->count() === 1 ? 'ملف' : 'ملفات'); ?>

                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?php echo e(route('radiologies.show', $radiology)); ?>"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white text-xs font-bold transition-all">
                                عرض
                            </a>
                            <a href="<?php echo e(route('radiologies.edit', $radiology)); ?>"
                                class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-600 text-amber-600 hover:text-white text-xs font-bold transition-all">
                                تعديل
                            </a>
                            <form action="<?php echo e(route('radiologies.destroy', $radiology)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="button"
                                    onclick="openDeleteModal(this.closest('form'), 'حذف الأشعة', 'هل أنت متأكد من حذف «<?php echo e($radiology->title); ?>»؟ سيتم حذف جميع الملفات المرفقة.')"
                                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition-all cursor-pointer">
                                    حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="<?php echo e(empty($patient) ? 8 : 7); ?>" class="px-6 py-12 text-center text-gray-400 text-sm">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner text-3xl">
                                🩻
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد أشعة أو تحاليل مطابقة</p>
                                <p class="text-xs text-gray-400 mt-1">لم يتم العثور على أي فحوصات مسجلة</p>
                            </div>
                            <?php if(!empty($patient)): ?>
                                <a href="<?php echo e(route('radiologies.create', $patient)); ?>" class="btn btn-primary mt-2">
                                    + إضافة أشعة / تحليل
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if($radiologies->hasPages()): ?>
    <div class="p-6 border-t border-gray-100 flex items-center justify-between pagination">
        <?php echo e($radiologies->links()); ?>

    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/radiologies/partials/table.blade.php ENDPATH**/ ?>