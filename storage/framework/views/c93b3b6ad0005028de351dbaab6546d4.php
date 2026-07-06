<?php if (isset($component)) { $__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d = $attributes; } ?>
<?php $component = App\View\Components\ServiceProviderLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-provider-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ServiceProviderLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> التنبيهات الواردة للمركز <?php $__env->endSlot(); ?>

    <div class="max-w-4xl mx-auto space-y-6">
        
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">إشعارات وتنبيهات النظام</h2>
                <p class="text-xs text-slate-400 mt-1">قائمة بالتنبيهات المتعلقة بالطلبات والتحويلات الجديدة الواردة من الأطباء</p>
            </div>
            
            <?php if($notifications->isNotEmpty()): ?>
                <form method="POST" action="<?php echo e(route('service-provider.notifications.bulk-destroy')); ?>" onsubmit="return confirm('هل أنت متأكد من تفريغ كافة الإشعارات؟')">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer">
                        🗑️ تفريغ كافة الإشعارات
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-5 border-b border-slate-50 flex items-start justify-between gap-4 <?php echo e(is_null($n->read_at) ? 'bg-indigo-50/15' : ''); ?>">
                    <div class="flex gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-slate-800 text-sm"><?php echo e($n->title); ?></h4>
                                <?php if(is_null($n->read_at)): ?>
                                    <span class="w-2.5 h-2.5 bg-indigo-600 rounded-full" title="جديد"></span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed"><?php echo e($n->body); ?></p>
                            <span class="text-[10px] text-slate-400 font-mono block mt-1" dir="ltr"><?php echo e($n->created_at->diffForHumans()); ?></span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <?php if($n->data && isset($n->data['request_id'])): ?>
                            <a href="<?php echo e(route('service-provider.requests.show', $n->data['request_id'])); ?>" class="btn bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 py-1.5 px-3 rounded-lg text-[10px] font-bold transition-all">
                                عرض الطلب
                            </a>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e(route('service-provider.notifications.destroy', $n->id)); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="p-2 rounded-lg hover:bg-red-50 text-slate-300 hover:text-red-500 transition-colors" title="حذف">
                                <i class="fa-regular fa-trash-can text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-12 text-center text-slate-400">
                    <div class="w-16 h-16 rounded-3xl bg-slate-50 flex items-center justify-center border border-slate-100 shadow-inner mx-auto mb-3">
                        <i class="fa-regular fa-bell-slash text-slate-300 text-xl"></i>
                    </div>
                    <p class="font-bold text-slate-700 text-sm">علبة الوارد فارغة</p>
                    <p class="text-xs text-slate-400 mt-1">لا توجد إشعارات جديدة حالياً.</p>
                </div>
            <?php endif; ?>

            <?php if($notifications->hasPages()): ?>
                <div class="p-6 border-t border-slate-100 pagination">
                    <?php echo e($notifications->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $attributes = $__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $component = $__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-provider/notifications/index.blade.php ENDPATH**/ ?>