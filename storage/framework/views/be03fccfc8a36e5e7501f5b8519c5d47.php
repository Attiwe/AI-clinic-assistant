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
     <?php $__env->slot('title', null, []); ?> طلبات الخدمات الطبية <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> طلبات الخدمات الطبية <?php $__env->endSlot(); ?>

    <div class="space-y-6">
        
        <div class="flex border-b border-gray-200">
            <a href="<?php echo e(route('service-requests.index')); ?>" class="px-6 py-3 text-sm font-bold text-blue-600 border-b-2 border-blue-600">طلبات الخدمات المرسلة</a>
            <a href="<?php echo e(route('service-requests.providers.directory')); ?>" class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">دليل مزودي الخدمات</a>
        </div>

        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">طلبات الخدمات الطبية</h1>
                <p class="text-sm text-gray-500 mt-1">إدارة طلبات الأشعة والتحاليل والخدمات المرسلة لمزودي الخدمات</p>
            </div>
            <a href="<?php echo e(route('service-requests.create')); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-medium hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                طلب خدمة جديد
            </a>
        </div>

        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <p class="text-xs text-gray-500">الكل</p>
                <p class="text-xl font-bold text-gray-900"><?php echo e($stats['total']); ?></p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <p class="text-xs text-gray-500">مسودات</p>
                <p class="text-xl font-bold text-gray-500"><?php echo e($stats['draft']); ?></p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-yellow-100 shadow-sm text-center">
                <p class="text-xs text-yellow-600">بانتظار</p>
                <p class="text-xl font-bold text-yellow-600"><?php echo e($stats['pending']); ?></p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-orange-100 shadow-sm text-center">
                <p class="text-xs text-orange-600">قيد التنفيذ</p>
                <p class="text-xl font-bold text-orange-600"><?php echo e($stats['in_progress']); ?></p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-green-100 shadow-sm text-center">
                <p class="text-xs text-green-600">مكتملة</p>
                <p class="text-xl font-bold text-green-600"><?php echo e($stats['completed']); ?></p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-red-100 shadow-sm text-center">
                <p class="text-xs text-red-600">مرفوضة</p>
                <p class="text-xl font-bold text-red-600"><?php echo e($stats['rejected']); ?></p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <p class="text-xs text-gray-500">ملغية</p>
                <p class="text-xl font-bold text-gray-400"><?php echo e($stats['cancelled']); ?></p>
            </div>
        </div>

        
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <form method="GET" action="<?php echo e(route('service-requests.index')); ?>" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">بحث</label>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="رقم الطلب، عنوان، اسم مريض..."
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="min-w-[140px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">الحالة</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
                        <option value="">الكل</option>
                        <?php $__currentLoopData = \App\Enums\ServiceRequestStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status->value); ?>" <?php echo e(request('status') == $status->value ? 'selected' : ''); ?>><?php echo e($status->label()); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">بحث</button>
                <a href="<?php echo e(route('service-requests.index')); ?>" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">إعادة تعيين</a>
            </form>
        </div>

        
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-right px-5 py-3 font-medium">رقم الطلب</th>
                            <th class="text-right px-5 py-3 font-medium">المريض</th>
                            <th class="text-right px-5 py-3 font-medium">مزود الخدمة</th>
                            <th class="text-right px-5 py-3 font-medium">الخدمة</th>
                            <th class="text-right px-5 py-3 font-medium">الاستعجال</th>
                            <th class="text-right px-5 py-3 font-medium">الحالة</th>
                            <th class="text-right px-5 py-3 font-medium">التاريخ</th>
                            <th class="text-center px-5 py-3 font-medium">إجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $serviceRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-5 py-3 font-mono text-xs text-blue-600"><?php echo e($request->request_number); ?></td>
                            <td class="px-5 py-3 font-medium text-gray-900"><?php echo e($request->patient?->name ?? '—'); ?></td>
                            <td class="px-5 py-3 text-gray-600"><?php echo e($request->provider?->name ?? '—'); ?></td>
                            <td class="px-5 py-3 text-gray-700"><?php echo e($request->title); ?></td>
                            <td class="px-5 py-3"><?php echo e($request->urgency->icon()); ?> <?php echo e($request->urgency->label()); ?></td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                    <?php echo e(match($request->status->color()) {
                                        'green' => 'bg-green-100 text-green-700',
                                        'yellow' => 'bg-yellow-100 text-yellow-700',
                                        'red' => 'bg-red-100 text-red-700',
                                        'blue' => 'bg-blue-100 text-blue-700',
                                        'orange' => 'bg-orange-100 text-orange-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    }); ?>">
                                    <?php echo e($request->status->icon()); ?> <?php echo e($request->status->label()); ?>

                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs"><?php echo e($request->created_at->format('Y-m-d')); ?></td>
                            <td class="px-5 py-3 text-center">
                                <a href="<?php echo e(route('service-requests.show', $request)); ?>" class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">عرض</a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-gray-400">لا توجد طلبات خدمات حالياً.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($serviceRequests->hasPages()): ?>
            <div class="p-4 border-t border-gray-100"><?php echo e($serviceRequests->withQueryString()->links()); ?></div>
            <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-requests/index.blade.php ENDPATH**/ ?>