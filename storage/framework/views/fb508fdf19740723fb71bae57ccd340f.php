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
     <?php $__env->slot('title', null, []); ?> الإشعارات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> الإشعارات والتنبيهات <?php $__env->endSlot(); ?>

    <form id="bulk-actions-form" method="POST" action="<?php echo e(route('notifications.bulk-destroy')); ?>">
        <?php echo csrf_field(); ?>
        <div class="card p-0 overflow-hidden max-w-4xl mx-auto">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 flex-wrap gap-4">
                <div class="flex items-center gap-3">
                    <?php if($notifications->count() > 0): ?>
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-5 h-5 cursor-pointer">
                    <?php endif; ?>
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        كل الإشعارات
                    </h3>
                </div>
                <div class="flex items-center gap-2">
                    <?php if($notifications->count() > 0): ?>
                        <button type="submit" id="delete-selected" class="btn btn-danger btn-sm flex items-center gap-1.5 opacity-50 cursor-not-allowed" disabled onclick="return confirm('هل أنت متأكد من حذف الإشعارات المحددة؟')">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            حذف المحدد
                        </button>
                    <?php endif; ?>
                    <?php if($notifications->whereNull('read_at')->count() > 0): ?>
                        <button type="button" onclick="document.getElementById('read-all-form').submit();" class="btn btn-secondary btn-sm">تحديد الكل كمقروء</button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-4 hover:bg-gray-50 transition-colors <?php echo e(is_null($notification->read_at) ? 'bg-blue-50/30 border-r-4 border-blue-400' : 'opacity-70'); ?>">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex items-start gap-3 flex-1 min-w-0">
                                <input type="checkbox" name="ids[]" value="<?php echo e($notification->id); ?>" class="notification-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4.5 h-4.5 mt-1 cursor-pointer">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <?php
                                            $priorityColor = match($notification->priority) {
                                                'critical' => 'text-red-600',
                                                'high' => 'text-orange-500',
                                                'normal' => 'text-gray-700',
                                                default => 'text-gray-500',
                                            };
                                            $typeIcon = match($notification->type) {
                                                'new_online_booking' => '<svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>',
                                                'appointment_booked' => '<svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>',
                                                'whatsapp_quota_warning' => '<svg class="w-4 h-4 text-yellow-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
                                                'whatsapp_quota_exhausted' => '<svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                                                default => '<svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>',
                                            };
                                        ?>
                                        <?php echo $typeIcon; ?>

                                        <a href="<?php echo e(route('notifications.click', $notification->id)); ?>" class="font-bold <?php echo e($priorityColor); ?> hover:underline hover:text-blue-650 transition-colors">
                                            <?php echo e($notification->title); ?>

                                        </a>
                                        <?php if(is_null($notification->read_at)): ?>
                                            <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-1.5 py-0.5 rounded">جديد</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-sm text-gray-600"><?php echo e($notification->body); ?></p>
                                    <p class="text-[10px] text-gray-400 mt-1"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <?php if($notification->type === 'ai_escalation'): ?>
                                    <a href="<?php echo e(route('notifications.click', $notification->id)); ?>" class="text-indigo-600 text-xs font-bold hover:underline">عرض المتابعة</a>
                                <?php elseif(in_array($notification->type, ['new_online_booking', 'appointment_booked'])): ?>
                                    <a href="<?php echo e(route('notifications.click', $notification->id)); ?>" class="text-green-600 text-xs font-bold hover:underline">عرض المواعيد</a>
                                <?php elseif($notification->type === 'medical_request_status_changed'): ?>
                                    <a href="<?php echo e(route('notifications.click', $notification->id)); ?>" class="text-blue-600 text-xs font-bold hover:underline">عرض الفحص</a>
                                <?php endif; ?>
                                <?php if(!is_null($notification->data) && isset($notification->data['patient_id'])): ?>
                                    <a href="<?php echo e(route('patients.show', $notification->data['patient_id'])); ?>" class="text-blue-650 text-xs hover:underline">عرض المريض</a>
                                <?php endif; ?>
                                <?php if(is_null($notification->read_at)): ?>
                                    <button type="button" onclick="event.preventDefault(); document.getElementById('read-form-<?php echo e($notification->id); ?>').submit();" class="text-gray-400 hover:text-blue-600 p-1" title="تحديد كمقروء">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </button>
                                <?php endif; ?>
                                <!-- Individual Delete Button -->
                                <button type="button" onclick="event.preventDefault(); if(confirm('هل أنت متأكد من حذف هذا الإشعار؟')) { document.getElementById('delete-form-<?php echo e($notification->id); ?>').submit(); }" class="text-gray-400 hover:text-red-600 p-1" title="حذف الإشعار">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-12 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        <p>لا توجد إشعارات لعرضها.</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($notifications->hasPages()): ?>
                <div class="p-4 border-t border-gray-100">
                    <?php echo e($notifications->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </form>

    <!-- Hidden Helpers Forms -->
    <?php if($notifications->whereNull('read_at')->count() > 0): ?>
        <form id="read-all-form" action="<?php echo e(route('notifications.read-all')); ?>" method="POST" class="hidden">
            <?php echo csrf_field(); ?>
        </form>
    <?php endif; ?>

    <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_null($notification->read_at)): ?>
            <form id="read-form-<?php echo e($notification->id); ?>" action="<?php echo e(route('notifications.read', $notification->id)); ?>" method="POST" class="hidden">
                <?php echo csrf_field(); ?>
            </form>
        <?php endif; ?>
        <form id="delete-form-<?php echo e($notification->id); ?>" action="<?php echo e(route('notifications.destroy', $notification->id)); ?>" method="POST" class="hidden">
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
                        deleteBtn.classList.add('hover:bg-red-700');
                    } else {
                        deleteBtn.disabled = true;
                        deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        deleteBtn.classList.remove('hover:bg-red-700');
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
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/notifications/index.blade.php ENDPATH**/ ?>