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
     <?php $__env->slot('title', null, []); ?> لوحة الحسابات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> 💰 لوحة الحسابات <?php $__env->endSlot(); ?>

    
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2 bg-white rounded-xl px-1.5 py-1.5 border border-gray-100 shadow-sm">
            <?php $__currentLoopData = ['today' => 'اليوم', 'week' => 'الأسبوع', 'month' => 'الشهر', 'year' => 'السنة']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('accounting.dashboard', ['period' => $key])); ?>"
                    class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 <?php echo e($period === $key ? 'bg-violet-600 text-white shadow-md' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800'); ?>"
                    id="period-<?php echo e($key); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('accounting.transactions')); ?>" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all shadow-sm" id="btn-transactions">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                سجل المعاملات
            </a>
            <a href="<?php echo e(route('accounting.report-pdf', ['from' => $from, 'to' => $to])); ?>" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-violet-600 text-white text-sm font-semibold rounded-xl hover:bg-violet-700 transition-all shadow-md" id="btn-report-pdf">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                تقرير PDF
            </a>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-today-income">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 8v1" /></svg>
                </div>
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">إيرادات اليوم</span>
            </div>
            <p class="text-2xl font-black text-gray-900"><?php echo e(number_format($todaySummary['total_income'], 2)); ?> <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-today-expenses">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-400 to-rose-600 flex items-center justify-center shadow-lg shadow-rose-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-lg">مصروفات اليوم</span>
            </div>
            <p class="text-2xl font-black text-gray-900"><?php echo e(number_format($todaySummary['total_expenses'], 2)); ?> <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-net-profit">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center shadow-lg shadow-violet-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <span class="text-xs font-bold text-violet-600 bg-violet-50 px-2 py-1 rounded-lg">صافي الربح</span>
            </div>
            <p class="text-2xl font-black <?php echo e($summary['net_profit'] >= 0 ? 'text-emerald-600' : 'text-rose-600'); ?>"><?php echo e(number_format($summary['net_profit'], 2)); ?> <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-cash-register">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                </div>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">
                    <?php echo e($todayRegister->is_closed ? '🔒 مغلقة' : '🟢 مفتوحة'); ?>

                </span>
            </div>
            <p class="text-2xl font-black text-gray-900"><?php echo e(number_format($todayRegister->cash_in_hand, 2)); ?> <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
            <p class="text-xs text-gray-400 mt-1">خزينة اليوم</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <div class="lg:col-span-1 bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="revenue-chart-container">
            <h3 class="text-base font-bold text-gray-800 mb-4">📊 توزيع الإيرادات</h3>
            <div class="flex justify-center">
                <canvas id="revenueChart" width="250" height="250"></canvas>
            </div>
            <div class="mt-4 space-y-2">
                <?php
                    $categoryColors = ['appointment_fee' => '#10b981', 'medicine_sale' => '#6366f1', 'orthodontic_payment' => '#f59e0b', 'other_income' => '#8b5cf6'];
                    $categoryLabels = \App\Models\Transaction::INCOME_CATEGORIES;
                ?>
                <?php $__currentLoopData = $summary['by_category']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full" style="background: <?php echo e($categoryColors[$cat] ?? '#94a3b8'); ?>"></div>
                            <span class="text-gray-600"><?php echo e($categoryLabels[$cat] ?? $cat); ?></span>
                        </div>
                        <span class="font-bold text-gray-800"><?php echo e(number_format((float)$total, 2)); ?> ج.م</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if(empty($summary['by_category'])): ?>
                    <p class="text-center text-gray-400 text-sm py-4">لا توجد إيرادات في هذه الفترة</p>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="trend-chart-container">
            <h3 class="text-base font-bold text-gray-800 mb-4">📈 اتجاه الإيرادات والمصروفات — آخر 7 أيام</h3>
            <canvas id="trendChart" height="120"></canvas>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="pnl-summary">
            <h3 class="text-base font-bold text-gray-800 mb-4">📋 الأرباح والخسائر</h3>

            <div class="space-y-3 mb-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm font-semibold text-gray-600">إجمالي الإيرادات</span>
                    <span class="text-sm font-bold text-emerald-600">+<?php echo e(number_format($pnl['total_revenue'], 2)); ?> ج.م</span>
                </div>
                <?php $__currentLoopData = $pnl['revenue']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between py-1 pr-4">
                        <span class="text-xs text-gray-500"><?php echo e(\App\Models\Transaction::INCOME_CATEGORIES[$cat] ?? $cat); ?></span>
                        <span class="text-xs font-semibold text-gray-600"><?php echo e(number_format((float)$total, 2)); ?> ج.م</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="space-y-3 mb-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm font-semibold text-gray-600">إجمالي المصروفات</span>
                    <span class="text-sm font-bold text-rose-600">-<?php echo e(number_format($pnl['total_expenses'], 2)); ?> ج.م</span>
                </div>
                <?php $__currentLoopData = $pnl['expenses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between py-1 pr-4">
                        <span class="text-xs text-gray-500"><?php echo e(\App\Models\Transaction::EXPENSE_CATEGORIES[$cat] ?? $cat); ?></span>
                        <span class="text-xs font-semibold text-gray-600"><?php echo e(number_format((float)$total, 2)); ?> ج.م</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="flex items-center justify-between py-3 border-t-2 border-gray-200 mt-2">
                <span class="text-base font-bold text-gray-900">صافي الربح</span>
                <span class="text-base font-black <?php echo e($pnl['net_profit'] >= 0 ? 'text-emerald-600' : 'text-rose-600'); ?>"><?php echo e(number_format($pnl['net_profit'], 2)); ?> ج.م</span>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="recent-transactions">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-800">🔄 آخر المعاملات</h3>
                <a href="<?php echo e(route('accounting.transactions')); ?>" class="text-xs font-semibold text-violet-600 hover:underline">عرض الكل →</a>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between py-3 <?php echo e(!$loop->last ? 'border-b border-gray-50' : ''); ?>">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center <?php echo e($t->type === 'income' ? 'bg-emerald-50 text-emerald-600' : ($t->type === 'expense' ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600')); ?>">
                            <?php if($t->type === 'income'): ?>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" /></svg>
                            <?php elseif($t->type === 'expense'): ?>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" /></svg>
                            <?php else: ?>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800"><?php echo e($t->category_label); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e($t->patient?->name ?? '—'); ?> · <?php echo e($t->transaction_date->format('m/d')); ?></p>
                        </div>
                    </div>
                    <span class="text-sm font-bold <?php echo e($t->type === 'income' ? 'text-emerald-600' : ($t->type === 'expense' ? 'text-rose-600' : 'text-amber-600')); ?>">
                        <?php echo e($t->formatted_amount); ?>

                    </span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-8">
                    <p class="text-gray-400 text-sm">لا توجد معاملات بعد</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Revenue Donut Chart
            const revenueData = <?php echo json_encode($summary['by_category'], 15, 512) ?>;
            const categoryLabels = <?php echo json_encode(\App\Models\Transaction::INCOME_CATEGORIES, 15, 512) ?>;
            const categoryColors = {'appointment_fee': '#10b981', 'medicine_sale': '#6366f1', 'orthodontic_payment': '#f59e0b', 'other_income': '#8b5cf6'};

            const labels = Object.keys(revenueData).map(k => categoryLabels[k] || k);
            const values = Object.values(revenueData);
            const colors = Object.keys(revenueData).map(k => categoryColors[k] || '#94a3b8');

            if (values.length > 0) {
                new Chart(document.getElementById('revenueChart'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: colors,
                            borderWidth: 0,
                            hoverOffset: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        cutout: '65%',
                        plugins: {
                            legend: { display: false },
                        }
                    }
                });
            }

            // 7-Day Trend Chart
            const trendData = <?php echo json_encode($dailyTrend, 15, 512) ?>;
            new Chart(document.getElementById('trendChart'), {
                type: 'bar',
                data: {
                    labels: trendData.map(d => d.day),
                    datasets: [
                        {
                            label: 'إيرادات',
                            data: trendData.map(d => d.income),
                            backgroundColor: 'rgba(16, 185, 129, 0.8)',
                            borderRadius: 6,
                        },
                        {
                            label: 'مصروفات',
                            data: trendData.map(d => d.expenses),
                            backgroundColor: 'rgba(244, 63, 94, 0.8)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } }
                    },
                    plugins: {
                        legend: { position: 'top', labels: { font: { family: 'inherit' } } },
                    }
                }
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/accounting/dashboard.blade.php ENDPATH**/ ?>