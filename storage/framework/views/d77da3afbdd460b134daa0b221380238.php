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
     <?php $__env->slot('title', null, []); ?> تعديل بيانات المريض - <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تعديل بيانات المريض <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto p-1 md:p-4 rounded-[2rem] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20">
        
        
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-100/60">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <svg class="w-6 h-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">تعديل سجل المريض</h2>
                    <p class="text-xs text-gray-400 mt-1">تحديث التاريخ المرضي والمعلومات الحيوية للمريض بدقة تامة</p>
                </div>
            </div>
            <a href="<?php echo e(route('patients.show', $patient)); ?>" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-gray-50 border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all flex items-center justify-center gap-1.5 shadow-sm">
                <span>◀ العودة للملف</span>
            </a>
        </div>

        
        <form method="POST" action="<?php echo e(route('patients.update', $patient)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm">
                <div class="flex items-center gap-2 mb-6 border-r-4 border-indigo-600 pr-3">
                    <span class="text-indigo-600 text-base shrink-0 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </span>
                    <h3 class="text-sm font-extrabold text-indigo-900">المعلومات الشخصية والأساسية</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">اسم المريض <span class="text-rose-500">*</span></label>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="name" value="<?php echo e(old('name', $patient->name)); ?>" required class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="الاسم ثلاثي أو رباعي">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">رقم الهاتف (واتساب) <span class="text-rose-500">*</span></label>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="phone" value="<?php echo e(old('phone', $patient->phone)); ?>" required class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" dir="ltr" placeholder="01XXXXXXXXX">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">العنوان بالتفصيل <span class="text-rose-500">*</span></label>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="address" value="<?php echo e(old('address', $patient->address)); ?>" required class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="المحافظة، المدينة، اسم الشارع، رقم العقار">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>




                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">العمر</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <input type="number" name="age" value="<?php echo e(old('age', $patient->age)); ?>" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" min="1" max="150" placeholder="مثال: 32">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">الجنس</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <select name="gender" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right">
                                <option value="">-- اختر الجنس --</option>
                                <option value="male" <?php echo e(old('gender', $patient->gender) == 'male' ? 'selected' : ''); ?>>ذكر</option>
                                <option value="female" <?php echo e(old('gender', $patient->gender) == 'female' ? 'selected' : ''); ?>>أنثى</option>
                            </select>
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">فصيلة الدم</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <select name="blood_type" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right font-medium" dir="ltr">
                                <option value="">-- اختر الفصيلة --</option>
                                <?php $__currentLoopData = ['A+','A-','B+','B-','AB+','AB-','O+','O-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bt); ?>" <?php echo e(old('blood_type', $patient->blood_type) == $bt ? 'selected' : ''); ?>><?php echo e($bt); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.483 19A9 9 0 0012 2.583 9 9 0 004.517 19h14.966z" /></svg>
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">الرقم القومي (14 رقم)</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="national_id" value="<?php echo e(old('national_id', $patient->national_id)); ?>" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" maxlength="14" placeholder="مثال: 295XXXXXXXXXXX">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.333 0 4 .667 4 2v1H5v-1c0-1.333 2.667-2 4-2z" /></svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['national_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                      
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">الطبيب المرشِح / المحيل</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="referred_by_doctor" value="<?php echo e(old('referred_by_doctor', $patient->referred_by_doctor)); ?>" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: د. أحمد محمد">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['referred_by_doctor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm mt-6">
                <div class="flex items-center gap-2 mb-6 border-r-4 border-indigo-600 pr-3">
                    <span class="text-indigo-600 text-base shrink-0 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </span>
                    <h3 class="text-sm font-extrabold text-indigo-900">جهة الاتصال بالطوارئ</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">اسم شخص للطوارئ</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="emergency_contact_name" value="<?php echo e(old('emergency_contact_name', $patient->emergency_contact_name)); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: الزوج، الوالد...">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">هاتف الطوارئ</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="emergency_contact_phone" value="<?php echo e(old('emergency_contact_phone', $patient->emergency_contact_phone)); ?>" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" dir="ltr" placeholder="01XXXXXXXXX">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </span>
                        </div>
                    </div>

                   
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm mt-6">
                <div class="flex items-center gap-2 mb-6 border-r-4 border-indigo-600 pr-3">
                    <span class="text-indigo-600 text-base shrink-0 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </span>
                    <h3 class="text-sm font-extrabold text-indigo-900">الملف الطبي للمريض</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
                    
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">الأمراض المزمنة (مفصولة بفاصلة)</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <input type="text" name="conditions[0][value]" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: السكر، ضغط الدم..."
                                value="<?php echo e(old('conditions.0.value', $patient->conditions->where('type', 'chronic_disease')->pluck('value')->implode('، '))); ?>">
                            <input type="hidden" name="conditions[0][type]" value="chronic_disease">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                            </span>
                        </div>
                    </div>

                    
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">الحساسية المسبقة</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <?php $existingAllergies = $patient->medicalInfo?->allergies ?? []; ?>
                            <input type="text" name="medical_info[allergies][]" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: بنسلين، حساسية طعام..."
                                value="<?php echo e(old('medical_info.allergies.0', is_array($existingAllergies) ? implode('، ', $existingAllergies) : $existingAllergies)); ?>">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </span>
                        </div>
                    </div>

                    
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">💊 الأدوية الحالية (مفصولة بفاصلة)</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <?php $existingMeds = $patient->medicalInfo?->current_medications ?? []; ?>
                            <input type="text" name="medical_info[current_medications][]" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: ميتفورمين، أسبرين..."
                                value="<?php echo e(old('medical_info.current_medications.0', is_array($existingMeds) ? implode('، ', $existingMeds) : $existingMeds)); ?>">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                            </span>
                        </div>
                    </div>

                    
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">🏥 عمليات جراحية سابقة (مفصولة بفاصلة)</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <?php $existingSurgeries = $patient->medicalInfo?->previous_surgeries ?? []; ?>
                            <input type="text" name="medical_info[previous_surgeries][]" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: عملية زائدة، استئصال لوز..."
                                value="<?php echo e(old('medical_info.previous_surgeries.0', is_array($existingSurgeries) ? implode('، ', $existingSurgeries) : $existingSurgeries)); ?>">
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </span>
                        </div>
                    </div>

                    
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">🚬 حالة التدخين</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <select name="medical_info[smoking_status]" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right">
                                <option value="">-- اختر --</option>
                                <option value="never" <?php echo e(old('medical_info.smoking_status', $patient->medicalInfo?->smoking_status) === 'never' ? 'selected' : ''); ?>>لا يدخن</option>
                                <option value="former" <?php echo e(old('medical_info.smoking_status', $patient->medicalInfo?->smoking_status) === 'former' ? 'selected' : ''); ?>>مدخن سابق</option>
                                <option value="current" <?php echo e(old('medical_info.smoking_status', $patient->medicalInfo?->smoking_status) === 'current' ? 'selected' : ''); ?>>مدخن حالياً</option>
                            </select>
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </div>
                    </div>

                    
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">🏃 ممارسة الرياضة</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <div class="relative flex items-center">
                            <select name="medical_info[exercise_frequency]" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right">
                                <option value="">-- اختر --</option>
                                <option value="none" <?php echo e(old('medical_info.exercise_frequency', $patient->medicalInfo?->exercise_frequency) === 'none' ? 'selected' : ''); ?>>لا يمارس رياضة</option>
                                <option value="light" <?php echo e(old('medical_info.exercise_frequency', $patient->medicalInfo?->exercise_frequency) === 'light' ? 'selected' : ''); ?>>خفيفة (1-2 مرة/أسبوع)</option>
                                <option value="moderate" <?php echo e(old('medical_info.exercise_frequency', $patient->medicalInfo?->exercise_frequency) === 'moderate' ? 'selected' : ''); ?>>معتدلة (3-4 مرة/أسبوع)</option>
                                <option value="active" <?php echo e(old('medical_info.exercise_frequency', $patient->medicalInfo?->exercise_frequency) === 'active' ? 'selected' : ''); ?>>نشيط جداً (5+ مرة/أسبوع)</option>
                            </select>
                            <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </div>
                    </div>

                    
                    <div class="sm:col-span-2 lg:col-span-3">
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">👨‍👩‍👧 التاريخ الصحي العائلي</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <textarea name="medical_info[family_medical_history]" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" rows="2" placeholder="مثال: والده مريض قلب، والدته مريضة ضغط..."><?php echo e(old('medical_info.family_medical_history', $patient->medicalInfo?->family_medical_history)); ?></textarea>
                    </div>

                    
                    <div class="sm:col-span-2 lg:col-span-3">
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-gray-700">ملاحظات الطبيب وتوصيات خاصة</label>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                        </div>
                        <textarea name="notes" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" rows="4" placeholder="اكتب أي معلومات طبية إضافية هنا..."><?php echo e(old('notes', $patient->notes)); ?></textarea>
                    </div>
                </div>

                
                <?php $currentBranchSpecialty = app(\App\Support\CurrentBranch::class)->branch()?->specialty; ?>
                <?php if($currentBranchSpecialty?->isDental() || $currentBranchSpecialty?->isPhysio() || $currentBranchSpecialty?->isNutrition()): ?>
                <div class="mt-8 space-y-6">

                    
                    <?php if($currentBranchSpecialty?->isDental()): ?>
                    <div class="bg-sky-50/60 border border-sky-100 rounded-2xl p-5">
                        <h4 class="text-sm font-extrabold text-sky-800 mb-4 flex items-center gap-2">
                            <span class="w-7 h-7 bg-sky-100 rounded-lg flex items-center justify-center text-sm">🦷</span>
                            التاريخ السني
                        </h4>
                        <?php
                            $existingDental = $patient->medicalInfo?->dental_history ?? [];
                            $dentalOptions = [
                                'restorations'     => ['label' => 'حشوات (Fillings)',           'icon' => '🦷'],
                                'extraction'       => ['label' => 'خلع أسنان',                   'icon' => '🔧'],
                                'root_canal'       => ['label' => 'علاج عصب (Root Canal)',       'icon' => '💉'],
                                'crown'            => ['label' => 'تاج أو جسر (Crown/Bridge)',   'icon' => '👑'],
                                'orthodontics'     => ['label' => 'تقويم أسنان (Braces)',        'icon' => '😁'],
                                'implant'          => ['label' => 'زراعة أسنان (Implant)',       'icon' => '🔩'],
                                'denture'          => ['label' => 'طقم أسنان (Denture)',         'icon' => '🦷'],
                                'gum_disease'      => ['label' => 'مرض اللثة (Gum Disease)',     'icon' => '🩸'],
                                'sensitivity'      => ['label' => 'حساسية الأسنان',              'icon' => '❄️'],
                                'grinding'         => ['label' => 'صرير الأسنان (Bruxism)',      'icon' => '😬'],
                                'wisdom_extracted' => ['label' => 'خلع ضرس العقل',               'icon' => '🦷'],
                                'whitening'        => ['label' => 'تبييض الأسنان',               'icon' => '✨'],
                            ];
                        ?>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            <?php $__currentLoopData = $dentalOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="flex items-center gap-2.5 cursor-pointer group">
                                    <input type="checkbox"
                                        name="medical_info[dental_history][]"
                                        value="<?php echo e($key); ?>"
                                        <?php echo e(in_array($key, $existingDental) ? 'checked' : ''); ?>

                                        class="w-4 h-4 rounded border-sky-300 text-sky-600 focus:ring-sky-400 focus:ring-2 shrink-0">
                                    <span class="text-xs text-gray-700 group-hover:text-sky-800 leading-tight">
                                        <span class="text-sm"><?php echo e($option['icon']); ?></span>
                                        <?php echo e($option['label']); ?>

                                    </span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        
                        <div class="mt-4 pt-3 border-t border-sky-100">
                            <label class="text-xs font-bold text-gray-600 block mb-1.5">ملاحظات إضافية على الأسنان</label>
                            <input type="text"
                                name="medical_info[dental_history][]"
                                class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-100 outline-none transition-all bg-white placeholder-gray-400/70 text-right"
                                placeholder="أي تفاصيل إضافية...">
                        </div>
                    </div>
                    <?php endif; ?>


                    
                    <?php if($currentBranchSpecialty?->isPhysio()): ?>
                    <div class="bg-emerald-50/60 border border-emerald-100 rounded-2xl p-5">
                        <h4 class="text-sm font-extrabold text-emerald-800 mb-4 flex items-center gap-2">
                            <span class="w-7 h-7 bg-emerald-100 rounded-lg flex items-center justify-center text-sm">🏋️</span>
                            التاريخ التأهيلي (العلاج الطبيعي)
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label class="text-xs font-bold text-gray-700 block mb-1.5">الشكوى الرئيسية / سبب الإصابة</label>
                                <textarea name="medical_info[physio_chief_complaint]" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" rows="2" placeholder="مثال: ألم في الظهر بعد حادثة، التهاب وتر..."><?php echo e(old('medical_info.physio_chief_complaint', $patient->medicalInfo?->physio_chief_complaint)); ?></textarea>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-700 block mb-1.5">تاريخ الإصابة</label>
                                <input type="date" name="medical_info[physio_injury_date]" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none transition-all duration-300 bg-white" value="<?php echo e(old('medical_info.physio_injury_date', $patient->medicalInfo?->physio_injury_date?->format('Y-m-d'))); ?>">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-700 block mb-1.5">علاجات طبيعية سابقة</label>
                                <textarea name="medical_info[physio_previous_treatments]" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" rows="2" placeholder="مثال: جلسات تحت الماء، موجات الصوت..."><?php echo e(old('medical_info.physio_previous_treatments', $patient->medicalInfo?->physio_previous_treatments)); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    
                    <?php if($currentBranchSpecialty?->isNutrition()): ?>
                    <div class="bg-lime-50/60 border border-lime-100 rounded-2xl p-5">
                        <h4 class="text-sm font-extrabold text-lime-800 mb-4 flex items-center gap-2">
                            <span class="w-7 h-7 bg-lime-100 rounded-lg flex items-center justify-center text-sm">🥗</span>
                            التاريخ التغذوي
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div>
                                <label class="text-xs font-bold text-gray-700 block mb-1.5">🎯 الهدف التغذوي</label>
                                <select name="medical_info[nutrition_goal]" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-lime-500 focus:ring-4 focus:ring-lime-100 outline-none transition-all duration-300 bg-white appearance-none text-right">
                                    <option value="">-- اختر الهدف --</option>
                                    <option value="lose_weight" <?php echo e(old('medical_info.nutrition_goal', $patient->medicalInfo?->nutrition_goal) === 'lose_weight' ? 'selected' : ''); ?>>خسارة الوزن</option>
                                    <option value="gain_muscle" <?php echo e(old('medical_info.nutrition_goal', $patient->medicalInfo?->nutrition_goal) === 'gain_muscle' ? 'selected' : ''); ?>>بناء العضلات</option>
                                    <option value="maintain" <?php echo e(old('medical_info.nutrition_goal', $patient->medicalInfo?->nutrition_goal) === 'maintain' ? 'selected' : ''); ?>>الحفاظ على الوزن</option>
                                    <option value="therapeutic" <?php echo e(old('medical_info.nutrition_goal', $patient->medicalInfo?->nutrition_goal) === 'therapeutic' ? 'selected' : ''); ?>>تغذية علاجية</option>
                                    <option value="other" <?php echo e(old('medical_info.nutrition_goal', $patient->medicalInfo?->nutrition_goal) === 'other' ? 'selected' : ''); ?>>أخرى</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-700 block mb-1.5">قيود غذائية (مفصولة بفاصلة)</label>
                                <?php $existingRestrictions = $patient->medicalInfo?->nutrition_dietary_restrictions ?? []; ?>
                                <input type="text" name="medical_info[nutrition_dietary_restrictions][]" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-lime-500 focus:ring-4 focus:ring-lime-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: نباتي، صيام متقطع، كيتو..."
                                    value="<?php echo e(old('medical_info.nutrition_dietary_restrictions.0', is_array($existingRestrictions) ? implode('، ', $existingRestrictions) : $existingRestrictions)); ?>">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-700 block mb-1.5">حساسية أطعمة (مفصولة بفاصلة)</label>
                                <?php $existingFoodAllergies = $patient->medicalInfo?->nutrition_food_allergies ?? []; ?>
                                <input type="text" name="medical_info[nutrition_food_allergies][]" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-lime-500 focus:ring-4 focus:ring-lime-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: لاكتوز، جلوتين، مكسرات..."
                                    value="<?php echo e(old('medical_info.nutrition_food_allergies.0', is_array($existingFoodAllergies) ? implode('، ', $existingFoodAllergies) : $existingFoodAllergies)); ?>">
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
                <?php endif; ?>
            </div>



            
            <div class="pt-6 flex flex-col sm:flex-row justify-end gap-3 border-t border-gray-100">
                <a href="<?php echo e(route('patients.show', $patient)); ?>" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    <span>إلغاء</span>
                </a>
                <button type="submit" class="w-full sm:w-auto px-7 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-indigo-600/15 hover:shadow-lg transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4h.01M9 16h.01M15 16h.01M9 12h.01M15 12h.01" /></svg>
                    <span>حفظ التعديلات</span>
                </button>
            </div>
        </form>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/edit.blade.php ENDPATH**/ ?>