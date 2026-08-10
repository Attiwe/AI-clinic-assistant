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
     <?php $__env->slot('title', null, []); ?> لوحة إحصائيات تقويم الأسنان <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        لوحة تحكم تقويم الأسنان (Orthodontics)
     <?php $__env->endSlot(); ?>

    
    <div class="card mb-6 bg-gradient-to-br from-white to-slate-55/40 shadow-xs">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-3">
                    <span>😬</span>
                    لوحة تحكم تقويم الأسنان
                </h2>
                <p class="text-gray-500 mt-1 text-xs sm:text-sm font-semibold">إدارة حالات المرضى، الأقساط، ومواعيد المتابعة الدورية للتقويم</p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <a href="<?php echo e(route('ortho.cases.index')); ?>" class="btn btn-secondary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto whitespace-nowrap">
                    👥 عرض جميع الحالات
                </a>
                <a href="<?php echo e(route('ortho.cases.create')); ?>" class="btn btn-primary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-sm w-full sm:w-auto whitespace-nowrap">
                    ➕ بدء حالة جديدة
                </a>
            </div>
        </div>
    </div>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Active Cases -->
        <div class="card relative overflow-hidden bg-gradient-to-br from-teal-50 to-emerald-50 border-emerald-100 shadow-xs">
            <div class="absolute -right-4 -bottom-4 opacity-10 text-6xl">😬</div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center text-xl font-bold shadow-inner">
                    🟢
                </div>
                <div>
                    <span class="text-xs font-bold text-gray-500 block">الحالات النشطة</span>
                    <span class="text-2xl font-black text-emerald-950 mt-1 block"><?php echo e($activeCases); ?></span>
                </div>
            </div>
        </div>

        <!-- Card 2: Monthly Collected -->
        <div class="card relative overflow-hidden bg-gradient-to-br from-sky-50 to-blue-50 border-blue-100 shadow-xs">
            <div class="absolute -right-4 -bottom-4 opacity-10 text-6xl">💵</div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 text-blue-600 flex items-center justify-center text-xl font-bold shadow-inner">
                    💰
                </div>
                <div>
                    <span class="text-xs font-bold text-gray-500 block">المحصل هذا الشهر</span>
                    <span class="text-2xl font-black text-blue-950 mt-1 block"><?php echo e(number_format($monthlyRevenue, 2)); ?> <span class="text-xs">ج.م</span></span>
                </div>
            </div>
        </div>

        <!-- Card 3: Outstanding Balance -->
        <div class="card relative overflow-hidden bg-gradient-to-br from-purple-50 to-indigo-50 border-indigo-100 shadow-xs">
            <div class="absolute -right-4 -bottom-4 opacity-10 text-6xl">💳</div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center text-xl font-bold shadow-inner">
                    ⏳
                </div>
                <div>
                    <span class="text-xs font-bold text-gray-500 block">إجمالي المستحقات المعلقة</span>
                    <span class="text-2xl font-black text-indigo-950 mt-1 block"><?php echo e(number_format($totalOutstanding, 2)); ?> <span class="text-xs">ج.م</span></span>
                </div>
            </div>
        </div>

        <!-- Card 4: Overdue Installments -->
        <div class="card relative overflow-hidden bg-gradient-to-br from-rose-50 to-red-50 border-red-100 shadow-xs">
            <div class="absolute -right-4 -bottom-4 opacity-10 text-6xl">⚠️</div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-red-500/10 text-red-600 flex items-center justify-center text-xl font-bold shadow-inner">
                    ⚠️
                </div>
                <div>
                    <span class="text-xs font-bold text-gray-500 block">أقساط متأخرة</span>
                    <span class="text-2xl font-black text-red-600 mt-1 block"><?php echo e($overdueInstallmentsCount); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Brace Distribution & Recent Cases -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Brace Type Distribution -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <span class="text-lg">📊</span>
                    توزيع حالات التقويم حسب النوع
                </h3>
                
                <?php
                    $totalBraces = array_sum($braceStats);
                ?>
                <div class="space-y-4">
                    <?php $__currentLoopData = ['metal' => ['label' => 'تقويم معدني تقليدي', 'color' => 'bg-slate-500', 'count' => $braceStats['metal']],
                             'ceramic' => ['label' => 'تقويم سيراميك / خزفي', 'color' => 'bg-amber-500', 'count' => $braceStats['ceramic']],
                             'clear_aligners' => ['label' => 'تقويم شفاف / قوالب', 'color' => 'bg-sky-500', 'count' => $braceStats['clear_aligners']]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $percentage = $totalBraces > 0 ? round(($item['count'] / $totalBraces) * 100) : 0;
                        ?>
                        <div>
                            <div class="flex justify-between text-xs font-bold text-gray-600 mb-1.5">
                                <span><?php echo e($item['label']); ?></span>
                                <span><?php echo e($item['count']); ?> حالة (<?php echo e($percentage); ?>%)</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="<?php echo e($item['color']); ?> h-2.5 rounded-full" style="width: <?php echo e($percentage); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Recent Cases -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <span class="text-lg">👥</span>
                    أحدث الحالات المسجلة
                </h3>
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $recentCases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $case): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-100 rounded-xl hover:shadow-xs transition-shadow">
                            <div>
                                <a href="<?php echo e(route('ortho.cases.show', $case)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors block text-sm">
                                    <?php echo e($case->patient->name); ?>

                                </a>
                                <span class="text-xs text-gray-500 mt-1 block">
                                    <?php echo e($case->brace_type->label()); ?> • <?php echo e($case->start_date->format('Y-m-d')); ?>

                                </span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border <?php echo e($case->status->bgClass()); ?>">
                                <?php echo e($case->status->label()); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 italic text-center py-4">لا توجد حالات تقويم مسجلة بعد.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Overdue Payments & Upcoming Sessions -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Overdue/Due Payments -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <span class="text-lg">⚠️</span>
                    الأقساط المستحقة والمتأخرة
                </h3>
                
                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $overduePayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 p-4 rounded-xl border border-red-100 bg-red-50/20">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-gray-900 text-sm"><?php echo e($pay->case->patient->name); ?></span>
                                    <span class="bg-red-100 text-red-800 text-[10px] font-bold px-1.5 py-0.5 rounded-sm">متأخر</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1 leading-relaxed">
                                    المبلغ المستحق: <span class="font-bold text-gray-800"><?php echo e(number_format($pay->amount, 2)); ?> ج.م</span>
                                    • تاريخ الاستحقاق: <span class="font-semibold text-red-600" dir="ltr"><?php echo e($pay->due_date?->format('Y-m-d')); ?></span>
                                </div>
                            </div>
                            
                            <form action="<?php echo e(route('ortho.payments.pay', [$pay->case, $pay])); ?>" method="POST" class="flex gap-2 w-full sm:w-auto">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="payment_date" value="<?php echo e(date('Y-m-d')); ?>">
                                <input type="hidden" name="payment_method" value="cash">
                                <button type="submit" class="btn btn-primary text-xs font-bold py-2 px-3 w-full sm:w-auto text-center justify-center bg-emerald-600 hover:bg-emerald-500 border-emerald-600 shadow-xs cursor-pointer">
                                    💵 سداد نقدي سريع
                                </button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 italic text-center py-6">لا توجد أقساط متأخرة حالياً. ممتاز!</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Upcoming periodic sessions -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <span class="text-lg">📅</span>
                    مواعيد جلسات المتابعة القادمة للتقويم
                </h3>

                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $upcomingSessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl">
                            <div>
                                <a href="<?php echo e(route('ortho.cases.show', $session->case)); ?>" class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-sm">
                                    <?php echo e($session->case->patient->name); ?>

                                </a>
                                <p class="text-xs text-gray-500 mt-1">
                                    رقم الجلسة القادمة: <span class="font-bold">#<?php echo e($session->session_number + 1); ?></span>
                                    <?php if($session->adjustments_made): ?>
                                        • آخر تعديل: <span class="italic text-gray-700">"<?php echo e(Str::limit($session->adjustments_made, 40)); ?>"</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="text-left shrink-0">
                                <span class="inline-block px-3 py-1 bg-blue-50 border border-blue-100 text-blue-700 text-xs font-extrabold rounded-lg shadow-2xs">
                                    <?php echo e($session->next_appointment_date->format('Y-m-d')); ?>

                                </span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 italic text-center py-6">لا توجد مواعيد متابعة تقويم مجدولة قريباً.</p>
                    <?php endif; ?>
                </div>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/orthodontics/dashboard.blade.php ENDPATH**/ ?>