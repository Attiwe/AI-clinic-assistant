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
     <?php $__env->slot('title', null, []); ?> لوحة التحكم <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> 
        لوحة التحكم
        <?php if(current_branch()): ?>
            <span class="text-sm font-normal text-gray-500 mr-2">— <?php echo e(current_branch()->name); ?></span>
        <?php endif; ?>
     <?php $__env->endSlot(); ?>

    
    <div class="mb-8 p-6 relative overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-6 hover:shadow-md transition-all duration-300">
        
        <div class="absolute -left-10 -top-10 w-36 h-36 bg-blue-100/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-indigo-100/20 rounded-full blur-2xl pointer-events-none"></div>
        
        <div class="relative flex flex-col sm:flex-row items-center gap-4 text-center sm:text-right">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-2xl shadow-md shrink-0 shadow-blue-500/20">
                👋
            </div>
            <div>
                <h1 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-2 flex-wrap">
                    <span>أهلاً بك مجدداً، د. <?php echo e(auth()->user()->name); ?></span>
                    <?php if(auth()->user()->specialtyType()): ?>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-100 shadow-2xs">
                            <span><?php echo e(auth()->user()->specialtyType()->icon()); ?></span>
                            <span><?php echo e(auth()->user()->specialtyType()->label()); ?></span>
                        </span>
                    <?php elseif(auth()->user()->specialty): ?>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-100 shadow-2xs">
                            <span><?php echo e(auth()->user()->specialty); ?></span>
                        </span>
                    <?php endif; ?>
                </h1>
                <p class="text-xs font-bold text-slate-400 mt-1">
                    إليك الملخص التحليلي لأداء العيادة وأعمال اليوم: <?php echo e(now()->translatedFormat('l، d F Y')); ?>

                </p>
            </div>
        </div>

        <div class="relative flex items-center gap-3 self-center md:self-auto">
            <?php if(current_branch()): ?>
                <div class="px-4 py-2 bg-slate-50 border border-slate-200/50 rounded-xl flex items-center gap-2.5 shadow-inner">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                    <span class="text-xs font-bold text-slate-700"><?php echo e(current_branch()->name); ?></span>
                </div>
            <?php endif; ?>
            <div class="px-4 py-2 bg-blue-50 border border-blue-100/50 rounded-xl text-xs font-bold text-blue-600 shadow-sm flex items-center gap-2">
                ⏱️ <?php echo e(now()->format('h:i A')); ?>

            </div>
        </div>
    </div>

    
    <?php
        $doctorSpecialty = auth()->user()->specialtyType();
        $showSpecialty = $doctorSpecialty && $doctorSpecialty->hasSpecialtyTools();
        $showPharmacyRequest = !auth()->user()->hasFeature('clinic_pharmacy') && auth()->user()->subscription_plan !== 'basic';
    ?>

    <?php if($showSpecialty || $showPharmacyRequest): ?>
        <div class="grid grid-cols-1 <?php echo e(($showSpecialty && $showPharmacyRequest) ? 'lg:grid-cols-2' : ''); ?> gap-6 mb-6">
            
            <?php if($showSpecialty): ?>
                <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-l from-blue-50/50 via-indigo-50/10 to-white p-5 shadow-sm hover:shadow-md hover:border-blue-200 transition-all duration-300">
                    
                    <div class="absolute -left-6 -top-6 w-24 h-24 bg-blue-100/40 rounded-full blur-xl pointer-events-none"></div>
                    
                    <div class="relative flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-white border border-blue-100 shadow-sm flex items-center justify-center text-3xl shrink-0">
                            <?php echo e($doctorSpecialty->icon()); ?>

                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-extrabold text-blue-500 uppercase tracking-wider mb-0.5">تخصصك الطبي</p>
                            <h2 class="text-base font-black text-gray-900 truncate"><?php echo e($doctorSpecialty->label()); ?></h2>
                            <p class="text-xs text-slate-400 mt-1 truncate">الأدوات المتخصصة متاحة في القائمة الجانبية</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if($showPharmacyRequest): ?>
                <div class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-l from-emerald-50/50 via-teal-50/10 to-white p-5 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all duration-300">
                    
                    <div class="absolute -left-6 -top-6 w-24 h-24 bg-emerald-100/30 rounded-full blur-xl pointer-events-none"></div>
                    
                    <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-14 h-14 rounded-2xl bg-white border border-emerald-100 shadow-sm flex items-center justify-center text-3xl shrink-0">
                                🏥
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-base font-black text-gray-900 truncate">صيدلية العيادة والمبيعات</h2>
                                <p class="text-xs text-slate-400 mt-1 line-clamp-2">إدارة الأدوية والمبيعات للمرضى والربط بالصيدليات.</p>
                            </div>
                        </div>

                        <div class="shrink-0 w-full sm:w-auto">
                            <?php if(auth()->user()->pharmacy_requested): ?>
                                <div class="px-3.5 py-2 bg-amber-50 border border-amber-200/60 rounded-xl text-[10px] font-extrabold text-amber-700 flex items-center justify-center gap-1.5 whitespace-nowrap">
                                    <span>⏳ قيد المراجعة</span>
                                </div>
                            <?php else: ?>
                                <form action="<?php echo e(route('dashboard.request-pharmacy')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all hover:scale-[1.02] cursor-pointer whitespace-nowrap">
                                        تفعيل الميزة 🚀
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Stats Section - Row 1: Daily Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'مواعيد اليوم','value' => $stats['today_count'],'icon' => '📅','color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'مواعيد اليوم','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['today_count']),'icon' => '📅','color' => 'blue']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'المرضى المسجلين','value' => $stats['total_patients'],'icon' => '👥','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'المرضى المسجلين','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['total_patients']),'icon' => '👥','color' => 'green']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'متابعات قيد الانتظار','value' => $stats['followup_count'],'icon' => '💬','color' => 'yellow']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'متابعات قيد الانتظار','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['followup_count']),'icon' => '💬','color' => 'yellow']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'الحالات الحرجة','value' => $stats['flagged_count'],'icon' => '🚩','color' => 'red']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'الحالات الحرجة','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['flagged_count']),'icon' => '🚩','color' => 'red']); ?>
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

    <!-- Stats Section - Row 2: Monthly Performance & Growth -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي مواعيد الشهر','value' => $stats['monthly_appointments'],'icon' => '📅','color' => 'indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي مواعيد الشهر','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['monthly_appointments']),'icon' => '📅','color' => 'indigo']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'المواعيد المكتملة','value' => $stats['completed_this_month'],'icon' => '✅','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'المواعيد المكتملة','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['completed_this_month']),'icon' => '✅','color' => 'green']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'نسبة الاستجابة','value' => $stats['follow_up_response_rate'] . '%','icon' => '📊','color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'نسبة الاستجابة','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['follow_up_response_rate'] . '%'),'icon' => '📊','color' => 'blue']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'مرضى جدد هذا الشهر','value' => $stats['new_patients_this_month'],'icon' => '🆕','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'مرضى جدد هذا الشهر','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['new_patients_this_month']),'icon' => '🆕','color' => 'green']); ?>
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

    <!-- Stats Section - Row 3: Quality & Retention -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'المواعيد القادمة','value' => $stats['upcoming_count'],'icon' => '⏳','color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'المواعيد القادمة','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['upcoming_count']),'icon' => '⏳','color' => 'blue']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'المواعيد الفائتة','value' => $stats['missed_count'],'icon' => '⚠️','color' => 'yellow','trend' => $stats['missed_count'] > 5 ? 'يحتاج متابعة' : '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'المواعيد الفائتة','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['missed_count']),'icon' => '⚠️','color' => 'yellow','trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['missed_count'] > 5 ? 'يحتاج متابعة' : '')]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'معدل الإلغاء','value' => $stats['cancellation_rate'] . '%','icon' => '❌','color' => 'red','trend' => $stats['cancellation_rate'] > 20 ? 'مرتفع' : '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'معدل الإلغاء','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['cancellation_rate'] . '%'),'icon' => '❌','color' => 'red','trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['cancellation_rate'] > 20 ? 'مرتفع' : '')]); ?>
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

    <?php if($pharmacyStats): ?>
        <!-- Stats Section - Row 4: Pharmacy & Sales Insights -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'مبيعات اليوم','value' => number_format($pharmacyStats['sales_today'], 2) . ' ج.م','icon' => '💰','color' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'مبيعات اليوم','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($pharmacyStats['sales_today'], 2) . ' ج.م'),'icon' => '💰','color' => 'green']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'مبيعات هذا الشهر','value' => number_format($pharmacyStats['sales_this_month'], 2) . ' ج.م','icon' => '📈','color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'مبيعات هذا الشهر','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($pharmacyStats['sales_this_month'], 2) . ' ج.م'),'icon' => '📈','color' => 'blue']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'أدوية منخفضة المخزون','value' => $pharmacyStats['low_stock_count'],'icon' => '📦','color' => 'yellow','trend' => $pharmacyStats['low_stock_count'] > 0 ? 'تحتاج مراجعة' : '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'أدوية منخفضة المخزون','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pharmacyStats['low_stock_count']),'icon' => '📦','color' => 'yellow','trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pharmacyStats['low_stock_count'] > 0 ? 'تحتاج مراجعة' : '')]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'أدوية نفذت من المخزون','value' => $pharmacyStats['out_of_stock_count'],'icon' => '🚫','color' => 'red','trend' => $pharmacyStats['out_of_stock_count'] > 0 ? 'عاجل' : '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'أدوية نفذت من المخزون','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pharmacyStats['out_of_stock_count']),'icon' => '🚫','color' => 'red','trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pharmacyStats['out_of_stock_count'] > 0 ? 'عاجل' : '')]); ?>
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
    <?php endif; ?>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Visits Trend Line Chart (Span 2) -->
        <div class="lg:col-span-2 card p-6 flex flex-col justify-between hover:shadow-md hover:border-slate-200 transition-all duration-300">
            <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 12l3-3 3 3 4-4M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                معدل حركة الزيارات الأسبوعية
            </h3>
            <div class="h-64 relative">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Appointments Status Donut Chart (Span 1) -->
        <div class="card p-6 flex flex-col justify-between hover:shadow-md hover:border-slate-200 transition-all duration-300">
            <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
                إحصائيات المواعيد الشهرية
            </h3>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
                
                <div class="absolute flex flex-col items-center justify-center pointer-events-none mb-8">
                    <span class="text-3xl font-black text-slate-800 tracking-tight leading-none"><?php echo e($stats['monthly_appointments']); ?></span>
                    <span class="text-[9px] font-extrabold text-slate-400 tracking-widest uppercase mt-1">موعداً</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Today's Schedule -->
        <div class="lg:col-span-2 space-y-6">
    <?php
        $appointmentsJsonData = $todayAppointments->map(function ($apt) {
            return [
                'id' => $apt->id,
                'patient_name' => $apt->patient?->name ?? '—',
                'patient_phone' => $apt->patient?->phone ?? '',
                'patient_url' => $apt->patient ? route('patients.show', $apt->patient) : '#',
                'time' => \Carbon\Carbon::parse($apt->appointment_time)->format('h:i'),
                'period' => \Carbon\Carbon::parse($apt->appointment_time)->format('A') === 'AM' ? 'ص' : 'م',
                'type_label' => $apt->type_label,
                'status' => $apt->status,
                'status_label' => $apt->status_label,
                'show_url' => route('appointments.show', $apt),
                'smart_alerts' => $apt->patient?->smart_alerts ?? []
            ];
        });
    ?>

    <script id="today-appointments-data" type="application/json">
        <?php echo json_encode($appointmentsJsonData); ?>

    </script>

    <div class="card p-0 overflow-hidden hover:shadow-md hover:border-slate-200 transition-all duration-300" 
         x-data="todaySchedule(JSON.parse(document.getElementById('today-appointments-data').textContent))">
        <div
            class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-slate-50/50">
            <h3 class="font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                جدول اليوم
            </h3>
            <button type="button" @click="$dispatch('open-booking-modal')"
                class="btn btn-primary btn-sm cursor-pointer shrink-0 hover:scale-105 transition-all duration-300">حجز موعد</button>
        </div>

        <?php if($todayAppointments->isEmpty()): ?>
            <div class="p-8 text-center text-gray-500">
                <div class="text-4xl mb-3">📭</div>
                <p class="font-bold text-slate-400">لا توجد مواعيد مجدولة لهذا اليوم.</p>
            </div>
        <?php else: ?>
            <div
                class="px-6 py-3 border-b border-gray-100 bg-gray-50/10 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
                        
                        <div
                            class="flex items-center gap-1 bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/30 overflow-x-auto self-start sm:self-auto max-w-full">
                            <button type="button" @click="activeFilter = 'all'"
                                :class="activeFilter === 'all' ? 'bg-white text-blue-600 shadow-sm border border-slate-200/10' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer flex items-center gap-1.5">الكل</button>
                            <button type="button" @click="activeFilter = 'scheduled'"
                                :class="activeFilter === 'scheduled' ? 'bg-white text-blue-600 shadow-sm border border-slate-200/10' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                <span>مجدول</span>
                            </button>
                            <button type="button" @click="activeFilter = 'completed'"
                                :class="activeFilter === 'completed' ? 'bg-white text-blue-600 shadow-sm border border-slate-200/10' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>مكتمل</span>
                            </button>
                            <button type="button" @click="activeFilter = 'cancelled'"
                                :class="activeFilter === 'cancelled' ? 'bg-white text-blue-600 shadow-sm border border-slate-200/10' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                <span>ملغي</span>
                            </button>
                            <button type="button" @click="activeFilter = 'missed'"
                                :class="activeFilter === 'missed' ? 'bg-white text-blue-600 shadow-sm border border-slate-200/10' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                <span>فائت</span>
                            </button>
                        </div>

                        
                        <div class="relative flex items-center w-full sm:w-64 max-w-full">
                            <input type="text" x-model="searchQuery" placeholder="البحث باسم المريض أو هاتفه..."
                                class="w-full rounded-2xl border border-gray-200/80 pl-8 pr-4 py-2 text-xs focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold">
                            <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    
                    <div class="py-2 px-2">
                        <template x-for="apt in filteredAppointments" :key="apt.id">
                            <div class="p-4 bg-white hover:bg-slate-50/50 border border-slate-100 hover:border-slate-200/60 hover:shadow-md transition-all duration-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4 group rounded-2xl mx-1 my-2">
                                <div class="flex items-center gap-4 w-full sm:w-auto">
                                    
                                    <div class="w-20 py-2 px-2.5 bg-blue-50/50 border border-blue-100/40 rounded-xl text-center shrink-0 shadow-sm flex flex-col justify-center items-center">
                                        <div class="text-base font-black text-blue-700 tracking-tight leading-none" x-text="apt.time"></div>
                                        <div class="text-[9px] font-extrabold text-blue-500/80 mt-1 leading-none uppercase" x-text="apt.period"></div>
                                    </div>
                                    <div class="w-px h-10 bg-slate-200 shrink-0"></div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <a :href="apt.patient_url"
                                                class="font-black text-slate-800 hover:text-blue-600 transition-colors text-sm truncate"
                                                x-text="apt.patient_name"></a>
                                            
                                            <!-- Smart Alerts -->
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <template x-for="alert in apt.smart_alerts" :key="alert.message">
                                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-xl text-xs cursor-pointer hover:scale-110 transition-transform shadow-sm" 
                                                          :class="{
                                                              'bg-red-50 border border-red-100': alert.level === 'critical',
                                                              'bg-amber-50 border border-amber-100': alert.level === 'warning',
                                                              'bg-blue-50 border border-blue-100': alert.level === 'info'
                                                          }"
                                                          :title="alert.message" 
                                                          x-text="alert.icon"></span>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2.5 mt-2 flex-wrap">
                                            <span class="text-slate-500 text-[10px] font-bold"
                                                x-text="apt.type_label"></span>
                                            <span :class="getStatusBadgeClass(apt.status)" x-text="apt.status_label"></span>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="flex items-center justify-between sm:justify-end gap-3 w-full sm:w-auto pt-3 sm:pt-0 border-t border-slate-100 sm:border-t-0 shrink-0">
                                    <span x-show="apt.patient_phone" class="inline-flex items-center gap-1 text-[10px] text-slate-400 font-mono font-bold" dir="ltr">
                                        <svg class="w-3.5 h-3.5 text-slate-400/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.25.992l-1.397 1.396a11.035 11.035 0 004.9 4.9l1.396-1.397a1 1 0 01.992-.25l2.2.55a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <span x-text="apt.patient_phone"></span>
                                    </span>
                                    <a :href="apt.show_url"
                                        class="btn btn-secondary btn-sm px-4 py-1.5 text-xs font-bold rounded-xl shadow-sm hover:bg-blue-600 hover:text-white transition-all cursor-pointer border border-slate-200 hover:border-blue-600 opacity-100 sm:opacity-40 sm:group-hover:opacity-100">تفاصيل</a>
                                </div>
                            </div>
                        </template>

                        
                        <div x-show="filteredAppointments.length === 0" class="p-8 text-center text-gray-500 animate-fadeIn"
                             style="display: none;">
                            <div class="text-4xl mb-3">📭</div>
                            <p class="text-sm font-bold text-slate-400">لا توجد مواعيد مطابقة للتصفية الحالية.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="space-y-6">

            <!-- Quick Actions -->
            <div class="card p-5 hover:shadow-md hover:border-slate-200 transition-all duration-300">
                <h3 class="font-bold text-slate-800 text-sm mb-4">إجراءات سريعة</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="<?php echo e(route('patients.create')); ?>" class="flex flex-col items-center justify-center p-3.5 bg-slate-50 border border-slate-200/50 hover:border-blue-200 hover:bg-blue-50/20 rounded-2xl text-center transition-all duration-300 hover:-translate-y-0.5 group">
                        <span class="text-xl mb-1 group-hover:scale-110 transition-transform">👤</span>
                        <span class="text-[11px] font-bold text-slate-700 group-hover:text-blue-600">إضافة مريض</span>
                    </a>
                    <button type="button" @click="$dispatch('open-booking-modal')" class="flex flex-col items-center justify-center p-3.5 bg-slate-50 border border-slate-200/50 hover:border-blue-200 hover:bg-blue-50/20 rounded-2xl text-center transition-all duration-300 hover:-translate-y-0.5 group cursor-pointer w-full">
                        <span class="text-xl mb-1 group-hover:scale-110 transition-transform">📅</span>
                        <span class="text-[11px] font-bold text-slate-700 group-hover:text-blue-600">حجز موعد</span>
                    </button>
                    <a href="<?php echo e(route('subscription.index')); ?>" class="flex flex-col items-center justify-center p-3.5 bg-slate-50 border border-slate-200/50 hover:border-blue-200 hover:bg-blue-50/20 rounded-2xl text-center transition-all duration-300 hover:-translate-y-0.5 group">
                        <span class="text-xl mb-1 group-hover:scale-110 transition-transform">💳</span>
                        <span class="text-[11px] font-bold text-slate-700 group-hover:text-blue-600">الاشتراك</span>
                    </a>
                    <a href="<?php echo e(route('settings.edit')); ?>" class="flex flex-col items-center justify-center p-3.5 bg-slate-50 border border-slate-200/50 hover:border-blue-200 hover:bg-blue-50/20 rounded-2xl text-center transition-all duration-300 hover:-translate-y-0.5 group">
                        <span class="text-xl mb-1 group-hover:scale-110 transition-transform">⚙️</span>
                        <span class="text-[11px] font-bold text-slate-700 group-hover:text-blue-600">الإعدادات</span>
                    </a>
                    <?php if($pharmacyStats): ?>
                        <a href="<?php echo e(route('clinic-sales.create')); ?>" class="flex flex-col items-center justify-center p-3.5 bg-emerald-50/40 border border-emerald-100 hover:border-emerald-200 hover:bg-emerald-50/60 rounded-2xl text-center transition-all duration-300 hover:-translate-y-0.5 group">
                            <span class="text-xl mb-1 group-hover:scale-110 transition-transform">💰</span>
                            <span class="text-[11px] font-bold text-emerald-700">تسجيل بيع</span>
                        </a>
                        <a href="<?php echo e(route('clinic-medicines.create')); ?>" class="flex flex-col items-center justify-center p-3.5 bg-blue-50/40 border border-blue-100 hover:border-blue-200 hover:bg-blue-50/60 rounded-2xl text-center transition-all duration-300 hover:-translate-y-0.5 group">
                            <span class="text-xl mb-1 group-hover:scale-110 transition-transform">💊</span>
                            <span class="text-[11px] font-bold text-blue-700">إضافة دواء</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- WhatsApp Quota -->
            <div
                class="card p-5 <?php echo e($whatsappQuota['is_exhausted'] ? 'border-red-200 bg-gradient-to-br from-red-50/50 via-white to-white' : ($whatsappQuota['is_near_limit'] ? 'border-yellow-200 bg-gradient-to-br from-yellow-50/40 via-white to-white' : 'hover:shadow-md hover:border-slate-200 transition-all duration-300')); ?>">
                <h3 class="font-bold text-gray-900 text-sm mb-4 flex items-center gap-2">
                    <span class="text-lg animate-pulse">💬</span>
                    رصيد رسائل واتساب
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-500 font-semibold">الحصة المستخدمة</span>
                        <span
                            class="font-extrabold <?php echo e($whatsappQuota['is_exhausted'] ? 'text-red-600' : ($whatsappQuota['is_near_limit'] ? 'text-yellow-600' : 'text-gray-900')); ?>"><?php echo e($whatsappQuota['messages_sent']); ?>

                            / <?php echo e($whatsappQuota['monthly_limit']); ?></span>
                    </div>
                    <!-- Progress bar -->
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden shadow-inner">
                        <div class="h-2.5 rounded-full transition-all duration-500 <?php echo e($whatsappQuota['is_exhausted'] ? 'bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.5)]' : ($whatsappQuota['is_near_limit'] ? 'bg-amber-500 shadow-[0_0_8px_rgba(245,158,11,0.5)]' : 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]')); ?>"
                            style="width: <?php echo e(min($whatsappQuota['usage_percentage'], 100)); ?>%"></div>
                    </div>
                    <div class="flex justify-between items-center text-[10px]">
                        <span class="text-gray-500 font-bold">المتبقي: <span
                                class="font-black <?php echo e($whatsappQuota['is_exhausted'] ? 'text-red-600' : 'text-green-600'); ?>"><?php echo e($whatsappQuota['remaining']); ?></span>
                            رسالة</span>
                        <span class="text-slate-400 font-black"><?php echo e(number_format($whatsappQuota['usage_percentage'], 0)); ?>%</span>
                    </div>
                    <?php if($whatsappQuota['is_exhausted']): ?>
                        <div class="text-[10px] text-red-600 font-bold bg-red-100/50 border border-red-200/50 p-2 rounded-xl text-center animate-pulse">
                            🔴 نفدت الحصة المجانية — تم إيقاف الإرسال التلقائي
                        </div>
                    <?php elseif($whatsappQuota['is_near_limit']): ?>
                        <div class="text-[10px] text-yellow-700 font-bold bg-yellow-100/50 border border-yellow-200/50 p-2 rounded-xl text-center">
                            ⚠️ الحصة المجانية على وشك النفاد
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('todaySchedule', (appointments) => ({
                activeFilter: 'all',
                searchQuery: '',
                appointments: appointments,
                getStatusBadgeClass(status) {
                    const colors = {
                        'scheduled': 'bg-blue-50 text-blue-700 border-blue-100',
                        'confirmed': 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'completed': 'bg-slate-100 text-slate-700 border-slate-200',
                        'cancelled': 'bg-rose-50 text-rose-700 border-rose-100',
                        'missed': 'bg-amber-50 text-amber-700 border-amber-100',
                        'rescheduled': 'bg-purple-50 text-purple-700 border-purple-100',
                    };
                    return 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border ' + (colors[status] || 'bg-gray-50 text-gray-700 border-gray-100');
                },
                get filteredAppointments() {
                    return this.appointments.filter(apt => {
                        const matchesFilter = this.activeFilter === 'all' || 
                                              (this.activeFilter === 'scheduled' && (apt.status === 'scheduled' || apt.status === 'confirmed')) ||
                                              apt.status === this.activeFilter;
                        
                        const name = apt.patient_name ? apt.patient_name.toLowerCase() : '';
                        const phone = apt.patient_phone ? apt.patient_phone : '';
                        const query = this.searchQuery ? this.searchQuery.toLowerCase() : '';
                        
                        const matchesSearch = name.includes(query) || phone.includes(this.searchQuery);
                        return matchesFilter && matchesSearch;
                    });
                }
            }));
        });
    </script>

    <!-- ChartJS Configurations -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Weekly Visits Line Chart
            const trendCanvas = document.getElementById('trendChart');
            const trendCtx = trendCanvas.getContext('2d');
            const trendDays = <?php echo json_encode($trendData->pluck('day')); ?>;
            const trendCounts = <?php echo json_encode($trendData->pluck('count')); ?>;

            // Create linear gradient for fill
            const chartGradient = trendCtx.createLinearGradient(0, 0, 0, 240);
            chartGradient.addColorStop(0, 'rgba(37, 99, 235, 0.22)');
            chartGradient.addColorStop(0.5, 'rgba(37, 99, 235, 0.08)');
            chartGradient.addColorStop(1, 'rgba(37, 99, 235, 0.002)');

            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: trendDays,
                    datasets: [{
                        label: 'عدد الزيارات',
                        data: trendCounts,
                        borderColor: '#2563EB',
                        backgroundColor: chartGradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#2563EB',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2.5,
                        pointRadius: 4.5,
                        pointHoverRadius: 7,
                        pointHoverBackgroundColor: '#1D4ED8',
                        pointHoverBorderColor: '#FFFFFF',
                        pointHoverBorderWidth: 2.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            rtl: true,
                            titleFont: { family: 'Cairo', size: 12 },
                            bodyFont: { family: 'Cairo', size: 12 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                font: { family: 'Cairo', size: 11 }
                            },
                            grid: { color: '#F8FAFC' }
                        },
                        x: {
                            ticks: {
                                font: { family: 'Cairo', size: 11 }
                            },
                            grid: { display: false }
                        }
                    }
                }
            });

            // 2. Status Distribution Donut Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            const distribution = <?php echo json_encode($distributionData); ?>;

            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['مكتملة', 'ملغاة', 'فائتة', 'مجدولة'],
                    datasets: [{
                        data: [
                            distribution.completed,
                            distribution.cancelled,
                            distribution.missed,
                            distribution.scheduled
                        ],
                        backgroundColor: ['#10B981', '#F43F5E', '#F59E0B', '#3B82F6'],
                        borderWidth: 3,
                        borderColor: '#FFFFFF',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '78%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { family: 'Cairo', size: 11, weight: 'bold' },
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            rtl: true,
                            titleFont: { family: 'Cairo', size: 12 },
                            bodyFont: { family: 'Cairo', size: 12 }
                        }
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/dashboard/index.blade.php ENDPATH**/ ?>