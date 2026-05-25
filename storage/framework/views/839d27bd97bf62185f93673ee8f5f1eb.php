<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">مرحباً بعودتك</h1>
            <p class="text-gray-500 mt-2">سجل دخولك لإدارة عيادتك</p>
        </div>

        <div class="card">
            <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>

                <?php if($errors->any()): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-4">
                    <?php echo e($errors->first()); ?>

                </div>
                <?php endif; ?>

                <div>
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="form-input" dir="ltr">
                </div>

                <div>
                    <label for="password" class="form-label">كلمة المرور</label>
                    <input type="password" id="password" name="password" required class="form-input" dir="ltr">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-600">
                        <span class="text-sm text-gray-600">تذكرني</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3">تسجيل الدخول</button>
            </form>
        </div>

        <p class="text-center mt-6 text-sm text-gray-600">
            ليس لديك حساب؟
            <a href="<?php echo e(route('register')); ?>" class="text-blue-600 font-semibold hover:underline">سجل عيادتك الآن مجاناً</a>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/auth/login.blade.php ENDPATH**/ ?>