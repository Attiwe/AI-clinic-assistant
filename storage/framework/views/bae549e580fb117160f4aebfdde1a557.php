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
     <?php $__env->slot('title', null, []); ?> سجل المبيعات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> سجل المبيعات والفواتير <?php $__env->endSlot(); ?>

    <div class="space-y-6">
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'عدد الفواتير','value' => ''.e($stats['total_invoices']).'','icon' => '🧾','color' => 'emerald']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'عدد الفواتير','value' => ''.e($stats['total_invoices']).'','icon' => '🧾','color' => 'emerald']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي الإيرادات','value' => ''.e(number_format($stats['total_revenue'], 2)).'<span class=\'text-sm font-normal text-gray-400 mr-1\'>ج.م</span>','icon' => '💰','color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي الإيرادات','value' => ''.e(number_format($stats['total_revenue'], 2)).'<span class=\'text-sm font-normal text-gray-400 mr-1\'>ج.م</span>','icon' => '💰','color' => 'blue']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'وحدات مُباعة','value' => ''.e(number_format($stats['total_items_sold'])).'','icon' => '💊','color' => 'purple']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'وحدات مُباعة','value' => ''.e(number_format($stats['total_items_sold'])).'','icon' => '💊','color' => 'purple']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/30">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
                    
                    <div class="flex flex-col sm:flex-row gap-3 flex-1">
                        <form action="<?php echo e(route('clinic-sales.index')); ?>" method="GET" class="relative max-w-sm w-full">
                            <input type="hidden" name="period" value="<?php echo e($period); ?>">
                            <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="ابحث برقم الفاتورة أو اسم المريض..."
                                class="w-full pl-4 pr-10 py-2.5 text-sm rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                            <button type="submit" class="absolute right-3 top-3 text-gray-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </button>
                        </form>

                        
                        <div class="flex items-center gap-1 bg-gray-100 p-1 rounded-xl">
                            <?php $__currentLoopData = ['today'=>'اليوم','week'=>'الأسبوع','month'=>'هذا الشهر','all'=>'الكل']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('clinic-sales.index', ['period'=>$val,'search'=>$search])); ?>"
                                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all whitespace-nowrap <?php echo e($period===$val ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-800'); ?>">
                                    <?php echo e($label); ?>

                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <a href="<?php echo e(route('clinic-sales.create')); ?>"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md shadow-emerald-500/20 transition-all shrink-0"
                       id="btn-new-sale-index">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        بيع دواء جديد
                    </a>
                </div>
            </div>

            
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider">
                            <th class="py-3.5 px-6">رقم الفاتورة</th>
                            <th class="py-3.5 px-6">المريض</th>
                            <th class="py-3.5 px-6">الأدوية</th>
                            <th class="py-3.5 px-6">الإجمالي</th>
                            <th class="py-3.5 px-6">الصافي</th>
                            <th class="py-3.5 px-6">التاريخ</th>
                            <th class="py-3.5 px-6">العمليات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50/60 transition-colors" id="sale-row-<?php echo e($sale->id); ?>">
                                <td class="py-4 px-6">
                                    <span class="font-mono font-bold text-blue-600 text-xs bg-blue-50 px-2 py-1 rounded-lg"><?php echo e($sale->invoice_number); ?></span>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if($sale->patient): ?>
                                        <div>
                                            <p class="font-semibold text-gray-900"><?php echo e($sale->patient->name); ?></p>
                                            <p class="text-xs text-gray-400"><?php echo e($sale->patient->phone); ?></p>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs font-semibold">— بدون مريض محدد —</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-wrap gap-1 max-w-[200px]">
                                        <?php $__currentLoopData = $sale->items->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-lg font-semibold">
                                                <?php echo e($item->medicine?->name); ?> ×<?php echo e($item->quantity); ?>

                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($sale->items->count() > 2): ?>
                                            <span class="text-xs text-gray-400 font-semibold">+<?php echo e($sale->items->count() - 2); ?> أخرى</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-bold text-gray-900"><?php echo e(number_format($sale->total_amount, 2)); ?> <span class="text-xs text-gray-400">ج.م</span></td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-emerald-600"><?php echo e(number_format($sale->net_amount, 2)); ?></span>
                                    <span class="text-xs text-gray-400 mr-1">ج.م</span>
                                    <?php if($sale->discount > 0): ?>
                                        <span class="text-xs text-rose-500 font-semibold block">خصم: <?php echo e(number_format($sale->discount, 2)); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-gray-500">
                                    <div class="font-semibold"><?php echo e($sale->sold_at->format('Y-m-d')); ?></div>
                                    <div class="text-xs text-gray-400"><?php echo e($sale->sold_at->format('H:i')); ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-start gap-1.5">
                                        <!-- View -->
                                        <a href="<?php echo e(route('clinic-sales.show', $sale)); ?>"
                                           class="p-2 rounded-xl bg-blue-50/50 hover:bg-blue-100 border border-blue-100/50 text-blue-600 transition-colors shadow-sm"
                                           id="view-sale-<?php echo e($sale->id); ?>" title="عرض">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <!-- Edit -->
                                        <a href="<?php echo e(route('clinic-sales.edit', $sale)); ?>"
                                           class="p-2 rounded-xl bg-amber-50/50 hover:bg-amber-100 border border-amber-100/50 text-amber-600 transition-colors shadow-sm"
                                           id="edit-sale-<?php echo e($sale->id); ?>" title="تعديل">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <!-- Delete -->
                                        <form action="<?php echo e(route('clinic-sales.destroy', $sale)); ?>" method="POST" class="inline" id="delete-sale-form-<?php echo e($sale->id); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'حذف الفاتورة', 'تحذير: هل أنت متأكد من حذف الفاتورة رقم «<?php echo e($sale->invoice_number); ?>»؟ سيتم حذف الفاتورة وإرجاع كافة الأدوية المباعة إلى مخزن الصيدلية.')"
                                                    class="p-2 rounded-xl bg-rose-50/50 hover:bg-rose-100 border border-rose-100/50 text-rose-600 transition-colors shadow-sm cursor-pointer"
                                                    title="حذف"
                                                    id="delete-sale-<?php echo e($sale->id); ?>">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="text-5xl">🧾</div>
                                        <p class="text-gray-400 font-semibold">لا توجد مبيعات في هذه الفترة</p>
                                        <a href="<?php echo e(route('clinic-sales.create')); ?>" class="mt-2 px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 transition-colors">
                                            ابدأ أول عملية بيع
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($sales->hasPages()): ?>
                <div class="p-6 border-t border-gray-50"><?php echo e($sales->links()); ?></div>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/clinic-sales/index.blade.php ENDPATH**/ ?>