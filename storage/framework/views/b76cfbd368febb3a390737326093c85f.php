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
     <?php $__env->slot('title', null, []); ?> <?php echo e($radiology->title); ?> - أشعة المريض <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> <?php echo e($radiology->title); ?> - أشعة المريض <?php $__env->endSlot(); ?>

    
    <div class="mb-6 bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                    <span><?php echo e($radiology->type_icon); ?></span>
                    <?php echo e($radiology->title); ?>

                </h2>
                <p class="text-gray-500 mt-1 text-sm">
                    <?php if($radiology->patient): ?>
                        <a href="<?php echo e(route('patients.show', $radiology->patient)); ?>"
                            class="text-blue-600 hover:underline"><?php echo e($radiology->patient->name); ?></a>
                    <?php else: ?>
                        <span class="text-gray-400">مريض محذوف</span>
                    <?php endif; ?>
                    — <?php echo e($radiology->type_label); ?>

                    — <?php echo e($radiology->radiology_date->format('Y-m-d')); ?>

                </p>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
                <a href="<?php echo e(route('radiologies.edit', $radiology)); ?>"
                    class="btn btn-secondary text-amber-600 border-amber-200 hover:bg-amber-50 justify-center w-full sm:w-auto">
                    ✏️ تعديل
                </a>
                <a href="<?php echo e(route('radiologies.index', $radiology->patient)); ?>"
                    class="btn btn-secondary justify-center w-full sm:w-auto">
                    ← العودة للسجل
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto space-y-6">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-1 space-y-6">

                
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                        <span class="text-lg">📋</span>
                        بيانات الأشعة
                    </h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex justify-between">
                            <span class="text-gray-500">النوع:</span>
                            <span class="font-medium text-gray-900 flex items-center gap-1">
                                <?php echo e($radiology->type_icon); ?> <?php echo e($radiology->type_label); ?>

                            </span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-500">التاريخ:</span>
                            <span class="font-medium text-gray-900"
                                dir="ltr"><?php echo e($radiology->radiology_date->format('Y-m-d')); ?></span>
                        </li>
                        <?php if($radiology->body_part): ?>
                            <li class="flex justify-between">
                                <span class="text-gray-500">المنطقة:</span>
                                <span class="font-medium text-gray-900"><?php echo e($radiology->body_part); ?></span>
                            </li>
                        <?php endif; ?>
                        <li class="flex justify-between">
                            <span class="text-gray-500">الحالة:</span>
                            <?php
                                $statusClass = match ($radiology->status->value) {
                                    'normal' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    'abnormal' => 'bg-red-50 text-red-700 border-red-100',
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    default => 'bg-gray-50 text-gray-600 border-gray-100'
                                };
                            ?>
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($statusClass); ?>">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0"
                                    style="background-color: currentColor;"></span>
                                <?php echo e($radiology->status_label); ?>

                            </span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-500">الملفات:</span>
                            <span class="font-medium text-gray-900"><?php echo e($radiology->files->count()); ?> ملف</span>
                        </li>
                        <?php if($radiology->appointment): ?>
                            <li class="flex justify-between">
                                <span class="text-gray-500">الزيارة:</span>
                                <a href="<?php echo e(route('appointments.show', $radiology->appointment)); ?>"
                                    class="text-blue-600 hover:underline text-xs font-bold">
                                    📅 <?php echo e($radiology->appointment->appointment_date->format('Y-m-d')); ?>

                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="flex justify-between">
                            <span class="text-gray-500">تاريخ التسجيل:</span>
                            <span class="font-medium text-gray-900 text-xs"
                                dir="ltr"><?php echo e($radiology->created_at->format('Y-m-d H:i')); ?></span>
                        </li>
                    </ul>
                </div>

                
                <?php if($radiology->notes): ?>
                    <div class="card bg-amber-50/30 border-amber-100">
                        <h3
                            class="font-bold text-amber-900 border-b border-amber-200 pb-2 mb-3 flex items-center gap-2 text-sm">
                            📝 ملاحظات الطبيب السرية
                        </h3>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line"><?php echo e($radiology->notes); ?></p>
                    </div>
                <?php endif; ?>

                
                <?php if($radiology->doctor_note): ?>
                    <div class="card bg-emerald-50/30 border-emerald-100">
                        <h3
                            class="font-bold text-emerald-900 border-b border-emerald-200 pb-2 mb-3 flex items-center gap-2 text-sm">
                            💬 رد الطبيب / توجيهات للمريض (تظهر في البوابة)
                        </h3>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line"><?php echo e($radiology->doctor_note); ?></p>
                    </div>
                <?php endif; ?>

                
                <div class="card">
                    <div class="flex flex-col gap-2">
                        <a href="<?php echo e(route('radiologies.edit', $radiology)); ?>"
                            class="btn btn-secondary w-full text-center text-amber-600 border-amber-200 hover:bg-amber-50">
                            ✏️ تعديل البيانات
                        </a>
                        <form action="<?php echo e(route('radiologies.destroy', $radiology)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button"
                                onclick="openDeleteModal(this.closest('form'), 'حذف الأشعة', 'هل أنت متأكد من حذف «<?php echo e($radiology->title); ?>»؟ سيتم حذف جميع الملفات المرفقة نهائياً.')"
                                class="btn btn-secondary w-full text-center text-red-600 border-red-200 hover:bg-red-50 cursor-pointer">
                                🗑️ حذف الأشعة
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            
            <div class="lg:col-span-2 space-y-6">

                
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        نتيجة / تقرير الأشعة
                    </h3>

                    <?php if($radiology->result): ?>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-line"><?php echo e($radiology->result); ?>

                            </p>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-6 text-gray-400">
                            <p class="text-sm">لم يتم إدخال نتيجة بعد.</p>
                            <a href="<?php echo e(route('radiologies.edit', $radiology)); ?>"
                                class="text-blue-600 hover:underline text-xs font-bold mt-1 inline-block">
                                أضف النتيجة الآن ←
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="card border-blue-100 bg-gradient-to-br from-white via-slate-50/50 to-blue-50/30">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <span class="text-xl">📄</span>
                            <span>رفع تقرير الأشعة والنتيجة (PDF / صور)</span>
                        </span>
                        <span class="text-xs text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-0.5 rounded-full font-bold">PDF, JPG, PNG, DCM</span>
                    </h3>

                    <form action="<?php echo e(route('radiologies.upload-files', $radiology)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">ملخص نتيجة التقرير الطبي (اختياري):</label>
                            <textarea name="result" rows="2" class="form-input text-xs w-full rounded-xl border-gray-200" placeholder="أدخل ملخص النتيجة الطبية للأشعة هنا..."><?php echo e(old('result', $radiology->result)); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">اختر ملف تقرير الأشعة (PDF أو صور):</label>
                            <input type="file" name="files[]" multiple accept="application/pdf,image/*,.dcm,.dicom" required class="w-full text-xs text-gray-500 file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer bg-white p-2 border border-gray-200 rounded-xl">
                            <p class="text-[11px] text-gray-400 mt-1">يمكنك إرفاق تقرير الأشعة بصيغة PDF أو الصور الطبية (الحد الأقصى 15 ميجابايت لكل ملف).</p>
                        </div>

                        <button type="submit" class="btn btn-primary text-xs py-2.5 px-5 font-bold shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                            📤 رفع التقرير والملفات الآن
                        </button>
                    </form>
                </div>

                
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <span class="text-lg">📎</span>
                        الملفات المرفقة والتقارير (<?php echo e($radiology->files->count()); ?>)
                    </h3>

                    <?php if($radiology->files->isNotEmpty()): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <?php $__currentLoopData = $radiology->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div
                                    class="bg-gray-50 rounded-xl border border-gray-100 overflow-hidden group hover:shadow-md transition-all">
                                    <?php if($file->is_image): ?>
                                        <div class="aspect-video bg-gray-100 flex items-center justify-center overflow-hidden">
                                            <img src="<?php echo e(route('radiology-files.download', $file)); ?>"
                                                alt="<?php echo e($file->original_name); ?>"
                                                class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                                        </div>
                                    <?php elseif($file->is_pdf): ?>
                                        <div class="aspect-video bg-red-50 flex items-center justify-center">
                                            <div class="text-center">
                                                <span class="text-5xl block mb-2">📄</span>
                                                <span class="text-xs text-red-600 font-bold bg-white px-2 py-0.5 rounded-full border border-red-200">تقرير PDF</span>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="aspect-video bg-blue-50 flex items-center justify-center">
                                            <div class="text-center">
                                                <span class="text-5xl block mb-2">📁</span>
                                                <span class="text-xs text-blue-600 font-bold">ملف</span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="p-3">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-700 truncate" title="<?php echo e($file->original_name); ?>"><?php echo e($file->original_name); ?></p>
                                                <p class="text-[10px] text-gray-400"><?php echo e($file->formatted_size); ?></p>
                                            </div>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                            <a href="<?php echo e(route('radiology-files.view', $file)); ?>"
                                                target="_blank"
                                                class="p-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white transition-all"
                                                title="معاينة الملف">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="<?php echo e(route('radiology-files.download', $file)); ?>"
                                                class="p-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white transition-all"
                                                title="تحميل">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                            <form action="<?php echo e(route('radiology-files.destroy', $file)); ?>" method="POST"
                                                class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'حذف الملف', 'هل أنت متأكد من حذف الملف «<?php echo e($file->original_name); ?>»؟')"
                                                    class="p-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white transition-all cursor-pointer"
                                                    title="حذف">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- AI File Analyzer Integration -->
                                    <div class="px-3 pb-3">
                                        <?php if (isset($component)) { $__componentOriginal3ca3af5511266d40da9fe641aaf98581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3ca3af5511266d40da9fe641aaf98581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ai-file-analyzer','data' => ['fileId' => $file->id,'existingAnalysis' => $file->extra_data['ai_analysis'] ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ai-file-analyzer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['fileId' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($file->id),'existingAnalysis' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($file->extra_data['ai_analysis'] ?? null)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3ca3af5511266d40da9fe641aaf98581)): ?>
<?php $attributes = $__attributesOriginal3ca3af5511266d40da9fe641aaf98581; ?>
<?php unset($__attributesOriginal3ca3af5511266d40da9fe641aaf98581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3ca3af5511266d40da9fe641aaf98581)): ?>
<?php $component = $__componentOriginal3ca3af5511266d40da9fe641aaf98581; ?>
<?php unset($__componentOriginal3ca3af5511266d40da9fe641aaf98581); ?>
<?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-400">
                            <span class="text-4xl block mb-2">📂</span>
                            <p class="text-sm">لا توجد ملفات تقارير مرفقة بعد.</p>
                        </div>
                    <?php endif; ?>
                </div>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/radiologies/show.blade.php ENDPATH**/ ?>