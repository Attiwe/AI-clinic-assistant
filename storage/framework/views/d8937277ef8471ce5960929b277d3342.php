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
     <?php $__env->slot('title', null, []); ?> زيارات ومتابعة التغذية — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-lime-500 to-emerald-600 flex items-center justify-center text-white text-lg shadow-sm">
                    🥗
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        سجل التغذية العلاجية والوزن
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-lime-50 text-emerald-700 border border-lime-200">تنسيق الجسم والدايت</span>
                    </h2>
                    <p class="text-xs text-gray-500"><?php echo e($patient->name); ?> · <?php echo e($sessions->count()); ?> زيارة مسجلة</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="<?php echo e(route('patients.show', $patient)); ?>" class="btn btn-secondary text-xs font-bold border border-gray-200 shadow-xs hover:bg-gray-50">← ملف المريض</a>
                <a href="<?php echo e(route('nutrition.sessions.create', $patient)); ?>"
                   class="btn btn-primary text-xs font-bold flex items-center gap-1.5 shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    تسجيل زيارة جديدة
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <?php if($sessions->isEmpty()): ?>
        <div class="relative overflow-hidden bg-white rounded-3xl border border-gray-100 shadow-sm text-center py-20">
            <div class="absolute inset-0 opacity-2 pointer-events-none" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 15px 15px;"></div>
            <div class="w-20 h-20 bg-lime-50 rounded-3xl flex items-center justify-center mx-auto mb-5 text-4xl shadow-inner animate-bounce">🥗</div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">لا توجد زيارات تغذية مسجلة بعد</h3>
            <p class="text-sm text-gray-500 mb-6">ابدأ بتسجيل الزيارة الأولى لمتابعة وزن المريض وكتلة جسمه وتصميم الأنظمة الغذائية</p>
            <a href="<?php echo e(route('nutrition.sessions.create', $patient)); ?>" class="btn btn-primary font-bold">
                + تسجيل الزيارة الأولى للمريض
            </a>
        </div>
    <?php else: ?>
        
        <?php
            $totalSessions = $sessions->count();
            $sessionsWithWeight = $sessions->whereNotNull('weight')->sortBy('session_number');
            $firstWeight = $sessionsWithWeight->first()?->weight;
            $lastWeight = $sessionsWithWeight->last()?->weight;
            $weightChange = ($firstWeight !== null && $lastWeight !== null) ? ($lastWeight - $firstWeight) : null;
            $currentBmi = $sessionsWithWeight->last()?->bmi;
            $currentBmiStatus = $sessionsWithWeight->last()?->bmi_status;
            $currentBmiColor = $sessionsWithWeight->last()?->bmi_color;
        ?>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-lime-200">
                <div class="text-3xl font-black text-gray-800"><?php echo e($totalSessions); ?></div>
                <div class="text-[10px] text-gray-400 mt-1 font-bold">إجمالي الزيارات</div>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-lime-200">
                <div class="text-3xl font-black text-emerald-600">
                    <?php echo e($lastWeight !== null ? $lastWeight . ' كجم' : '—'); ?>

                </div>
                <div class="text-[10px] text-gray-400 mt-1 font-bold">الوزن الحالي</div>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-lime-200">
                <div class="text-3xl font-black <?php echo e($currentBmiColor); ?>">
                    <?php echo e($currentBmi !== null ? number_format($currentBmi, 1) : '—'); ?>

                </div>
                <div class="text-[10px] text-gray-450 mt-1 font-bold"><?php echo e($currentBmiStatus ?? 'مؤشر كتلة الجسم'); ?></div>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-lime-200 flex flex-col justify-center">
                <?php if($weightChange !== null): ?>
                    <div class="text-3xl font-black <?php echo e($weightChange < 0 ? 'text-emerald-600' : ($weightChange > 0 ? 'text-orange-500' : 'text-slate-500')); ?>">
                        <?php echo e($weightChange > 0 ? '+' : ''); ?><?php echo e(number_format($weightChange, 1)); ?> كجم
                    </div>
                    <div class="text-[10px] font-bold mt-1 <?php echo e($weightChange < 0 ? 'text-emerald-500' : ($weightChange > 0 ? 'text-orange-400' : 'text-slate-400')); ?>">
                        <?php echo e($weightChange < 0 ? 'فقدان وزن (تحسن)' : ($weightChange > 0 ? 'زيادة وزن' : 'ثبات الوزن')); ?>

                    </div>
                <?php else: ?>
                    <div class="text-3xl font-black text-slate-300">—</div>
                    <div class="text-[10px] text-gray-400 mt-1 font-bold">تغير الوزن</div>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if($sessionsWithWeight->count() > 1): ?>
            <?php
                $maxWeight = $sessionsWithWeight->max('weight') ?: 100;
                $minWeight = $sessionsWithWeight->min('weight') ?: 0;
                $weightSpan = $maxWeight - $minWeight ?: 1;
            ?>
            <div class="relative overflow-hidden bg-slate-900 border border-slate-800 rounded-3xl shadow-lg p-6 mb-6 text-white">
                <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: linear-gradient(to right, #334155 1px, transparent 1px), linear-gradient(to bottom, #334155 1px, transparent 1px); background-size: 20px 20px;"></div>
                
                <div class="flex items-center justify-between mb-6 relative z-10">
                    <h3 class="font-bold text-sm text-slate-100 flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-lime-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-lime-500"></span>
                        </span>
                        منحنى تطور الوزن وتقلباته (كجم)
                    </h3>
                    <span class="text-[9px] font-black text-slate-400 bg-slate-800/80 px-2.5 py-1 rounded-md border border-slate-700">مراقبة حية</span>
                </div>
                
                <div class="flex items-end gap-2 h-36 px-2 relative z-10">
                    <?php $__currentLoopData = $sessionsWithWeight; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // Calculate percentage height so that the minimum weight starts a bit above the bottom
                            $pct = $weightSpan > 0 ? (($s->weight - $minWeight) / $weightSpan * 60) + 30 : 50;
                        ?>
                        <div class="flex flex-col items-center flex-1 group cursor-default">
                            <div class="relative w-full">
                                <span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-lime-400 font-black opacity-0 group-hover:opacity-100 transition-opacity bg-slate-950 px-1.5 py-0.5 rounded border border-slate-800 whitespace-nowrap shadow-xl">
                                    <?php echo e($s->weight); ?> كجم
                                </span>
                            </div>
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-lime-500 to-emerald-400 shadow-lime-500/20 shadow-md transition-all group-hover:brightness-110"
                                 style="height: <?php echo e($pct); ?>%"
                                 title="زيارة <?php echo e($s->session_number); ?>: <?php echo e($s->weight); ?> كجم">
                            </div>
                            <span class="text-[9px] text-slate-400 group-hover:text-white mt-2 font-bold">زيارة <?php echo e($s->session_number); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="flex justify-between text-[10px] text-slate-400 mt-3 px-2 border-t border-slate-800/80 pt-2.5 relative z-10">
                    <span>الزيارة الأولى (<?php echo e($sessionsWithWeight->first()->session_date->format('Y-m-d')); ?>)</span>
                    <span class="text-[9px] text-slate-500">مخطط الوزن التحليلي للمتابعة الغذائية</span>
                    <span>الزيارة الأخيرة (<?php echo e($sessionsWithWeight->last()->session_date->format('Y-m-d')); ?>)</span>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="space-y-3.5">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider px-1">جدول الزيارات وتقارير الدايت</div>
            <?php $__currentLoopData = $sessions->sortByDesc('session_number'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden group">
                    <div class="flex items-center justify-between px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-lime-50 text-emerald-800 flex flex-col items-center justify-center shrink-0 shadow-sm border border-lime-100">
                                <span class="text-[9px] font-black uppercase text-opacity-80">زيارة</span>
                                <span class="font-black text-sm leading-none mt-0.5">#<?php echo e($session->session_number); ?></span>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-sm group-hover:text-emerald-700 transition-colors">متابعة تغذية - زيارة رقم <?php echo e($session->session_number); ?></div>
                                <div class="text-[10px] text-gray-400 mt-1 font-semibold flex items-center gap-1.5">
                                    <span>📅 <?php echo e($session->session_date->format('d M Y')); ?></span>
                                    <?php if($session->doctor): ?>
                                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                        <span>👨‍⚕️ د. <?php echo e($session->doctor->name); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <?php if($session->weight): ?>
                                <div class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gray-50 border border-gray-100 shadow-2xs">
                                    الوزن: <?php echo e($session->weight); ?> كجم
                                </div>
                            <?php endif; ?>
                            <?php if($session->calories): ?>
                                <div class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50/50 text-amber-800 border border-amber-100/50 shadow-2xs">
                                    الهدف: <?php echo e($session->calories); ?> سعرة
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo e(route('nutrition.sessions.show', [$patient, $session])); ?>"
                               class="btn btn-secondary btn-sm text-[10px] font-bold rounded-lg border border-gray-200 hover:bg-lime-50 hover:text-emerald-700 hover:border-lime-200 transition-colors">
                                تقرير الزيارة والدايت ←
                            </a>
                        </div>
                    </div>

                    
                    <?php if($session->progress_notes || $session->goals): ?>
                        <div class="px-5 py-3.5 bg-gray-50/50 border-t border-gray-50 flex flex-col sm:flex-row gap-4 text-xs text-gray-600">
                            <?php if($session->progress_notes): ?>
                                <div class="flex-1">
                                    <span class="font-bold text-gray-800 block mb-0.5">التقدم والتطور:</span>
                                    <p class="line-clamp-2"><?php echo e($session->progress_notes); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if($session->goals): ?>
                                <div class="flex-1">
                                    <span class="font-bold text-gray-800 block mb-0.5">الهدف للزيارة القادمة:</span>
                                    <p class="line-clamp-2"><?php echo e($session->goals); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/nutrition/sessions/index.blade.php ENDPATH**/ ?>