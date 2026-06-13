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
     <?php $__env->slot('title', null, []); ?> جلسات العلاج الطبيعي — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> سجل جلسات العلاج الطبيعي <?php $__env->endSlot(); ?>

    
    <div class="mb-6 bg-white rounded-3xl border border-gray-100 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-lg shadow-sm animate-pulse shrink-0">
                    🏋️
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                        سجل جلسات العلاج الطبيعي
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">التعافي النشط</span>
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5"><?php echo e($patient->name); ?> · <?php echo e($sessions->count()); ?> جلسة علاجية مسجلة</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <a href="<?php echo e(route('patients.show', $patient)); ?>" class="btn btn-secondary text-xs font-bold border border-gray-200 shadow-xs hover:bg-gray-50 w-full sm:w-auto justify-center">← ملف المريض</a>
                <a href="<?php echo e(route('physio.sessions.create', $patient)); ?>"
                   class="btn btn-primary text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm w-full sm:w-auto">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    تسجيل جلسة جديدة
                </a>
            </div>
        </div>
    </div>

    <?php if($sessions->isEmpty()): ?>
        <div class="relative overflow-hidden bg-white rounded-3xl border border-gray-100 shadow-sm text-center py-20">
            <div class="absolute inset-0 opacity-2 pointer-events-none" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 15px 15px;"></div>
            <div class="w-20 h-20 bg-emerald-50 rounded-3xl flex items-center justify-center mx-auto mb-5 text-4xl shadow-inner animate-bounce">🏋️</div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">لا توجد جلسات علاجية مسجلة بعد</h3>
            <p class="text-sm text-gray-500 mb-6">ابدأ بتسجيل الجلسة الأولى للبدء في تتبع برنامج استرداد الحركة للمريض</p>
            <a href="<?php echo e(route('physio.sessions.create', $patient)); ?>" class="btn btn-primary font-bold">
                + تسجيل الجلسة الأولى للمريض
            </a>
        </div>
    <?php else: ?>
        
        <?php
            $totalSessions = $sessions->count();
            $avgPain = $sessions->whereNotNull('pain_scale')->avg('pain_scale');
            $lastPain = $sessions->last()?->pain_scale;
            $firstPain = $sessions->first()?->pain_scale;
            $improvement = ($firstPain !== null && $lastPain !== null) ? ($firstPain - $lastPain) : null;
        ?>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-emerald-200">
                <div class="text-3xl font-black text-gray-800"><?php echo e($totalSessions); ?></div>
                <div class="text-[10px] text-gray-400 mt-1 font-bold">إجمالي الجلسات</div>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-emerald-200">
                <div class="text-3xl font-black <?php echo e($avgPain <= 3 ? 'text-emerald-600' : ($avgPain <= 6 ? 'text-amber-500' : 'text-rose-600')); ?>">
                    <?php echo e($avgPain !== null ? number_format($avgPain, 1) : '—'); ?>

                </div>
                <div class="text-[10px] text-gray-400 mt-1 font-bold">متوسط شدة الألم</div>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-emerald-200">
                <div class="text-3xl font-black <?php echo e($lastPain <= 3 ? 'text-emerald-600' : ($lastPain <= 6 ? 'text-amber-500' : 'text-rose-600')); ?>">
                    <?php echo e($lastPain ?? '—'); ?>

                </div>
                <div class="text-[10px] text-gray-400 mt-1 font-bold">آخر قراءة للألم</div>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-150/80 shadow-xs p-4 text-center hover:shadow-md transition-all hover:border-emerald-200 flex flex-col justify-center">
                <?php if($improvement !== null): ?>
                    <div class="text-3xl font-black <?php echo e($improvement > 0 ? 'text-emerald-600' : ($improvement < 0 ? 'text-rose-500' : 'text-slate-500')); ?>">
                        <?php echo e($improvement > 0 ? '↓' : ($improvement < 0 ? '↑' : '→')); ?><?php echo e(abs($improvement)); ?>

                    </div>
                    <div class="text-[10px] font-bold mt-1 <?php echo e($improvement > 0 ? 'text-emerald-500' : ($improvement < 0 ? 'text-rose-400' : 'text-slate-400')); ?>">
                        <?php echo e($improvement > 0 ? 'تحسّن بصحة الحركة' : ($improvement < 0 ? 'تراجع الألم' : 'استقرار الحالة')); ?>

                    </div>
                <?php else: ?>
                    <div class="text-3xl font-black text-slate-300">—</div>
                    <div class="text-[10px] text-gray-400 mt-1 font-bold">معدل التعافي</div>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if($sessions->count() > 1): ?>
            <div class="relative overflow-hidden bg-slate-900 border border-slate-800 rounded-3xl shadow-lg p-6 mb-6 text-white">
                
                <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: linear-gradient(to right, #334155 1px, transparent 1px), linear-gradient(to bottom, #334155 1px, transparent 1px); background-size: 20px 20px;"></div>
                
                <div class="flex items-center justify-between mb-6 relative z-10">
                    <h3 class="font-bold text-sm text-slate-100 flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        مخطط بياني حركي: قياس تراجع مستوى الألم
                    </h3>
                    <span class="text-[9px] font-black text-slate-400 bg-slate-800/80 px-2.5 py-1 rounded-md border border-slate-700">مراقبة حية</span>
                </div>
                
                <div class="flex items-end gap-2 h-36 px-2 relative z-10">
                    <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pct = $session->pain_scale !== null ? ($session->pain_scale / 10 * 100) : 0;
                            // Neon colors for clinical monitoring
                            $col = $session->pain_scale <= 3 ? 'from-emerald-400 to-teal-500 shadow-emerald-500/20 shadow-md'
                                 : ($session->pain_scale <= 6 ? 'from-amber-400 to-amber-500 shadow-amber-500/20 shadow-md'
                                 : 'from-rose-500 to-red-600 shadow-rose-500/30 shadow-md');
                        ?>
                        <div class="flex flex-col items-center flex-1 group cursor-default">
                            <div class="relative w-full">
                                <span class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-emerald-400 font-black opacity-0 group-hover:opacity-100 transition-opacity bg-slate-950 px-1.5 py-0.5 rounded border border-slate-800 whitespace-nowrap shadow-xl">
                                    <?php echo e($session->pain_scale ?? '—'); ?> / 10
                                </span>
                            </div>
                            <div class="w-full rounded-t-lg bg-gradient-to-t <?php echo e($col); ?> transition-all group-hover:brightness-110"
                                 style="height: <?php echo e(max($pct, 6)); ?>%"
                                 title="جلسة <?php echo e($session->session_number); ?>: <?php echo e($session->pain_scale ?? '—'); ?>/10">
                            </div>
                            <span class="text-[9px] text-slate-400 group-hover:text-white mt-2 font-bold">جـ <?php echo e($session->session_number); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="flex justify-between text-[10px] text-slate-400 mt-3 px-2 border-t border-slate-800/80 pt-2.5 relative z-10">
                    <span>البداية (الجلسة الأولى)</span>
                    <span class="text-[9px] text-slate-500">مؤشر مقياس الألم VAS (Visual Analogue Scale)</span>
                    <span>الحالي (الجلسة الأخيرة)</span>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="space-y-3.5">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider px-1">سجل المتابعات والتقدم السريري</div>
            <?php $__currentLoopData = $sessions->sortByDesc('session_number'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $painColors = [
                        'text' => $session->pain_scale <= 3 ? 'text-emerald-700' : ($session->pain_scale <= 6 ? 'text-amber-700' : 'text-rose-700'),
                        'bg'   => $session->pain_scale <= 3 ? 'bg-emerald-50 border-emerald-100/70' : ($session->pain_scale <= 6 ? 'bg-amber-50 border-amber-100/70' : 'bg-rose-50 border-rose-100/70'),
                        'num'  => $session->pain_scale <= 3 ? 'bg-emerald-100 text-emerald-800' : ($session->pain_scale <= 6 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800'),
                    ];
                ?>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden group">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 px-5 py-4">
                        
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl <?php echo e($painColors['num']); ?> flex flex-col items-center justify-center shrink-0 shadow-sm border border-white/50">
                                <span class="text-[9px] font-black uppercase text-opacity-80">جلسة</span>
                                <span class="font-black text-sm leading-none mt-0.5">#<?php echo e($session->session_number); ?></span>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-sm group-hover:text-emerald-700 transition-colors">متابعة العلاج الطبيعي - الجلسة <?php echo e($session->session_number); ?></div>
                                <div class="text-[10px] text-gray-400 mt-1 font-semibold flex items-center gap-1.5">
                                    <span>📅 <?php echo e($session->session_date->format('d M Y')); ?></span>
                                    <?php if($session->doctor): ?>
                                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                        <span>👨‍⚕️ د. <?php echo e($session->doctor->name); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        
                        <div class="flex items-center justify-between md:justify-end gap-3 w-full md:w-auto border-t md:border-0 border-gray-100 pt-3 md:pt-0">
                            <?php if($session->pain_scale !== null): ?>
                                <div class="px-3 py-1.5 rounded-xl border text-[10px] font-extrabold <?php echo e($painColors['bg']); ?> <?php echo e($painColors['text']); ?> shadow-xs">
                                    مقياس الألم: <?php echo e($session->pain_scale); ?>/10
                                </div>
                            <?php endif; ?>
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('physio.sessions.edit', [$patient, $session])); ?>"
                                   class="p-2 rounded-lg bg-amber-50/50 hover:bg-amber-100 border border-amber-100/50 text-amber-600 transition-colors shadow-xs cursor-pointer"
                                   title="تعديل الجلسة">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="<?php echo e(route('physio.sessions.destroy', [$patient, $session])); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button"
                                            onclick="openDeleteModal(this.closest('form'), 'حذف جلسة العلاج الطبيعي', 'هل أنت متأكد من حذف الجلسة رقم <?php echo e($session->session_number); ?> للمريض «<?php echo e($patient->name); ?>»؟ سيتم مسح كافة سجلات المتابعة والتمارين الخاصة بهذه الجلسة نهائياً.')"
                                            class="p-2 rounded-lg bg-rose-50/50 hover:bg-rose-100 border border-rose-100/50 text-rose-600 transition-colors shadow-xs cursor-pointer"
                                            title="حذف الجلسة">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                <a href="<?php echo e(route('physio.sessions.show', [$patient, $session])); ?>"
                                   class="btn btn-secondary btn-sm text-[10px] font-bold rounded-lg border border-gray-200 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-250 transition-colors">
                                    تقرير الجلسة ←
                                </a>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($session->techniques_used && count($session->techniques_used) > 0): ?>
                        <div class="px-5 pb-4 flex flex-wrap gap-1.5 border-t border-gray-50 pt-3 mt-1">
                            <span class="text-[9px] font-bold text-gray-400 flex items-center gap-1 my-0.5 ml-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                التكنيكات العلاجية:
                            </span>
                            <?php $__currentLoopData = $session->techniques_used; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="text-[10px] bg-sky-50/70 text-sky-700 border border-sky-100 px-2.5 py-0.5 rounded-full font-bold">
                                    <?php echo e($tech); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/physio/sessions/index.blade.php ENDPATH**/ ?>