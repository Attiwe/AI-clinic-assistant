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
     <?php $__env->slot('title', null, []); ?> طلب فحص #<?php echo e($request->id); ?> — <?php echo e($request->patient?->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('medical-requests.index', $request->patient)); ?>" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <h2>طلب فحص طبي رقم #<?php echo e($request->id); ?></h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="max-w-6xl mx-auto space-y-6">
        
        
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400">حالة الطلب الحالية</span>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-bold bg-<?php echo e($request->status->color()); ?>-50 text-<?php echo e($request->status->color()); ?>-700 border border-<?php echo e($request->status->color()); ?>-100" id="request-status-badge">
                        <span><?php echo e($request->status->icon()); ?></span>
                        <span><?php echo e($request->status->label()); ?></span>
                    </span>
                    <span class="text-xs text-slate-400 font-medium">آخر تحديث: <?php echo e($request->updated_at->diffForHumans()); ?></span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <?php if(in_array($request->status->value, ['pending', 'received'])): ?>
                    <form method="POST" action="<?php echo e(route('medical-requests.cancel', $request)); ?>" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-secondary text-red-600 hover:bg-red-50 hover:border-red-200 py-2.5 px-5 font-bold rounded-xl flex items-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-ban"></i> إلغاء الطلب
                        </button>
                    </form>
                <?php endif; ?>
                <a href="<?php echo e(route('medical-requests.index', $request->patient)); ?>" class="btn btn-secondary py-2.5 px-5 font-bold rounded-xl">
                    العودة لقائمة الطلبات
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            
            <div class="lg:col-span-1 space-y-6">
                
                
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-hospital text-indigo-600 text-sm"></i> مقدم الخدمة (المركز)
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <i class="fa-solid <?php echo e($request->serviceProvider?->providerType?->icon ?? 'fa-hospital'); ?> text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-sm"><?php echo e($request->serviceProvider?->name); ?></h4>
                                <span class="text-xs text-slate-400 font-medium"><?php echo e($request->serviceProvider?->providerType?->name); ?></span>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs font-semibold text-slate-600 border-t pt-3">
                            <?php if($request->serviceProvider?->phone): ?>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">الهاتف:</span>
                                    <span class="font-mono" dir="ltr"><?php echo e($request->serviceProvider->phone); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if($request->serviceProvider?->address): ?>
                                <div class="flex items-start justify-between gap-3">
                                    <span class="text-slate-400 shrink-0">العنوان:</span>
                                    <span class="text-left"><?php echo e($request->serviceProvider->address); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-timeline text-indigo-600 text-sm"></i> مسار حركة الطلب (Timeline)
                    </h3>
                    <div class="relative pl-2 pr-6 border-r-2 border-slate-100 space-y-6 py-2">
                        <?php $__currentLoopData = $request->statusHistory->sortBy('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="relative">
                                
                                <div class="absolute -right-9 top-0.5 w-6 h-6 rounded-full bg-<?php echo e($history->to_status->color()); ?>-100 flex items-center justify-center text-[10px] text-<?php echo e($history->to_status->color()); ?>-700 ring-4 ring-white">
                                    <span><?php echo e($history->to_status->icon()); ?></span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center gap-2">
                                        <h4 class="font-bold text-slate-800 text-xs"><?php echo e($history->to_status->label()); ?></h4>
                                        <span class="text-[10px] text-slate-400 font-mono" dir="ltr"><?php echo e($history->created_at->format('m-d H:i')); ?></span>
                                    </div>
                                    <p class="text-[11px] text-slate-400">بواسطة: <?php echo e($history->actor_name); ?></p>
                                    <?php if($history->notes): ?>
                                        <p class="text-[11px] bg-slate-50 border border-slate-100 p-2 rounded-lg text-slate-600 leading-relaxed mt-1.5"><?php echo e($history->notes); ?></p>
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
                        <i class="fa-solid fa-file-waveform text-indigo-600 text-sm"></i> تفاصيل الطلب المرسل
                    </h3>

                    <div class="grid grid-cols-2 gap-4 text-xs font-semibold border-b pb-4 mb-4">
                        <div>
                            <span class="text-slate-400 block mb-1">اسم المريض:</span>
                            <?php if($request->patient): ?>
                                <a href="<?php echo e(route('patients.show', $request->patient)); ?>" class="text-indigo-600 hover:underline font-bold text-sm"><?php echo e($request->patient->name); ?></a>
                            <?php else: ?>
                                <span class="font-bold text-slate-500 text-sm">مريض محذوف</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-1">العضو / المنطقة:</span>
                            <span class="font-bold text-slate-800 text-sm"><?php echo e($request->body_part ?? '-'); ?></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-1">الأولوية:</span>
                            <span class="font-bold text-sm inline-flex px-2 py-0.5 rounded-md <?php echo e($request->priority->badgeClass()); ?>"><?php echo e($request->priority->label()); ?></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-1">تاريخ الطلب:</span>
                            <span class="font-bold text-slate-800 font-mono text-sm" dir="ltr"><?php echo e($request->created_at->format('Y-m-d H:i')); ?></span>
                        </div>
                    </div>

                    <div class="space-y-4 text-sm text-slate-700 font-medium">
                        <div>
                            <h4 class="font-bold text-slate-800 text-xs mb-1.5">الفحص المطلوب:</h4>
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-slate-800 font-bold"><?php echo e($request->title); ?></div>
                        </div>

                        <?php if($request->clinical_info): ?>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">التشخيص والأعراض السريرية:</h4>
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed"><?php echo e($request->clinical_info); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if($request->description): ?>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">توجيهات الطبيب للمركز:</h4>
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed"><?php echo e($request->description); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="card border-indigo-100 bg-gradient-to-br from-white via-indigo-50/20 to-slate-50/40 shadow-sm">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-file-pdf text-red-500 text-base"></i>
                            <span>رفع تقرير التحاليل/الفحوصات الطبي (PDF / صور)</span>
                        </span>
                        <span class="text-[11px] text-indigo-700 bg-indigo-50 border border-indigo-200 px-2.5 py-0.5 rounded-full font-bold">PDF, JPG, PNG</span>
                    </h3>

                    <form action="<?php echo e(route('medical-requests.upload-attachment', $request)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ملخص النتيجة أو التقرير الطبي (اختياري):</label>
                            <textarea name="result_summary" rows="2" class="form-input text-xs w-full rounded-xl border-slate-200" placeholder="أدخل ملخص نتائج الفحص أو التحليل هنا..."><?php echo e(old('result_summary', $request->result_summary)); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">اختر ملف التقرير (PDF أو صور):</label>
                            <input type="file" name="files[]" multiple accept="application/pdf,image/*" required class="w-full text-xs text-slate-500 file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer bg-white p-2 border border-slate-200 rounded-xl">
                            <p class="text-[11px] text-slate-400 mt-1">يمكنك إرفاق تقرير التحاليل أو الفحوصات بصيغة PDF أو الصور (الحد الأقصى 15 ميجابايت لكل ملف).</p>
                        </div>

                        <?php if($request->status->value !== 'completed'): ?>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="mark_completed" value="1" id="mark_completed" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <label for="mark_completed" class="text-xs font-bold text-slate-700 cursor-pointer">تحديث حالة الطلب إلى [مكتمل / تم تسليم النتيجة]</label>
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary text-xs py-2.5 px-5 font-bold shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-cloud-arrow-up"></i> رفع التقرير PDF والنتائج الآن
                        </button>
                    </form>
                </div>

                
                <?php if($request->status->value === 'completed'): ?>
                    <div class="card bg-gradient-to-br from-white to-indigo-50/10 border-indigo-100 shadow-md shadow-indigo-500/5">
                        <h3 class="font-bold text-indigo-950 border-b pb-3 mb-4 flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-square-poll-horizontal text-indigo-600 text-sm"></i>
                                تقرير الفحص والنتائج الواردة
                            </span>
                            <?php if($request->completed_at): ?>
                                <span class="text-[10px] text-indigo-500 font-mono" dir="ltr">تاريخ التسليم: <?php echo e($request->completed_at->format('Y-m-d H:i')); ?></span>
                            <?php endif; ?>
                        </h3>

                        <?php if($request->result_summary): ?>
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs"><i class="fa-solid fa-clipboard-list text-slate-400"></i> ملخص النتيجة (التقرير):</h4>
                                <div class="bg-white border border-indigo-100 rounded-2xl p-4 leading-relaxed text-slate-800 font-medium select-all shadow-inner"><?php echo e($request->result_summary); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if($request->center_notes): ?>
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs"><i class="fa-solid fa-comment text-slate-400"></i> ملاحظات المركز الإضافية:</h4>
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed text-slate-600 font-medium"><?php echo e($request->center_notes); ?></div>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($request->attachments->isNotEmpty()): ?>
                            <div class="space-y-3">
                                <h4 class="font-bold text-slate-800 text-xs"><i class="fa-solid fa-paperclip text-slate-400"></i> الملفات والمرفقات والتقارير المرفوعة (PDF/صور):</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <?php $__currentLoopData = $request->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="flex items-center justify-between gap-3 p-3 bg-white border border-slate-100 rounded-xl shadow-2xs">
                                            <a href="<?php echo e(route('medical-requests.view-attachment', [$request, $file])); ?>" target="_blank" class="flex items-center gap-2.5 overflow-hidden flex-1 group" title="عرض ومعاينة الملف">
                                                <div class="w-10 h-10 rounded-lg bg-slate-50 group-hover:bg-indigo-50 flex items-center justify-center shrink-0 transition-colors">
                                                    <?php if($file->is_image): ?>
                                                        <i class="fa-regular fa-image text-slate-500 group-hover:text-indigo-600 text-lg"></i>
                                                    <?php else: ?>
                                                        <i class="fa-regular fa-file-pdf text-red-500 group-hover:text-indigo-600 text-lg"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-slate-700 group-hover:text-indigo-600 truncate transition-colors" title="<?php echo e($file->original_name); ?>"><?php echo e($file->original_name); ?></p>
                                                    <span class="text-[10px] text-slate-400 font-mono"><?php echo e($file->formatted_size); ?></span>
                                                </div>
                                            </a>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <a href="<?php echo e(route('medical-requests.view-attachment', [$request, $file])); ?>" 
                                                   target="_blank"
                                                   class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-indigo-600 hover:text-white text-slate-500 flex items-center justify-center transition-colors shadow-2xs"
                                                   title="عرض ومعاينة الملف">
                                                    <i class="fa-regular fa-eye text-sm"></i>
                                                </a>
                                                <a href="<?php echo e(route('medical-requests.download', [$request, $file])); ?>" 
                                                   class="w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 flex items-center justify-center transition-colors shadow-2xs"
                                                   title="تحميل الملف">
                                                    <i class="fa-solid fa-download text-sm"></i>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="p-8 text-center bg-slate-50 rounded-3xl border border-slate-100 text-slate-400">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center border border-slate-100 shadow-inner mx-auto mb-3">
                            <i class="fa-solid fa-hourglass-empty text-slate-300 text-xl animate-pulse"></i>
                        </div>
                        <p class="font-bold text-slate-700 text-sm">الطلب بانتظار المراجعة والنتائج</p>
                        <p class="text-xs text-slate-400 mt-1">يمكنك استخدام صندوق الرفع بالأعلى لإدراج تقرير PDF وملاحظات النتيجة مباشرة.</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>

    
    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const doctorId = <?php echo e(auth()->id()); ?>;
            const requestId = <?php echo e($request->id); ?>;

            try {
                const pusher = new Pusher('<?php echo e(env("PUSHER_APP_KEY", "app-key")); ?>', {
                    wsHost: '<?php echo e(env("PUSHER_HOST", "127.0.0.1")); ?>',
                    wsPort: <?php echo e(env("PUSHER_PORT", 6001)); ?>,
                    wssPort: <?php echo e(env("PUSHER_PORT", 6001)); ?>,
                    forceTLS: false,
                    disableStats: true,
                    enabledTransports: ['ws', 'wss'],
                    cluster: '<?php echo e(env("PUSHER_APP_CLUSTER", "mt1")); ?>'
                });

                const channel = pusher.subscribe('doctor.' + doctorId);
                channel.bind('medical-request.status-changed', function(data) {
                    if (parseInt(data.id) === requestId) {
                        // Play a notification sound
                        try {
                            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2019/2019-120.wav');
                            audio.play();
                        } catch(e) {}

                        // Reload page dynamically to pull latest status timeline and results
                        setTimeout(() => {
                            window.location.reload();
                        }, 800);
                    }
                });
            } catch (e) {
                console.error('Pusher configuration error:', e);
            }
        });
    </script>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/medical-requests/show.blade.php ENDPATH**/ ?>