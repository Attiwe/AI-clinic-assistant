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

    <div x-data="{ 
        showDeleteModal: false, 
        deleteDoctorId: null, 
        deleteDoctorName: '', 
        deleteActionUrl: '',
        confirmDelete(id, name, actionUrl) {
            this.deleteDoctorId = id;
            this.deleteDoctorName = name;
            this.deleteActionUrl = actionUrl;
            this.showDeleteModal = true;
        }
    }">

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
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-sm">قائمة الأطباء</h3>
                    <?php if(request('tab') !== 'trash'): ?>
                    <div class="flex items-center gap-2 text-[10px] text-slate-400 font-bold mt-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>نشط</span>
                        <span class="w-2 h-2 rounded-full bg-rose-500 mr-2"></span>
                        <span>معطل</span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="flex gap-2">
                    <a href="<?php echo e(route('admin.doctors.index')); ?>" class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all <?php echo e(request('tab') !== 'trash' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'); ?>">
                        الأطباء النشطين (<?php echo e(\App\Models\Doctor::count()); ?>)
                    </a>
                    <a href="<?php echo e(route('admin.doctors.index', ['tab' => 'trash'])); ?>" class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all <?php echo e(request('tab') === 'trash' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'); ?>">
                        سلة المهملات (<?php echo e(\App\Models\Doctor::onlyTrashed()->count()); ?>)
                    </a>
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
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 font-extrabold border-b border-slate-100 text-[11px] tracking-wider uppercase">
                        <th class="px-6 py-4">الطبيب</th>
                        <th class="px-6 py-4">البيانات والاتصال</th>
                        <th class="px-6 py-4 text-center">باقة الاشتراك</th>
                        <th class="px-6 py-4 text-center">إحصائيات النشاط</th>
                        <th class="px-6 py-4 text-center">الحالة</th>
                        <th class="px-6 py-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/70">
                    <?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/60 hover:shadow-[inset_-4px_0_0_0_#2563eb] transition-all duration-150 border-b border-slate-100/50 last:border-b-0">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 bg-gradient-to-tr from-blue-600 via-blue-500 to-indigo-600 text-white rounded-2xl flex items-center justify-center font-black text-sm shadow-md shadow-blue-500/10 border border-blue-400/10 shrink-0">
                                        <?php echo e(mb_substr($doc->name, 0, 1)); ?>

                                    </div>
                                    <div>
                                        <div class="font-extrabold text-slate-800 text-sm hover:text-blue-600 transition-colors"><?php echo e($doc->name); ?></div>
                                        <span class="inline-block mt-1 text-[10px] text-slate-400 font-bold bg-slate-100 px-2 py-0.5 rounded-md">
                                            <?php echo e($doc->specialty); ?>

                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-0.5">
                                    <div class="font-bold text-slate-700 text-xs flex items-center gap-1.5">
                                        <span class="text-slate-400 shrink-0">🏢</span>
                                        <span class="truncate max-w-[200px]" title="<?php echo e($doc->clinic_name); ?>"><?php echo e($doc->clinic_name); ?></span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-bold flex items-center gap-1.5 mt-0.5" dir="ltr">
                                        <span class="text-slate-400 shrink-0">📞</span>
                                        <span><?php echo e($doc->phone); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php
                                    $planStyle = match($doc->subscription_plan) {
                                        'trial' => 'bg-amber-500/10 text-amber-700 border-amber-200/50',
                                        'basic' => 'bg-blue-500/10 text-blue-700 border-blue-200/50',
                                        'pro' => 'bg-emerald-500/10 text-emerald-700 border-emerald-200/50',
                                        'clinic' => 'bg-purple-500/10 text-purple-700 border-purple-200/50',
                                        default => 'bg-slate-500/10 text-slate-700 border-slate-200/50',
                                    };
                                    $planLabel = ['trial' => 'تجريبي', 'basic' => 'أساسي', 'pro' => 'احترافي', 'clinic' => 'متكامل'][$doc->subscription_plan] ?? $doc->subscription_plan;
                                ?>
                                <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-extrabold border <?php echo e($planStyle); ?>">
                                    <?php echo e($planLabel); ?>

                                </span>
                                <?php if($doc->subscription_ends_at): ?>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center gap-1 text-[9px] text-slate-400 font-bold bg-slate-50 border border-slate-100 rounded-md px-1.5 py-0.5" title="تاريخ انتهاء الاشتراك">
                                            📅 <?php echo e($doc->subscription_ends_at->format('Y-m-d')); ?>

                                        </span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-slate-50 border border-slate-100 text-slate-600 hover:bg-slate-100 transition-colors" title="المرضى">
                                        <span class="text-xs">👤</span> <?php echo e($doc->patients_count); ?>

                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-slate-50 border border-slate-100 text-slate-600 hover:bg-slate-100 transition-colors" title="المواعيد">
                                        <span class="text-xs">📅</span> <?php echo e($doc->appointments_count); ?>

                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-slate-50 border border-slate-100 text-slate-600 hover:bg-slate-100 transition-colors" title="الصيدليات">
                                        <span class="text-xs">🏥</span> <?php echo e(count($doc->default_pharmacy_ids ?? [])); ?>

                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php if(request('tab') === 'trash'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-extrabold bg-rose-500/10 text-rose-800 border border-rose-200/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                        محذوف مؤقتاً
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-extrabold <?php echo e($doc->is_active ? 'bg-emerald-500/10 text-emerald-700 border border-emerald-200/50' : 'bg-rose-500/10 text-rose-700 border border-rose-200/50'); ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?php echo e($doc->is_active ? 'bg-emerald-500' : 'bg-rose-500'); ?>"></span>
                                        <?php echo e($doc->is_active ? 'نشط' : 'معطل'); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <?php if(request('tab') === 'trash'): ?>
                                        
                                        <form action="<?php echo e(route('admin.doctors.restore', $doc->id)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="p-2 bg-slate-50 hover:bg-emerald-50 text-slate-400 hover:text-emerald-600 rounded-xl border border-slate-100 hover:border-emerald-200/50 transition-all cursor-pointer active:scale-95" title="استعادة">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18" />
                                                </svg>
                                            </button>
                                        </form>
                                        
                                        <button type="button" @click="confirmDelete(<?php echo e($doc->id); ?>, '<?php echo e(addslashes($doc->name)); ?>', '<?php echo e(route('admin.doctors.force-delete', $doc->id)); ?>')" class="p-2 bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 rounded-xl border border-slate-100 hover:border-rose-200/50 transition-all cursor-pointer active:scale-95" title="حذف نهائي">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    <?php else: ?>
                                        
                                        <a href="<?php echo e(route('admin.doctors.show', $doc)); ?>" class="p-2 bg-slate-50 hover:bg-blue-50 text-slate-400 hover:text-blue-600 rounded-xl border border-slate-100 hover:border-blue-200/50 transition-all inline-block active:scale-95" title="تفاصيل">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        
                                        <form action="<?php echo e(route('admin.doctors.toggle', $doc)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="p-2 bg-slate-50 hover:bg-orange-50 text-slate-400 hover:text-orange-600 rounded-xl border border-slate-100 hover:border-orange-200/50 transition-all cursor-pointer active:scale-95" title="<?php echo e($doc->is_active ? 'تعطيل' : 'تفعيل'); ?>">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                </svg>
                                            </button>
                                        </form>
                                        
                                        <button type="button" @click="confirmDelete(<?php echo e($doc->id); ?>, '<?php echo e(addslashes($doc->name)); ?>', '<?php echo e(route('admin.doctors.destroy', $doc)); ?>')" class="p-2 bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 rounded-xl border border-slate-100 hover:border-rose-200/50 transition-all cursor-pointer active:scale-95" title="حذف">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <div class="text-4xl mb-3">👨‍⚕️</div>
                                <div class="font-extrabold text-sm text-slate-500">لا توجد بيانات لعرضها</div>
                                <p class="text-[10px] text-slate-400 mt-1">لم يتم العثور على أطباء في هذا القسم حالياً.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($doctors->hasPages()): ?>
        <div class="p-5 bg-slate-50/50 border-t border-slate-100">
            <?php echo e($doctors->links()); ?>

        </div>
        <?php endif; ?>
    </div>

    
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
        <div @click.away="showDeleteModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden border border-slate-100" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100">
            <div class="p-6 border-b border-slate-100 bg-rose-50/50 text-right">
                <h3 class="font-extrabold text-slate-800 flex items-center gap-2 text-base justify-start">
                    <svg class="w-5 h-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    تأكيد عملية الحذف
                </h3>
                <p class="text-xs text-slate-500 mt-1.5">أنت على وشك إجراء عملية حذف للدكتور: <strong x-text="deleteDoctorName" class="text-slate-800"></strong></p>
            </div>
            <div class="p-6 text-slate-600 text-xs leading-relaxed text-right space-y-3">
                <template x-if="deleteActionUrl.includes('force-delete')">
                    <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 text-rose-800 font-extrabold flex gap-2.5 items-start">
                        <span class="text-lg">⚠️</span>
                        <span>تحذير: هذا الإجراء سيقوم بحذف الطبيب وبياناته نهائياً من النظام بشكل كامل ولا يمكن التراجع عنه أبداً!</span>
                    </div>
                </template>
                <template x-if="!deleteActionUrl.includes('force-delete')">
                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-slate-700 flex gap-2.5 items-start font-semibold">
                        <span class="text-lg">ℹ️</span>
                        <span>سيتم نقل حساب الطبيب إلى سلة المهملات (تعطيل مؤقت). ستتمكن من مراجعة الطبيب واستعادته أو حذفه نهائياً لاحقاً.</span>
                    </div>
                </template>
            </div>
            <div class="p-6 bg-slate-50 flex items-center gap-3 justify-end border-t border-slate-100">
                <button @click="showDeleteModal = false" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">إلغاء</button>
                <form :action="deleteActionUrl" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-rose-500/10">
                        تأكيد الحذف
                    </button>
                </form>
            </div>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/admin/doctors/index.blade.php ENDPATH**/ ?>