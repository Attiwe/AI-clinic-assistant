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
     <?php $__env->slot('title', null, []); ?> إدارة مخزون الأدوية <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> صيدلية العيادة — إدارة الأدوية <?php $__env->endSlot(); ?>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-6">

        <?php if($errors->any()): ?>
            <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 flex gap-3 text-right">
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 text-lg">⚠️</div>
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-rose-800">خطأ في البيانات المدخلة</h4>
                    <p class="text-xs text-rose-600 mt-1">يرجى مراجعة وتصحيح الأخطاء أدناه ومحاولة الحفظ مرة أخرى.</p>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-3xl p-6 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">💊</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الأدوية</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($stats['total']); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner shrink-0">✅</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">أدوية نشطة</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($stats['active']); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">⚠️</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">مخزون منخفض</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($stats['low_stock']); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-inner shrink-0">📦</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">نفذ من المخزون</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($stats['out_of_stock']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">

            
            <div class="p-6 md:p-8 border-b border-gray-100/60 bg-gray-50/20">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-6">

                    
                    <div class="flex flex-col md:flex-row gap-4 items-stretch md:items-center flex-1">

                        
                        <form action="<?php echo e(route('clinic-medicines.index')); ?>" method="GET" class="w-full md:w-80 relative">
                            <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
                            <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="ابحث بالاسم أو الباركود..." class="w-full pl-4 pr-11 py-3 text-sm rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white" autocomplete="off">
                            <span class="absolute right-4 top-3.5 text-gray-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                        </form>

                        
                        <div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 self-start md:self-auto shrink-0 shadow-inner overflow-x-auto max-w-full">
                            <?php $__currentLoopData = [['all','الكل'],['active','النشطة'],['low_stock','مخزون منخفض'],['out_of_stock','نفذ']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$val,$label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('clinic-medicines.index', ['filter'=>$val,'search'=>$search])); ?>"
                                   class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter===$val ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">
                                    <?php echo e($label); ?>

                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto justify-end">
                        <a href="<?php echo e(route('clinic-sales.create')); ?>"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-emerald-50 hover:bg-emerald-100/80 text-emerald-700 border border-emerald-200/60 font-bold text-sm shadow-sm hover:shadow transition-all duration-300 cursor-pointer shrink-0 focus:outline-none focus:ring-4 focus:ring-emerald-50"
                           id="btn-new-sale">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>بيع للمريض</span>
                        </a>

                        <a href="<?php echo e(route('clinic-medicines.create')); ?>" id="btn-add-medicine"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/10 hover:shadow-lg transition-all duration-300 cursor-pointer shrink-0">
                            <svg class="w-5 h-5 ml-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>إضافة دواء جديد</span>
                        </a>
                    </div>
                </div>
            </div>

            
            <div id="medicines-table-container" class="p-6 md:p-8">
                <div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                                <th class="px-6 py-4">الدواء</th>
                                <th class="px-6 py-4">الباركود</th>
                                <th class="px-6 py-4">الوحدة</th>
                                <th class="px-6 py-4">سعر البيع</th>
                                <th class="px-6 py-4">المخزون</th>
                                <th class="px-6 py-4">الحالة</th>
                                <th class="px-6 py-4 text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            <?php $__empty_1 = true; $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-blue-50/15 transition-all duration-200 group border-b border-gray-50" id="medicine-row-<?php echo e($medicine->id); ?>">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <?php if($medicine->image_path): ?>
                                                <img src="<?php echo e(asset('storage/' . $medicine->image_path)); ?>" class="w-10 h-10 rounded-xl object-cover border border-gray-100 shrink-0 transition-transform group-hover:scale-105">
                                            <?php else: ?>
                                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center shrink-0 text-lg border border-white/50 shadow-inner transition-transform group-hover:scale-105">💊</div>
                                            <?php endif; ?>
                                            <div class="flex flex-col">
                                                <p class="font-bold text-gray-900"><?php echo e($medicine->name); ?></p>
                                                <?php if($medicine->description): ?>
                                                    <p class="text-xs text-gray-400 mt-0.5 truncate max-w-[200px]" title="<?php echo e($medicine->description); ?>"><?php echo e($medicine->description); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($medicine->barcode): ?>
                                            <span class="font-mono text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-lg border border-gray-200/40"><?php echo e($medicine->barcode); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-300">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-medium"><?php echo e($medicine->unit); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-bold text-emerald-600"><?php echo e(number_format($medicine->selling_price, 2)); ?></span>
                                        <span class="text-xs text-gray-400 mr-1">ج.م</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold <?php echo e($medicine->isOutOfStock() ? 'text-rose-600' : ($medicine->isLowStock() ? 'text-amber-600' : 'text-gray-900')); ?>">
                                                <?php echo e($medicine->stock_quantity); ?>

                                            </span>
                                            <span class="text-xs text-gray-400"><?php echo e($medicine->unit); ?></span>
                                            <?php if($medicine->isOutOfStock()): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-100">نفذ</span>
                                            <?php elseif($medicine->isLowStock()): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100">منخفض</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($medicine->is_active): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-50 text-gray-500 border border-gray-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> معطّل
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center gap-1.5 opacity-90 group-hover:opacity-100 transition-opacity">
                                            <!-- Edit -->
                                            <a href="<?php echo e(route('clinic-medicines.edit', $medicine)); ?>"
                                                class="p-2 rounded-xl bg-blue-50/50 hover:bg-blue-100 border border-blue-100/50 text-blue-600 transition-colors shadow-sm cursor-pointer"
                                                id="edit-medicine-<?php echo e($medicine->id); ?>" title="تعديل">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            <!-- Delete -->
                                            <form action="<?php echo e(route('clinic-medicines.destroy', $medicine)); ?>" method="POST" class="inline" id="delete-medicine-form-<?php echo e($medicine->id); ?>">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button type="button"
                                                        @click="openDeleteModal(document.getElementById('delete-medicine-form-<?php echo e($medicine->id); ?>'), 'حذف الدواء', 'تحذير: هل أنت متأكد من حذف الدواء «' + '<?php echo e($medicine->name); ?>' + '»؟ لا يمكن التراجع عن هذا الإجراء وسيتم حذفه من سجلات الصيدلية.')"
                                                        class="p-2 rounded-xl bg-rose-50/50 hover:bg-rose-100 border border-rose-100/50 text-rose-600 transition-colors shadow-sm cursor-pointer"
                                                        title="حذف"
                                                        id="delete-medicine-<?php echo e($medicine->id); ?>">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center text-gray-400 text-sm">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                                💊
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700 text-base">لا توجد نتائج مطابقة</p>
                                                <p class="text-xs text-gray-400 mt-1">يرجى تغيير فلاتر البحث أو إضافة أدوية جديدة</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($medicines->hasPages()): ?>
                <div class="p-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    
                    <div class="text-xs font-semibold text-gray-500">
                        عرض <span class="text-blue-600"><?php echo e($medicines->firstItem()); ?></span> إلى <span class="text-blue-600"><?php echo e($medicines->lastItem()); ?></span> من أصل <span class="text-blue-600"><?php echo e($medicines->total()); ?></span> دواء
                    </div>

                    
                    <nav class="flex items-center gap-1.5 pagination" role="navigation" aria-label="Pagination Navigation">
                        
                        <?php if($medicines->onFirstPage()): ?>
                            <span class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </span>
                        <?php else: ?>
                            <a href="<?php echo e($medicines->appends(['filter' => $filter, 'search' => $search])->previousPageUrl()); ?>"
                                class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        <?php endif; ?>

                        
                        <?php $__currentLoopData = $medicines->appends(['filter' => $filter, 'search' => $search])->getUrlRange(1, $medicines->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($page == $medicines->currentPage()): ?>
                                <span class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-blue-500/20 border border-blue-600">
                                    <?php echo e($page); ?>

                                </span>
                            <?php else: ?>
                                <a href="<?php echo e($url); ?>"
                                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                                    <?php echo e($page); ?>

                                </a>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        
                        <?php if($medicines->hasMorePages()): ?>
                            <a href="<?php echo e($medicines->appends(['filter' => $filter, 'search' => $search])->nextPageUrl()); ?>"
                                class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                            </a>
                        <?php else: ?>
                            <span class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                            </span>
                        <?php endif; ?>
                    </nav>
                </div>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/clinic-medicines/index.blade.php ENDPATH**/ ?>