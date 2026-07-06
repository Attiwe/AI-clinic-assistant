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
     <?php $__env->slot('header', null, []); ?> الملف الشخصي للمركز <?php $__env->endSlot(); ?>

    <div class="max-w-3xl mx-auto">
        <form method="POST" action="<?php echo e(route('service-provider.profile.update')); ?>" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div class="card">
                <h3 class="font-bold text-slate-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-hospital-user text-indigo-600"></i> البيانات الأساسية للمركز
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-500 mb-1.5">اسم المركز الطبي / الجهة *</label>
                        <input type="text" id="name" name="name" required value="<?php echo e(old('name', $provider->name)); ?>" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white">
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
                        <label for="email" class="block text-xs font-bold text-slate-500 mb-1.5">البريد الإلكتروني للصيدلية/المركز (لا يمكن تعديله)</label>
                        <input type="email" id="email" disabled value="<?php echo e($provider->email); ?>" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm bg-slate-50 text-slate-400 font-medium select-none" dir="ltr">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-500 mb-1.5">رقم الهاتف للاتصال</label>
                        <input type="text" id="phone" name="phone" value="<?php echo e(old('phone', $provider->phone)); ?>" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" placeholder="01XXXXXXXXX" dir="ltr">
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
                        <label for="license_number" class="block text-xs font-bold text-slate-500 mb-1.5">رقم الترخيص الطبي للمنشأة</label>
                        <input type="text" id="license_number" name="license_number" value="<?php echo e(old('license_number', $provider->license_number)); ?>" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" placeholder="مثال: LIC-12345">
                        <?php $__errorArgs = ['license_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs font-bold text-slate-500 mb-1.5">العنوان بالتفصيل</label>
                        <input type="text" id="address" name="address" value="<?php echo e(old('address', $provider->address)); ?>" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white">
                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                        <?php if($provider->logo): ?>
                            <img src="<?php echo e(asset('storage/' . $provider->logo)); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fa-solid fa-image text-slate-300 text-2xl"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-500 mb-1.5">شعار المركز (Logo)</label>
                        <input type="file" name="logo" accept="image/*" class="text-xs text-slate-500 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">المقاس المفضل: مربع 256x256 بكسل. الصيغ المسموحة: JPG, PNG, GIF</p>
                        <?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-500 mt-1 font-bold"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            
            <div class="card">
                <h3 class="font-bold text-slate-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-key text-indigo-600"></i> تعديل كلمة المرور للدخول
                </h3>
                <p class="text-xs text-slate-400 mb-4">اترك الحقول فارغة إذا كنت لا ترغب في تغيير كلمة المرور الحالية.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-500 mb-1.5">كلمة المرور الجديدة</label>
                        <input type="password" id="password" name="password" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" dir="ltr">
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
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-500 mb-1.5">تأكيد كلمة المرور الجديدة</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" dir="ltr">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl text-sm shadow-md transition-all">
                    💾 حفظ تعديلات الملف الشخصي
                </button>
            </div>
        </form>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-provider/profile/edit.blade.php ENDPATH**/ ?>