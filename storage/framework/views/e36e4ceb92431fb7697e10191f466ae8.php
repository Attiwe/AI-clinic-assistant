<?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> نظرة عامة على المنصة <?php $__env->endSlot(); ?>

    
    <?php if($pendingDoctors->count() > 0): ?>
    <div class="mb-8" x-data="{ open: true, processing: false, showRejectModal: false, rejectDoctorId: null, rejectDoctorName: '', rejectionReason: '', showApproveModal: false, approveDoctorId: null, approveDoctorName: '' }">
        <div class="bg-gradient-to-br from-amber-50/60 via-white to-amber-50/20 rounded-[28px] border border-amber-200/60 shadow-sm overflow-hidden">
            <button @click="open = !open" class="w-full p-5 flex items-center justify-between gap-4 hover:bg-amber-50/25 transition-colors">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 bg-gradient-to-tr from-amber-500 to-orange-400 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/20 shrink-0">
                        <svg class="w-5.5 h-5.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <h3 class="font-extrabold text-slate-800 text-sm sm:text-base">طلبات تسجيل معلقة</h3>
                        <p class="text-xs text-amber-700/80 font-bold mt-0.5"><?php echo e($pendingDoctors->count()); ?> طبيب ينتظر مراجعة حسابه</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="bg-amber-500 text-white text-[10px] sm:text-xs font-black px-4 py-1.5 rounded-full shadow-sm shadow-amber-500/10">
                        <?php echo e($pendingDoctors->count()); ?> طلب
                    </span>
                    <svg class="w-5 h-5 text-amber-500 transition-transform duration-300" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </button>

            <div x-show="open" x-collapse.duration.300ms>
                <div class="divide-y divide-amber-100/50 border-t border-amber-100/40">
                    <?php $__currentLoopData = $pendingDoctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pending): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-5 hover:bg-amber-50/10 transition-all duration-300" id="pending-row-<?php echo e($pending->id); ?>">
                        <div class="flex items-center justify-between flex-wrap gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-12 h-12 bg-gradient-to-br from-teal-500 via-teal-650 to-cyan-505 text-white rounded-2xl flex items-center justify-center font-black text-lg shadow-md shadow-teal-500/10 shrink-0 select-none">
                                    <?php echo e(mb_substr($pending->name, 0, 1)); ?>

                                </div>
                                <div class="min-w-0 text-right">
                                    <div class="font-extrabold text-slate-800 text-sm truncate"><?php echo e($pending->name); ?></div>
                                    <div class="flex items-center gap-3 flex-wrap text-[11px] text-slate-400 font-bold mt-1">
                                        <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg> <?php echo e($pending->email); ?></span>
                                        <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg> <?php echo e($pending->clinic_name); ?></span>
                                        <span class="px-2 py-0.5 rounded bg-teal-50 text-teal-700 text-[10px] font-bold border border-teal-100/50"><?php echo e($pending->specialty); ?></span>
                                    </div>
                                    <div class="text-[10px] text-slate-450 font-bold mt-1"><?php echo e($pending->created_at->diffForHumans()); ?></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 mr-auto sm:mr-0">
                                <button @click="approveDoctorId=<?php echo e($pending->id); ?>; approveDoctorName='<?php echo e($pending->name); ?>'; showApproveModal=true" :disabled="processing" class="flex items-center gap-1.5 bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-xl text-[11px] font-bold transition-all shadow-md shadow-teal-500/10 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                                    قبول
                                </button>
                                <button @click="rejectDoctorId=<?php echo e($pending->id); ?>; rejectDoctorName='<?php echo e($pending->name); ?>'; rejectionReason=''; showRejectModal=true" :disabled="processing" class="flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 px-4 py-2 rounded-xl text-[11px] font-bold transition-all border border-rose-200/50 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                                    رفض
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div x-show="showApproveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div @click.away="showApproveModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden border border-slate-100" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100">
                <div class="p-6 border-b border-slate-150 bg-teal-50/50 text-right">
                    <h3 class="font-extrabold text-slate-800 flex items-center gap-2 text-base">
                        <svg class="w-5.5 h-5.5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        قبول طلب التسجيل
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5">سيتم إرسال بريد إلكتروني ترحيبي وتفعيل الحساب للدكتور: <strong x-text="approveDoctorName" class="text-slate-800"></strong></p>
                </div>
                <div class="p-6 text-slate-600 text-xs leading-relaxed space-y-3 text-right">
                    <p>هل أنت متأكد من رغبتك في تفعيل حساب هذا الطبيب؟</p>
                    <div class="bg-teal-50/50 border border-teal-150 rounded-2xl p-4 flex gap-3 items-start text-teal-800 text-[11px] font-semibold">
                        <span class="text-lg">📧</span>
                        <span>بمجرد التفعيل، سيتمكن الطبيب من تسجيل الدخول إلى عيادته واستخدام كامل المميزات. سيصل له بريد إلكتروني تلقائي بالتفعيل.</span>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 flex items-center gap-3 justify-end border-t border-slate-100">
                    <button @click="showApproveModal = false" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">إلغاء</button>
                    <button @click="
                        processing = true;
                        fetch('<?php echo e(route('admin.doctors.approve', ':id')); ?>'.replace(':id', approveDoctorId), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' } })
                        .then(r => r.json()).then(d => {
                            if (d.success) {
                                showApproveModal = false;
                                const el = document.getElementById('pending-row-'+approveDoctorId);
                                el?.remove();
                                const remaining = document.querySelectorAll('[id^=pending-row-]').length;
                                if (remaining === 0) { window.location.reload(); }
                            }
                        })
                        .catch(() => alert('حدث خطأ')).finally(() => processing = false);
                    " :disabled="processing" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-teal-500/10 disabled:opacity-50 cursor-pointer">
                        تأكيد القبول والتفعيل
                    </button>
                </div>
            </div>
        </div>

        
        <div x-show="showRejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div @click.away="showRejectModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden border border-slate-100" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100">
                <div class="p-6 border-b border-slate-150 bg-rose-50/50 text-right">
                    <h3 class="font-extrabold text-slate-800 flex items-center gap-2 text-base">
                        <svg class="w-5.5 h-5.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        رفض طلب التسجيل
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5">سيتم إرسال بريد إلكتروني للدكتور: <strong x-text="rejectDoctorName" class="text-slate-800"></strong></p>
                </div>
                <div class="p-6 text-right">
                    <label class="block text-xs font-bold text-slate-500 mb-2 mr-1">سبب الرفض (اختياري)</label>
                    <textarea x-model="rejectionReason" rows="3" placeholder="اكتب سبب الرفض هنا ليتم إرساله في البريد الإلكتروني..." class="w-full border border-slate-200 rounded-2xl p-4 text-xs focus:ring-4 focus:ring-rose-100 focus:border-rose-500 outline-none resize-none transition-all placeholder-slate-400"></textarea>
                </div>
                <div class="p-6 bg-slate-50 flex items-center gap-3 justify-end border-t border-slate-100">
                    <button @click="showRejectModal = false" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">إلغاء</button>
                    <button @click="
                        processing = true;
                        fetch('<?php echo e(route('admin.doctors.reject', ':id')); ?>'.replace(':id', rejectDoctorId), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }, body: JSON.stringify({ rejection_reason: rejectionReason }) })
                        .then(r => r.json()).then(d => {
                            if (d.success) {
                                showRejectModal = false;
                                const el = document.getElementById('pending-row-'+rejectDoctorId);
                                el?.remove();
                                const remaining = document.querySelectorAll('[id^=pending-row-]').length;
                                if (remaining === 0) { window.location.reload(); }
                            }
                        })
                        .catch(() => alert('حدث خطأ')).finally(() => processing = false);
                    " :disabled="processing" class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-rose-500/10 disabled:opacity-50 cursor-pointer">
                        تأكيد الرفض
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي الأطباء بالمنصة','value' => $stats['total_doctors'],'color' => 'teal','trend' => ''.e($stats['new_doctors_this_month'] > 0 ? '+'.$stats['new_doctors_this_month'] : '').'','subtext' => 'جديد هذا الشهر']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي الأطباء بالمنصة','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['total_doctors']),'color' => 'teal','trend' => ''.e($stats['new_doctors_this_month'] > 0 ? '+'.$stats['new_doctors_this_month'] : '').'','subtext' => 'جديد هذا الشهر']); ?>
             <?php $__env->slot('icon', null, []); ?> 
                <svg class="w-5.5 h-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
             <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'الدخل الشهري المتوقع','value' => number_format($stats['estimated_monthly_revenue']).' ج.م','color' => 'teal','subtext' => 'بناءً على الباقات النشطة']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'الدخل الشهري المتوقع','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['estimated_monthly_revenue']).' ج.م'),'color' => 'teal','subtext' => 'بناءً على الباقات النشطة']); ?>
             <?php $__env->slot('icon', null, []); ?> 
                <svg class="w-5.5 h-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
             <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي المرضى المسجلين','value' => number_format($stats['total_patients']),'color' => 'teal','subtext' => 'عبر جميع العيادات']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي المرضى المسجلين','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['total_patients'])),'color' => 'teal','subtext' => 'عبر جميع العيادات']); ?>
             <?php $__env->slot('icon', null, []); ?> 
                <svg class="w-5.5 h-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
             <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي المواعيد المحجوزة','value' => number_format($stats['total_appointments']),'color' => 'teal','subtext' => 'عبر المساعد الذكي']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي المواعيد المحجوزة','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['total_appointments'])),'color' => 'teal','subtext' => 'عبر المساعد الذكي']); ?>
             <?php $__env->slot('icon', null, []); ?> 
                <svg class="w-5.5 h-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
             <?php $__env->endSlot(); ?>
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

    
    <div class="mb-8">
        <h3 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2 text-right">
            <span class="w-1.5 h-4.5 bg-teal-600 rounded-full"></span>
            توزيع باقات العيادات
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php
                $plans = [
                    ['key' => 'trial_doctors', 'label' => 'فترة تجريبية', 'price' => 'مجاناً', 'bg' => 'bg-white', 'border' => 'border-slate-150', 'text' => 'text-teal-600'],
                    ['key' => 'basic_doctors', 'label' => 'باقة أساسية', 'price' => '299 ج.م/شهر', 'bg' => 'bg-white', 'border' => 'border-slate-150', 'text' => 'text-teal-600'],
                    ['key' => 'pro_doctors', 'label' => 'باقة احترافية', 'price' => '599 ج.م/شهر', 'bg' => 'bg-white', 'border' => 'border-slate-150', 'text' => 'text-teal-600'],
                    ['key' => 'clinic_doctors', 'label' => 'عيادة متكاملة', 'price' => '1,499 ج.م/شهر', 'bg' => 'bg-white', 'border' => 'border-slate-150', 'text' => 'text-teal-600'],
                ];
            ?>
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo e($plan['bg']); ?> border <?php echo e($plan['border']); ?> p-5 rounded-2xl shadow-sm hover:border-slate-350 transition-colors duration-250">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-3xl font-black <?php echo e($plan['text']); ?>"><?php echo e($stats[$plan['key']]); ?></span>
                    <span class="text-[10px] font-bold text-slate-400"><?php echo e($plan['price']); ?></span>
                </div>
                <div class="text-xs font-bold text-slate-650 text-right"><?php echo e($plan['label']); ?></div>
                <?php $total = max(1, $stats['total_doctors']); $pct = round(($stats[$plan['key']] / $total) * 100); ?>
                <div class="mt-3 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-teal-500 h-full rounded-full transition-all duration-500" style="width: <?php echo e($pct); ?>%"></div>
                </div>
                <div class="text-[10px] text-slate-400 font-bold mt-1 text-right"><?php echo e($pct); ?>% من العيادات</div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-150 p-6">
            <h3 class="text-sm font-extrabold text-slate-800 mb-5 flex items-center gap-2 text-right">
                <span class="w-1.5 h-4.5 bg-teal-600 rounded-full"></span>
                شبكة الصيدليات والروشتات وتدفقها
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-teal-50/30 rounded-2xl p-5 border border-teal-100/30">
                    <div class="flex items-center justify-between mb-3">
                        <div class="p-2 bg-teal-100/50 text-teal-700 rounded-xl font-bold">🏥</div>
                        <span class="text-[10px] font-extrabold text-slate-400">إجمالي الصيدليات المسجلة</span>
                    </div>
                    <div class="text-3xl font-black text-slate-800 text-right"><?php echo e(number_format($stats['total_pharmacies'])); ?></div>
                    <div class="text-xs text-slate-400 font-bold mt-1 text-right">صيدلية نشطة بالمنصة</div>
                </div>
                <div class="bg-[#f0fdfa]/40 rounded-2xl p-5 border border-teal-100/30">
                    <div class="flex items-center justify-between mb-3">
                        <div class="p-2 bg-teal-100/50 text-teal-700 rounded-xl font-bold">🔗</div>
                        <span class="text-[10px] font-extrabold text-slate-400">الروابط النشطة</span>
                    </div>
                    <div class="text-3xl font-black text-slate-800 text-right"><?php echo e($stats['total_linked_connections']); ?></div>
                    <div class="text-xs text-slate-400 font-bold mt-1 text-right">ربط مباشر (عيادة - صيدلية)</div>
                </div>
                <div class="bg-[#f0fdfa]/40 rounded-2xl p-5 border border-teal-100/30">
                    <div class="flex items-center justify-between mb-3">
                        <div class="p-2 bg-teal-100/50 text-teal-700 rounded-xl">📋</div>
                        <span class="text-[10px] font-extrabold text-slate-400">روشتات مرسلة</span>
                    </div>
                    <div class="text-3xl font-black text-slate-800 text-right"><?php echo e(number_format($stats['total_dispatched_prescriptions'])); ?></div>
                    <div class="text-xs text-slate-400 font-bold mt-1 text-right">روشتة إلكترونية تم توليدها</div>
                </div>
                <div class="bg-[#f0fdfa]/40 rounded-2xl p-5 border border-teal-100/30">
                    <div class="flex items-center justify-between mb-3">
                        <div class="p-2 bg-teal-100/50 text-teal-700 rounded-xl">✅</div>
                        <span class="text-[10px] font-extrabold text-slate-400">نسبة الصرف</span>
                    </div>
                    <div class="text-3xl font-black text-slate-800 text-right"><?php echo e($stats['prescription_fulfillment_rate']); ?>%</div>
                    <div class="mt-2 w-full bg-slate-200/65 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-gradient-to-r from-teal-500 to-cyan-500 h-full rounded-full" style="width: <?php echo e($stats['prescription_fulfillment_rate']); ?>%"></div>
                    </div>
                    <div class="flex justify-between text-[10px] text-slate-400 font-bold mt-1.5" dir="rtl">
                        <span>مصروفة: <?php echo e(number_format($stats['total_completed_prescriptions'])); ?></span>
                        <span>قيد الانتظار: <?php echo e(number_format($stats['total_dispatched_prescriptions'] - $stats['total_completed_prescriptions'])); ?></span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-slate-900 rounded-3xl shadow-lg border border-slate-800 p-6 text-white flex flex-col">
            <div class="flex items-center gap-2.5 mb-5 text-right" dir="rtl">
                <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                <h3 class="font-extrabold text-sm sm:text-base text-slate-100">تنبيهات جودة تشغيل النظام</h3>
            </div>
            <div class="space-y-3 flex-1 overflow-y-auto max-h-[240px]">
                <?php $__empty_1 = true; $__currentLoopData = $systemAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if(isset($alert['link'])): ?>
                        <a href="<?php echo e($alert['link']); ?>" class="flex items-center justify-between gap-3 p-3.5 rounded-xl hover:bg-slate-800/60 transition-colors text-right
                            <?php echo e($alert['type'] === 'danger' ? 'bg-rose-500/10 border border-rose-500/20' : ''); ?>

                            <?php echo e($alert['type'] === 'warning' ? 'bg-amber-500/10 border border-amber-500/20' : ''); ?>

                            <?php echo e($alert['type'] === 'info' ? 'bg-slate-800/40 border border-slate-700/20' : ''); ?>

                        " dir="rtl">
                            <div class="flex items-center gap-3">
                                <span class="text-lg shrink-0"><?php echo e($alert['icon']); ?></span>
                                <span class="text-xs font-bold text-slate-200 leading-tight"><?php echo e($alert['message']); ?></span>
                            </div>
                            <span class="text-[10px] text-teal-400 font-black hover:underline shrink-0 mr-auto">فتح 🔍</span>
                        </a>
                    <?php else: ?>
                        <div class="flex items-center gap-3 p-3.5 rounded-xl text-right
                            <?php echo e($alert['type'] === 'danger' ? 'bg-rose-500/10 border border-rose-500/20' : ''); ?>

                            <?php echo e($alert['type'] === 'warning' ? 'bg-amber-500/10 border border-amber-500/20' : ''); ?>

                            <?php echo e($alert['type'] === 'info' ? 'bg-slate-800/40 border border-slate-700/20' : ''); ?>

                        " dir="rtl">
                            <span class="text-lg shrink-0"><?php echo e($alert['icon']); ?></span>
                            <span class="text-xs font-bold text-slate-200 leading-tight"><?php echo e($alert['message']); ?></span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-8">
                        <div class="text-4xl mb-3">✨</div>
                        <p class="text-xs font-bold text-slate-400">لا توجد تنبيهات نشطة حالياً</p>
                        <p class="text-[10px] text-slate-500 mt-1">النظام الطبي يعمل بكفاءة تشغيلية كاملة</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-800/60 space-y-2">
                <div class="flex justify-between items-center p-3 bg-slate-800/40 rounded-xl" dir="rtl">
                    <span class="text-slate-400 text-xs font-bold">اشتراكات منتهية</span>
                    <span class="text-base font-black text-orange-400"><?php echo e($stats['expired_doctors']); ?></span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-800/40 rounded-xl" dir="rtl">
                    <span class="text-slate-400 text-xs font-bold">أطباء جدد منضمين هذا الأسبوع</span>
                    <span class="text-base font-black text-teal-400"><?php echo e($stats['new_doctors_this_week']); ?></span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-3xl shadow-sm border border-slate-150 p-6 mb-8">
        <div class="flex items-center justify-between mb-5">
            <div class="text-right">
                <h3 class="font-extrabold text-slate-800 text-sm">معدل نمو التسجيلات الشهرية</h3>
                <p class="text-[10px] text-slate-400 font-bold mt-0.5">آخر 6 أشهر من انضمام العيادات</p>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100">
                <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                <span>تسجيلات جديدة</span>
            </div>
        </div>
        <div class="relative h-[260px] w-full">
            <canvas id="growthChart"></canvas>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-155 overflow-hidden">
            <div class="p-5 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-extrabold text-slate-800 text-sm">آخر العيادات المنضمة حديثاً</h3>
                <a href="<?php echo e(route('admin.doctors.index')); ?>" class="text-teal-650 text-[11px] font-extrabold hover:underline flex items-center gap-1">
                    عرض الكل
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </a>
            </div>
            <div class="divide-y divide-slate-50">
                <?php $__empty_1 = true; $__currentLoopData = $recentDoctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-4 flex justify-between items-center hover:bg-slate-50/40 transition-colors">
                        <div class="flex items-center gap-3 min-w-0 text-right">
                            <div class="w-10 h-10 bg-teal-50 border border-teal-100 text-teal-700 rounded-xl flex items-center justify-center font-bold text-sm shadow-sm shrink-0 select-none">
                                <?php echo e(mb_substr($doc->name, 0, 1)); ?>

                            </div>
                            <div class="min-w-0">
                                <a href="<?php echo e(route('admin.doctors.show', $doc)); ?>" class="font-extrabold text-slate-800 text-sm hover:text-teal-650 transition-colors truncate block"><?php echo e($doc->name); ?></a>
                                <div class="text-[10px] text-slate-450 font-bold mt-0.5 truncate"><?php echo e($doc->specialty); ?> · <?php echo e($doc->clinic_name); ?></div>
                                <div class="text-[9px] text-slate-400/80 mt-0.5 font-medium select-all truncate" dir="ltr"><?php echo e($doc->email); ?></div>
                            </div>
                        </div>
                        <div class="text-left shrink-0 ml-3">
                            <?php
                                $planColors = ['trial' => 'bg-amber-50 text-amber-700 border-amber-200/50', 'basic' => 'bg-blue-50 text-blue-700 border-blue-200/50', 'pro' => 'bg-emerald-50 text-emerald-700 border-emerald-200/50', 'clinic' => 'bg-purple-50 text-purple-700 border-purple-200/50'];
                                $planLabels = ['trial' => 'تجريبي', 'basic' => 'أساسي', 'pro' => 'احترافي', 'clinic' => 'متكامل'];
                            ?>
                            <span class="inline-block px-2.5 py-0.5 rounded-lg text-[9px] font-extrabold border <?php echo e($planColors[$doc->subscription_plan] ?? 'bg-slate-50 text-slate-500 border-slate-200'); ?>">
                                <?php echo e($planLabels[$doc->subscription_plan] ?? $doc->subscription_plan); ?>

                            </span>
                            <div class="text-[9px] text-slate-400 font-bold mt-1"><?php echo e($doc->created_at->format('Y-m-d')); ?></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-slate-450">
                        <div class="text-3xl mb-2">👨‍⚕️</div>
                        <div class="font-bold text-sm">لا يوجد عيادات مسجلة بالمنصة بعد</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-155 p-6">
            <h3 class="font-extrabold text-slate-800 text-sm mb-5 text-right">تفاصيل الإيرادات المتوقعة</h3>
            <div class="space-y-3">
                <?php
                    $revenueItems = [
                        ['plan' => 'الباقة الأساسية', 'count' => $stats['basic_doctors'], 'price' => 299, 'color' => 'bg-slate-50/50', 'border' => 'border-slate-150', 'text' => 'text-teal-600'],
                        ['plan' => 'الباقة الاحترافية', 'count' => $stats['pro_doctors'], 'price' => 599, 'color' => 'bg-slate-50/50', 'border' => 'border-slate-150', 'text' => 'text-teal-600'],
                        ['plan' => 'باقة العيادة المتكاملة', 'count' => $stats['clinic_doctors'], 'price' => 1499, 'color' => 'bg-slate-50/50', 'border' => 'border-slate-150', 'text' => 'text-teal-600'],
                    ];
                ?>
                <?php $__currentLoopData = $revenueItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-4 <?php echo e($item['color']); ?> rounded-2xl border <?php echo e($item['border']); ?>">
                        <div class="text-right">
                            <div class="font-bold text-slate-800 text-xs"><?php echo e($item['plan']); ?></div>
                            <div class="text-[10px] text-slate-400 font-bold mt-1"><?php echo e($item['count']); ?> عيادة نشطة × <?php echo e(number_format($item['price'])); ?> ج.م</div>
                        </div>
                        <div class="text-sm font-black <?php echo e($item['text']); ?>"><?php echo e(number_format($item['count'] * $item['price'])); ?> ج.م</div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="flex items-center justify-between p-5 bg-teal-600 rounded-2xl mt-4 shadow-sm text-white">
                <span class="font-bold text-sm">مجموع الدخل الشهري الإجمالي</span>
                <span class="text-xl font-black"><?php echo e(number_format($stats['estimated_monthly_revenue'])); ?> ج.م</span>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-3xl shadow-sm border border-slate-150 overflow-hidden mb-8">
        <div class="p-5 border-b border-slate-50 flex justify-between items-center flex-wrap gap-3">
            <div class="text-right">
                <h3 class="font-extrabold text-slate-800 text-sm">أكثر الصيدليات نشاطاً بالشبكة</h3>
                <p class="text-[10px] text-slate-400 font-bold mt-0.5">مرتبة تنازلياً حسب الروشتات الإلكترونية المستلمة</p>
            </div>
            <span class="text-[10px] bg-slate-50 border border-slate-100 text-slate-450 font-bold px-3 py-1.5 rounded-xl">
                إجمالي الصيدليات: <?php echo e(number_format($stats['total_pharmacies'])); ?> صيدلية شريكة
            </span>
        </div>
        <div class="overflow-x-auto relative max-h-[360px] sidebar-scroll">
            <table class="w-full text-right text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-550 font-extrabold border-b border-slate-150 sticky top-0 z-10">
                        <th class="p-4.5 bg-slate-50">الصيدلية</th>
                        <th class="p-4.5 text-center bg-slate-50">العيادات المرتبطة</th>
                        <th class="p-4.5 text-center bg-slate-50">الروشتات المستلمة</th>
                        <th class="p-4.5 text-center bg-slate-50">روشتات مصروفة بالفعل</th>
                        <th class="p-4.5 text-center bg-slate-50">معدل الصرف والالتزام</th>
                        <th class="p-4.5 text-center bg-slate-50">تاريخ التسجيل بالمنصة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $topPharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="p-4.5">
                                <div class="font-extrabold text-slate-800 text-sm"><?php echo e($pharmacy['name']); ?></div>
                                <div class="text-[10px] text-slate-400 font-bold mt-0.5"><?php echo e($pharmacy['phone']); ?></div>
                            </td>
                            <td class="p-4.5 text-center font-black text-slate-700 text-sm"><?php echo e($pharmacy['linked_doctors_count']); ?></td>
                            <td class="p-4.5 text-center">
                                <span class="px-3 py-1 bg-teal-50 text-teal-700 border border-teal-100/50 rounded-full text-[10px] font-extrabold">
                                    <?php echo e($pharmacy['prescriptions_received']); ?>

                                </span>
                            </td>
                            <td class="p-4.5 text-center">
                                <span class="px-3 py-1 bg-teal-50/50 text-teal-700 border border-teal-100/50 rounded-full text-[10px] font-extrabold">
                                    <?php echo e($pharmacy['prescriptions_completed']); ?>

                                </span>
                            </td>
                            <td class="p-4.5 text-center">
                                <?php
                                    $r = $pharmacy['fulfillment_rate'];
                                    $rc = $r >= 75 ? 'text-teal-700 bg-teal-50 border-teal-200/50' : ($r >= 40 ? 'text-amber-700 bg-amber-50 border-amber-200/50' : ($r > 0 ? 'text-rose-700 bg-rose-50 border-rose-200/50' : 'text-slate-400 bg-slate-50 border-slate-200/50'));
                                ?>
                                <span class="inline-block px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold border <?php echo e($rc); ?>"><?php echo e($r); ?>%</span>
                            </td>
                            <td class="p-4.5 text-center text-slate-400 font-bold"><?php echo e(optional(\App\Models\Pharmacy::find($pharmacy['id']))?->created_at?->format('Y-m-d') ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400">
                                <div class="text-4xl mb-3">🏥</div>
                                <div class="font-extrabold text-sm text-slate-500">لا توجد صيدليات مرتبطة حالياً</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('growthChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, 'rgba(20, 184, 166, 0.8)');
        gradient.addColorStop(1, 'rgba(20, 184, 166, 0.02)');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
                datasets: [{
                    label: 'تسجيلات جديدة بالمنصة',
                    data: <?php echo json_encode($chartValues, 15, 512) ?>,
                    backgroundColor: gradient,
                    borderColor: '#14b8a6',
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#14b8a6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#0f172a', titleFont: { family: 'Cairo', size: 12, weight: 'bold' }, bodyFont: { family: 'Cairo', size: 12 }, padding: 12, cornerRadius: 12, displayColors: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, font: { family: 'Cairo', size: 10, weight: 'bold' }, color: '#64748b' }, grid: { color: 'rgba(226, 232, 240, 0.5)' } },
                    x: { ticks: { font: { family: 'Cairo', size: 10, weight: 'bold' }, color: '#64748b' }, grid: { display: false } }
                }
            }
        });
    });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>