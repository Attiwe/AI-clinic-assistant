<div class="overflow-x-auto">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/50 border-b border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-wider">
                <th class="py-4 px-6 text-center">الرقم</th>
                <th class="py-4 px-6">المريض</th>
                <th class="py-4 px-6">الفحص / الطلب</th>
                <th class="py-4 px-6">مقدم الخدمة</th>
                <th class="py-4 px-6 text-center">الأولوية</th>
                <th class="py-4 px-6 text-center">الحالة</th>
                <th class="py-4 px-6">التاريخ</th>
                <th class="py-4 px-6 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 text-sm" id="medical-requests-table-body">
            <?php $__empty_1 = true; $__currentLoopData = $medicalRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50/50 transition-colors" id="request-row-<?php echo e($request->id); ?>">
                    <td class="py-4 px-6 font-bold text-slate-800 text-center">#<?php echo e($request->id); ?></td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900"><?php echo e($request->patient?->name); ?></div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5" dir="ltr"><?php echo e($request->patient?->phone); ?></div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900 flex items-center gap-1.5">
                            <span><?php echo e($request->title); ?></span>
                            <?php if($request->request_type === 'radiology'): ?>
                                <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-md">☢️ أشعة</span>
                            <?php else: ?>
                                <span class="bg-teal-50 text-teal-700 text-[10px] font-bold px-2 py-0.5 rounded-md">🧪 تحليل</span>
                            <?php endif; ?>
                        </div>
                        <?php if($request->body_part): ?>
                            <div class="text-xs text-gray-400 mt-0.5"><i class="fa-solid fa-bone text-[10px]"></i> العضو: <?php echo e($request->body_part); ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="py-4 px-6 font-medium text-slate-700">
                        <span class="inline-flex items-center gap-1">
                            <i class="fa-solid <?php echo e($request->serviceProvider?->providerType?->icon ?? 'fa-hospital'); ?> text-slate-400 text-xs"></i>
                            <?php echo e($request->serviceProvider?->name); ?>

                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold <?php echo e($request->priority->badgeClass()); ?>">
                            <?php echo e($request->priority->label()); ?>

                        </span>
                    </td>
                    <td class="py-4 px-6 text-center" id="request-status-cell-<?php echo e($request->id); ?>">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-<?php echo e($request->status->color()); ?>-50 text-<?php echo e($request->status->color()); ?>-700 border border-<?php echo e($request->status->color()); ?>-100" id="request-status-badge-<?php echo e($request->id); ?>">
                            <span><?php echo e($request->status->icon()); ?></span>
                            <span><?php echo e($request->status->label()); ?></span>
                        </span>
                    </td>
                    <td class="py-4 px-6 text-xs text-gray-400 font-mono" dir="ltr">
                        <?php echo e($request->created_at->format('Y-m-d H:i')); ?>

                    </td>
                    <td class="py-4 px-6 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?php echo e(route('medical-requests.show', $request)); ?>" class="inline-flex w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-lg items-center justify-center transition-all shadow-sm" title="عرض التفاصيل">
                                <i class="fa-regular fa-eye text-sm"></i>
                            </a>
                            
                            <?php if(in_array($request->status->value, ['pending', 'received'])): ?>
                                <form method="POST" action="<?php echo e(route('medical-requests.cancel', $request)); ?>" class="inline-block" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="inline-flex w-8 h-8 bg-red-50 text-red-500 hover:bg-red-600 hover:text-white rounded-lg items-center justify-center transition-all shadow-sm cursor-pointer" title="إلغاء الطلب">
                                        <i class="fa-solid fa-ban text-sm"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 shadow-inner">
                                <i class="fa-solid fa-file-waveform text-indigo-600 text-2xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد طلبات فحوصات حالياً</p>
                                <p class="text-xs text-gray-400 mt-1">عند إنشاء طلب فحص لمريض من ملفه الطبي، سيظهر هنا.</p>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if($medicalRequests->hasPages()): ?>
    <div class="mt-6 border-t border-gray-100 pt-6 pagination">
        <?php echo e($medicalRequests->links()); ?>

    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/medical-requests/partials/table.blade.php ENDPATH**/ ?>