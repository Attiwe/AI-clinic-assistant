<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الصيدلية — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-emerald-500 to-teal-700 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-emerald-500/20">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">بوابة الصيدليات</h1>
            <p class="text-gray-500 mt-2">سجل دخولك لعرض وتجهيز الروشتات الطبية المستلمة</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <form method="POST" action="<?php echo e(route('pharmacy.login.post')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>

                <?php if($errors->any()): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-4">
                    <?php echo e($errors->first()); ?>

                </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-4">
                    <?php echo e(session('error')); ?>

                </div>
                <?php endif; ?>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">البريد الإلكتروني للصيدلية</label>
                    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500" dir="ltr">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">كلمة المرور</label>
                    <input type="password" id="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500" dir="ltr">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-600">
                        <span class="text-sm text-gray-600">تذكرني</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg shadow-lg shadow-emerald-600/20 transition-all duration-200">تسجيل الدخول</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/pharmacy/auth/login.blade.php ENDPATH**/ ?>