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
     <?php $__env->slot('title', null, []); ?> فاتورة <?php echo e($sale->invoice_number); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تفاصيل الفاتورة <?php $__env->endSlot(); ?>

    <div class="max-w-3xl mx-auto space-y-6">

        
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="<?php echo e(route('clinic-sales.index')); ?>" class="hover:text-blue-600 font-semibold transition-colors">سجل المبيعات</a>
            <svg class="w-3 h-3 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-bold text-gray-700"><?php echo e($sale->invoice_number); ?></span>
        </div>

        
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl overflow-hidden" id="invoice-printable">
            
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-8 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold">فاتورة بيع</h1>
                        <p class="text-blue-200 text-sm mt-1"><?php echo e($sale->sold_at->format('d/m/Y — H:i')); ?></p>
                    </div>
                    <div class="text-left">
                        <p class="text-sm text-blue-200">رقم الفاتورة</p>
                        <p class="text-xl font-mono font-bold mt-0.5"><?php echo e($sale->invoice_number); ?></p>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-blue-200 text-xs font-bold uppercase">الطبيب / العيادة</p>
                        <p class="font-bold mt-0.5"><?php echo e($sale->doctor->name); ?></p>
                        <?php if($sale->doctor->clinic_name): ?>
                            <p class="text-blue-200 text-xs"><?php echo e($sale->doctor->clinic_name); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="text-left">
                        <p class="text-blue-200 text-xs font-bold uppercase">المريض</p>
                        <?php if($sale->patient): ?>
                            <p class="font-bold mt-0.5"><?php echo e($sale->patient->name); ?></p>
                            <p class="text-blue-200 text-xs"><?php echo e($sale->patient->phone); ?></p>
                        <?php else: ?>
                            <p class="text-blue-200 mt-0.5">— بيع نقدي —</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="p-6 md:p-8">
                <table class="w-full text-right text-sm mb-6">
                    <thead>
                        <tr class="border-b-2 border-gray-100 text-xs font-bold text-gray-400 uppercase">
                            <th class="pb-3">#</th>
                            <th class="pb-3">الدواء</th>
                            <th class="pb-3 text-center">الكمية</th>
                            <th class="pb-3">سعر الوحدة</th>
                            <th class="pb-3 text-left">المجموع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__currentLoopData = $sale->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="py-3 text-gray-400 text-xs font-bold"><?php echo e($i + 1); ?></td>
                                <td class="py-3">
                                    <p class="font-bold text-gray-900"><?php echo e($item->medicine?->name ?? '—'); ?></p>
                                    <p class="text-xs text-gray-400"><?php echo e($item->medicine?->unit); ?></p>
                                </td>
                                <td class="py-3 text-center font-bold text-gray-700"><?php echo e($item->quantity); ?></td>
                                <td class="py-3 font-semibold text-gray-700"><?php echo e(number_format($item->unit_price, 2)); ?> ج.م</td>
                                <td class="py-3 font-bold text-gray-900 text-left"><?php echo e(number_format($item->subtotal, 2)); ?> ج.م</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>

                
                <div class="border-t border-gray-100 pt-4 space-y-2 max-w-xs mr-auto">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">الإجمالي الفرعي</span>
                        <span class="font-bold"><?php echo e(number_format($sale->total_amount, 2)); ?> ج.م</span>
                    </div>
                    <?php if($sale->discount > 0): ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-rose-500">الخصم</span>
                            <span class="font-bold text-rose-500">- <?php echo e(number_format($sale->discount, 2)); ?> ج.م</span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-2 mt-2">
                        <span class="text-gray-800">الصافي المستحق</span>
                        <span class="text-emerald-600"><?php echo e(number_format($sale->net_amount, 2)); ?> ج.م</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">المبلغ المدفوع</span>
                        <span class="font-bold"><?php echo e(number_format($sale->paid_amount, 2)); ?> ج.م</span>
                    </div>
                    <?php if($sale->change > 0): ?>
                        <div class="flex justify-between text-sm bg-blue-50 rounded-xl px-3 py-2">
                            <span class="text-blue-700 font-bold">الباقي (تسليم)</span>
                            <span class="font-bold text-blue-700"><?php echo e(number_format($sale->change, 2)); ?> ج.م</span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($sale->notes): ?>
                    <div class="mt-6 p-4 bg-amber-50 rounded-xl border border-amber-100">
                        <p class="text-xs font-bold text-amber-700 mb-1">ملاحظات</p>
                        <p class="text-sm text-amber-900"><?php echo e($sale->notes); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="px-8 pb-6 flex justify-between items-center border-t border-gray-100 pt-4">
                <span class="text-xs text-gray-400">تاريخ الإصدار: <?php echo e($sale->created_at->format('d/m/Y H:i')); ?></span>
                <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-colors" id="btn-print-invoice">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    طباعة الفاتورة
                </button>
            </div>
        </div>

        <div class="flex flex-wrap justify-between items-center w-full gap-3">
            <div class="flex gap-3">
                <a href="<?php echo e(route('clinic-sales.index')); ?>" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-colors">
                    ← العودة لسجل المبيعات
                </a>
                <a href="<?php echo e(route('clinic-sales.create', $sale->patient_id ? ['patient_id'=>$sale->patient_id] : [])); ?>"
                   class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition-colors">
                    + بيع جديد
                </a>
            </div>
            
            <div class="flex gap-2">
                <a href="<?php echo e(route('clinic-sales.edit', $sale)); ?>"
                   class="px-5 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 font-bold text-sm transition-colors"
                   id="btn-edit-sale">
                    تعديل الفاتورة
                </a>
                
                <form action="<?php echo e(route('clinic-sales.destroy', $sale)); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="button"
                            onclick="openDeleteModal(this.closest('form'), 'حذف الفاتورة', 'تحذير: هل أنت متأكد من حذف الفاتورة رقم «<?php echo e($sale->invoice_number); ?>»؟ لا يمكن التراجع عن هذا الإجراء وسيتم إرجاع الأدوية المباعة للمخزون.')"
                            class="px-5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 font-bold text-sm transition-colors cursor-pointer"
                            id="btn-delete-sale">
                        حذف الفاتورة
                    </button>
                </form>
            </div>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/clinic-sales/show.blade.php ENDPATH**/ ?>