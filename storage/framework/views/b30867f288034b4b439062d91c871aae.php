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
     <?php $__env->slot('title', null, []); ?> سجل المعاملات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> 📋 سجل المعاملات المالية <?php $__env->endSlot(); ?>

    
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6" id="transactions-filters">
        <form method="GET" action="<?php echo e(route('accounting.transactions')); ?>" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">من تاريخ</label>
                <input type="date" name="from" value="<?php echo e($from); ?>" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-from">
            </div>
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">إلى تاريخ</label>
                <input type="date" name="to" value="<?php echo e($to); ?>" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-to">
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">النوع</label>
                <select name="type" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-type">
                    <option value="">الكل</option>
                    <option value="income" <?php echo e($type === 'income' ? 'selected' : ''); ?>>إيراد</option>
                    <option value="expense" <?php echo e($type === 'expense' ? 'selected' : ''); ?>>مصروف</option>
                    <option value="refund" <?php echo e($type === 'refund' ? 'selected' : ''); ?>>إرجاع</option>
                </select>
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">الفئة</label>
                <select name="category" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-category">
                    <option value="">الكل</option>
                    <optgroup label="إيرادات">
                        <?php $__currentLoopData = \App\Models\Transaction::INCOME_CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k); ?>" <?php echo e($category === $k ? 'selected' : ''); ?>><?php echo e($v); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </optgroup>
                    <optgroup label="مصروفات">
                        <?php $__currentLoopData = \App\Models\Transaction::EXPENSE_CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k); ?>" <?php echo e($category === $k ? 'selected' : ''); ?>><?php echo e($v); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </optgroup>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">بحث</label>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="اسم المريض أو الوصف..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-search">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-violet-600 text-white text-sm font-semibold rounded-xl hover:bg-violet-700 transition-all shadow-md" id="btn-filter">
                    بحث
                </button>
                <a href="<?php echo e(route('accounting.transactions.export', ['from' => $from, 'to' => $to, 'type' => $type, 'category' => $category])); ?>"
                    class="px-4 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all" id="btn-export">
                    📥 تصدير CSV
                </a>
            </div>
        </form>
    </div>

    
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-emerald-50 rounded-xl p-4 text-center border border-emerald-100">
            <p class="text-xs font-bold text-emerald-600 mb-1">إيرادات</p>
            <p class="text-lg font-black text-emerald-700"><?php echo e(number_format($totals['income'], 2)); ?> ج.م</p>
        </div>
        <div class="bg-rose-50 rounded-xl p-4 text-center border border-rose-100">
            <p class="text-xs font-bold text-rose-600 mb-1">مصروفات</p>
            <p class="text-lg font-black text-rose-700"><?php echo e(number_format($totals['expense'], 2)); ?> ج.م</p>
        </div>
        <div class="bg-violet-50 rounded-xl p-4 text-center border border-violet-100">
            <p class="text-xs font-bold text-violet-600 mb-1">صافي</p>
            <p class="text-lg font-black <?php echo e(($totals['income'] - $totals['expense'] - $totals['refund']) >= 0 ? 'text-emerald-700' : 'text-rose-700'); ?>">
                <?php echo e(number_format($totals['income'] - $totals['expense'] - $totals['refund'], 2)); ?> ج.م
            </p>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="transactions-table-container">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="transactions-table">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">التاريخ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">النوع</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الفئة</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">المريض</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">المبلغ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">طريقة الدفع</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الوصف</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-gray-700 font-medium"><?php echo e($t->transaction_date->format('Y/m/d')); ?></td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold
                                    <?php echo e($t->type === 'income' ? 'bg-emerald-50 text-emerald-700' : ($t->type === 'expense' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700')); ?>">
                                    <?php echo e($t->type_label); ?>

                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600"><?php echo e($t->category_label); ?></td>
                            <td class="px-5 py-3.5 text-gray-600"><?php echo e($t->patient?->name ?? '—'); ?></td>
                            <td class="px-5 py-3.5 font-bold <?php echo e($t->type === 'income' ? 'text-emerald-600' : ($t->type === 'expense' ? 'text-rose-600' : 'text-amber-600')); ?>">
                                <?php echo e($t->formatted_amount); ?>

                            </td>
                            <td class="px-5 py-3.5 text-gray-500 text-xs"><?php echo e($t->payment_method_label); ?></td>
                            <td class="px-5 py-3.5 text-gray-500 text-xs truncate max-w-[200px]" title="<?php echo e($t->description); ?>"><?php echo e($t->description ?? '—'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                    <p>لا توجد معاملات في هذه الفترة</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if($transactions->hasPages()): ?>
            <div class="px-5 py-4 border-t border-gray-100">
                <?php echo e($transactions->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/accounting/transactions.blade.php ENDPATH**/ ?>