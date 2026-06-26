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
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            العودة إلى قائمة الأطباء
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-3xl mx-auto flex items-center justify-center text-4xl font-black shadow-xl shadow-blue-200 mb-5">
                    <?php echo e(mb_substr($doctor->name, 0, 1)); ?>

                </div>
                <h3 class="text-xl font-black text-slate-800"><?php echo e($doctor->name); ?></h3>
                <p class="text-sm text-slate-500 font-bold mt-1"><?php echo e($doctor->specialty); ?></p>
                <div class="mt-5 flex justify-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold <?php echo e($doctor->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50' : 'bg-rose-50 text-rose-700 border border-rose-200/50'); ?>">
                        <span class="w-1.5 h-1.5 rounded-full <?php echo e($doctor->is_active ? 'bg-emerald-500' : 'bg-rose-500'); ?>"></span>
                        <?php echo e($doctor->is_active ? 'حساب نشط' : 'حساب معطل'); ?>

                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold <?php echo e($doctor->pharmacy_enabled ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50' : 'bg-slate-50 text-slate-400 border border-slate-200/50'); ?>">
                        🏥 <?php echo e($doctor->pharmacy_enabled ? 'الصيدلية مفعلة' : 'الصيدلية معطلة'); ?>

                    </span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                    تفاصيل العيادة
                </h4>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-500 font-bold">اسم العيادة</span>
                        <span class="font-bold text-slate-800"><?php echo e($doctor->clinic_name); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-500 font-bold">العنوان</span>
                        <span class="font-bold text-slate-800"><?php echo e($doctor->clinic_address); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-500 font-bold">الهاتف</span>
                        <span class="font-bold text-slate-800" dir="ltr"><?php echo e($doctor->phone); ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-slate-500 font-bold">تاريخ الانضمام</span>
                        <span class="font-bold text-slate-800"><?php echo e($doctor->created_at->format('Y-m-d')); ?></span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->patients_count); ?></div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">مريض</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->appointments_count); ?></div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">موعد</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->follow_ups_count); ?></div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">متابعة</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800"><?php echo e($doctor->whatsapp_messages_count); ?></div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">رسالة WA</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800"><?php echo e(count($doctor->default_pharmacy_ids ?? [])); ?></div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">صيدلية</div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-600 rounded-full"></span>
                    إدارة الاشتراك
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2">الباقة الحالية</div>
                            <div class="flex items-center justify-between gap-4 mb-4">
                                <div class="text-2xl font-black text-blue-600 uppercase"><?php echo e($doctor->subscription_plan); ?></div>
                                <div class="text-[10px] text-slate-500 font-bold">تنتهي: <?php echo e($doctor->subscription_ends_at?->format('Y-m-d') ?? 'N/A'); ?></div>
                            </div>
                        </div>
                        <form action="<?php echo e(route('admin.doctors.update-plan', $doctor)); ?>" method="POST" class="space-y-3">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label class="block text-[10px] font-extrabold text-slate-400 mb-1">نوع الباقة</label>
                                <select name="plan" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    <option value="trial" <?php echo e($doctor->subscription_plan === 'trial' ? 'selected' : ''); ?>>تجريبي</option>
                                    <option value="basic" <?php echo e($doctor->subscription_plan === 'basic' ? 'selected' : ''); ?>>أساسي</option>
                                    <option value="pro" <?php echo e($doctor->subscription_plan === 'pro' ? 'selected' : ''); ?>>احترافي</option>
                                    <option value="clinic" <?php echo e($doctor->subscription_plan === 'clinic' ? 'selected' : ''); ?>>عيادة متكاملة</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-extrabold text-slate-400 mb-1">دورة الفاتورة (Billing Cycle)</label>
                                <select name="billing_cycle" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    <option value="monthly" <?php echo e(($doctor->billing_cycle ?? 'monthly') === 'monthly' ? 'selected' : ''); ?>>شهري (Monthly)</option>
                                    <option value="quarterly" <?php echo e(($doctor->billing_cycle ?? 'monthly') === 'quarterly' ? 'selected' : ''); ?>>ربع سنوي - 3 أشهر (Quarterly)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-extrabold text-slate-400 mb-1">تاريخ نهاية الاشتراك</label>
                                <input type="date" name="subscription_ends_at" value="<?php echo e($doctor->subscription_ends_at?->format('Y-m-d')); ?>" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>
                            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-700 text-white py-2 rounded-xl text-xs font-bold transition-all shadow-sm">حفظ التغييرات</button>
                        </form>
                    </div>

                    
                    <div class="p-5 bg-blue-50 rounded-2xl border border-blue-100/50">
                        <div class="text-[10px] font-extrabold text-blue-500 uppercase tracking-wider mb-2">تمديد الفترة</div>
                        <p class="text-xs text-blue-800 font-bold mb-3">إضافة أيام لصلاحية الحساب</p>
                        <form action="<?php echo e(route('admin.doctors.extend-trial', $doctor)); ?>" method="POST" class="flex gap-2">
                            <?php echo csrf_field(); ?>
                            <input type="number" name="days" value="7" min="1" class="w-20 bg-white border border-blue-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition-colors">تمديد</button>
                        </form>
                    </div>

                    
                    <div class="p-5 bg-emerald-50 rounded-2xl border border-emerald-100/50 flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider mb-2 flex justify-between items-center">
                                <span>صيدلية العيادة</span>
                                <?php if($doctor->pharmacy_requested && !$doctor->pharmacy_enabled): ?>
                                    <span class="bg-rose-100 text-rose-700 text-[9px] font-black px-2 py-0.5 rounded-full animate-pulse">مطلوب التفعيل 🔔</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-emerald-800 font-bold mb-4">إدارة الأدوية والمبيعات</p>
                        </div>
                        <form action="<?php echo e(route('admin.doctors.toggle-pharmacy', $doctor)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition-all <?php echo e($doctor->pharmacy_enabled ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-600 border border-slate-200/50 shadow-sm'); ?>">
                                <?php echo e($doctor->pharmacy_enabled ? 'تعطيل الصيدلية' : 'تفعيل الصيدلية'); ?>

                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-5 pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-3" x-data="{ showDeleteModal: false }">
                    <form action="<?php echo e(route('admin.doctors.toggle', $doctor)); ?>" method="POST" class="flex-1">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full py-3.5 rounded-2xl font-extrabold text-sm transition-all <?php echo e($doctor->is_active ? 'bg-rose-50 text-rose-600 border border-rose-200/50 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-600 border border-emerald-200/50 hover:bg-emerald-100'); ?>">
                            <?php echo e($doctor->is_active ? 'تعطيل الحساب فوراً' : 'تفعيل الحساب الآن'); ?>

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

            
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <span class="w-1 h-4 bg-teal-600 rounded-full"></span>
                    الصيدليات المرتبطة
                </h4>
                <?php
                    $linkedPharmacies = \App\Models\Pharmacy::whereIn('id', $doctor->default_pharmacy_ids ?? [])->get();
                ?>
                <?php if($linkedPharmacies->isEmpty()): ?>
                    <div class="text-center py-8">
                        <div class="text-4xl mb-3">🏥</div>
                        <p class="text-xs font-bold text-slate-400">هذا الطبيب غير مرتبط بأي صيدليات حالياً</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <?php $__currentLoopData = $linkedPharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 flex items-center justify-between gap-4 hover:bg-slate-100/30 transition-colors">
                                <div>
                                    <span class="font-bold text-slate-800 text-sm block"><?php echo e($pharmacy->name); ?></span>
                                    <span class="text-[11px] text-slate-400 font-bold mt-0.5 block"><?php echo e($pharmacy->address ?? 'بدون عنوان'); ?></span>
                                </div>
                                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg shrink-0" dir="ltr"><?php echo e($pharmacy->phone ?? '-'); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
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