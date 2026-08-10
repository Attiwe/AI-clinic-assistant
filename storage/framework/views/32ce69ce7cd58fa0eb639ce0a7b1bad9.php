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
     <?php $__env->slot('title', null, []); ?> إدارة الصيدليات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إدارة الصيدليات المرتبطة <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto space-y-6">
        
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">الصيدليات المرتبطة بالعيادة</h2>
                <p class="text-sm text-gray-500 mt-1">تسجيل وتفويض الصيدليات المجاورة لاستقبال الروشتات الإلكترونية لمرضاك فورياً وبأمان</p>
            </div>
        </div>

        
        <?php if(session('created_pharmacy')): ?>
            <?php
                $created = session('created_pharmacy');
                $shareText = "مرحباً، تم إنشاء حسابك في بوابة صيدليات مساعد العيادة الذكي بنجاح.\n\n";
                $shareText .= "🔗 رابط لوحة التحكم: " . $created['login_url'] . "\n";
                $shareText .= "✉️ البريد الإلكتروني: " . $created['email'] . "\n";
                $shareText .= "🔑 كلمة المرور: " . $created['password'] . "\n\n";
                $shareText .= "تمنياتنا لكم بالتوفيق!";
                $encodedShareText = rawurlencode($shareText);
            ?>
            
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/70 border border-emerald-200 rounded-3xl p-6 shadow-sm relative overflow-hidden animate-fadeIn mb-6">
                
                <div class="absolute -top-12 -left-12 w-32 h-32 bg-emerald-500/5 rounded-full"></div>
                
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
                    <div class="space-y-3 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🎉</span>
                            <h3 class="text-lg font-bold text-emerald-950">تم إنشاء حساب الصيدلية بنجاح!</h3>
                        </div>
                        <p class="text-xs text-emerald-800 font-medium">انسخ البيانات التالية أو شاركها مباشرة مع الصيدلية ليتمكنوا من تسجيل الدخول واستلام الروشتات:</p>
                        
                        <div class="bg-white rounded-2xl p-4 border border-emerald-200/50 shadow-inner grid grid-cols-1 md:grid-cols-2 gap-4 text-sm font-sans" id="credential-card-text">
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">اسم الصيدلية</span>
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
                                <span class="font-mono font-bold text-emerald-700 mt-0.5 block select-all"><?php echo e($created['password']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row md:flex-col gap-3 w-full md:w-auto shrink-0">
                        <button type="button" onclick="copyCredentials()" class="btn bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 flex items-center justify-center gap-2 font-bold py-2.5 px-5 shadow-sm rounded-xl transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                            <span id="copy-btn-text">نسخ البيانات بالكامل</span>
                        </button>
                        
                        <a href="https://wa.me/?text=<?php echo e($encodedShareText); ?>" target="_blank" class="btn bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center gap-2 font-bold py-2.5 px-5 shadow-md shadow-emerald-600/10 rounded-xl transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.966a9.78 9.78 0 00-6.925-2.879c-5.443 0-9.866 4.372-9.87 9.802 0 1.714.452 3.393 1.312 4.869l-.98 3.58 3.663-.958zm13.016-8.228c-.31-.156-1.83-.901-2.112-1.004-.282-.103-.489-.156-.696.156-.206.312-.8.1.997-.37.282.804.834 1.102 1.134.3.3.155.602.079.804-.078.201-.156 1.004-.37 1.83-.901.826-.53 1.033-.679 1.102-.596.07.085.07.491-.103.834-.172.343-1.004.901-1.004.901a2.11 2.11 0 01-1.022.569c-.31.082-.628.082-.938-.004-.156-.041-1.393-.515-2.653-1.638-1.004-.897-1.687-2.007-1.887-2.348-.2-.343-.021-.53.15-.7.156-.156.31-.343.464-.515.156-.172.206-.292.31-.489.103-.201.051-.37-.026-.53-.078-.156-.696-1.678-.954-2.302-.25-.602-.505-.515-.696-.515h-.595c-.206 0-.543.078-.826.37-.282.31-1.077 1.051-1.077 2.562 0 1.514 1.102 2.981 1.25 3.19.15.206 2.17 3.31 5.258 4.638.734.31 1.312.502 1.761.643.734.232 1.4.201 1.93.124.59-.088 1.83-.748 2.086-1.472.257-.721.257-1.343.18-1.472-.076-.129-.283-.206-.593-.362z"/></svg>
                            <span>مشاركة التفاصيل عبر واتساب</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <script>
                function copyCredentials() {
                    const text = `صيدلية: <?php echo e($created['name']); ?>\nالرابط: <?php echo e($created['login_url']); ?>\nالبريد الإلكتروني: <?php echo e($created['email']); ?>\nكلمة المرور: <?php echo e($created['password']); ?>`;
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
                            <span>➕</span> تسجيل صيدلية جديدة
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
                                <p class="text-xs text-gray-500 mt-1">باقتك الحالية تسمح بـ <?php echo e($maxPharmacies); ?> صيدلية فقط.</p>
                            </div>
                            <?php
                                $adminWhatsapp = '201150629726';
                                $message = rawurlencode("مرحباً، أنا الدكتور " . auth()->user()->name . "، أرغب في ترقية اشتراكي لإضافة صيدليات أكثر.");
                                $whatsappUrl = "https://wa.me/{$adminWhatsapp}?text={$message}";
                            ?>
                            <a href="<?php echo e($whatsappUrl); ?>" target="_blank" class="btn btn-primary w-full text-center block text-sm py-2.5 rounded-xl">
                                ترقية الاشتراك 🚀
                            </a>
                        </div>
                    <?php else: ?>
                    <form method="POST" action="<?php echo e(route('settings.pharmacies.store')); ?>" class="p-6 space-y-4">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label for="name" class="block text-xs font-bold text-gray-500 mb-1.5">اسم الصيدلية *</label>
                            <input type="text" id="name" name="name" required value="<?php echo e(old('name')); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: صيدلية الأمل">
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
                            <label for="email" class="block text-xs font-bold text-gray-500 mb-1.5">البريد الإلكتروني *</label>
                            <input type="email" id="email" name="email" required value="<?php echo e(old('email')); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" placeholder="example@mail.com" dir="ltr">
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
                            <input type="text" id="address" name="address" value="<?php echo e(old('address')); ?>" class="w-full rounded-xl border border-gray-200/80 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="عنوان الصيدلية بالتفصيل">
                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/10 hover:shadow-lg transition-all duration-300 cursor-pointer">
                            💾 إنشاء الحساب وتوليد الرابط
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <form method="POST" action="<?php echo e(route('settings.pharmacies.default')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-base font-bold text-gray-900">الصيدليات المسجلة</h3>
                            <?php if($pharmacies->isNotEmpty()): ?>
                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 text-xs font-bold transition-all cursor-pointer shadow-sm">
                                    💾 حفظ الصيدليات الافتراضية
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        <th class="py-4 px-6 w-20 text-center">الافتراضية</th>
                                        <th class="py-4 px-6">الاسم والبريد</th>
                                        <th class="py-4 px-6">بيانات الاتصال</th>
                                        <th class="py-4 px-6">العنوان</th>
                                        <th class="py-4 px-6 text-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 text-sm">
                                    <?php $__empty_1 = true; $__currentLoopData = $pharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr class="hover:bg-blue-50/10 transition-colors">
                                            <td class="py-4 px-6 text-center">
                                                <input type="checkbox" name="default_pharmacy_ids[]" value="<?php echo e($pharmacy->id); ?>" <?php echo e(in_array($pharmacy->id, auth()->user()->default_pharmacy_ids ?? []) ? 'checked' : ''); ?> class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-bold text-gray-900"><?php echo e($pharmacy->name); ?></div>
                                                <div class="text-xs text-gray-400 font-mono mt-0.5" dir="ltr"><?php echo e($pharmacy->email); ?></div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <?php if($pharmacy->phone): ?>
                                                    <span class="font-medium text-gray-700 font-mono text-xs" dir="ltr"><?php echo e($pharmacy->phone); ?></span>
                                                <?php else: ?>
                                                    <span class="text-gray-300 italic text-xs">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-6 text-gray-500 text-xs max-w-[200px] truncate" title="<?php echo e($pharmacy->address); ?>">
                                                <?php echo e($pharmacy->address ?? '-'); ?>

                                            </td>
                                            <td class="py-4 px-6 text-center">
                                                
                                                <button type="button" 
                                                        onclick="openDeleteModal(document.getElementById('delete-form-<?php echo e($pharmacy->id); ?>'), 'حذف الصيدلية', 'هل أنت متأكد من حذف الصيدلية «<?php echo e($pharmacy->name); ?>» نهائياً؟ لا يمكن التراجع عن هذا الإجراء وسيتم إلغاء وصولهم للروشتات.')"
                                                        class="inline-flex w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-600 hover:text-white items-center justify-center transition-all shadow-sm cursor-pointer" 
                                                        title="حذف الصيدلية">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="5" class="py-12 text-center text-gray-400">
                                                <div class="flex flex-col items-center justify-center gap-3">
                                                    <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                                        🏥
                                                    </div>
                                                    <div>
                                                        <p class="font-bold text-gray-700 text-base">لم يتم إضافة صيدليات مسجلة بعد</p>
                                                        <p class="text-xs text-gray-400 mt-1">سجل أول صيدلية على اليمين للمشاركة الفورية للروشتات</p>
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
                        <?php $__currentLoopData = $pharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <form id="delete-form-<?php echo e($pharmacy->id); ?>" action="<?php echo e(route('settings.pharmacies.destroy', $pharmacy)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                            </form>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if($pharmacies->hasPages()): ?>
                        <div class="p-6 border-t border-gray-100 pagination">
                            <?php echo e($pharmacies->links()); ?>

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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/settings/pharmacies/index.blade.php ENDPATH**/ ?>