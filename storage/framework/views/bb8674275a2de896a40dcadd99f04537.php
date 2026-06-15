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
     <?php $__env->slot('title', null, []); ?> إدارة الفروع <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إدارة الفروع والعيادات <?php $__env->endSlot(); ?>

    
    <div class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-6 md:p-8 rounded-[2rem] shadow-sm">
        
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">فروعي وعياداتي</h2>
                <p class="text-sm text-gray-500 mt-1">أدر جميع فروعك وعياداتك وتفاصيل ساعات العمل من مكان واحد</p>
            </div>
            <?php
                $maxBranches = auth()->user()->maxBranches();
                $branchesCount = auth()->user()->branches()->count();
                $limitReached = $maxBranches !== null && $branchesCount >= $maxBranches;
            ?>
            <?php if(!$limitReached): ?>
                <a href="<?php echo e(route('branches.create')); ?>"
                   class="btn btn-primary rounded-xl px-5 py-2.5 shadow-sm hover:shadow transition-all flex items-center gap-2"
                   id="add-branch-btn">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    إضافة فرع جديد
                </a>
            <?php else: ?>
                <div class="flex flex-col items-end">
                    <button disabled
                       class="btn bg-gray-200 text-gray-400 rounded-xl px-5 py-2.5 flex items-center gap-2 cursor-not-allowed"
                       id="add-branch-btn"
                       title="لقد وصلت للحد الأقصى للمشتركين في الباقة الحالية (<?php echo e($maxBranches); ?> فروع)">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        إضافة فرع جديد
                    </button>
                    <span class="text-[10px] text-red-500 font-bold mt-1">لقد وصلت للحد الأقصى المسموح به للباقة الحالية (<?php echo e($maxBranches); ?> فروع فقط).</span>
                </div>
            <?php endif; ?>
        </div>

        
        <?php if($branches->isEmpty()): ?>
            <div class="text-center py-20 bg-white/80 backdrop-blur-sm rounded-[2rem] border border-gray-100 shadow-sm">
                <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">لا توجد فروع بعد</h3>
                <p class="text-sm text-gray-500 mb-6">ابدأ بإضافة أول فرع أو عيادة لتفعيل النظام</p>
                <a href="<?php echo e(route('branches.create')); ?>" class="btn btn-primary rounded-xl">
                    إضافة الفرع الأول
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isActiveBranch = $currentBranch && $currentBranch->id === $branch->id;
                    ?>
                    <div class="bg-white rounded-[2rem] border <?php echo e($isActiveBranch ? 'border-blue-500 ring-4 ring-blue-50' : 'border-gray-150/70'); ?> shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden relative group"
                         id="branch-card-<?php echo e($branch->id); ?>">

                        
                        <div class="relative h-32 bg-gradient-to-br from-blue-600 via-blue-500 to-indigo-600 overflow-hidden">
                            
                            <div class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
                            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                            <div class="absolute -left-10 -top-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>

                            
                            <div class="absolute top-4 right-4 flex gap-1.5 z-10">
                                <?php if($isActiveBranch): ?>
                                    <span class="px-2.5 py-0.5 bg-emerald-500/25 text-emerald-100 border border-emerald-400/40 text-[10px] font-extrabold rounded-full backdrop-blur-md flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        نشط
                                    </span>
                                <?php endif; ?>
                                <?php if(!$branch->is_active): ?>
                                    <span class="px-2.5 py-0.5 bg-rose-500/25 text-rose-100 border border-rose-400/40 text-[10px] font-extrabold rounded-full backdrop-blur-md">موقوف</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="relative flex justify-center -mt-10 mb-4 z-10">
                            <div class="w-20 h-20 bg-white rounded-2xl p-1.5 shadow-md border <?php echo e($isActiveBranch ? 'border-blue-200' : 'border-gray-150'); ?> flex items-center justify-center overflow-hidden group-hover:scale-105 transition-transform duration-300">
                                <?php if($branch->logo): ?>
                                    <img src="<?php echo e(asset('storage/'.$branch->logo)); ?>" alt="<?php echo e($branch->name); ?>"
                                         class="w-full h-full rounded-xl object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-xl shadow-inner">
                                        <?php echo e(mb_substr($branch->name, 0, 1)); ?>

                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="p-6 pt-2 text-center flex flex-col items-center">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors truncate w-full" title="<?php echo e($branch->name); ?>">
                                <?php echo e($branch->name); ?>

                            </h3>
                            
                            <?php if($branch->specialty): ?>
                                <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-bold mt-2">
                                    <?php echo e($branch->specialty->icon()); ?> <?php echo e($branch->specialty->label()); ?>

                                </span>
                            <?php endif; ?>

                            
                            <div class="space-y-2 mt-4 text-xs text-gray-500 flex flex-col items-center">
                                <?php if($branch->address): ?>
                                    <p class="flex items-center gap-1.5 justify-center">
                                        <span><?php echo e($branch->address); ?></span>
                                        <span class="text-gray-400 shrink-0">📍</span>
                                    </p>
                                <?php endif; ?>
                                <?php if($branch->phone): ?>
                                    <p class="flex items-center gap-1.5 justify-center" dir="ltr">
                                        <span><?php echo e($branch->phone); ?></span>
                                        <span class="text-gray-400 shrink-0">📞</span>
                                    </p>
                                <?php endif; ?>
                            </div>

                            
                            <div class="grid grid-cols-2 gap-4 w-full mt-6 pt-5 border-t border-gray-100/60">
                                <div class="bg-gray-50/50 rounded-2xl p-3 text-center hover:bg-blue-50/20 transition-colors duration-200 border border-gray-100/50">
                                    <p class="text-lg font-extrabold text-gray-800"><?php echo e($branch->patients_count); ?></p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mt-1">المرضى المسجلين</p>
                                </div>
                                <div class="bg-gray-50/50 rounded-2xl p-3 text-center hover:bg-blue-50/20 transition-colors duration-200 border border-gray-100/50">
                                    <p class="text-lg font-extrabold text-gray-800"><?php echo e($branch->appointments_count); ?></p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mt-1">المواعيد</p>
                                </div>
                            </div>
                        </div>

                        
                        <div class="px-6 pb-6 pt-4 flex flex-wrap items-center justify-between gap-2.5 border-t border-gray-100/60">
                            
                            <div>
                                <?php if($branch->is_default): ?>
                                    <span class="px-3.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200/60 text-xs font-extrabold rounded-xl flex items-center gap-1">
                                        ★ افتراضي
                                    </span>
                                <?php else: ?>
                                    <form method="POST" action="<?php echo e(route('branches.set-default', $branch)); ?>" class="inline-block">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-gray-50 hover:bg-amber-50 hover:text-amber-700 text-gray-500 text-xs font-extrabold rounded-xl border border-gray-200/40 transition-all duration-200 cursor-pointer"
                                                id="default-branch-<?php echo e($branch->id); ?>"
                                                title="تعيين كفرع افتراضي">
                                            ★ تعيين افتراضي
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            
                            <div class="flex items-center gap-2">
                                
                                <?php if(!$currentBranch || $currentBranch->id !== $branch->id): ?>
                                    <?php if($branch->is_active): ?>
                                        <form method="POST" action="<?php echo e(route('branches.switch', $branch)); ?>" class="inline-block">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                    class="px-3.5 py-1.5 bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 text-xs font-bold rounded-xl transition-all duration-200 cursor-pointer"
                                                    id="switch-branch-<?php echo e($branch->id); ?>">
                                                تفعيل
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <a href="<?php echo e(route('branches.edit', $branch)); ?>"
                                   class="px-3.5 py-1.5 bg-gray-50 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl border border-gray-200/40 transition-all duration-200"
                                   id="edit-branch-<?php echo e($branch->id); ?>">
                                    تعديل
                                </a>

                                 
                                <?php if(auth()->user()->branches()->count() > 1 && !$branch->is_default): ?>
                                    <form method="POST" action="<?php echo e(route('branches.destroy', $branch)); ?>"
                                          class="inline-block">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="button"
                                                onclick="openDeleteModal(this.closest('form'), 'حذف الفرع', 'هل أنت متأكد من حذف فرع «<?php echo e($branch->name); ?>»؟ لا يمكن التراجع عن هذا الإجراء وسيتم إلغاء تفعيل كافة ارتباطات هذا الفرع.')"
                                                class="px-3 py-1.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-xs font-bold rounded-xl border border-red-200/40 transition-all duration-200 cursor-pointer"
                                                id="delete-branch-<?php echo e($branch->id); ?>">
                                            حذف
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/branches/index.blade.php ENDPATH**/ ?>