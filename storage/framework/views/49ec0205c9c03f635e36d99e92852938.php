<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول المسؤول — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900;950&display=swap" rel="stylesheet">
    <!-- AlpineJS for interactive elements -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
        @keyframes pulse-slow {
            0%, 100% { transform: scale(1); opacity: 0.15; }
            50% { transform: scale(1.1); opacity: 0.25; }
        }
        @keyframes pulse-slow-reverse {
            0%, 100% { transform: scale(1.1); opacity: 0.2; }
            50% { transform: scale(1); opacity: 0.1; }
        }
        .animate-pulse-slow {
            animation: pulse-slow 8s ease-in-out infinite;
        }
        .animate-pulse-slow-reverse {
            animation: pulse-slow-reverse 10s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-[#091016] text-slate-100 antialiased min-h-screen flex items-center justify-center p-4 md:p-8 relative overflow-hidden selection:bg-teal-500/30 selection:text-white">
    
    <!-- Decorative medical background glow elements (Teal and Cyan) -->
    <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-teal-600/20 rounded-full blur-[120px] pointer-events-none animate-pulse-slow"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-[500px] h-[500px] bg-cyan-600/15 rounded-full blur-[120px] pointer-events-none animate-pulse-slow-reverse"></div>
    
    <!-- Grid/Mesh overlay for depth -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#0c1a24_1px,transparent_1px),linear-gradient(to_bottom,#0c1a24_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-35 pointer-events-none"></div>

    <div class="w-full max-w-lg flex flex-col items-center relative z-10 px-2 sm:px-6">
        
        <!-- Top Logo Header -->
        <div class="text-center mb-8">
            <div class="relative group inline-block">
                <!-- Glowing effect behind logo with medical colors -->
                <div class="absolute -inset-1.5 bg-gradient-to-r from-teal-500 via-emerald-600 to-cyan-500 rounded-3xl blur opacity-30 group-hover:opacity-60 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative w-20 h-20 bg-[#0c1a24] border border-teal-900/50 rounded-3xl mx-auto flex items-center justify-center shadow-2xl hover:scale-105 transition-all duration-300">
                    <!-- Healthcare cross & padlock integrated style icon -->
                    <svg class="w-11 h-11 text-teal-400 group-hover:text-teal-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.952 11.952 0 01-6.842 1.98.5.5 0 00-.47.382A11.952 11.952 0 0012 22.056a11.953 11.953 0 007.312-16.75.5.5 0 00-.47-.382z" />
                    </svg>
                </div>
            </div>
            <h1 class="text-transparent bg-clip-text bg-gradient-to-r from-slate-100 via-teal-100 to-cyan-200 text-3xl sm:text-4xl font-extrabold mt-6 tracking-wide drop-shadow-md">
                Super Admin
            </h1>
            <p class="text-teal-400/80 text-xs sm:text-sm font-bold mt-2 uppercase tracking-wider">لوحة تحكم منصة العيادة الذكية</p>
        </div>

        <!-- Main Card Container -->
        <div class="w-full bg-[#0c1a24]/60 backdrop-blur-xl rounded-[32px] border border-teal-950 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.6)] p-6 sm:p-10 relative overflow-hidden">
            <!-- Glass gloss highlight -->
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-teal-800/30 to-transparent"></div>

            <?php if(session('error')): ?>
                <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-300 text-xs font-bold rounded-2xl flex items-center gap-3 animate-pulse">
                    <svg class="w-5 h-5 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-300 text-xs font-bold rounded-2xl flex items-center gap-3 animate-pulse">
                    <svg class="w-5 h-5 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span><?php echo e($errors->first()); ?></span>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('admin.login.post')); ?>" method="POST" class="space-y-6" x-data="{ showPassword: false }">
                <?php echo csrf_field(); ?>
                
                <!-- Email Address -->
                <div class="text-right group">
                    <label class="block text-xs font-bold text-slate-400 mb-2.5 mr-1 group-focus-within:text-teal-400 transition-colors">البريد الإلكتروني المهني</label>
                    <div class="relative">
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus 
                            class="w-full pr-11 pl-4 py-3.5 bg-[#050b10]/60 border border-teal-950 rounded-2xl text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all font-semibold shadow-inner" 
                            placeholder="admin@clinic.com" dir="ltr">
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="text-right group">
                    <label class="block text-xs font-bold text-slate-400 mb-2.5 mr-1 group-focus-within:text-teal-400 transition-colors">كلمة المرور</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'" name="password" required 
                            class="w-full pr-11 pl-12 py-3.5 bg-[#050b10]/60 border border-teal-950 rounded-2xl text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all font-semibold shadow-inner" 
                            placeholder="••••••••" dir="ltr">
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500 group-focus-within:text-teal-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        
                        <!-- Toggle Password Button -->
                        <button type="button" @click="showPassword = !showPassword" 
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 hover:text-teal-400 focus:outline-none cursor-pointer transition-colors">
                            <!-- Eye Icon -->
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <!-- Eye Off Icon -->
                            <svg x-show="showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="relative w-full mt-6 py-4 bg-gradient-to-r from-teal-600 via-emerald-600 to-cyan-600 bg-[length:200%_auto] hover:bg-right text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-teal-950/50 hover:shadow-teal-500/25 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 cursor-pointer overflow-hidden group">
                    <span class="relative z-10">تسجيل الدخول للمسؤولين</span>
                    <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-teal-500 via-emerald-500 to-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>
            </form>
        </div>

        <div class="mt-8 text-center text-xs text-slate-600 font-semibold select-none">
            &copy; <?php echo e(date('Y')); ?> مساعد العيادة الذكي. جميع الحقوق محفوظة.
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>