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
     <?php $__env->slot('title', null, []); ?> ملف الطبيب - <?php echo e($doctor->name); ?> <?php $__env->endSlot(); ?>

    <div class="mb-6">
        <a href="<?php echo e(route('admin.doctors.index')); ?>" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-slate-600 font-bold transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            العودة إلى قائمة الأطباء والعيادات
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-150 p-8 text-center relative overflow-hidden">
                <div class="w-24 h-24 bg-teal-600 text-white rounded-2xl mx-auto flex items-center justify-center text-4xl font-bold mb-5 select-none">
                    <?php echo e(mb_substr($doctor->name, 0, 1)); ?>

                </div>
                <h3 class="text-lg font-black text-slate-800"><?php echo e($doctor->name); ?></h3>
                <p class="text-xs text-slate-400 font-bold mt-1.5"><?php echo e($doctor->specialty); ?></p>
                <p class="text-[11px] text-slate-400 font-medium mt-1 select-all" dir="ltr"><?php echo e($doctor->email); ?></p>
                
                <div class="mt-5 flex justify-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-extrabold <?php echo e($doctor->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-100/50' : 'bg-rose-50 text-rose-700 border border-rose-100/50'); ?>">
                        <span class="w-1.5 h-1.5 rounded-full <?php echo e($doctor->is_active ? 'bg-emerald-500' : 'bg-rose-500'); ?>"></span>
                        <?php echo e($doctor->is_active ? 'حساب نشط' : 'حساب معطل'); ?>

                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-extrabold <?php echo e($doctor->pharmacy_enabled ? 'bg-teal-50 text-teal-700 border border-teal-100/50' : 'bg-slate-50 text-slate-400 border border-slate-200/50'); ?>">
                        🏥 <?php echo e($doctor->pharmacy_enabled ? 'الصيدلية مفعلة' : 'الصيدلية معطلة'); ?>

                    </span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-150 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-4 flex items-center gap-2 text-right">
                    <span class="w-1 h-4 bg-teal-500 rounded-full"></span>
                    تفاصيل العيادة والاتصال
                </h4>
                <div class="space-y-3.5 text-xs text-right">
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-450 font-bold">اسم العيادة</span>
                        <span class="font-bold text-slate-700"><?php echo e($doctor->clinic_name); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-450 font-bold">العنوان التفصيلي</span>
                        <span class="font-bold text-slate-700"><?php echo e($doctor->clinic_address); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-450 font-bold">رقم الهاتف</span>
                        <span class="font-bold text-slate-700" dir="ltr"><?php echo e($doctor->phone); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-450 font-bold">البريد الإلكتروني</span>
                        <span class="font-bold text-slate-700 select-all" dir="ltr"><?php echo e($doctor->email); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-450 font-bold">تاريخ الانضمام</span>
                        <span class="font-bold text-slate-700"><?php echo e($doctor->created_at->format('Y-m-d')); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-slate-450 font-bold">تاريخ انتهاء الاشتراك</span>
                        <span class="font-bold <?php echo e($doctor->subscription_ends_at && $doctor->subscription_ends_at->isPast() ? 'text-rose-600' : 'text-slate-700'); ?>"><?php echo e($doctor->subscription_ends_at?->format('Y-m-d') ?? 'غير محدد'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-150 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mx-auto mb-2 text-sm">👤</div>
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->patients_count); ?></div>
                    <div class="text-[9px] text-slate-400 font-extrabold mt-1">مريض مسجل</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-150 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mx-auto mb-2 text-sm">📅</div>
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->appointments_count); ?></div>
                    <div class="text-[9px] text-slate-400 font-extrabold mt-1">موعد محجوز</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-150 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-2 text-sm">🔄</div>
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->follow_ups_count); ?></div>
                    <div class="text-[9px] text-slate-400 font-extrabold mt-1">متابعة مجدولة</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-150 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2 text-sm">💬</div>
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->whatsapp_messages_count); ?></div>
                    <div class="text-[9px] text-slate-400 font-extrabold mt-1">رسالة واتساب</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-150 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-2 text-sm">🏥</div>
                    <div class="text-2xl font-black text-slate-800"><?php echo e(count($doctor->default_pharmacy_ids ?? [])); ?></div>
                    <div class="text-[9px] text-slate-400 font-extrabold mt-1">صيدلية شريكة</div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl shadow-sm border border-slate-150 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-5 flex items-center gap-2 text-right">
                    <span class="w-1.5 h-4.5 bg-teal-600 rounded-full"></span>
                    إدارة وصلاحيات الاشتراك
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    
                    <div class="p-5 bg-slate-50/50 rounded-2xl border border-slate-150 flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 text-right">نوع الباقة وتاريخ الصلاحية</div>
                            <div class="flex items-center justify-between gap-4 mb-4">
                                <div class="text-2xl font-black text-teal-600 uppercase"><?php echo e($doctor->subscription_plan); ?></div>
                                <div class="text-[10px] text-slate-500 font-bold">ينتهي: <?php echo e($doctor->subscription_ends_at?->format('Y-m-d') ?? 'غير محدد'); ?></div>
                            </div>
                        </div>
                        <form action="<?php echo e(route('admin.doctors.update-plan', $doctor)); ?>" method="POST" class="space-y-4 text-right">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 mb-1.5 mr-1">نوع باقة الاشتراك</label>
                                <select name="plan" id="plan-select" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500">
                                    <option value="trial" <?php echo e($doctor->subscription_plan === 'trial' ? 'selected' : ''); ?>>فترة تجريبية (Trial)</option>
                                    <option value="basic" <?php echo e($doctor->subscription_plan === 'basic' ? 'selected' : ''); ?>>باقة Starter (Basic)</option>
                                    <option value="pro" <?php echo e($doctor->subscription_plan === 'pro' ? 'selected' : ''); ?>>باقة Pro (Pro)</option>
                                    <option value="clinic" <?php echo e($doctor->subscription_plan === 'clinic' ? 'selected' : ''); ?>>باقة Clinic (Clinic)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 mb-1.5 mr-1">دورة الفوترة</label>
                                <select name="billing_cycle" id="billing-cycle-select" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500">
                                    <option value="monthly" <?php echo e(($doctor->billing_cycle ?? 'monthly') === 'monthly' ? 'selected' : ''); ?>>دفع شهري</option>
                                    <option value="quarterly" <?php echo e(($doctor->billing_cycle ?? 'monthly') === 'quarterly' ? 'selected' : ''); ?>>دفع ربع سنوي (3 أشهر)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 mb-1.5 mr-1">تاريخ نهاية صلاحية الاشتراك</label>
                                <input type="date" name="subscription_ends_at" id="subscription-ends-at-input" value="<?php echo e($doctor->subscription_ends_at?->format('Y-m-d')); ?>" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500">
                            </div>
                            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm cursor-pointer text-center">حفظ تفاصيل الباقة</button>
                        </form>
                    </div>

                    
                    <div class="p-5 bg-slate-50/50 border border-slate-150 rounded-2xl flex flex-col justify-between text-right">
                        <div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">تمديد صلاحية الحساب</div>
                            <p class="text-xs text-slate-750 font-bold mb-3">إضافة أيام إضافية لصلاحية الحساب الحالي</p>
                        </div>
                        <form action="<?php echo e(route('admin.doctors.extend-trial', $doctor)); ?>" method="POST" class="space-y-4">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 mb-1.5 mr-1">عدد الأيام المضافة</label>
                                <input type="number" name="days" value="7" min="1" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500">
                            </div>
                            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer shadow-sm">تمديد الصلاحية الآن</button>
                        </form>
                    </div>

                    
                    <div class="p-5 bg-emerald-50 rounded-2xl border border-emerald-100/50 flex flex-col justify-between text-right">
                        <div>
                            <div class="text-[10px] font-black text-emerald-600 uppercase tracking-wider mb-2 flex justify-between items-center">
                                <span>صيدلية العيادة</span>
                                <?php if($doctor->pharmacy_requested && !$doctor->pharmacy_enabled): ?>
                                    <span class="bg-rose-100 text-rose-700 text-[8px] font-black px-2 py-0.5 rounded-full animate-pulse">مطلوب التفعيل 🔔</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-emerald-800 font-bold mb-4">تمكين العيادة من إدارة الأدوية الخاصة بها ومبيعات المرضى.</p>
                        </div>
                        <form action="<?php echo e(route('admin.doctors.toggle-pharmacy', $doctor)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer <?php echo e($doctor->pharmacy_enabled ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-500/10' : 'bg-white hover:bg-slate-50 text-slate-655 border border-slate-200 shadow-sm'); ?>">
                                <?php echo e($doctor->pharmacy_enabled ? 'تعطيل الصيدلية للعيادة' : 'تمكين وتفعيل الصيدلية'); ?>

                            </button>
                        </form>
                    </div>
                </div>

                
                <div class="mt-5 pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-3" x-data="{ showDeleteModal: false }">
                    <form action="<?php echo e(route('admin.doctors.toggle', $doctor)); ?>" method="POST" class="flex-1">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full py-3.5 rounded-2xl font-extrabold text-sm transition-all cursor-pointer <?php echo e($doctor->is_active ? 'bg-rose-50 text-rose-600 border border-rose-200/50 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-600 border border-emerald-200/50 hover:bg-emerald-100'); ?>">
                            <?php echo e($doctor->is_active ? 'تعطيل وإيقاف حساب العيادة فوراً' : 'تفعيل وإعادة تشغيل الحساب الآن'); ?>

                        </button>
                    </form>
                    
                    <button type="button" @click="showDeleteModal = true" class="flex-1 py-3.5 rounded-2xl font-extrabold text-sm bg-rose-600 hover:bg-rose-700 text-white shadow-md shadow-rose-500/10 transition-all cursor-pointer">
                        حذف حساب الطبيب
                    </button>

                    
                    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                        <div @click.away="showDeleteModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden border border-slate-100 text-right" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100">
                            <div class="p-6 border-b border-slate-100 bg-rose-50/50 text-right">
                                <h3 class="font-extrabold text-slate-800 flex items-center gap-2 text-base justify-start">
                                    <svg class="w-5.5 h-5.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    تأكيد نقل الطبيب لسلة المهملات
                                </h3>
                                <p class="text-xs text-slate-500 mt-1.5">أنت على وشك حذف حساب الدكتور: <strong class="text-slate-800"><?php echo e($doctor->name); ?></strong></p>
                            </div>
                            <div class="p-6 text-slate-600 text-xs leading-relaxed text-right">
                                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-slate-700 flex gap-2.5 items-start font-semibold">
                                    <span class="text-lg">ℹ️</span>
                                    <span>سيتم نقل حساب الطبيب إلى سلة المهملات (تعطيل مؤقت). ستتمكن من مراجعة الطبيب واستعادته أو حذفه نهائياً لاحقاً.</span>
                                </div>
                            </div>
                            <div class="p-6 bg-slate-50 flex items-center gap-3 justify-end border-t border-slate-100">
                                <button type="button" @click="showDeleteModal = false" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">إلغاء</button>
                                <form action="<?php echo e(route('admin.doctors.destroy', $doctor)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-rose-500/10">
                                        تأكيد الحذف المؤقت
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl shadow-sm border border-slate-150 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-5 flex items-center gap-2 text-right">
                    <span class="w-1.5 h-4.5 bg-teal-600 rounded-full"></span>
                    شبكة الصيدليات الخارجية المرتبطة
                </h4>
                <?php
                    $linkedPharmacies = \App\Models\Pharmacy::whereIn('id', $doctor->default_pharmacy_ids ?? [])->get();
                ?>
                <?php if($linkedPharmacies->isEmpty()): ?>
                    <div class="text-center py-8">
                        <div class="text-4xl mb-3 select-none">🏥</div>
                        <p class="text-xs font-bold text-slate-400">هذا الطبيب لم يقم بربط أي صيدليات خارجية بحسابه حالياً</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php $__currentLoopData = $linkedPharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-150 flex items-center justify-between gap-4 hover:bg-slate-100/30 transition-colors text-right">
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-800 text-sm block truncate"><?php echo e($pharmacy->name); ?></span>
                                    <span class="text-[10px] text-slate-450 font-bold mt-1 block truncate"><?php echo e($pharmacy->address ?? 'لا يوجد تفاصيل للعنوان'); ?></span>
                                </div>
                                <span class="text-xs font-bold text-teal-600 bg-teal-50 border border-teal-100/50 px-3 py-1.5 rounded-xl shrink-0 select-all" dir="ltr"><?php echo e($pharmacy->phone ?? '-'); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const planSelect = document.getElementById('plan-select');
            const billingCycleSelect = document.getElementById('billing-cycle-select');
            const endsAtInput = document.getElementById('subscription-ends-at-input');

            if (planSelect && billingCycleSelect && endsAtInput) {
                function updateDate() {
                    const plan = planSelect.value;
                    const cycle = billingCycleSelect.value;
                    const today = new Date();

                    if (plan === 'trial') {
                        today.setDate(today.getDate() + 14);
                    } else if (cycle === 'quarterly') {
                        today.setMonth(today.getMonth() + 3);
                    } else {
                        today.setMonth(today.getMonth() + 1);
                    }

                    const yyyy = today.getFullYear();
                    let mm = today.getMonth() + 1; // Months start at 0
                    let dd = today.getDate();

                    if (dd < 10) dd = '0' + dd;
                    if (mm < 10) mm = '0' + mm;

                    endsAtInput.value = yyyy + '-' + mm + '-' + dd;
                }

                planSelect.addEventListener('change', updateDate);
                billingCycleSelect.addEventListener('change', updateDate);
            }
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/admin/doctors/show.blade.php ENDPATH**/ ?>