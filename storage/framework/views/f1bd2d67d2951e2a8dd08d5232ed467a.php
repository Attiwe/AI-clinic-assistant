<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الموظفين — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#F0F4FF] via-[#F4F6F9] to-[#EDE9FE] antialiased min-h-screen flex items-center justify-center p-4 md:p-8">
    <div class="w-full max-w-4xl flex flex-col items-center">
        
        <h1 class="text-[#6D28D9] text-4xl md:text-5xl font-extrabold mb-8 tracking-wide drop-shadow-sm select-none relative pb-3 text-center">
            بوابة الموظفين
            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-16 h-1.5 bg-gradient-to-r from-[#7C3AED] to-[#8B5CF6] rounded-full shadow-sm shadow-purple-500/20"></span>
        </h1>

        
        <div class="w-full bg-white rounded-[28px] shadow-lg overflow-hidden flex flex-col lg:flex-row min-h-[500px] transition-all duration-300">

            
            <div class="hidden lg:flex lg:w-[40%] bg-gradient-to-tr from-[#EDE9FE] via-[#F5F3FF] to-[#E0E7FF] p-8 md:p-10 flex flex-col justify-between relative overflow-hidden select-none">
                <div>
                    <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6 text-[#7C3AED]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <p class="text-[#334155] text-sm md:text-base font-semibold leading-relaxed mt-8 text-right">
                        سجّل دخولك كموظف لإدارة العيادة حسب الصلاحيات الممنوحة لك من الدكتور.
                    </p>
                </div>

                
                <div class="mt-8 mb-4 flex justify-center">
                    <div class="w-48 h-48 rounded-3xl bg-gradient-to-br from-purple-200/60 to-indigo-200/60 flex items-center justify-center">
                        <svg class="w-24 h-24 text-purple-400/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
            </div>

            
            <div class="w-full lg:w-[60%] p-8 md:p-12 flex flex-col justify-between bg-white">
                <div class="flex justify-between items-center select-none">
                    <a href="<?php echo e(route('login')); ?>" class="text-xs text-gray-400 hover:text-blue-600 font-semibold transition-colors">
                        ← تسجيل دخول الأطباء
                    </a>
                    <div class="flex items-center gap-1 text-xs text-gray-400 font-semibold">
                        <span>العربية (AR)</span>
                    </div>
                </div>

                <div class="w-full max-w-md mx-auto my-auto py-6">
                    <h2 class="text-2xl font-extrabold text-[#0F172A] mb-2 text-right">تسجيل دخول الموظف</h2>
                    <p class="text-sm text-gray-400 mb-8 text-right">ادخل بياناتك للوصول إلى لوحة تحكم العيادة</p>

                    <form method="POST" action="<?php echo e(route('staff.login')); ?>" class="space-y-6" x-data="{ showPassword: false }">
                        <?php echo csrf_field(); ?>

                        <?php if($errors->any()): ?>
                        <div class="bg-red-50 border border-red-150 text-red-700 p-4 rounded-xl text-sm flex items-start gap-3 animate-fadeIn">
                            <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div class="flex-1 text-right">
                                <span class="font-bold">خطأ في تسجيل الدخول:</span>
                                <p class="mt-1 text-xs"><?php echo e($errors->first()); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if(session('error')): ?>
                        <div class="bg-red-50 border border-red-150 text-red-700 p-4 rounded-xl text-sm text-right">
                            <?php echo e(session('error')); ?>

                        </div>
                        <?php endif; ?>

                        
                        <div class="text-right">
                            <label for="email" class="block text-sm font-semibold text-[#334155] mb-2">البريد الإلكتروني:</label>
                            <div class="relative rounded-xl shadow-sm">
                                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                                    class="w-full pr-4 pl-11 py-3 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-sm text-[#0F172A] focus:bg-white focus:border-[#7C3AED] focus:ring-4 focus:ring-[#7C3AED]/10 outline-none transition-all duration-200"
                                    placeholder="staff@clinic.com" dir="ltr">
                                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        
                        <div class="text-right">
                            <label for="password" class="block text-sm font-semibold text-[#334155] mb-2">كلمة المرور:</label>
                            <div class="relative rounded-xl shadow-sm">
                                <input :type="showPassword ? 'text' : 'password'" id="password" name="password" required
                                    class="w-full pr-4 pl-12 py-3 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-sm text-[#0F172A] focus:bg-white focus:border-[#7C3AED] focus:ring-4 focus:ring-[#7C3AED]/10 outline-none transition-all duration-200"
                                    placeholder="••••••••" dir="ltr">
                                <button type="button" @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 left-3 flex items-center text-gray-400 hover:text-[#7C3AED] focus:outline-none cursor-pointer">
                                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        
                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" name="remember"
                                    class="w-4 h-4 rounded border-gray-300 text-[#7C3AED] focus:ring-[#7C3AED]/20 focus:ring-offset-0 transition-colors">
                                <span class="text-sm text-gray-500 group-hover:text-gray-900 select-none">تذكرني على هذا الجهاز</span>
                            </label>
                        </div>

                        
                        <button type="submit"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-[#7C3AED] to-[#8B5CF6] hover:from-[#6D28D9] hover:to-[#7C3AED] text-white rounded-xl font-bold text-sm shadow-md hover:shadow-lg shadow-purple-500/10 hover:shadow-purple-500/20 transition-all duration-200 cursor-pointer text-center">
                            تسجيل الدخول
                        </button>
                    </form>
                </div>

                <div class="text-center">
                    <p class="text-xs text-gray-400">مساعد العيادة الذكي — AI Clinic Assistant</p>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/auth/staff-login.blade.php ENDPATH**/ ?>