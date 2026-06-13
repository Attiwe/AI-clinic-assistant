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
     <?php $__env->slot('title', null, []); ?> تقرير الجلسة رقم <?php echo e($session->session_number); ?> — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> تقرير الجلسة رقم #<?php echo e($session->session_number); ?> <?php $__env->endSlot(); ?>

    
    <div class="mb-6 bg-white rounded-3xl border border-gray-100 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-lg shadow-sm animate-pulse shrink-0">
                    📋
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                        تقرير الجلسة رقم #<?php echo e($session->session_number); ?>

                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">مكتملة</span>
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5"><?php echo e($patient->name); ?> · <?php echo e($session->session_date->format('d M Y')); ?></p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <a href="<?php echo e(route('physio.sessions.index', $patient)); ?>"
                    class="btn btn-secondary text-xs font-bold border border-gray-200 shadow-xs hover:bg-gray-50 w-full sm:w-auto justify-center">
                    ← سجل الجلسات
                </a>
                <a href="<?php echo e(route('physio.sessions.edit', [$patient, $session])); ?>"
                    class="btn btn-primary text-xs font-bold py-2.5 px-4 rounded-lg shadow-xs flex items-center justify-center gap-1.5 cursor-pointer w-full sm:w-auto font-sans">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    تعديل الجلسة
                </a>
                <form action="<?php echo e(route('physio.sessions.destroy', [$patient, $session])); ?>" method="POST"
                    class="w-full sm:w-auto">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="button"
                        onclick="openDeleteModal(this.closest('form'), 'حذف جلسة العلاج الطبيعي', 'هل أنت متأكد من حذف الجلسة رقم <?php echo e($session->session_number); ?> للمريض «<?php echo e($patient->name); ?>»؟ سيتم مسح كافة سجلات المتابعة والتمارين الخاصة بهذه الجلسة نهائياً.')"
                        class="btn btn-danger btn-sm py-2.5 px-4 font-bold text-xs rounded-lg cursor-pointer shadow-xs w-full justify-center">
                        حذف الجلسة
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-2 space-y-6">

                
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden relative">
                    
                    <div class="absolute inset-0 opacity-2 pointer-events-none"
                        style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 15px 15px;">
                    </div>

                    <div
                        class="bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-5 flex items-center justify-between text-white relative z-10">
                        <h3 class="font-bold flex items-center gap-2 text-sm">
                            <span class="p-1 bg-white/20 rounded-lg">🩺</span>
                            ملخص التقرير السريري
                        </h3>
                        <span class="text-[9px] font-black bg-white/10 px-2 py-0.5 rounded border border-white/10">سجل
                            التشخيص</span>
                    </div>

                    <div class="p-6 space-y-6 relative z-10">

                        
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2.5">مؤشر
                                الألم المسجل في الجلسة (VAS Index)</span>
                            <div class="bg-gray-55/60 rounded-2xl p-4 border border-gray-150">
                                <?php if($session->pain_scale !== null): ?>
                                    <?php
                                        $pct = $session->pain_scale * 10;
                                        $colors = [
                                            'text' => $session->pain_scale <= 3 ? 'text-emerald-655 font-bold' : ($session->pain_scale <= 6 ? 'text-amber-600' : 'text-rose-600'),
                                            'bg' => $session->pain_scale <= 3 ? 'bg-emerald-50 border-emerald-200' : ($session->pain_scale <= 6 ? 'bg-amber-50 border-amber-200' : 'bg-rose-50 border-rose-250'),
                                            'label' => $session->pain_scale === 0 ? 'لا ألم (سليم)' : ($session->pain_scale <= 2 ? 'خفيف' : ($session->pain_scale <= 4 ? 'معتدل' : ($session->pain_scale <= 6 ? 'شديد' : ($session->pain_scale <= 8 ? 'قوي جداً' : 'حاد للغاية')))),
                                            'emoji' => $session->pain_scale === 0 ? '😊' : ($session->pain_scale <= 2 ? '🙂' : ($session->pain_scale <= 4 ? '😐' : ($session->pain_scale <= 6 ? '🙁' : ($session->pain_scale <= 8 ? '😰' : '😫')))),
                                        ];
                                    ?>
                                    <div class="flex items-center gap-4">
                                        <span class="text-xs font-bold text-emerald-600 whitespace-nowrap">لا ألم 😊</span>
                                        <div class="flex-1 h-3 rounded-full relative bg-gray-250/80 overflow-hidden">
                                            <div class="h-full rounded-full bg-gradient-to-l from-emerald-500 via-amber-400 to-rose-500"
                                                style="width: 100%"></div>
                                            
                                            <div class="absolute top-0 w-3 h-3 bg-white border-2 border-slate-700 rounded-full -translate-x-1/2"
                                                style="left: <?php echo e(100 - $pct); ?>%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-rose-600 whitespace-nowrap">😫 حاد</span>

                                        <div
                                            class="w-20 h-16 rounded-2xl flex flex-col items-center justify-center font-bold border-2 transition-all shadow-xs bg-white <?php echo e($colors['bg']); ?>">
                                            <span class="text-xl leading-none"><?php echo e($colors['emoji']); ?></span>
                                            <div dir="ltr" class="flex items-baseline gap-0.5 mt-0.5 justify-center">
                                                <span
                                                    class="text-lg font-black <?php echo e($colors['text']); ?>"><?php echo e($session->pain_scale); ?></span>
                                                <span class="text-[8px] font-bold text-gray-400">/10</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-2.5">
                                        <span
                                            class="text-xs font-bold px-3 py-1 bg-white border border-gray-150 rounded-full shadow-2xs <?php echo e($colors['text']); ?>">
                                            تقييم الحالة: <?php echo e($colors['label']); ?>

                                        </span>
                                    </div>
                                <?php else: ?>
                                    <p class="text-sm text-gray-400 italic text-center py-2">لم يتم تسجيل مستوى الألم في هذه
                                        الجلسة.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span
                                    class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">استجابة
                                    وتقدم الحالة في هذه الجلسة</span>
                                <div
                                    class="bg-gray-50 rounded-2xl p-4 border border-gray-150 text-sm text-gray-800 min-h-[5rem] whitespace-pre-line leading-relaxed">
                                    <?php echo e($session->patient_progress ?: 'لا يوجد تقدم تفصيلي مسجل.'); ?>

                                </div>
                            </div>
                            <div>
                                <span
                                    class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">الأهداف
                                    الحركية المحددة</span>
                                <div
                                    class="bg-gray-50 rounded-2xl p-4 border border-gray-150 text-sm text-gray-800 min-h-[5rem] whitespace-pre-line leading-relaxed">
                                    <?php echo e($session->goals ?: 'لم تحدد أهداف مستقبلية للجلسة.'); ?>

                                </div>
                            </div>
                        </div>

                        
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">ملاحظات
                                سريرية إضافية</span>
                            <div
                                class="bg-gray-50 rounded-2xl p-4 border border-gray-150 text-sm text-gray-800 min-h-[4rem] whitespace-pre-line leading-relaxed">
                                <?php echo e($session->notes ?: 'لا توجد ملاحظات إضافية.'); ?>

                            </div>
                        </div>

                    </div>
                </div>

                
                <?php if($allSessions->count() > 1): ?>
                    <div
                        class="relative overflow-hidden bg-slate-900 border border-slate-800 rounded-3xl shadow-lg p-6 text-white">
                        
                        <div class="absolute inset-0 opacity-15 pointer-events-none"
                            style="background-image: linear-gradient(to right, #334155 1px, transparent 1px), linear-gradient(to bottom, #334155 1px, transparent 1px); background-size: 20px 20px;">
                        </div>

                        <div class="flex items-center justify-between mb-6 relative z-10">
                            <h3 class="font-bold text-sm text-slate-100 flex items-center gap-2">
                                <span class="relative flex h-2 w-2">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </span>
                                منحنى تتبع مستوى الألم عبر كافة الجلسات
                            </h3>
                            <span
                                class="text-[9px] font-black text-slate-400 bg-slate-800/80 px-2.5 py-1 rounded-md border border-slate-700">مراقبة
                                حية</span>
                        </div>

                        <div class="flex items-end gap-2 h-32 px-2 relative z-10">
                            <?php $__currentLoopData = $allSessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $pct = $s->pain_scale !== null ? ($s->pain_scale / 10 * 100) : 0;
                                    $isActive = $s->session_number === $session->session_number;
                                    $col = $s->pain_scale <= 3 ? 'from-emerald-400 to-teal-500 shadow-emerald-500/20 shadow-md'
                                        : ($s->pain_scale <= 6 ? 'from-amber-400 to-amber-500 shadow-amber-500/20 shadow-md'
                                            : 'from-rose-500 to-red-600 shadow-rose-500/30 shadow-md');
                                ?>
                                <div class="flex flex-col items-center flex-1 group cursor-default">
                                    <div class="relative w-full">
                                        <span
                                            class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-emerald-400 font-black <?php echo e($isActive ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'); ?> transition-opacity bg-slate-950 px-1.5 py-0.5 rounded border border-slate-800 whitespace-nowrap shadow-xl">
                                            <?php echo e($s->pain_scale ?? '—'); ?> / 10
                                        </span>
                                    </div>
                                    <div class="w-full rounded-t-lg bg-gradient-to-t <?php echo e($col); ?> transition-all <?php echo e($isActive ? 'brightness-125 ring-2 ring-emerald-400 ring-offset-2 ring-offset-slate-900 shadow-lg shadow-emerald-400/35' : 'group-hover:brightness-110'); ?>"
                                        style="height: <?php echo e(max($pct, 6)); ?>%"
                                        title="جلسة <?php echo e($s->session_number); ?>: <?php echo e($s->pain_scale ?? '—'); ?>/10">
                                    </div>
                                    <span
                                        class="text-[9px] <?php echo e($isActive ? 'text-emerald-400 font-extrabold' : 'text-slate-400 group-hover:text-white'); ?> mt-2 font-bold">جـ
                                        <?php echo e($s->session_number); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div
                            class="flex justify-between text-[10px] text-slate-400 mt-3 px-2 border-t border-slate-800/80 pt-2.5 relative z-10">
                            <span>البداية (الجلسة الأولى)</span>
                            <span class="text-[9px] text-slate-500">الجلسة المعروضة حالياً مُميّزة بإطار متوهج نشط</span>
                            <span>الحالي (آخر جلسة)</span>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            
            <div class="lg:col-span-1 space-y-6">

                
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div
                        class="bg-gradient-to-r from-teal-600 to-cyan-600 px-6 py-5 flex items-center justify-between text-white">
                        <h3 class="font-bold flex items-center gap-2 text-sm">
                            <span class="p-1 bg-white/20 rounded-lg">⚡</span>
                            التكنيكات المتبعة
                        </h3>
                        <span
                            class="text-[9px] font-black bg-white/10 px-2 py-0.5 rounded border border-white/10">البروتوكول</span>
                    </div>
                    <div class="p-6">
                        <?php if($session->techniques_used && count($session->techniques_used) > 0): ?>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $session->techniques_used; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        class="inline-flex items-center bg-teal-50 text-teal-700 border border-teal-200/80 px-3 py-1.5 rounded-full text-xs font-bold shadow-2xs">
                                        <?php echo e($tech); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <p class="text-xs text-gray-450 italic text-center py-4">لم تسجل تكنيكات مستخدمة في هذه الجلسة.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div
                        class="bg-gradient-to-r from-cyan-600 to-sky-600 px-6 py-5 flex items-center justify-between text-white">
                        <h3 class="font-bold flex items-center gap-2 text-sm">
                            <span class="p-1 bg-white/20 rounded-lg">🏃</span>
                            التمارين الرياضية المنزلية
                        </h3>
                        <span
                            class="text-[9px] font-black bg-white/10 px-2 py-0.5 rounded border border-white/10">الوصفة
                            الحركية</span>
                    </div>
                    <div class="p-6">
                        <?php if($session->exercises_prescribed && count($session->exercises_prescribed) > 0): ?>
                            <div class="space-y-3">
                                <?php $__currentLoopData = $session->exercises_prescribed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $ex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div
                                        class="flex items-center gap-3 bg-slate-50/70 border border-slate-100/50 rounded-2xl px-4 py-3 shadow-2xs hover:shadow-xs transition-all">
                                        <div
                                            class="w-7 h-7 rounded-xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-xs font-black shrink-0">
                                            <?php echo e($index + 1); ?>

                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800 text-xs"><?php echo e($ex['name']); ?></div>
                                            <div class="text-[10px] text-gray-400 mt-0.5 font-semibold">
                                                <?php echo e(($ex['reps'] ?? '—')); ?> تكرار × <?php echo e(($ex['sets'] ?? '1')); ?> مجموعة
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <p class="text-xs text-gray-450 italic text-center py-4">لم توصف تمارين حركية في هذه الجلسة.</p>
                        <?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/physio/sessions/show.blade.php ENDPATH**/ ?>