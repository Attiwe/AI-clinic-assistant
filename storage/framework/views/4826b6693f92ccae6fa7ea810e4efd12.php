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
     <?php $__env->slot('title', null, []); ?> طلبات الفحوصات - <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> طلبات الفحوصات الطبية للمريض <?php $__env->endSlot(); ?>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-indigo-50/40 via-white to-indigo-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-6">

        
        <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-3">
                        <i class="fa-solid fa-file-waveform text-indigo-600"></i> طلبات الفحوصات الخارجية
                    </h2>
                    <p class="text-gray-500 mt-1 text-sm">
                        المريض: <a href="<?php echo e(route('patients.show', $patient)); ?>" class="text-indigo-600 hover:underline font-bold"><?php echo e($patient->name); ?></a>
                        — الفحوصات والتحاليل المرسلة لمراكز الخدمات
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full sm:w-auto">
                    <a href="<?php echo e(route('medical-requests.create', $patient)); ?>" class="w-full sm:w-auto btn btn-primary text-center">
                        + إنشاء طلب فحص جديد
                    </a>
                    <a href="<?php echo e(route('patients.show', $patient)); ?>" class="w-full sm:w-auto btn btn-secondary text-center">
                        ← العودة لملف المريض
                    </a>
                </div>
            </div>
        </div>

        
        <?php
            $totalCount = $medicalRequests->total();
            $pendingCount = $patient->medicalRequests()->whereIn('status', ['pending', 'received', 'under_review', 'in_progress'])->count();
            $completedCount = $patient->medicalRequests()->where('status', 'completed')->count();
        ?>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-indigo-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-indigo-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الطلبات</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($totalCount); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">تحت التنفيذ</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1"><?php echo e($pendingCount); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">مكتملة</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1"><?php echo e($completedCount); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl shadow-indigo-900/5 border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/20 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-slate-400"></i>
                    <h3 class="font-bold text-gray-900 text-sm">سجل الفحوصات الطبية للمريض</h3>
                </div>
            </div>

            <div class="p-6 md:p-8" id="requests-table-container">
                <?php echo $__env->make('medical-requests.partials.table', ['medicalRequests' => $medicalRequests], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/medical-requests/index.blade.php ENDPATH**/ ?>