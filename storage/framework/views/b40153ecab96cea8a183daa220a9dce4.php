<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول المركز — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-500 to-blue-700 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-indigo-500/20">
                <i class="fa-solid fa-hospital-user text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-900">بوابة مقدمي الخدمات الطبية</h1>
            <p class="text-slate-500 mt-2">سجل دخولك لعرض وتلبية الطلبات الطبية المستلمة</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            <form method="POST" action="<?php echo e(route('service-provider.login.post')); ?>" class="space-y-5">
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
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">البريد الإلكتروني للمركز</label>
                    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" dir="ltr">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">كلمة المرور</label>
                    <input type="password" id="password" name="password" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" dir="ltr">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                        <span class="text-sm text-slate-600">تذكرني</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg shadow-lg shadow-indigo-600/20 transition-all duration-200">تسجيل الدخول</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-provider/auth/login.blade.php ENDPATH**/ ?>