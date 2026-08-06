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
     <?php $__env->slot('title', null, []); ?> ملف التقويم - <?php echo e($case->patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        ملف تقويم المريض: <?php echo e($case->patient->name); ?>

     <?php $__env->endSlot(); ?>

    
    <div class="card mb-6 bg-gradient-to-br from-white to-slate-50/40 shadow-xs">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                    <span>🦷</span>
                    ملف تقويم المريض: <?php echo e($case->patient->name); ?>

                </h2>
                <p class="text-gray-500 mt-1 text-xs sm:text-sm font-semibold flex flex-wrap items-center gap-1.5">
                    <span>رقم الحالة: #<?php echo e($case->id); ?></span>
                    <?php if($case->patient_id): ?>
                        <span class="text-gray-300">|</span>
                        <a href="<?php echo e(route('patients.show', $case->patient_id)); ?>" class="text-blue-600 hover:underline font-bold inline-flex items-center gap-1">
                            📂 ملف المريض الشخصي العام
                        </a>
                    <?php endif; ?>
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                <a href="<?php echo e(route('ortho.cases.index')); ?>" class="btn btn-secondary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto whitespace-nowrap">
                    ← سجل الحالات
                </a>
                <a href="<?php echo e(route('ortho.cases.edit', $case)); ?>" class="btn btn-secondary font-bold text-xs sm:text-sm text-amber-600 border-amber-200 hover:bg-amber-50 flex items-center justify-center gap-1.5 w-full sm:w-auto whitespace-nowrap">
                    ✏️ تعديل بيانات الحالة
                </a>
            </div>
        </div>
    </div>

    <!-- Financial & Medical Summary Header Card -->
    <div class="card mb-8 bg-gradient-to-br from-white to-slate-50/50">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 divide-y md:divide-y-0 md:divide-x md:divide-x-reverse divide-gray-100">
            <!-- Medical Info -->
            <div class="space-y-3 pb-4 md:pb-0">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">تفاصيل خطة العلاج</h3>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-gray-500 block">نوع التقويم:</span>
                        <span class="font-bold text-gray-800 text-sm mt-0.5 block"><?php echo e($case->brace_type->label()); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">الحالة:</span>
                        <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold border <?php echo e($case->status->bgClass()); ?>">
                            <?php echo e($case->status->label()); ?>

                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">تاريخ البدء:</span>
                        <span class="font-semibold text-gray-800 mt-0.5 block" dir="ltr"><?php echo e($case->start_date->format('Y-m-d')); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">المدة المقدرة:</span>
                        <span class="font-semibold text-gray-800 mt-0.5 block"><?php echo e($case->estimated_duration_months); ?> شهراً</span>
                    </div>
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="space-y-3 py-4 md:py-0 md:px-6">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">الخلاصة المالية</h3>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <div>
                        <span class="text-gray-500 block">التكلفة الإجمالية:</span>
                        <span class="font-bold text-gray-900 text-sm mt-0.5 block"><?php echo e(number_format($case->total_amount, 2)); ?> ج.م</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">المبلغ المدفوع:</span>
                        <span class="font-bold text-emerald-600 text-sm mt-0.5 block"><?php echo e(number_format($case->paid_amount, 2)); ?> ج.م</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">المبلغ المتبقي:</span>
                        <span class="font-bold text-indigo-600 text-sm mt-0.5 block"><?php echo e(number_format($case->remaining_amount, 2)); ?> ج.م</span>
                    </div>
                </div>
                <!-- Progress bar -->
                <div class="mt-4">
                    <div class="flex justify-between items-center text-[10px] font-bold text-gray-500 mb-1">
                        <span>نسبة سداد تكلفة العلاج</span>
                        <span class="text-emerald-600"><?php echo e($case->progress_percent); ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden shadow-inner">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-400 h-2 rounded-full transition-all duration-500" style="width: <?php echo e($case->progress_percent); ?>%"></div>
                    </div>
                </div>
            </div>

            <!-- Patient Quick Info -->
            <div class="space-y-3 pt-4 md:pt-0 md:px-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">بيانات المريض</h3>
                    <div class="text-xs space-y-1.5">
                        <div class="flex justify-between"><span class="text-gray-500">العمر:</span> <span class="font-medium text-gray-800"><?php echo e($case->patient->age ?? '-'); ?> سنة</span></div>
                        <div class="flex justify-between"><span class="text-gray-500">الجنس:</span> <span class="font-medium text-gray-800"><?php echo e($case->patient->gender === 'male' ? 'ذكر' : 'أنثى'); ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">الهاتف:</span> <span class="font-medium text-gray-800" dir="ltr"><?php echo e($case->patient->phone); ?></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabbed Panel -->
    <div x-data="{ tab: 'sessions' }">
        <!-- Navigation Tabs -->
        <div class="flex overflow-x-auto sm:overflow-visible border-b border-gray-200 mb-6 bg-white p-2.5 rounded-xl shadow-2xs gap-1.5 no-scrollbar scroll-smooth">
            <button @click="tab = 'sessions'" :class="tab === 'sessions' ? 'bg-blue-50 border-blue-500 text-blue-700 shadow-3xs' : 'border-transparent text-gray-500 hover:text-gray-900 hover:bg-gray-50'"
                class="flex-1 min-w-[150px] sm:min-w-0 shrink-0 py-3 px-4 rounded-lg border-b-2 text-center text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 whitespace-nowrap">
                📅 جلسات المتابعة والزيارات (<?php echo e($sessions->count()); ?>)
            </button>
            <button @click="tab = 'financial'" :class="tab === 'financial' ? 'bg-blue-50 border-blue-500 text-blue-700 shadow-3xs' : 'border-transparent text-gray-500 hover:text-gray-900 hover:bg-gray-50'"
                class="flex-1 min-w-[150px] sm:min-w-0 shrink-0 py-3 px-4 rounded-lg border-b-2 text-center text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 whitespace-nowrap">
                💵 الدفعات والأقساط المالية
            </button>
            <button @click="tab = 'gallery'" :class="tab === 'gallery' ? 'bg-blue-50 border-blue-500 text-blue-700 shadow-3xs' : 'border-transparent text-gray-500 hover:text-gray-900 hover:bg-gray-50'"
                class="flex-1 min-w-[150px] sm:min-w-0 shrink-0 py-3 px-4 rounded-lg border-b-2 text-center text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 whitespace-nowrap">
                🖼️ معرض الصور والأشعة (<?php echo e($photos->count()); ?>)
            </button>
        </div>

        <!-- Tab Contents -->
        <div>
            <!-- TAB 1: SESSIONS -->
            <div x-show="tab === 'sessions'" x-transition class="space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Session logger form -->
                    <div class="lg:col-span-1">
                        <div class="card sticky top-6">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>➕</span> تسجيل جلسة متابعة جديدة
                            </h3>
                            <form action="<?php echo e(route('ortho.sessions.store', $case)); ?>" method="POST" class="space-y-4">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label for="session_date" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ الجلسة <span class="text-red-500">*</span></label>
                                    <input type="date" name="session_date" id="session_date" value="<?php echo e(date('Y-m-d')); ?>" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <div>
                                    <label for="adjustments_made" class="block text-xs font-bold text-gray-700 mb-1.5">الإجراءات والتعديلات الحالية</label>
                                    <textarea name="adjustments_made" id="adjustments_made" rows="3" placeholder="مثال: تغيير السلك العلوي وتنشيط المطاط..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y"></textarea>
                                </div>
                                <div>
                                    <label for="doctor_notes" class="block text-xs font-bold text-gray-700 mb-1.5">ملاحظات الطبيب وتوجيهات المريض</label>
                                    <textarea name="doctor_notes" id="doctor_notes" rows="2" placeholder="أي تعليمات للمريض أو ملاحظات سريعة..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y"></textarea>
                                </div>
                                <div>
                                    <label for="next_appointment_date" class="block text-xs font-bold text-gray-700 mb-1.5">موعد الزيارة القادمة (اختياري)</label>
                                    <input type="date" name="next_appointment_date" id="next_appointment_date" min="<?php echo e(date('Y-m-d')); ?>"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <button type="submit" class="btn btn-primary w-full py-3 justify-center shadow-md cursor-pointer font-bold text-xs">
                                    💾 تسجيل الجلسة والمتابعة
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Sessions Timeline -->
                    <div class="lg:col-span-2">
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-6 flex items-center gap-1.5">
                                <span>📅</span> الخط الزمني لزيارات وجلسات التقويم
                            </h3>
                            <?php if($sessions->isNotEmpty()): ?>
                                <div class="relative border-r-2 border-blue-100 mr-3 space-y-6 pb-4">
                                    <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="relative pr-6">
                                            <!-- Bullet point -->
                                            <div class="absolute -right-[7px] top-1.5 w-3.5 h-3.5 rounded-full bg-blue-500 border-2 border-white ring-4 ring-blue-50 shadow-xs"></div>
                                            
                                            <!-- Card container -->
                                            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 hover:shadow-xs transition-shadow">
                                                <div class="flex justify-between items-start gap-4">
                                                    <div>
                                                        <span class="inline-block px-2.5 py-0.5 bg-blue-100/60 text-blue-800 text-[10px] font-extrabold rounded-md shadow-3xs">
                                                            زيارة متابعة رقم #<?php echo e($session->session_number); ?>

                                                        </span>
                                                        <span class="text-xs text-gray-400 font-bold mr-2" dir="ltr">
                                                            📅 <?php echo e($session->session_date->format('Y-m-d')); ?>

                                                        </span>
                                                    </div>
                                                    
                                                    <form action="<?php echo e(route('ortho.sessions.destroy', [$case, $session])); ?>" method="POST"
                                                        onsubmit="return confirm('هل أنت متأكد من حذف سجل هذه الجلسة؟')">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 cursor-pointer font-bold" title="حذف الجلسة">
                                                            🗑️ حذف
                                                        </button>
                                                    </form>
                                                </div>

                                                <!-- Modifications -->
                                                <?php if($session->adjustments_made): ?>
                                                    <div class="mt-3">
                                                        <span class="text-xs font-bold text-gray-500 block">الإجراءات والتعديلات:</span>
                                                        <p class="text-xs text-gray-800 mt-1 leading-relaxed whitespace-pre-line bg-white border border-gray-100/50 p-2.5 rounded-lg">
                                                            <?php echo e($session->adjustments_made); ?>

                                                        </p>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Notes -->
                                                <?php if($session->doctor_notes): ?>
                                                    <div class="mt-2.5">
                                                        <span class="text-xs font-bold text-gray-500 block">ملاحظات الدكتور:</span>
                                                        <p class="text-xs text-gray-600 mt-0.5 italic leading-relaxed">
                                                            "<?php echo e($session->doctor_notes); ?>"
                                                        </p>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Next Appointment Date -->
                                                <?php if($session->next_appointment_date): ?>
                                                    <div class="mt-3 pt-2.5 border-t border-gray-200/50 flex items-center justify-between text-[11px]">
                                                        <span class="font-bold text-indigo-600">🔔 الزيارة القادمة المجدولة:</span>
                                                        <span class="font-extrabold text-indigo-700 bg-indigo-50 border border-indigo-100/60 px-2 py-0.5 rounded shadow-3xs" dir="ltr">
                                                            <?php echo e($session->next_appointment_date->format('Y-m-d')); ?>

                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-12 text-gray-400 text-xs italic">لا توجد جلسات متابعة مسجلة بعد. استخدم النموذج الجانبي لتسجيل أول جلسة!</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: FINANCIAL -->
            <div x-show="tab === 'financial'" x-transition class="space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Record payments & installments templates -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- Record Manual Payment Card -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>💵</span> تسجيل دفعة مالية جديدة
                            </h3>
                            <form action="<?php echo e(route('ortho.payments.store', $case)); ?>" method="POST" class="space-y-4">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label for="amount" class="block text-xs font-bold text-gray-700 mb-1.5">المبلغ المدفوع (ج.م) <span class="text-red-500">*</span></label>
                                    <input type="number" step="0.01" name="amount" id="amount" required min="1" max="<?php echo e($case->remaining_amount); ?>" placeholder="مثال: 1000"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <div>
                                    <label for="payment_date" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ الدفع <span class="text-red-500">*</span></label>
                                    <input type="date" name="payment_date" id="payment_date" value="<?php echo e(date('Y-m-d')); ?>" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <div>
                                    <label for="payment_method" class="block text-xs font-bold text-gray-700 mb-1.5">طريقة الدفع <span class="text-red-500">*</span></label>
                                    <select name="payment_method" id="payment_method" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                        <option value="cash">نقداً</option>
                                        <option value="card">بطاقة ائتمان / فيزا</option>
                                        <option value="bank_transfer">تحويل بنكي / محفظة إلكترونية</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="payment_notes" class="block text-xs font-bold text-gray-700 mb-1.5">ملاحظات الدفعة</label>
                                    <input type="text" name="notes" id="payment_notes" placeholder="قسط شهر كذا، دفعة إضافية..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <button type="submit" class="btn btn-primary w-full py-3 justify-center shadow-md cursor-pointer font-bold text-xs">
                                    💾 تسجيل السداد والمبلغ
                                </button>
                            </form>
                        </div>

                        <!-- Auto Installments generator Card -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>📅</span> جدولة وتوليد الأقساط تلقائياً
                            </h3>
                            <p class="text-xs text-gray-500 mb-4 leading-relaxed">
                                سيقوم النظام بحذف أي أقساط معلقة (غير مسددة) وتوليد جدول أقساط جديدة بقيمة متساوية على مدى الشهور المتبقية.
                            </p>
                            <form action="<?php echo e(route('ortho.cases.generate-installments', $case)); ?>" method="POST" class="space-y-4">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label for="installment_amount" class="block text-xs font-bold text-gray-700 mb-1.5">قيمة القسط الشهري الواحد (ج.م) <span class="text-red-500">*</span></label>
                                    <input type="number" name="installment_amount" id="installment_amount" required min="1" placeholder="مثال: 500"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <div>
                                    <label for="installment_start" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ استحقاق أول قسط <span class="text-red-500">*</span></label>
                                    <input type="date" name="start_date" id="installment_start" value="<?php echo e(date('Y-m-d')); ?>" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <button type="submit" class="btn btn-secondary w-full py-3 justify-center border-indigo-200 text-indigo-700 hover:bg-indigo-50 cursor-pointer font-bold text-xs"
                                    onsubmit="return confirm('سيتم إعادة جدولة الأقساط غير المسددة، هل تود المتابعة؟')">
                                    ⚙️ توليد جدول الأقساط
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Right: Payments and pending list -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Pending Installments list -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>⏳</span> الأقساط المجدولة والمعلقة
                            </h3>
                            <?php
                                $pendingPayments = $payments->where('status', 'pending');
                            ?>
                            <?php if($pendingPayments->isNotEmpty()): ?>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-right border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 font-bold">
                                                <th class="p-3">رقم القسط</th>
                                                <th class="p-3">تاريخ الاستحقاق</th>
                                                <th class="p-3">المبلغ</th>
                                                <th class="p-3">الملاحظات</th>
                                                <th class="p-3 text-center">الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <?php $__currentLoopData = $pendingPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $isOverdue = $pay->due_date && $pay->due_date->isPast();
                                                ?>
                                                <tr class="<?php echo e($isOverdue ? 'bg-red-50/20' : ''); ?> hover:bg-gray-55/30 transition-colors">
                                                    <td class="p-3 font-bold text-gray-800">قسط #<?php echo e($index + 1); ?></td>
                                                    <td class="p-3 font-semibold <?php echo e($isOverdue ? 'text-red-600' : 'text-gray-600'); ?>" dir="ltr">
                                                        <?php echo e($pay->due_date?->format('Y-m-d')); ?>

                                                        <?php if($isOverdue): ?> <span class="text-[9px] bg-red-100 text-red-800 px-1 py-0.5 rounded font-extrabold mr-1">متأخر</span> <?php endif; ?>
                                                    </td>
                                                    <td class="p-3 font-bold text-gray-900"><?php echo e(number_format($pay->amount, 2)); ?> ج.م</td>
                                                    <td class="p-3 text-gray-500 italic"><?php echo e($pay->notes); ?></td>
                                                    <td class="p-3 text-center">
                                                        <div class="flex items-center justify-center gap-1.5">
                                                            <form action="<?php echo e(route('ortho.payments.pay', [$case, $pay])); ?>" method="POST">
                                                                <?php echo csrf_field(); ?>
                                                                <input type="hidden" name="payment_date" value="<?php echo e(date('Y-m-d')); ?>">
                                                                <input type="hidden" name="payment_method" value="cash">
                                                                <button type="submit" class="btn btn-primary text-[10px] font-extrabold py-1 px-2.5 bg-emerald-600 hover:bg-emerald-500 border-emerald-600 shadow-2xs cursor-pointer">
                                                                    💵 تحصيل كاش
                                                                </button>
                                                            </form>
                                                            <form action="<?php echo e(route('ortho.payments.destroy', [$case, $pay])); ?>" method="POST"
                                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا القسط؟')">
                                                                <?php echo csrf_field(); ?>
                                                                <?php echo method_field('DELETE'); ?>
                                                                <button type="submit" class="text-gray-400 hover:text-red-600 p-1 cursor-pointer" title="حذف القسط">
                                                                    🗑️
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-center py-6 text-gray-400 text-xs italic">لا توجد أقساط معلقة مجدولة حالياً.</p>
                            <?php endif; ?>
                        </div>

                        <!-- Paid Payments history -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>🟢</span> تاريخ الدفعات المقبوضة والمسددة
                            </h3>
                            <?php
                                $paidPayments = $payments->where('status', 'paid');
                            ?>
                            <?php if($paidPayments->isNotEmpty()): ?>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-right border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 font-bold">
                                                <th class="p-3">تاريخ الدفع</th>
                                                <th class="p-3">المبلغ</th>
                                                <th class="p-3">طريقة الدفع</th>
                                                <th class="p-3">البيان / ملاحظات</th>
                                                <th class="p-3 text-center">حذف</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <?php $__currentLoopData = $paidPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr class="hover:bg-gray-50/50 transition-colors">
                                                    <td class="p-3 font-semibold text-gray-750" dir="ltr"><?php echo e($pay->payment_date?->format('Y-m-d')); ?></td>
                                                    <td class="p-3 font-bold text-emerald-600"><?php echo e(number_format($pay->amount, 2)); ?> ج.م</td>
                                                    <td class="p-3 font-medium text-gray-700"><?php echo e($pay->method_label); ?></td>
                                                    <td class="p-3 text-gray-600"><?php echo e($pay->notes ?: 'سداد قسط'); ?></td>
                                                    <td class="p-3 text-center">
                                                        <form action="<?php echo e(route('ortho.payments.destroy', [$case, $pay])); ?>" method="POST"
                                                            onsubmit="return confirm('تنبيه: سيؤدي حذف الدفعة إلى إنقاص إجمالي المبلغ المدفوع للحالة، هل أنت متأكد؟')">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('DELETE'); ?>
                                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold cursor-pointer" title="حذف الدفعة">
                                                                🗑️
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-center py-6 text-gray-400 text-xs italic">لا توجد أي دفعات مستلمة مسجلة بعد.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: GALLERY -->
            <div x-show="tab === 'gallery'" x-transition class="space-y-6">
                <!-- Upload form & image slider widget -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Upload Form -->
                    <div class="lg:col-span-1">
                        <div class="card sticky top-6">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>📤</span> رفع صورة جديدة للملف
                            </h3>
                            <form action="<?php echo e(route('ortho.photos.store', $case)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label for="photo" class="block text-xs font-bold text-gray-700 mb-1.5">اختر ملف الصورة <span class="text-red-500">*</span></label>
                                    <input type="file" name="photo" id="photo" required accept="image/*"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <div>
                                    <label for="photo_type" class="block text-xs font-bold text-gray-700 mb-1.5">تصنيف الصورة / موضعها <span class="text-red-500">*</span></label>
                                    <select name="photo_type" id="photo_type" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                        <option value="progress">صورة متابعة مرحلية (Progress)</option>
                                        <option value="before">قبل العلاج (Before)</option>
                                        <option value="after">بعد العلاج (After)</option>
                                        <option value="xray">صورة أشعة (X-Ray)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="taken_at" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ التقاط الصورة <span class="text-red-500">*</span></label>
                                    <input type="date" name="taken_at" id="taken_at" value="<?php echo e(date('Y-m-d')); ?>" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <div>
                                    <label for="description" class="block text-xs font-bold text-gray-700 mb-1.5">وصف أو تعليق طبي</label>
                                    <input type="text" name="description" id="description" placeholder="مثال: إطباق الأسنان الجانبي بعد 6 أشهر..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <button type="submit" class="btn btn-primary w-full py-3 justify-center shadow-md cursor-pointer font-bold text-xs">
                                    📤 رفع الصورة وحفظها
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Gallery List & slider comparison -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Before & After Comparison Interactive Slider -->
                        <?php
                            $beforePhoto = $photos->where('photo_type', 'before')->first();
                            $afterPhoto = $photos->where('photo_type', 'after')->first();
                        ?>
                        <?php if($beforePhoto && $afterPhoto): ?>
                            <div class="card">
                                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-1.5">
                                    <span>✨</span> مقارنة تفاعلية لحالة المريض (قبل / بعد)
                                </h3>
                                
                                <div x-data="{ sliderVal: 50 }" class="relative overflow-hidden rounded-2xl border border-gray-200 w-full max-w-lg mx-auto bg-gray-100 select-none shadow-sm" style="aspect-ratio: 4/3;">
                                    <!-- Before Image (Base background) -->
                                    <img src="<?php echo e($beforePhoto->photo_url); ?>" class="absolute inset-0 w-full h-full object-cover pointer-events-none">
                                    <div class="absolute right-4 bottom-4 bg-red-600/80 text-white font-bold text-[10px] px-2 py-0.5 rounded shadow-sm z-10">قبل العلاج</div>

                                    <!-- After Image (Overlay, width dynamically set by sliderVal) -->
                                    <div class="absolute inset-0 h-full overflow-hidden" :style="'width: ' + sliderVal + '%'">
                                        <img src="<?php echo e($afterPhoto->photo_url); ?>" class="absolute inset-0 w-full h-full object-cover pointer-events-none" style="max-width: none; width: 100%; height: 100%;">
                                        <div class="absolute left-4 bottom-4 bg-emerald-600/80 text-white font-bold text-[10px] px-2 py-0.5 rounded shadow-sm z-10">بعد العلاج</div>
                                    </div>

                                    <!-- Slider Bar control overlay -->
                                    <div class="absolute top-0 bottom-0 w-1 bg-white cursor-ew-resize flex items-center justify-center z-20 shadow-lg" :style="'left: ' + sliderVal + '%'">
                                        <div class="w-8 h-8 rounded-full bg-white border border-gray-200 shadow-md flex items-center justify-center text-xs font-black text-gray-600 select-none">↔</div>
                                    </div>

                                    <!-- Invisible HTML Range Input covering the whole container -->
                                    <input type="range" min="0" max="100" x-model="sliderVal" 
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-30 m-0 p-0">
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Main visual categorized grid -->
                        <div class="card" x-data="{ galleryTab: 'all' }">
                            <div class="flex justify-between items-center border-b pb-3 mb-4">
                                <h3 class="font-bold text-gray-900 flex items-center gap-1.5">
                                    <span>🖼️</span> أرشيف صور الأشعة ومراحل العلاج
                                </h3>
                                
                                <div class="flex gap-1 bg-gray-100 p-1 rounded-lg text-[10px] font-bold">
                                    <button @click="galleryTab = 'all'" :class="galleryTab === 'all' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">الكل</button>
                                    <button @click="galleryTab = 'before'" :class="galleryTab === 'before' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">قبل</button>
                                    <button @click="galleryTab = 'after'" :class="galleryTab === 'after' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">بعد</button>
                                    <button @click="galleryTab = 'progress'" :class="galleryTab === 'progress' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">متابعة</button>
                                    <button @click="galleryTab = 'xray'" :class="galleryTab === 'xray' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">أشعة</button>
                                </div>
                            </div>

                            <?php if($photos->isNotEmpty()): ?>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                    <?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div x-show="galleryTab === 'all' || galleryTab === '<?php echo e($photo->photo_type); ?>'" x-transition 
                                            class="group relative bg-gray-50 border border-gray-100 rounded-xl overflow-hidden shadow-2xs hover:shadow-md transition-all">
                                            <!-- Image -->
                                            <div class="aspect-square w-full overflow-hidden bg-gray-100">
                                                <a href="<?php echo e($photo->photo_url); ?>" target="_blank">
                                                    <img src="<?php echo e($photo->photo_url); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                </a>
                                            </div>

                                            <!-- Badge on image -->
                                            <?php
                                                $badgeClass = match($photo->photo_type) {
                                                    'before' => 'bg-red-100 text-red-800 border-red-200',
                                                    'after' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                    'progress' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                    'xray' => 'bg-purple-100 text-purple-800 border-purple-200',
                                                    default => 'bg-gray-100 text-gray-800 border-gray-200',
                                                };
                                            ?>
                                            <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded-md text-[9px] font-extrabold border <?php echo e($badgeClass); ?> shadow-3xs">
                                                <?php echo e($photo->type_label); ?>

                                            </span>

                                            <!-- Delete icon overlay -->
                                            <form action="<?php echo e(route('ortho.photos.destroy', [$case, $photo])); ?>" method="POST"
                                                class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 transition-opacity"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذه الصورة نهائياً؟')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="w-6 h-6 rounded-lg bg-white/95 border border-red-200 text-red-500 flex items-center justify-center text-xs shadow-md cursor-pointer hover:bg-red-50" title="حذف الصورة">
                                                    🗑️
                                                </button>
                                            </form>

                                            <!-- Metadata Footer -->
                                            <div class="p-2.5 bg-white border-t border-gray-100">
                                                <p class="text-[10px] font-bold text-gray-800 truncate" title="<?php echo e($photo->description); ?>"><?php echo e($photo->description ?: 'بدون وصف'); ?></p>
                                                <span class="text-[9px] text-gray-400 font-bold block mt-0.5" dir="ltr">📅 <?php echo e($photo->taken_at->format('Y-m-d')); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-12 text-gray-400 text-xs italic">لا توجد صور أو أشعة مرفوعة بعد. استخدم النموذج الجانبي لرفع أول ملف!</div>
                            <?php endif; ?>
                        </div>
                    </div>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/orthodontics/cases/show.blade.php ENDPATH**/ ?>