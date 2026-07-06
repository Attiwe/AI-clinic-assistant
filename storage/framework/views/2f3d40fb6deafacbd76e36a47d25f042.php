<?php if (isset($component)) { $__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d = $attributes; } ?>
<?php $component = App\View\Components\ServiceProviderLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-provider-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ServiceProviderLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> الطلبات الواردة للمركز <?php $__env->endSlot(); ?>

    <div class="space-y-6">
        
        
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" action="<?php echo e(route('service-provider.requests.index')); ?>" class="flex flex-col md:flex-row items-stretch md:items-center gap-3 flex-1">
                <?php if($statusFilter): ?>
                    <input type="hidden" name="status" value="<?php echo e($statusFilter); ?>">
                <?php endif; ?>
                <div class="relative flex-1 max-w-md">
                    <input type="text" name="search" value="<?php echo e($searchTerm); ?>" 
                           placeholder="ابحث باسم المريض، اسم الطبيب، أو الطلب..." 
                           class="w-full pl-4 pr-11 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all placeholder-slate-400 bg-white" autocomplete="off">
                    <span class="absolute right-4 top-3 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                    </span>
                </div>
                <button type="submit" class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-sm text-sm">بحث</button>
            </form>

            
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200/50 self-start md:self-auto shrink-0 shadow-inner overflow-x-auto max-w-full">
                <a href="<?php echo e(route('service-provider.requests.index', ['status' => '', 'search' => $searchTerm])); ?>" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap <?php echo e(empty($statusFilter) ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">الكل</a>
                <a href="<?php echo e(route('service-provider.requests.index', ['status' => 'pending', 'search' => $searchTerm])); ?>" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap <?php echo e($statusFilter === 'pending' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">بانتظار الاستلام</a>
                <a href="<?php echo e(route('service-provider.requests.index', ['status' => 'in_progress', 'search' => $searchTerm])); ?>" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap <?php echo e($statusFilter === 'in_progress' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">تحت التنفيذ</a>
                <a href="<?php echo e(route('service-provider.requests.index', ['status' => 'completed', 'search' => $searchTerm])); ?>" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap <?php echo e($statusFilter === 'completed' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">المكتملة</a>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-6 text-center">الرقم</th>
                            <th class="py-4 px-6">المريض</th>
                            <th class="py-4 px-6">الفحص / الطلب</th>
                            <th class="py-4 px-6">الطبيب المرسل</th>
                            <th class="py-4 px-6 text-center">الأولوية</th>
                            <th class="py-4 px-6 text-center">الحالة</th>
                            <th class="py-4 px-6">التاريخ</th>
                            <th class="py-4 px-6 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        <?php $__empty_1 = true; $__currentLoopData = $medicalRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-50/20 transition-colors">
                                <td class="py-4 px-6 font-bold text-slate-800 text-center">#<?php echo e($request->id); ?></td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900"><?php echo e($request->patient?->name); ?></div>
                                    <div class="text-xs text-slate-400 font-mono mt-0.5" dir="ltr"><?php echo e($request->patient?->phone); ?></div>
                                </td>
                                <td class="py-4 px-6 font-bold text-indigo-950">
                                    <?php echo e($request->title); ?>

                                    <?php if($request->body_part): ?>
                                        <div class="text-xs text-slate-400 font-normal mt-0.5"><i class="fa-solid fa-bone text-[10px]"></i> العضو: <?php echo e($request->body_part); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 font-medium text-slate-700">د. <?php echo e($request->doctor?->name); ?></td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold <?php echo e($request->priority->badgeClass()); ?>">
                                        <?php echo e($request->priority->label()); ?>

                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-<?php echo e($request->status->color()); ?>-50 text-<?php echo e($request->status->color()); ?>-700 border border-<?php echo e($request->status->color()); ?>-100">
                                        <span><?php echo e($request->status->icon()); ?></span>
                                        <span><?php echo e($request->status->label()); ?></span>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-400 font-mono" dir="ltr">
                                    <?php echo e($request->created_at->format('Y-m-d H:i')); ?>

                                </td>
                                <td class="py-4 px-6 text-center">
                                    <a href="<?php echo e(route('service-provider.requests.show', $request)); ?>" class="inline-flex px-4 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 font-bold text-xs transition-all shadow-2xs" id="view-request-<?php echo e($request->id); ?>">
                                        فتح الطلب
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 shadow-inner">
                                            <i class="fa-solid fa-folder-open text-indigo-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-700 text-sm">لم يتم العثور على طلبات مطابقة</p>
                                            <p class="text-xs text-slate-400 mt-1">تأكد من شروط البحث أو الفلاتر المحددة.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($medicalRequests->hasPages()): ?>
                <div class="p-6 border-t border-slate-100 pagination">
                    <?php echo e($medicalRequests->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $attributes = $__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $component = $__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-provider/requests/index.blade.php ENDPATH**/ ?>