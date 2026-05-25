<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل عيادة جديدة — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4 py-12">
    <div class="w-full max-w-2xl">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">ابدأ مع مساعد العيادة الذكي</h1>
            <p class="text-gray-500 mt-2">احصل على 14 يوم تجربة مجانية لعيادتك</p>
        </div>

        <div class="card">
            <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-6">
                <?php echo csrf_field(); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Personal Info -->
                    <div>
                        <label for="name" class="form-label">اسم الطبيب <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" required class="form-input">
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="phone" class="form-label">رقم هاتف التواصل <span class="text-red-500">*</span></label>
                        <input type="tel" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" required dir="ltr" class="form-input text-right">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Clinic Info -->
                    <div>
                        <label for="clinic_name" class="form-label">اسم العيادة <span class="text-red-500">*</span></label>
                        <input type="text" id="clinic_name" name="clinic_name" value="<?php echo e(old('clinic_name')); ?>" required class="form-input">
                        <?php $__errorArgs = ['clinic_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="specialty" class="form-label">التخصص الطبي <span class="text-red-500">*</span></label>
                        <input type="text" id="specialty" name="specialty" value="<?php echo e(old('specialty')); ?>" required placeholder="مثال: قلب، أسنان، باطنة" class="form-input">
                        <?php $__errorArgs = ['specialty'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Account Info -->
                    <div class="md:col-span-2">
                        <label for="email" class="form-label">البريد الإلكتروني <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required dir="ltr" class="form-input text-right">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="password" class="form-label">كلمة المرور <span class="text-red-500">*</span></label>
                        <input type="password" id="password" name="password" required dir="ltr" class="form-input text-right">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">تأكيد كلمة المرور <span class="text-red-500">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required dir="ltr" class="form-input text-right">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3 mt-6 text-base">إنشاء الحساب وبدء التجربة المجانية</button>
            </form>
        </div>

        <p class="text-center mt-6 text-sm text-gray-600">
            لديك حساب بالفعل؟
            <a href="<?php echo e(route('login')); ?>" class="text-blue-600 font-semibold hover:underline">تسجيل الدخول</a>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/auth/register.blade.php ENDPATH**/ ?>