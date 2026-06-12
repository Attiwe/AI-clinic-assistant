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
     <?php $__env->slot('title', null, []); ?> إدارة الأطباء <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">إجمالي الأطباء</div>
            <div class="text-2xl font-black text-slate-800 mt-1"><?php echo e($doctors->total()); ?></div>
        </div>
        <div class="bg-amber-50/50 rounded-2xl p-5 border border-amber-100/50 shadow-sm">
            <div class="text-[10px] font-extrabold text-amber-600 uppercase tracking-wider">فترة تجريبية</div>
            <div class="text-2xl font-black text-amber-700 mt-1"><?php echo e($doctors->filter(fn($d) => $d->subscription_plan === 'trial')->count()); ?></div>
        </div>
        <div class="bg-emerald-50/50 rounded-2xl p-5 border border-emerald-100/50 shadow-sm">
            <div class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider">نشط حالياً</div>
            <div class="text-2xl font-black text-emerald-700 mt-1"><?php echo e($doctors->where('is_active', true)->count()); ?></div>
        </div>
        <div class="bg-rose-50/50 rounded-2xl p-5 border border-rose-100/50 shadow-sm">
            <div class="text-[10px] font-extrabold text-rose-600 uppercase tracking-wider">معطل</div>
            <div class="text-2xl font-black text-rose-700 mt-1"><?php echo e($doctors->where('is_active', false)->count()); ?></div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fadeIn">
        <div class="p-5 border-b border-slate-50 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h3 class="font-extrabold text-slate-800 text-sm">قائمة الأطباء</h3>
                <div class="flex items-center gap-2 text-[10px] text-slate-400 font-bold mt-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>نشط</span>
                    <span class="w-2 h-2 rounded-full bg-rose-500 mr-2"></span>
                    <span>معطل</span>
                </div>
            </div>

            
            <form method="GET" action="<?php echo e(route('admin.doctors.index')); ?>" class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative w-full md:w-80">
                    <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="ابحث باسم الطبيب، العيادة، الهاتف..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-xs font-bold text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 focus:bg-white transition-all">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('admin.doctors.index')); ?>" class="bg-slate-100 hover:bg-slate-200 text-slate-500 px-4 py-2.5 rounded-xl text-xs font-bold transition-all border border-slate-200/40 shrink-0">إلغاء</a>
                <?php endif; ?>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-blue-500/10 shrink-0 cursor-pointer">بحث</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-500 font-extrabold border-b border-slate-100">
                        <th class="p-4.5">الطبيب</th>
                        <th class="p-4.5">البيانات</th>
                        <th class="p-4.5 text-center">الباقة</th>
                        <th class="p-4.5 text-center">الإحصائيات</th>
                        <th class="p-4.5 text-center">الحالة</th>
                        <th class="p-4.5 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-slate-50/40 transition-colors">
                            <td class="p-4.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-xl flex items-center justify-center font-black text-sm shadow-md shrink-0">
                                        <?php echo e(mb_substr($doc->name, 0, 1)); ?>

                                    </div>
                                    <div>
                                        <div class="font-extrabold text-slate-800 text-sm"><?php echo e($doc->name); ?></div>
                                        <div class="text-[10px] text-slate-400 font-bold mt-0.5"><?php echo e($doc->specialty); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4.5">
                                <div class="font-semibold text-slate-700 text-xs"><?php echo e($doc->clinic_name); ?></div>
                                <div class="text-[10px] text-slate-400 font-bold mt-0.5" dir="ltr"><?php echo e($doc->phone); ?></div>
                            </td>
                            <td class="p-4.5 text-center">
                                <?php
                                    $planStyle = match($doc->subscription_plan) {
                                        'trial' => 'bg-amber-50 text-amber-700 border-amber-200/50',
                                        'basic' => 'bg-blue-50 text-blue-700 border-blue-200/50',
                                        'pro' => 'bg-emerald-50 text-emerald-700 border-emerald-200/50',
                                        'clinic' => 'bg-purple-50 text-purple-700 border-purple-200/50',
                                        default => 'bg-slate-50 text-slate-500 border-slate-200/50',
                                    };
                                    $planLabel = ['trial' => 'تجريبي', 'basic' => 'أساسي', 'pro' => 'احترافي', 'clinic' => 'متكامل'][$doc->subscription_plan] ?? $doc->subscription_plan;
                                ?>
                                <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-extrabold border <?php echo e($planStyle); ?>">
                                    <?php echo e($planLabel); ?>

                                </span>
                                <?php if($doc->subscription_ends_at): ?>
                                    <div class="text-[9px] text-slate-400 font-bold mt-1"><?php echo e($doc->subscription_ends_at->format('Y-m-d')); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4.5 text-center">
                                <div class="flex items-center justify-center gap-3 text-[11px]">
                                    <span class="font-bold text-slate-500">👤 <?php echo e($doc->patients_count); ?></span>
                                    <span class="font-bold text-slate-500">📅 <?php echo e($doc->appointments_count); ?></span>
                                    <span class="font-bold text-slate-500">🏥 <?php echo e(count($doc->default_pharmacy_ids ?? [])); ?></span>
                                </div>
                            </td>
                            <td class="p-4.5 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold <?php echo e($doc->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                                    <span class="w-1.5 h-1.5 rounded-full <?php echo e($doc->is_active ? 'bg-emerald-500' : 'bg-rose-500'); ?>"></span>
                                    <?php echo e($doc->is_active ? 'نشط' : 'معطل'); ?>

                                </span>
                            </td>
                            <td class="p-4.5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="<?php echo e(route('admin.doctors.show', $doc)); ?>" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="تفاصيل">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </a>
                                    <form action="<?php echo e(route('admin.doctors.toggle', $doc)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="p-2 text-slate-400 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-all" title="<?php echo e($doc->is_active ? 'تعطيل' : 'تفعيل'); ?>">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php if($doctors->hasPages()): ?>
        <div class="p-5 bg-slate-50/50 border-t border-slate-100">
            <?php echo e($doctors->links()); ?>

        </div>
        <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/admin/doctors/index.blade.php ENDPATH**/ ?>