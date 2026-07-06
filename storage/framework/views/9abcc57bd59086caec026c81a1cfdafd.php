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
     <?php $__env->slot('header', null, []); ?> طلب فحص #<?php echo e($request->id); ?> — <?php echo e($request->patient?->name); ?> <?php $__env->endSlot(); ?>

    <div class="max-w-5xl mx-auto space-y-6">

        
        <div
            class="bg-white rounded-2xl border border-slate-100 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400">الحالة الحالية للطلب</span>
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-bold bg-<?php echo e($request->status->color()); ?>-50 text-<?php echo e($request->status->color()); ?>-700 border border-<?php echo e($request->status->color()); ?>-100"
                        id="request-status-badge">
                        <span><?php echo e($request->status->icon()); ?></span>
                        <span><?php echo e($request->status->label()); ?></span>
                    </span>
                    <span class="text-xs text-slate-400 font-medium">الأولوية: <?php echo e($request->priority->label()); ?></span>
                </div>
            </div>

            
            <div class="flex flex-wrap items-center gap-2">
                <?php if($request->status->value === 'pending'): ?>
                    <form method="POST" action="<?php echo e(route('service-provider.requests.update-status', $request)); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="received">
                        <button type="submit"
                            class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <i class="fa-solid fa-arrow-down-long"></i> تأكيد استلام الطلب
                        </button>
                    </form>

                    <button type="button" onclick="toggleRejectionForm()"
                        class="btn bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer">
                        <i class="fa-solid fa-circle-xmark"></i> رفض الطلب
                    </button>
                <?php endif; ?>

                <?php if($request->status->value === 'received'): ?>
                    <form method="POST" action="<?php echo e(route('service-provider.requests.update-status', $request)); ?>"
                        class="inline-block">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="under_review">
                        <button type="submit"
                            class="btn bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-100 py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass"></i> قيد المراجعة والتحضير
                        </button>
                    </form>
                    <form method="POST" action="<?php echo e(route('service-provider.requests.update-status', $request)); ?>"
                        class="inline-block">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit"
                            class="btn bg-orange-600 hover:bg-orange-700 text-white py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <i class="fa-solid fa-dna animate-pulse"></i> بدء تنفيذ الفحص
                        </button>
                    </form>
                <?php endif; ?>

                <?php if($request->status->value === 'under_review'): ?>
                    <form method="POST" action="<?php echo e(route('service-provider.requests.update-status', $request)); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit"
                            class="btn bg-orange-600 hover:bg-orange-700 text-white py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <i class="fa-solid fa-dna animate-pulse"></i> بدء تنفيذ الفحص
                        </button>
                    </form>
                <?php endif; ?>

                <a href="<?php echo e(route('service-provider.requests.index')); ?>"
                    class="btn btn-secondary py-2 px-5 font-bold rounded-xl text-xs">قائمة الطلبات</a>
            </div>
        </div>

        
        <div id="rejection-form-container" class="card bg-red-50 border-red-200" style="display: none;">
            <h4 class="font-bold text-red-950 text-sm mb-3">تأكيد رفض الطلب الطبي</h4>
            <form method="POST" action="<?php echo e(route('service-provider.requests.update-status', $request)); ?>"
                class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="status" value="rejected">
                <div>
                    <label for="rejection_notes" class="block text-xs font-bold text-red-900 mb-1.5">سبب رفض الطلب أو
                        الاعتذار *</label>
                    <textarea id="rejection_notes" name="notes" required rows="3"
                        placeholder="مثال: الفحص غير متوفر حالياً بالمركز، أو يرجى تصحيح اسم العضو..."
                        class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm focus:border-red-500 focus:ring-4 focus:ring-red-100 outline-none transition-all bg-white text-right resize-y"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="btn bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-5 rounded-xl text-xs cursor-pointer">تأكيد
                        الرفض والإلغاء</button>
                    <button type="button" onclick="toggleRejectionForm()"
                        class="btn btn-secondary py-2 px-4 rounded-xl text-xs cursor-pointer">تراجع</button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            
            <div class="lg:col-span-1 space-y-6">

                
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-id-card text-indigo-600 text-sm"></i> بيانات المريض
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-xs text-slate-400 block font-semibold">الاسم بالكامل:</span>
                            <span
                                class="font-bold text-slate-800 text-sm block mt-0.5"><?php echo e($request->patient?->name); ?></span>
                        </div>
                        <?php if($request->patient?->phone): ?>
                            <div>
                                <span class="text-xs text-slate-400 block font-semibold">رقم الهاتف:</span>
                                <span class="font-bold text-slate-800 text-sm block mt-0.5 font-mono"
                                    dir="ltr"><?php echo e($request->patient->phone); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-user-doctor text-indigo-600 text-sm"></i> الطبيب المرسل
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-xs text-slate-400 block font-semibold">الطبيب:</span>
                            <span class="font-bold text-slate-800 text-sm block mt-0.5">د.
                                <?php echo e($request->doctor?->name); ?></span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block font-semibold">العيادة / المركز:</span>
                            <span
                                class="font-bold text-slate-800 text-sm block mt-0.5"><?php echo e($request->doctor?->clinic_name); ?></span>
                        </div>
                    </div>
                </div>

                
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-timeline text-indigo-600 text-sm"></i> جدول مسار الطلب
                    </h3>
                    <div class="relative pl-1 pr-5 border-r-2 border-slate-100 space-y-5 py-1">
                        <?php $__currentLoopData = $request->statusHistory->sortBy('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="relative">
                                <div
                                    class="absolute -right-8 top-0.5 w-5 h-5 rounded-full bg-<?php echo e($history->to_status->color()); ?>-100 flex items-center justify-center text-[9px] text-<?php echo e($history->to_status->color()); ?>-700 ring-4 ring-white">
                                    <span><?php echo e($history->to_status->icon()); ?></span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center gap-2">
                                        <h4 class="font-bold text-slate-800 text-xs"><?php echo e($history->to_status->label()); ?></h4>
                                        <span class="text-[9px] text-slate-400 font-mono"
                                            dir="ltr"><?php echo e($history->created_at->format('m-d H:i')); ?></span>
                                    </div>
                                    <?php if($history->notes): ?>
                                        <p
                                            class="text-[10px] bg-slate-50 border border-slate-100 p-2 rounded-lg text-slate-500 mt-1 leading-normal">
                                            <?php echo e($history->notes); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

            </div>

            
            <div class="lg:col-span-2 space-y-6">

                
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-file-waveform text-indigo-600 text-sm"></i> بيانات الفحص المطلوبة
                    </h3>

                    <div class="space-y-5">
                        <div
                            class="grid grid-cols-2 gap-4 text-xs font-semibold bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div>
                                <span class="text-slate-400 block mb-0.5">الفحص المطلوب:</span>
                                <span class="font-bold text-slate-800 text-sm"><?php echo e($request->title); ?></span>
                            </div>
                            <div>
                                <span class="text-slate-400 block mb-0.5">العضو / المنطقة:</span>
                                <span class="font-bold text-slate-800 text-sm"><?php echo e($request->body_part ?? '-'); ?></span>
                            </div>
                        </div>

                        <?php if($request->clinical_info): ?>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">التشخيص والأعراض السريرية المرفقة:</h4>
                                <div
                                    class="p-3.5 bg-slate-50/50 border border-slate-100 rounded-xl text-slate-700 text-sm leading-relaxed">
                                    <?php echo e($request->clinical_info); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if($request->description): ?>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">توجيهات الطبيب المرسلة للمركز:</h4>
                                <div
                                    class="p-3.5 bg-slate-50/50 border border-slate-100 rounded-xl text-slate-700 text-sm leading-relaxed">
                                    <?php echo e($request->description); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <?php if($request->status->value === 'in_progress'): ?>
                    <div class="card bg-gradient-to-br from-white via-indigo-50/5 to-white border-indigo-100 shadow-md">
                        <h3 class="font-bold text-indigo-950 border-b pb-3 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-square-poll-horizontal text-indigo-600 text-sm"></i> رفع تقارير ونتائج
                            الفحص الطبي
                        </h3>

                        <form method="POST" action="<?php echo e(route('service-provider.requests.complete', $request)); ?>"
                            enctype="multipart/form-data" class="space-y-4" id="completion-form">
                            <?php echo csrf_field(); ?>

                            
                            <div>
                                <label for="result_summary" class="block text-xs font-bold text-slate-700 mb-1.5">تقرير /
                                    نتيجة الفحص (التفاصيل والتشخيص النهائي للمركز) *</label>
                                <textarea id="result_summary" name="result_summary" required rows="5"
                                    placeholder="اكتب التقرير الطبي الكامل والتشخيص هنا..."
                                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y"><?php echo e(old('result_summary')); ?></textarea>
                                <?php $__errorArgs = ['result_summary'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1 font-bold"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            
                            <div>
                                <label for="center_notes" class="block text-xs font-bold text-slate-700 mb-1.5">ملاحظات
                                    الفاحص الإضافية (اختياري)</label>
                                <textarea id="center_notes" name="center_notes" rows="2"
                                    placeholder="أي ملاحظات فنية بخصوص جهاز الفحص، أو ظروف التحضير..."
                                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y"><?php echo e(old('center_notes')); ?></textarea>
                                <?php $__errorArgs = ['center_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1 font-bold"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_abnormal" value="1"
                                        class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                    <span class="text-xs font-bold text-red-700">⚠️ النتيجة غير طبيعية (Abnormal
                                        Result)</span>
                                </label>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">رفع مستندات أو صور النتائج
                                    الطبية (PDF, صور) *</label>
                                <div id="dropzone"
                                    class="border-2 border-dashed border-slate-200 bg-white rounded-2xl p-6 text-center hover:border-indigo-400 hover:bg-indigo-50/10 transition-all cursor-pointer relative">
                                    <input type="file" name="files[]" id="files" multiple accept="image/*,.pdf" required
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                        onchange="handleFileSelect(this)">
                                    <div class="flex flex-col items-center gap-3">
                                        <div
                                            class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-xl">
                                            📤</div>
                                        <div>
                                            <p class="font-bold text-slate-700 text-sm">اسحب التقارير/الصور هنا أو اضغط
                                                للاختيار</p>
                                            <p class="text-[10px] text-slate-400 mt-1">PDF, JPG, PNG (الحد الأقصى 10MB للملف
                                                الواحد)</p>
                                        </div>
                                    </div>
                                </div>

                                
                                <div id="file-preview" class="mt-4 grid grid-cols-2 gap-2 hidden"></div>

                                <?php $__errorArgs = ['files'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2 font-bold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <?php $__errorArgs = ['files.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2 font-bold"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-md transition-all duration-300 cursor-pointer">
                                <i class="fa-solid fa-circle-check text-white"></i> إنهاء الطلب وتسليم التقرير للطبيب
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

                
                <?php if($request->status->value === 'completed'): ?>
                    <div class="card bg-gradient-to-br from-white to-emerald-50/10 border-emerald-100 shadow-md">
                        <h3 class="font-bold text-emerald-950 border-b pb-3 mb-4 flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-square-poll-horizontal text-emerald-600 text-sm"></i>
                                تقرير الفحص والنتائج المسلمة
                            </span>
                            <?php if($request->completed_at): ?>
                                <span class="text-[10px] text-emerald-600 font-mono" dir="ltr">تاريخ التسليم:
                                    <?php echo e($request->completed_at->format('Y-m-d H:i')); ?></span>
                            <?php endif; ?>
                        </h3>

                        <?php if($request->result_summary): ?>
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs">ملخص التقرير المسلّم:</h4>
                                <div
                                    class="bg-white border border-emerald-100 rounded-2xl p-4 leading-relaxed text-slate-800 font-medium select-all shadow-inner">
                                    <?php echo e($request->result_summary); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if($request->center_notes): ?>
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs">ملاحظات الفني / المركز:</h4>
                                <div
                                    class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed text-slate-600 font-medium">
                                    <?php echo e($request->center_notes); ?></div>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($request->attachments->isNotEmpty()): ?>
                            <div class="space-y-3">
                                <h4 class="font-bold text-slate-800 text-xs">المرفقات والتقارير المرفوعة:</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <?php $__currentLoopData = $request->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div
                                            class="flex items-center justify-between gap-3 p-3 bg-white border border-slate-100 rounded-xl shadow-2xs">
                                            <div class="flex items-center gap-2.5 overflow-hidden">
                                                <div
                                                    class="w-10 h-10 rounded-lg bg-slate-50 flex items-center justify-center shrink-0">
                                                    <?php if($file->is_image): ?>
                                                        <i class="fa-regular fa-image text-slate-500 text-lg"></i>
                                                    <?php else: ?>
                                                        <i class="fa-regular fa-file-pdf text-red-500 text-lg"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-slate-700 truncate"
                                                        title="<?php echo e($file->original_name); ?>"><?php echo e($file->original_name); ?></p>
                                                    <span
                                                        class="text-[10px] text-slate-400 font-mono"><?php echo e($file->formatted_size); ?></span>
                                                </div>
                                            </div>
                                            <a href="<?php echo e(route('service-provider.requests.download', [$request, $file])); ?>"
                                                class="w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-600 flex items-center justify-center shrink-0 transition-colors shadow-2xs"
                                                title="تحميل">
                                                <i class="fa-solid fa-download text-sm"></i>
                                            </a>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <script>
        function toggleRejectionForm() {
            const form = document.getElementById('rejection-form-container');
            if (form.style.display === 'none') {
                form.style.display = 'block';
                form.scrollIntoView({ behavior: 'smooth' });
            } else {
                form.style.display = 'none';
            }
        }

        // Live Thumbnail Preview grid
        function handleFileSelect(input) {
            const preview = document.getElementById('file-preview');
            preview.innerHTML = '';
            preview.classList.remove('hidden');

            if (input.files.length === 0) {
                preview.classList.add('hidden');
                return;
            }

            Array.from(input.files).forEach(file => {
                const item = document.createElement('div');
                item.className = 'bg-slate-50 rounded-xl p-2.5 flex items-center gap-2.5 border border-slate-100 overflow-hidden animate-fadeIn';

                const isImage = file.type.startsWith('image/');
                const size = (file.size / 1024 / 1024).toFixed(1);

                if (isImage) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        item.innerHTML = `
                            <div class="w-10 h-10 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                <img src="${e.target.result}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-bold text-slate-700 truncate" title="${file.name}">${file.name}</p>
                                <p class="text-[9px] text-slate-400 font-mono">${size} MB</p>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    item.innerHTML = `
                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-500 border border-red-100 flex items-center justify-center text-lg shrink-0">📄</div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-bold text-slate-700 truncate" title="${file.name}">${file.name}</p>
                            <p class="text-[9px] text-slate-400 font-mono">${size} MB</p>
                        </div>
                    `;
                }

                preview.appendChild(item);
            });
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $attributes = $__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $component = $__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-provider/requests/show.blade.php ENDPATH**/ ?>