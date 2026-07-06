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
     <?php $__env->slot('title', null, []); ?> طلب فحص طبي - <?php echo e($patient ? $patient->name : 'جديد'); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">إنشاء طلب فحص طبي جديد</h2>
                <?php if($patient): ?>
                    <p class="text-gray-500 mt-1 text-sm">
                        المريض: <a href="<?php echo e(route('patients.show', $patient)); ?>" class="text-indigo-600 hover:underline font-bold"><?php echo e($patient->name); ?></a>
                    </p>
                <?php else: ?>
                    <p class="text-gray-500 mt-1 text-sm">تحديد المريض واختيار المركز لتوجيه طلب الفحص</p>
                <?php endif; ?>
            </div>
            <a href="<?php echo e($patient ? route('medical-requests.index', $patient) : route('medical-requests.global-index')); ?>" class="btn btn-secondary flex items-center gap-1.5">
                ← العودة للطلبات
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="max-w-4xl mx-auto">
        <form action="<?php echo e($patient ? route('medical-requests.store', $patient) : route('medical-requests.store-global')); ?>" method="POST" class="space-y-6">
            <?php echo csrf_field(); ?>

            <?php if(!$patient): ?>
                
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-user-injured text-indigo-600"></i>
                        تحديد المريض <span class="text-red-500">*</span>
                    </h3>
                    <div>
                        <label for="patient_id" class="block text-sm font-bold text-gray-700 mb-2">اختر المريض من قائمتك</label>
                        <select name="patient_id" id="patient_id" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                            <option value="">اختر المريض...</option>
                            <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($p->id); ?>" <?php echo e(old('patient_id') == $p->id ? 'selected' : ''); ?>>
                                    <?php echo e($p->name); ?> (هاتف: <?php echo e($p->phone ?? 'غير مسجل'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['patient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            <?php endif; ?>

            
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-file-medical text-indigo-600"></i>
                    نوع الفحص المطلوب <span class="text-red-500">*</span>
                </h3>
                
                <input type="hidden" name="request_type" id="request_type" value="<?php echo e(old('request_type', 'radiology')); ?>">
                <div class="grid grid-cols-2 gap-4" id="type-selector">
                    <button type="button" data-value="radiology"
                        class="type-card flex flex-col items-center justify-center p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-300 hover:bg-indigo-50/10 transition-all text-center cursor-pointer">
                        <span class="text-3xl mb-2">☢️</span>
                        <span class="text-sm font-bold text-slate-700">طلب أشعة (Radiology)</span>
                    </button>
                    <button type="button" data-value="lab_test"
                        class="type-card flex flex-col items-center justify-center p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-300 hover:bg-indigo-50/10 transition-all text-center cursor-pointer">
                        <span class="text-3xl mb-2">🧪</span>
                        <span class="text-sm font-bold text-slate-700">طلب تحليل (Laboratory)</span>
                    </button>
                </div>
                <?php $__errorArgs = ['request_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-hospital text-indigo-600"></i>
                    توجيه الطلب إلى مقدم الخدمة (المركز) <span class="text-red-500">*</span>
                </h3>
                
                <div>
                    <label for="service_provider_id" class="block text-sm font-bold text-gray-700 mb-2">اختر المركز الطبي الموجه إليه الطلب</label>
                    <select name="service_provider_id" id="service_provider_id" required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                        <option value="">اختر المركز...</option>
                        <?php $__currentLoopData = $serviceProviders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $isDefault = in_array($sp->id, auth()->user()->default_service_provider_ids ?? []);
                            ?>
                            <option value="<?php echo e($sp->id); ?>" 
                                    data-type="<?php echo e($sp->providerType?->slug->value); ?>" 
                                    <?php echo e(old('service_provider_id') == $sp->id ? 'selected' : ($isDefault ? 'selected' : '')); ?>>
                                <?php echo e($sp->name); ?> (<?php echo e($sp->providerType?->name); ?>) <?php echo e($isDefault ? '★ افتراضي' : ''); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['service_provider_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mt-4 p-4 rounded-xl bg-slate-50 text-xs text-slate-500 border border-slate-100" id="no-provider-notice" style="display:none;">
                    💡 تنبيه: لا توجد مراكز مسجلة من هذا النوع. يمكنك إضافة مراكز جديدة من صفحة إعدادات المراكز الطبية.
                </div>
            </div>

            
            <div class="card space-y-5">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-file-waveform text-indigo-600"></i>
                    بيانات طلب الفحص الأساسية
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    <div>
                        <label for="title" class="block text-sm font-bold text-gray-700 mb-2">اسم الفحص المطلـوب <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="<?php echo e(old('title')); ?>" required
                            placeholder="مثال: أشعة مقطعية على الصدر أو صورة دم كاملة"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="body_part" class="block text-sm font-bold text-gray-700 mb-2">المنطقة / العضو (اختياري)</label>
                        <input type="text" name="body_part" id="body_part" value="<?php echo e(old('body_part')); ?>"
                            placeholder="مثال: الصدر، البطن، الركبة اليمنى"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                        <?php $__errorArgs = ['body_part'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="priority" class="block text-sm font-bold text-gray-700 mb-2">أولوية الطلب <span class="text-red-500">*</span></label>
                        <select name="priority" id="priority" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                            <option value="normal" <?php echo e(old('priority') == 'normal' ? 'selected' : ''); ?>>🟢 عادي (Normal)</option>
                            <option value="urgent" <?php echo e(old('priority') == 'urgent' ? 'selected' : ''); ?>>🟠 عاجل (Urgent)</option>
                            <option value="emergency" <?php echo e(old('priority') == 'emergency' ? 'selected' : ''); ?>>🔴 طوارئ قصوى (Emergency)</option>
                        </select>
                        <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="appointment_id" class="block text-sm font-bold text-gray-700 mb-2">ربط بزيارة المريض (اختياري)</label>
                        <select name="appointment_id" id="appointment_id"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                            <option value="">لا يوجد ربط بزيارة</option>
                            <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($apt->id); ?>" <?php echo e(old('appointment_id') == $apt->id ? 'selected' : ''); ?>>
                                    📅 <?php echo e($apt->appointment_date->format('Y-m-d')); ?> — <?php echo e($apt->type_label); ?> (<?php echo e($apt->status_label); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['appointment_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                
                <div class="mt-4">
                    <label for="clinical_info" class="block text-sm font-bold text-gray-700 mb-2">التشخيص أو الأعراض السريرية للمريض</label>
                    <textarea name="clinical_info" id="clinical_info" rows="3"
                        placeholder="اكتب تشخيص مبدئي أو شكوى المريض لتسهيل عمل المركز الطبي..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all resize-y"><?php echo e(old('clinical_info')); ?></textarea>
                    <?php $__errorArgs = ['clinical_info'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mt-4">
                    <label for="description" class="block text-sm font-bold text-gray-700 mb-2">توجيهات أو ملاحظات للطبيب الفاحص / المعمل</label>
                    <textarea name="description" id="description" rows="3"
                        placeholder="أي توجيهات مخصصة بخصوص الجرعات، التحضيرات للتحليل، أو طريقة الفحص..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all resize-y"><?php echo e(old('description')); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            
            <div class="flex items-center gap-3">
                <button type="submit" class="btn btn-primary px-8 py-3 text-center justify-center font-bold">
                    💾 إرسال الطلب للمركز فورا
                </button>
                <a href="<?php echo e($patient ? route('medical-requests.index', $patient) : route('medical-requests.global-index')); ?>" class="btn btn-secondary px-6 py-3 font-bold">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeInput = document.getElementById('request_type');
            const typeCards = document.querySelectorAll('.type-card');
            const providerSelect = document.getElementById('service_provider_id');
            const noProviderNotice = document.getElementById('no-provider-notice');

            function filterProviders(type) {
                let optionsCount = 0;
                let firstMatchVal = "";
                
                // Map frontend selection values to backend provider type slug
                const typeMap = {
                    'radiology': 'radiology',
                    'lab_test': 'laboratory'
                };
                const mappedType = typeMap[type] || type;
                
                Array.from(providerSelect.options).forEach(option => {
                    if (option.value === "") return;
                    
                    const optionType = option.getAttribute('data-type');
                    
                    if (optionType === mappedType) {
                        option.style.display = "";
                        optionsCount++;
                        if (firstMatchVal === "") {
                            firstMatchVal = option.value;
                        }
                    } else {
                        option.style.display = "none";
                        if (option.selected) {
                            option.selected = false;
                        }
                    }
                });

                if (optionsCount === 0) {
                    noProviderNotice.style.display = "block";
                    providerSelect.value = "";
                } else {
                    noProviderNotice.style.display = "none";
                    if (providerSelect.value === "") {
                        providerSelect.value = firstMatchVal;
                    }
                }
            }

            function selectType(value) {
                typeInput.value = value;
                typeCards.forEach(card => {
                    if (card.dataset.value === value) {
                        card.classList.remove('border-slate-100', 'bg-white');
                        card.classList.add('border-indigo-500', 'bg-indigo-50/20', 'ring-4', 'ring-indigo-100/50');
                    } else {
                        card.classList.remove('border-indigo-500', 'bg-indigo-50/20', 'ring-4', 'ring-indigo-100/50');
                        card.classList.add('border-slate-100', 'bg-white');
                    }
                });
                
                filterProviders(value);
            }

            typeCards.forEach(card => {
                card.addEventListener('click', () => {
                    selectType(card.dataset.value);
                });
            });

            // Initial trigger
            selectType(typeInput.value || 'radiology');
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/medical-requests/create.blade.php ENDPATH**/ ?>