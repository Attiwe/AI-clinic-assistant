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
     <?php $__env->slot('title', null, []); ?> إدارة مقدمي الخدمات الطبية <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إدارة مقدمي الخدمات الطبية <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto space-y-6">
        
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">مراكز الأشعة والتحاليل والخدمات الطبية</h2>
                <p class="text-sm text-gray-500 mt-1">تسجيل وتفويض مراكز الأشعة والتحاليل والخدمات الخارجية لاستقبال طلبات الفحوصات الطبية لمرضاك فورياً وبأمان</p>
            </div>
        </div>

        
        <?php if(session('created_service_provider')): ?>
            <?php
                $created = session('created_service_provider');
                $shareText = "مرحباً، تم إنشاء حسابك في بوابة مقدمي الخدمات الطبية لمساعد العيادة الذكي بنجاح.\n\n";
                $shareText .= "🔗 رابط لوحة التحكم: " . $created['login_url'] . "\n";
                $shareText .= "✉️ البريد الإلكتروني: " . $created['email'] . "\n";
                $shareText .= "🔑 كلمة المرور: " . $created['password'] . "\n\n";
                $shareText .= "تمنياتنا لكم بالتوفيق!";
                $encodedShareText = rawurlencode($shareText);
            ?>
            
            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100/70 border border-indigo-200 rounded-3xl p-6 shadow-sm relative overflow-hidden animate-fadeIn mb-6">
                
                <div class="absolute -top-12 -left-12 w-32 h-32 bg-indigo-500/5 rounded-full"></div>
                
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
                    <div class="space-y-3 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🎉</span>
                            <h3 class="text-lg font-bold text-indigo-950">تم إنشاء حساب مقدم الخدمة بنجاح!</h3>
                        </div>
                        <p class="text-xs text-indigo-800 font-medium">انسخ البيانات التالية أو شاركها مباشرة مع إدارة المركز ليتمكنوا من تسجيل الدخول واستلام طلبات الفحص:</p>
                        
                        <div class="bg-white rounded-2xl p-4 border border-indigo-200/50 shadow-inner grid grid-cols-1 md:grid-cols-2 gap-4 text-sm font-sans" id="credential-card-text">
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">الاسم</span>
                                <span class="font-bold text-gray-800 mt-0.5 block"><?php echo e($created['name']); ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">رابط لوحة التحكم</span>
                                <span class="font-bold text-blue-600 underline mt-0.5 block select-all" dir="ltr"><?php echo e($created['login_url']); ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">البريد الإلكتروني</span>
                                <span class="font-bold text-gray-800 mt-0.5 block select-all" dir="ltr"><?php echo e($created['email']); ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">كلمة المرور</span>
                                <span class="font-mono font-bold text-indigo-700 mt-0.5 block select-all"><?php echo e($created['password']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row md:flex-col gap-3 w-full md:w-auto shrink-0">
                        <button type="button" onclick="copyCredentials()" class="btn bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 flex items-center justify-center gap-2 font-bold py-2.5 px-5 shadow-sm rounded-xl transition-all cursor-pointer">
                            <i class="fa-regular fa-copy text-slate-500"></i>
                            <span id="copy-btn-text">نسخ البيانات بالكامل</span>
                        </button>
                        
                        <a href="https://wa.me/?text=<?php echo e($encodedShareText); ?>" target="_blank" class="btn bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center gap-2 font-bold py-2.5 px-5 shadow-md shadow-emerald-600/10 rounded-xl transition-all">
                            <i class="fa-brands fa-whatsapp text-white"></i>
                            <span>مشاركة التفاصيل عبر واتساب</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <script>
                function copyCredentials() {
                    const text = `الاسم: <?php echo e($created['name']); ?>\nالرابط: <?php echo e($created['login_url']); ?>\nالبريد الإلكتروني: <?php echo e($created['email']); ?>\nكلمة المرور: <?php echo e($created['password']); ?>`;
                    navigator.clipboard.writeText(text).then(function() {
                        const btnText = document.getElementById('copy-btn-text');
                        btnText.innerText = 'تم نسخ البيانات! ✓';
                        setTimeout(() => {
                            btnText.innerText = 'نسخ البيانات بالكامل';
                        }, 3000);
                    });
                }
            </script>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden sticky top-24">
                    <div class="bg-gray-50 border-b border-gray-100/60 p-5">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2 text-base">
                            <i class="fa-solid fa-plus text-indigo-600"></i> تسجيل مقدم خدمة جديد
                        </h3>
                    </div>

                    <?php if(session('error')): ?>
                        <div class="mx-6 mt-4 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 font-bold">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if($limitReached): ?>
                        <div class="p-6 text-center space-y-4">
                            <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center mx-auto border border-amber-100/50">
                                <span class="text-2xl">⚠️</span>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm">تم الوصول للحد الأقصى</p>
                                <p class="text-xs text-gray-500 mt-1">باقتك الحالية تسمح بـ <?php echo e($maxServiceProviders); ?> مقدم خدمات فقط.</p>
                            </div>
                            <?php
                                $adminWhatsapp = '201150629726';
                                $message = rawurlencode("مرحباً، أنا الدكتور " . auth()->user()->name . "، أرغب في ترقية اشتراكي لإضافة مراكز طبية أكثر.");
                                $whatsappUrl = "https://wa.me/{$adminWhatsapp}?text={$message}";
                            ?>
                            <a href="<?php echo e($whatsappUrl); ?>" target="_blank" class="w-full inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-md transition-all">
                                ترقية الاشتراك 🚀
                            </a>
                        </div>
                    <?php else: ?>
                    <form method="POST" action="<?php echo e(route('settings.service-providers.store')); ?>" class="p-6 space-y-4">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label for="name" class="block text-xs font-bold text-gray-500 mb-1.5">الاسم التجاري / اسم المركز *</label>
                            <input type="text" id="name" name="name" required value="<?php echo e(old('name')); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: مركز النيل للأشعة">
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
                            <label for="provider_type_id" class="block text-xs font-bold text-gray-500 mb-1.5">نوع مقدم الخدمة *</label>
                            <select id="provider_type_id" name="provider_type_id" required class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white text-right">
                                <option value="">اختر النوع...</option>
                                <?php $__currentLoopData = $providerTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type->id); ?>" <?php echo e(old('provider_type_id') == $type->id ? 'selected' : ''); ?>><?php echo e($type->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['provider_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-gray-500 mb-1.5">البريد الإلكتروني *</label>
                            <input type="email" id="email" name="email" required value="<?php echo e(old('email')); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" placeholder="center@mail.com" dir="ltr">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-gray-500 mb-1.5">كلمة المرور للدخول *</label>
                            <input type="text" id="password" name="password" required value="<?php echo e(old('password', Str::random(10))); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-mono" placeholder="كلمة المرور">
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-gray-500 mb-1.5">رقم الهاتف (اختياري)</label>
                            <input type="text" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" placeholder="01XXXXXXXXX" dir="ltr">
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
                            <label for="address" class="block text-xs font-bold text-gray-500 mb-1.5">العنوان (اختياري)</label>
                            <input type="text" id="address" name="address" value="<?php echo e(old('address')); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="العنوان بالتفصيل">
                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-md transition-all duration-300 cursor-pointer">
                            <i class="fa-solid fa-floppy-disk text-white"></i> إنشاء الحساب وتوليد الرابط
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <form method="POST" action="<?php echo e(route('settings.service-providers.default')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-base font-bold text-gray-900">المراكز والجهات المسجلة</h3>
                            <?php if($serviceProviders->isNotEmpty()): ?>
                                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 text-xs font-bold transition-all cursor-pointer shadow-sm flex items-center gap-1.5 border border-indigo-100">
                                    <i class="fa-solid fa-floppy-disk text-xs"></i> حفظ الافتراضيين لعيادتي
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        <th class="py-4 px-6 w-20 text-center">الافتراضي</th>
                                        <th class="py-4 px-6">الاسم والنوع</th>
                                        <th class="py-4 px-6">البريد والاتصال</th>
                                        <th class="py-4 px-6">العنوان</th>
                                        <th class="py-4 px-6 text-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 text-sm">
                                    <?php $__empty_1 = true; $__currentLoopData = $serviceProviders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr class="hover:bg-indigo-50/10 transition-colors">
                                            <td class="py-4 px-6 text-center">
                                                <input type="checkbox" name="default_service_provider_ids[]" value="<?php echo e($sp->id); ?>" <?php echo e(in_array($sp->id, auth()->user()->default_service_provider_ids ?? []) ? 'checked' : ''); ?> class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-bold text-gray-900 flex items-center gap-2">
                                                    <span><?php echo e($sp->name); ?></span>
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-150 text-indigo-800 border border-indigo-200">
                                                        <i class="fa-solid <?php echo e($sp->providerType?->icon ?? 'fa-hospital'); ?> text-[10px]"></i>
                                                        <?php echo e($sp->providerType?->name); ?>

                                                    </span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-bold text-gray-800 font-mono text-xs select-all" dir="ltr"><?php echo e($sp->email); ?></div>
                                                <?php if($sp->phone): ?>
                                                    <div class="text-gray-500 font-mono text-xs mt-1" dir="ltr"><?php echo e($sp->phone); ?></div>
                                                <?php else: ?>
                                                    <div class="text-xs text-gray-300 italic mt-1">لا يوجد اتصال</div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-6 text-gray-500 text-xs max-w-[200px] truncate" title="<?php echo e($sp->address); ?>">
                                                <?php echo e($sp->address ?? '-'); ?>

                                            </td>
                                            <td class="py-4 px-6 text-center">
                                                <button type="button" 
                                                        onclick="openDeleteModal(document.getElementById('delete-form-<?php echo e($sp->id); ?>'), 'حذف مقدم الخدمة', 'هل أنت متأكد من حذف مقدم الخدمة «<?php echo e($sp->name); ?>» نهائياً؟ لا يمكن التراجع عن هذا الإجراء وسيتم إلغاء وصولهم لجميع طلبات الفحوصات.')"
                                                        class="inline-flex w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-600 hover:text-white items-center justify-center transition-all shadow-sm cursor-pointer" 
                                                        title="حذف">
                                                    <i class="fa-regular fa-trash-can text-sm"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="5" class="py-12 text-center text-gray-400">
                                                <div class="flex flex-col items-center justify-center gap-3">
                                                    <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 shadow-inner">
                                                        <i class="fa-solid fa-hospital-user text-indigo-600 text-2xl"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-bold text-gray-700 text-base">لم يتم إضافة مقدمي خدمات بعد</p>
                                                        <p class="text-xs text-gray-400 mt-1">سجل أول مركز أشعة أو معمل تحاليل على اليمين للمشاركة الفورية للطلبات</p>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                    
                    
                    <div class="hidden">
                        <?php $__currentLoopData = $serviceProviders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <form id="delete-form-<?php echo e($sp->id); ?>" action="<?php echo e(route('settings.service-providers.destroy', $sp)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                            </form>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if($serviceProviders->hasPages()): ?>
                        <div class="p-6 border-t border-gray-100 pagination">
                            <?php echo e($serviceProviders->links()); ?>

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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/settings/service-providers/index.blade.php ENDPATH**/ ?>