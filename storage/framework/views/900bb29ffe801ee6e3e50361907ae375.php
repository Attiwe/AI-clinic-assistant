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
     <?php $__env->slot('title', null, []); ?> المصروفات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> 💸 إدارة المصروفات <?php $__env->endSlot(); ?>

    
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2 bg-white rounded-xl px-1.5 py-1.5 border border-gray-100 shadow-sm">
            <?php $__currentLoopData = ['today' => 'اليوم', 'week' => 'الأسبوع', 'month' => 'الشهر', 'year' => 'السنة']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('expenses.index', ['period' => $key, 'category' => request('category')])); ?>"
                    class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 <?php echo e($period === $key ? 'bg-rose-600 text-white shadow-md' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800'); ?>"
                    id="period-<?php echo e($key); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <a href="<?php echo e(route('expenses.create')); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-600 text-white text-sm font-semibold rounded-xl hover:bg-rose-700 transition-all shadow-md" id="btn-add-expense">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            إضافة مصروف
        </a>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-xs font-bold text-rose-600 mb-1">إجمالي المصروفات</p>
            <p class="text-2xl font-black text-gray-900"><?php echo e(number_format($stats['total'], 2)); ?> <span class="text-sm text-gray-400">ج.م</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-xs font-bold text-gray-500 mb-1">عدد المصروفات</p>
            <p class="text-2xl font-black text-gray-900"><?php echo e($stats['count']); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-xs font-bold text-amber-600 mb-1">مصروفات دورية</p>
            <p class="text-2xl font-black text-gray-900"><?php echo e($stats['recurring_count']); ?></p>
        </div>
    </div>

    
    <div class="flex flex-wrap gap-2 mb-6" id="category-filters">
        <a href="<?php echo e(route('expenses.index', ['period' => $period])); ?>"
            class="px-3 py-1.5 text-xs font-bold rounded-lg transition-all <?php echo e(!$category ? 'bg-gray-800 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'); ?>">الكل</a>
        <?php $__currentLoopData = \App\Models\Expense::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('expenses.index', ['period' => $period, 'category' => $k])); ?>"
                class="px-3 py-1.5 text-xs font-bold rounded-lg transition-all <?php echo e($category === $k ? 'bg-gray-800 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'); ?>"><?php echo e($v); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="expenses-table">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">التاريخ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الفئة</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الوصف</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">المبلغ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">دورية</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">إيصال</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-gray-500">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-gray-700 font-medium"><?php echo e($expense->expense_date->format('Y/m/d')); ?></td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 bg-rose-50 text-rose-700 rounded-lg text-xs font-bold"><?php echo e($expense->category_label); ?></span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600 truncate max-w-[200px]" title="<?php echo e($expense->description); ?>"><?php echo e($expense->description ?? '—'); ?></td>
                            <td class="px-5 py-3.5 font-bold text-rose-600"><?php echo e($expense->formatted_amount); ?></td>
                            <td class="px-5 py-3.5">
                                <?php if($expense->recurring): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-700 rounded-lg text-xs font-bold">
                                        🔄 <?php echo e(['weekly' => 'أسبوعي', 'monthly' => 'شهري', 'yearly' => 'سنوي'][$expense->recurring_period] ?? $expense->recurring_period); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3.5">
                                <?php if($expense->receipt_path): ?>
                                    <a href="<?php echo e(asset('storage/' . $expense->receipt_path)); ?>" target="_blank" class="text-blue-600 hover:underline text-xs font-semibold">📎 عرض</a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="<?php echo e(route('expenses.edit', $expense)); ?>" class="p-1.5 rounded-lg hover:bg-blue-50 text-blue-600 transition-colors" title="تعديل">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('expenses.destroy', $expense)); ?>" onsubmit="return confirm('هل أنت متأكد من حذف هذا المصروف؟')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="p-1.5 rounded-lg hover:bg-rose-50 text-rose-600 transition-colors" title="حذف">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    <p>لا توجد مصروفات في هذه الفترة</p>
                                    <a href="<?php echo e(route('expenses.create')); ?>" class="mt-2 text-violet-600 text-sm font-semibold hover:underline">+ إضافة مصروف جديد</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($expenses->hasPages()): ?>
            <div class="px-5 py-4 border-t border-gray-100">
                <?php echo e($expenses->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/expenses/index.blade.php ENDPATH**/ ?>