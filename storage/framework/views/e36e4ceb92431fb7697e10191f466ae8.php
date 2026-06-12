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
    <div class="mb-8 animate-fadeIn" x-data="doctorApproval()" id="pending-doctors-section">
        <div class="bg-gradient-to-br from-amber-50/70 via-white to-amber-50/35 rounded-3xl border border-amber-200/70 shadow-sm shadow-amber-500/5 overflow-hidden">
            <div class="p-6 border-b border-amber-100 flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 bg-gradient-to-tr from-amber-500 to-orange-450 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-lg">طلبات تسجيل معلقة</h3>
                        <p class="text-xs text-amber-700/80 font-bold mt-0.5"><?php echo e($pendingDoctors->count()); ?> طبيب ينتظر مراجعة حسابه وتفعيله</p>
                    </div>
                </div>
                <span class="bg-amber-500 text-white text-xs font-black px-4.5 py-2 rounded-full shadow-sm shadow-amber-500/20 animate-pulse">
                    <?php echo e($pendingDoctors->count()); ?> طلب معلق
                </span>
            </div>

            <div class="divide-y divide-amber-100/50">
                <?php $__currentLoopData = $pendingDoctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pending): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-6 hover:bg-amber-50/20 transition-all duration-300" id="pending-row-<?php echo e($pending->id); ?>">
                    <div class="flex items-center justify-between flex-wrap gap-6">
                        
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 via-indigo-500 to-indigo-600 text-white rounded-2xl flex items-center justify-center font-black text-xl shadow-md shadow-blue-500/10">
                                <?php echo e(mb_substr($pending->name, 0, 1)); ?>

                            </div>
                            <div>
                                <div class="font-extrabold text-slate-800 text-base"><?php echo e($pending->name); ?></div>
                                <div class="text-xs text-slate-500 flex items-center gap-3.5 flex-wrap mt-1">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                        <?php echo e($pending->email); ?>

                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                        <?php echo e($pending->clinic_name); ?>

                                    </span>
                                    <span class="px-2.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-extrabold"><?php echo e($pending->specialty); ?></span>
                                </div>
                                <div class="text-[10px] text-slate-400 flex items-center gap-1 mt-1.5 font-bold">
                                    <svg class="w-3.5 h-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    تاريخ التسجيل: <?php echo e($pending->created_at->format('Y-m-d h:i A')); ?> (<?php echo e($pending->created_at->diffForHumans()); ?>)
                                </div>
                            </div>
                        </div>

                        
                        <div class="flex items-center gap-3">
                            <button @click="approveDoctor(<?php echo e($pending->id); ?>, '<?php echo e($pending->name); ?>')"
                                    :disabled="processing"
                                    class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-500/10 hover:shadow-lg hover:shadow-emerald-500/20 active:scale-95 disabled:opacity-50 select-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                                قبول الطبيب
                            </button>
                            <button @click="openRejectModal(<?php echo e($pending->id); ?>, '<?php echo e($pending->name); ?>')"
                                    :disabled="processing"
                                    class="flex items-center gap-2 bg-rose-50 hover:bg-rose-100 text-rose-600 px-5 py-2.5 rounded-xl text-xs font-bold transition-all border border-rose-200/50 shadow-sm active:scale-95 disabled:opacity-50 select-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                                رفض الطلب
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div x-show="showRejectModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div @click.away="showRejectModal = false"
                 class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden border border-slate-100"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="scale-95 opacity-0"
                 x-transition:enter-end="scale-100 opacity-100">
                <div class="p-6 border-b border-slate-100 bg-rose-50/50">
                    <h3 class="font-extrabold text-slate-800 flex items-center gap-2 text-base">
                        <svg class="w-5.5 h-5.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        رفض طلب التسجيل
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5">سيتم إرسال بريد إلكتروني تلقائي للدكتور: <strong x-text="rejectDoctorName" class="text-slate-800"></strong></p>
                </div>
                <div class="p-6">
                    <label class="block text-xs font-bold text-slate-600 mb-2">سبب الرفض (اختياري)</label>
                    <textarea x-model="rejectionReason" rows="3" placeholder="يرجى كتابة سبب الرفض هنا ليتم تضمينه في البريد الإلكتروني..." class="w-full border border-slate-200 rounded-2xl p-4 text-xs focus:ring-4 focus:ring-rose-100 focus:border-rose-500 outline-none resize-none transition-all placeholder-slate-400"></textarea>
                </div>
                <div class="p-6 bg-slate-50 flex items-center gap-3 justify-end border-t border-slate-100">
                    <button @click="showRejectModal = false" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">إلغاء</button>
                    <button @click="confirmReject()" :disabled="processing"
                            class="bg-rose-650 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-rose-500/10 disabled:opacity-50">
                        تأكيد الرفض وإرسال الإشعار
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function doctorApproval() {
            return {
                processing: false,
                showRejectModal: false,
                rejectDoctorId: null,
                rejectDoctorName: '',
                rejectionReason: '',

                async approveDoctor(doctorId, doctorName) {
                    if (!confirm(`هل تريد الموافقة على حساب الدكتور ${doctorName}؟`)) return;
                    this.processing = true;

                    try {
                        const response = await fetch(`/admin/doctors/${doctorId}/approve`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        const data = await response.json();

                        if (data.success) {
                            const row = document.getElementById(`pending-row-${doctorId}`);
                            if (row) {
                                row.style.transition = 'all 0.3s ease';
                                row.style.opacity = '0';
                                row.style.maxHeight = '0';
                                row.style.overflow = 'hidden';
                                setTimeout(() => {
                                    row.remove();
                                    // If no pending rows left, refresh page or hide section
                                    const section = document.getElementById('pending-doctors-section');
                                    if (section && section.querySelectorAll('[id^="pending-row-"]').length === 0) {
                                        section.remove();
                                    }
                                }, 300);
                            }
                            if (window._pendingCount > 0) window._pendingCount--;
                        }
                    } catch (e) {
                        alert('حدث خطأ أثناء المعالجة');
                    } finally {
                        this.processing = false;
                    }
                },

                openRejectModal(doctorId, doctorName) {
                    this.rejectDoctorId = doctorId;
                    this.rejectDoctorName = doctorName;
                    this.rejectionReason = '';
                    this.showRejectModal = true;
                },

                async confirmReject() {
                    this.processing = true;

                    try {
                        const response = await fetch(`/admin/doctors/${this.rejectDoctorId}/reject`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ rejection_reason: this.rejectionReason })
                        });
                        const data = await response.json();

                        if (data.success) {
                            this.showRejectModal = false;
                            const row = document.getElementById(`pending-row-${this.rejectDoctorId}`);
                            if (row) {
                                row.style.transition = 'all 0.3s ease';
                                row.style.opacity = '0';
                                row.style.maxHeight = '0';
                                row.style.overflow = 'hidden';
                                setTimeout(() => {
                                    row.remove();
                                    const section = document.getElementById('pending-doctors-section');
                                    if (section && section.querySelectorAll('[id^="pending-row-"]').length === 0) {
                                        section.remove();
                                    }
                                }, 300);
                            }
                            if (window._pendingCount > 0) window._pendingCount--;
                        }
                    } catch (e) {
                        alert('حدث خطأ أثناء المعالجة');
                    } finally {
                        this.processing = false;
                    }
                }
            };
        }
    </script>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي الأطباء','value' => $stats['total_doctors'],'color' => 'blue','trend' => ''.e($stats['new_doctors_this_month'] > 0 ? '+' . $stats['new_doctors_this_month'] : '').'','subtext' => 'جديد هذا الشهر']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي الأطباء','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['total_doctors']),'color' => 'blue','trend' => ''.e($stats['new_doctors_this_month'] > 0 ? '+' . $stats['new_doctors_this_month'] : '').'','subtext' => 'جديد هذا الشهر']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'دخل شهري تقديري','value' => number_format($stats['estimated_monthly_revenue']) . ' ج.م','color' => 'yellow','subtext' => 'بناءً على الاشتراكات الفعلية']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'دخل شهري تقديري','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['estimated_monthly_revenue']) . ' ج.م'),'color' => 'yellow','subtext' => 'بناءً على الاشتراكات الفعلية']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي المرضى','value' => number_format($stats['total_patients']),'color' => 'green','subtext' => 'عبر جميع العيادات']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي المرضى','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['total_patients'])),'color' => 'green','subtext' => 'عبر جميع العيادات']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'إجمالي المواعيد','value' => number_format($stats['total_appointments']),'color' => 'red','subtext' => 'عبر المنصة']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'إجمالي المواعيد','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['total_appointments'])),'color' => 'red','subtext' => 'عبر المنصة']); ?>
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

    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-amber-50 to-white border border-amber-100/70 p-5 rounded-2xl shadow-sm text-center hover:-translate-y-1 hover:shadow-md transition-all duration-300">
            <div class="text-3xl font-extrabold text-amber-600"><?php echo e($stats['trial_doctors']); ?></div>
            <div class="text-[10px] text-amber-700/80 font-extrabold tracking-wider mt-1 uppercase">فترة تجريبية</div>
        </div>
        <div class="bg-gradient-to-br from-blue-50 to-white border border-blue-100/70 p-5 rounded-2xl shadow-sm text-center hover:-translate-y-1 hover:shadow-md transition-all duration-300">
            <div class="text-3xl font-extrabold text-blue-600"><?php echo e($stats['basic_doctors']); ?></div>
            <div class="text-[10px] text-blue-700/80 font-extrabold tracking-wider mt-1 uppercase">أساسي (299 ج.م)</div>
        </div>
        <div class="bg-gradient-to-br from-emerald-50 to-white border border-emerald-100/70 p-5 rounded-2xl shadow-sm text-center hover:-translate-y-1 hover:shadow-md transition-all duration-300">
            <div class="text-3xl font-extrabold text-emerald-600"><?php echo e($stats['pro_doctors']); ?></div>
            <div class="text-[10px] text-emerald-700/80 font-extrabold tracking-wider mt-1 uppercase">احترافي (599 ج.م)</div>
        </div>
        <div class="bg-gradient-to-br from-purple-50 to-white border border-purple-100/70 p-5 rounded-2xl shadow-sm text-center hover:-translate-y-1 hover:shadow-md transition-all duration-300">
            <div class="text-3xl font-extrabold text-purple-600"><?php echo e($stats['clinic_doctors']); ?></div>
            <div class="text-[10px] text-purple-700/80 font-extrabold tracking-wider mt-1 uppercase">عيادة متكاملة (1,499 ج.م)</div>
        </div>
    </div>

    
    <div class="mb-8">
        <h3 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2 tracking-tight">
            <span class="w-1.5 h-4.5 bg-indigo-600 rounded-full"></span>
            تحليلات شبكة الصيدليات وتدفق الروشتات
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Pharmacies -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl shadow-sm shadow-emerald-500/5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">إجمالي الصيدليات</span>
                </div>
                <div class="text-3xl font-extrabold text-slate-800"><?php echo e(number_format($stats['total_pharmacies'])); ?></div>
                <div class="text-xs text-slate-450 mt-1.5">صيدلية مسجلة على المنصة</div>
            </div>

            <!-- Linked Connections -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-teal-50 text-teal-600 rounded-xl shadow-sm shadow-teal-500/5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">الروابط النشطة</span>
                </div>
                <div class="text-3xl font-extrabold text-slate-800"><?php echo e(number_format($stats['total_linked_connections'])); ?></div>
                <div class="text-xs text-slate-450 mt-1.5">ارتباط طبيب بصيدلية خارجية</div>
            </div>

            <!-- Dispatched Prescriptions -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl shadow-sm shadow-blue-500/5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">الروشتات المرسلة</span>
                </div>
                <div class="text-3xl font-extrabold text-slate-800"><?php echo e(number_format($stats['total_dispatched_prescriptions'])); ?></div>
                <div class="text-xs text-slate-450 mt-1.5">مشاركتها مع الصيدليات للتسهيل</div>
            </div>

            <!-- Fulfillment Rate -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-3">
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl shadow-sm shadow-indigo-500/5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">معدل الصرف الفعلي</span>
                </div>
                <div class="text-3xl font-extrabold text-slate-850"><?php echo e($stats['prescription_fulfillment_rate']); ?>%</div>
                <div class="mt-2.5 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-500 to-blue-500 h-full rounded-full" style="width: <?php echo e($stats['prescription_fulfillment_rate']); ?>%"></div>
                </div>
                <div class="text-[9px] text-slate-400 mt-2 flex justify-between font-bold">
                    <span>صُرِفَت: <?php echo e(number_format($stats['total_completed_prescriptions'])); ?></span>
                    <span>معلقة: <?php echo e(number_format($stats['total_dispatched_prescriptions'] - $stats['total_completed_prescriptions'])); ?></span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Growth Chart -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between">
            <div class="mb-4">
                <h3 class="font-extrabold text-slate-800 text-sm tracking-tight">نمو التسجيلات للأطباء</h3>
                <p class="text-[10px] text-slate-400 font-bold mt-0.5">عدد الحسابات الجديدة المسجلة شهرياً (آخر 6 أشهر)</p>
            </div>
            <div class="relative h-[290px] w-full">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <!-- System Alerts & Stats -->
        <div class="bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 rounded-3xl shadow-lg border border-slate-950 p-6 text-white flex flex-col justify-between">
            <div>
                <h3 class="font-extrabold text-base mb-4 flex items-center gap-2 text-slate-100">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    تنبيهات حالة النظام
                </h3>
                <div class="space-y-3 max-h-[200px] overflow-y-auto pr-1">
                    <?php $__empty_1 = true; $__currentLoopData = $systemAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center gap-3 p-3.5 rounded-xl backdrop-blur-sm
                            <?php echo e($alert['type'] === 'danger' ? 'bg-rose-500/10 border border-rose-500/25' : ''); ?>

                            <?php echo e($alert['type'] === 'warning' ? 'bg-amber-500/10 border border-amber-500/25' : ''); ?>

                            <?php echo e($alert['type'] === 'info' ? 'bg-slate-800/40 border border-slate-700/20' : ''); ?>

                        ">
                            <span class="text-lg"><?php echo e($alert['icon']); ?></span>
                            <span class="text-xs font-bold text-slate-200"><?php echo e($alert['message']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-6 text-center">
                            <div class="text-3xl mb-2.5">✨</div>
                            <p class="text-xs text-slate-400 font-bold">لا توجد تنبيهات نشطة حالياً</p>
                            <p class="text-[10px] text-slate-500 mt-1">النظام يعمل بأعلى كفاءة واستقرار</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-slate-800/60 space-y-2.5">
                <div class="flex justify-between items-center p-3.5 bg-slate-800/40 rounded-xl border border-slate-800/20">
                    <span class="text-slate-400 text-xs font-bold">اشتراكات أطباء منتهية الصلاحية</span>
                    <span class="text-base font-black text-orange-400"><?php echo e($stats['expired_doctors']); ?></span>
                </div>
                <div class="flex justify-between items-center p-3.5 bg-slate-800/40 rounded-xl border border-slate-800/20">
                    <span class="text-slate-400 text-xs font-bold">الأطباء الجدد هذا الأسبوع</span>
                    <span class="text-base font-black text-emerald-400"><?php echo e($stats['new_doctors_this_week']); ?></span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Recent Doctors -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col justify-between">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-extrabold text-slate-800 text-sm tracking-tight">آخر الأطباء المنضمين حديثاً</h3>
                <a href="<?php echo e(route('admin.doctors.index')); ?>" class="text-blue-600 text-xs font-extrabold hover:underline">عرض الكل</a>
            </div>
            <div class="divide-y divide-slate-50 flex-1">
                <?php $__currentLoopData = $recentDoctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-4.5 flex justify-between items-center hover:bg-slate-50/50 transition-colors duration-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-tr from-blue-50 to-indigo-50 border border-blue-100 text-blue-650 rounded-xl flex items-center justify-center font-black text-sm shadow-sm shadow-blue-500/5">
                                <?php echo e(mb_substr($doc->name, 0, 1)); ?>

                            </div>
                            <div>
                                <a href="<?php echo e(route('admin.doctors.show', $doc)); ?>" class="font-extrabold text-slate-800 text-sm hover:text-blue-600 transition-colors"><?php echo e($doc->name); ?></a>
                                <div class="text-[10px] text-slate-400 mt-0.5 font-bold"><?php echo e($doc->specialty); ?> - <?php echo e($doc->clinic_name); ?> | 🏥 صيدليات: <?php echo e(count($doc->default_pharmacy_ids ?? [])); ?></div>
                            </div>
                        </div>
                        <div class="text-left shrink-0">
                            <?php
                                $planColors = [
                                    'trial' => 'bg-amber-50 text-amber-700 border border-amber-100/50',
                                    'basic' => 'bg-blue-50 text-blue-700 border border-blue-100/50',
                                    'pro' => 'bg-emerald-50 text-emerald-700 border border-emerald-100/50',
                                    'clinic' => 'bg-purple-50 text-purple-700 border border-purple-100/50',
                                ];
                                $planLabels = ['trial' => 'تجريبي', 'basic' => 'أساسي', 'pro' => 'احترافي', 'clinic' => 'عيادة متكاملة'];
                            ?>
                            <span class="inline-block px-2.5 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider <?php echo e($planColors[$doc->subscription_plan] ?? 'bg-slate-50 text-slate-500'); ?>">
                                <?php echo e($planLabels[$doc->subscription_plan] ?? $doc->subscription_plan); ?>

                            </span>
                            <div class="text-[9px] text-slate-400 mt-1 font-bold"><?php echo e($doc->created_at->format('Y-m-d')); ?></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Revenue Breakdown -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between">
            <h3 class="font-extrabold text-slate-800 text-sm tracking-tight mb-5">تفاصيل وتقديرات الدخل الشهري</h3>
            <div class="space-y-4 flex-1 flex flex-col justify-between">
                <?php
                    $revenueBreakdown = [
                        ['plan' => 'الباقة الأساسية', 'count' => $stats['basic_doctors'], 'price' => 299, 'color' => 'blue', 'bg' => 'from-blue-50/50 to-white', 'border' => 'border-blue-100/60', 'text' => 'text-blue-700'],
                        ['plan' => 'الباقة الاحترافية', 'count' => $stats['pro_doctors'], 'price' => 599, 'color' => 'emerald', 'bg' => 'from-emerald-50/50 to-white', 'border' => 'border-emerald-100/60', 'text' => 'text-emerald-700'],
                        ['plan' => 'باقة العيادة المتكاملة', 'count' => $stats['clinic_doctors'], 'price' => 1499, 'color' => 'purple', 'bg' => 'from-purple-50/50 to-white', 'border' => 'border-purple-100/60', 'text' => 'text-purple-700'],
                    ];
                ?>

                <div class="space-y-3">
                    <?php $__currentLoopData = $revenueBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r <?php echo e($item['bg']); ?> rounded-2xl border <?php echo e($item['border']); ?> shadow-sm">
                            <div>
                                <div class="font-extrabold text-slate-800 text-xs"><?php echo e($item['plan']); ?></div>
                                <div class="text-[10px] text-slate-450 mt-1 font-bold"><?php echo e($item['count']); ?> طبيب × <?php echo e(number_format($item['price'])); ?> ج.م</div>
                            </div>
                            <div class="text-sm font-black <?php echo e($item['text']); ?>">
                                <?php echo e(number_format($item['count'] * $item['price'])); ?> ج.م
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="flex items-center justify-between p-5 bg-gradient-to-r from-slate-900 to-slate-950 rounded-2xl border border-slate-900 shadow-lg shadow-slate-900/10 mt-3 select-none">
                    <span class="font-extrabold text-white text-sm">إجمالي الإيرادات المتوقعة</span>
                    <span class="text-xl font-black text-emerald-400"><?php echo e(number_format($stats['estimated_monthly_revenue'])); ?> ج.م</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Active Pharmacies (ROUNDED PRECISE TABLE LAYOUT) -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h3 class="font-extrabold text-slate-800 text-sm tracking-tight">أكثر الصيدليات نشاطاً في المنصة</h3>
                <p class="text-[10px] text-slate-400 font-bold mt-0.5">مرتبة تنازلياً حسب إجمالي الروشتات المستلمة من الأطباء</p>
            </div>
            <span class="text-[10px] bg-slate-50 border border-slate-100 text-slate-450 font-bold px-3 py-1.5 rounded-xl">إجمالي الصيدليات: <?php echo e(number_format($stats['total_pharmacies'])); ?></span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 font-bold border-b border-slate-100">
                        <th class="p-4.5">الصيدلية</th>
                        <th class="p-4.5 text-center">الأطباء المرتبطين</th>
                        <th class="p-4.5 text-center">الروشتات المستلمة</th>
                        <th class="p-4.5 text-center">الروشتات المصروفة</th>
                        <th class="p-4.5 text-center">نسبة الصرف الفعلية</th>
                        <th class="p-4.5 text-center">تاريخ التسجيل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php $__empty_1 = true; $__currentLoopData = $topPharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/30 transition-colors duration-150">
                            <td class="p-4.5">
                                <div class="font-extrabold text-slate-800 text-sm"><?php echo e($pharmacy['name']); ?></div>
                                <div class="text-[10px] text-slate-400 mt-1 font-bold"><?php echo e($pharmacy['phone']); ?> | <?php echo e($pharmacy['address']); ?></div>
                            </td>
                            <td class="p-4.5 text-center font-black text-slate-700">
                                <?php echo e($pharmacy['linked_doctors_count']); ?>

                            </td>
                            <td class="p-4.5 text-center">
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 border border-blue-100/50 rounded-full text-[10px] font-extrabold">
                                    <?php echo e($pharmacy['prescriptions_received']); ?> روشتة
                                </span>
                            </td>
                            <td class="p-4.5 text-center">
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-100/50 rounded-full text-[10px] font-extrabold">
                                    <?php echo e($pharmacy['prescriptions_completed']); ?> روشتة
                                </span>
                            </td>
                            <td class="p-4.5 text-center">
                                <?php
                                    $rate = $pharmacy['fulfillment_rate'];
                                    $rateColor = 'text-slate-600 bg-slate-50 border border-slate-100';
                                    if ($rate >= 75) {
                                        $rateColor = 'text-emerald-700 bg-emerald-50 border border-emerald-150';
                                    } elseif ($rate >= 40) {
                                        $rateColor = 'text-amber-700 bg-amber-50 border border-amber-150';
                                    } elseif ($rate > 0) {
                                        $rateColor = 'text-rose-700 bg-rose-50 border border-rose-150';
                                    }
                                ?>
                                <span class="inline-block px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold <?php echo e($rateColor); ?>">
                                    <?php echo e($rate); ?>%
                                </span>
                            </td>
                            <td class="p-4.5 text-center text-slate-400 font-bold">
                                <?php
                                    $phModel = \App\Models\Pharmacy::find($pharmacy['id']);
                                ?>
                                <?php echo e($phModel ? $phModel->created_at->format('Y-m-d') : '-'); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400">
                                <div class="text-4xl mb-3">🏥</div>
                                <div class="font-extrabold text-sm text-slate-500">لا توجد بيانات صيدليات مسجلة حالياً</div>
                                <div class="text-xs text-slate-400 mt-1">عند تسجيل صيدليات جديدة ومشاركتها مع الأطباء ستظهر البيانات هنا</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('growthChart');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            
            // Create premium gradient fill
            const gradient = ctx.createLinearGradient(0, 0, 0, 280);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.9)');
            gradient.addColorStop(1, 'rgba(59, 130, 246, 0.08)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
                    datasets: [{
                        label: 'تسجيلات جديدة',
                        data: <?php echo json_encode($chartValues, 15, 512) ?>,
                        backgroundColor: gradient,
                        borderColor: '#4f46e5',
                        borderWidth: 2,
                        borderRadius: 10,
                        borderSkipped: false,
                        barPercentage: 0.5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleFont: { family: 'Cairo', size: 12, weight: 'bold' },
                            bodyFont: { family: 'Cairo', size: 12 },
                            padding: 12,
                            cornerRadius: 12,
                            displayColors: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { 
                                stepSize: 1, 
                                font: { family: 'Cairo', size: 10, weight: 'bold' },
                                color: '#64748b'
                            },
                            grid: { color: 'rgba(226, 232, 240, 0.5)' }
                        },
                        x: {
                            ticks: { 
                                font: { family: 'Cairo', size: 10, weight: 'bold' },
                                color: '#64748b'
                            },
                            grid: { display: false }
                        }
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