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
     <?php $__env->slot('title', null, []); ?> الإشعارات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إشعارات الصيدلية <?php $__env->endSlot(); ?>

    <form id="bulk-actions-form" method="POST" action="<?php echo e(route('pharmacy.notifications.bulk-destroy')); ?>">
        <?php echo csrf_field(); ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 flex-wrap gap-4">
                <div class="flex items-center gap-3">
                    <?php if($notifications->count() > 0): ?>
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 w-5 h-5 cursor-pointer">
                    <?php endif; ?>
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        كل الإشعارات المستلمة
                    </h3>
                </div>
                
                <?php if($notifications->count() > 0): ?>
                    <button type="submit" id="delete-selected" class="inline-flex items-center justify-center px-3 py-1.5 bg-red-50 text-red-700 hover:bg-red-100 font-semibold rounded-lg text-xs transition-colors opacity-50 cursor-not-allowed" disabled onclick="return confirm('هل أنت متأكد من حذف الإشعارات المحددة؟')">
                        <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        حذف المحدد
                    </button>
                <?php endif; ?>
            </div>

            <div class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-5 hover:bg-gray-50/50 transition-colors <?php echo e(is_null($notification->read_at) ? 'bg-emerald-50/20 border-r-4 border-emerald-500' : 'opacity-75'); ?>">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex items-start gap-3 flex-1 min-w-0">
                                <input type="checkbox" name="ids[]" value="<?php echo e($notification->id); ?>" class="notification-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 w-4.5 h-4.5 mt-1 cursor-pointer">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-bold text-gray-900 text-sm"><?php echo e($notification->title); ?></span>
                                        <?php if(is_null($notification->read_at)): ?>
                                            <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full">جديد</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-xs text-gray-600 leading-relaxed"><?php echo e($notification->body); ?></p>
                                    <p class="text-[10px] text-gray-400 mt-2 font-medium"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <?php if(!is_null($notification->data) && isset($notification->data['prescription_id'])): ?>
                                    <a href="<?php echo e(route('pharmacy.prescriptions.show', $notification->data['prescription_id'])); ?>" class="inline-flex items-center justify-center px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg text-xs transition-colors">
                                        عرض الروشتة
                                    </a>
                                <?php endif; ?>
                                <?php if(is_null($notification->read_at)): ?>
                                    <button type="button" onclick="event.preventDefault(); document.getElementById('read-form-<?php echo e($notification->id); ?>').submit();" class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-emerald-600 flex items-center justify-center transition-colors border border-gray-200/40" title="تحديد كمقروء">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                <?php endif; ?>
                                <!-- Individual Delete Button -->
                                <button type="button" onclick="event.preventDefault(); if(confirm('هل أنت متأكد من حذف هذا الإشعار؟')) { document.getElementById('delete-form-<?php echo e($notification->id); ?>').submit(); }" class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-red-600 flex items-center justify-center transition-colors border border-gray-200/40" title="حذف الإشعار">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142a2 2 0 01-1.838 2H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-16 text-center text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <p class="text-sm">لا توجد إشعارات حالياً.</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($notifications->hasPages()): ?>
                <div class="p-6 border-t border-gray-100">
                    <?php echo e($notifications->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </form>

    <!-- Hidden Helpers Forms -->
    <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_null($notification->read_at)): ?>
            <form id="read-form-<?php echo e($notification->id); ?>" action="<?php echo e(route('pharmacy.notifications.read', $notification->id)); ?>" method="POST" class="hidden">
                <?php echo csrf_field(); ?>
            </form>
        <?php endif; ?>
        <form id="delete-form-<?php echo e($notification->id); ?>" action="<?php echo e(route('pharmacy.notifications.destroy', $notification->id)); ?>" method="POST" class="hidden">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
        </form>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAllCheckbox = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.notification-checkbox');
            const deleteBtn = document.getElementById('delete-selected');

            function updateDeleteButtonState() {
                const checkedCount = document.querySelectorAll('.notification-checkbox:checked').length;
                if (deleteBtn) {
                    if (checkedCount > 0) {
                        deleteBtn.disabled = false;
                        deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        deleteBtn.classList.add('hover:bg-red-100');
                    } else {
                        deleteBtn.disabled = true;
                        deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        deleteBtn.classList.remove('hover:bg-red-100');
                    }
                }
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function () {
                    checkboxes.forEach(cb => {
                        cb.checked = selectAllCheckbox.checked;
                    });
                    updateDeleteButtonState();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    updateDeleteButtonState();
                    
                    const allChecked = Array.from(checkboxes).every(c => c.checked);
                    const someChecked = Array.from(checkboxes).some(c => c.checked);
                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = allChecked;
                        selectAllCheckbox.indeterminate = someChecked && !allChecked;
                    }
                });
            });
        });
    </script>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/pharmacy/notifications/index.blade.php ENDPATH**/ ?>