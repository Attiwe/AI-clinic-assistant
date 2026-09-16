<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'لوحة الصيدلية'); ?> — مساعد العيادة الذكي</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased min-h-screen">
    <div class="flex min-h-screen" id="app-layout" x-data>
        
        <aside id="sidebar" class="fixed inset-y-0 right-0 z-30 w-64 bg-white border-l border-gray-200 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-auto translate-x-full">
            <div class="flex flex-col h-full">
                
                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-gray-900">بوابة الصيدليات</h1>
                        <p class="text-xs text-gray-400">AI Clinic Assistant</p>
                    </div>
                </div>

                
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    <a href="<?php echo e(route('pharmacy.dashboard')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 <?php echo e(request()->routeIs('pharmacy.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>لوحة التحكم</span>
                    </a>
                    <a href="<?php echo e(route('pharmacy.notifications')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 <?php echo e(request()->routeIs('pharmacy.notifications') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span>التنبيهات</span>
                        <?php if($pharmacy->unreadNotificationsCount() > 0): ?>
                            <span class="mr-auto bg-emerald-500 text-white text-xs px-2 py-0.5 rounded-full font-bold" id="sidebar-notifications-count"><?php echo e($pharmacy->unreadNotificationsCount()); ?></span>
                        <?php endif; ?>
                    </a>
                </nav>
            </div>
        </aside>

        
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden" onclick="toggleSidebar()"></div>

        
        <div class="flex-1 flex flex-col min-w-0">
            
            <header class="sticky top-0 z-10 bg-white/70 backdrop-blur-md border-b border-gray-200/80">
                <div class="flex items-center justify-between px-4 lg:px-8 py-3">
                    <div class="flex items-center gap-1.5 sm:gap-3">
                        <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-gray-100" id="menu-toggle">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <h2 class="text-sm sm:text-lg font-semibold text-gray-800 truncate max-w-[150px] sm:max-w-none" title="<?php echo e(strip_tags($header ?? 'لوحة التحكم')); ?>"><?php echo e($header ?? 'لوحة التحكم'); ?></h2>
                    </div>
                    <div class="flex items-center gap-1.5 sm:gap-4">
                        
                        <div class="relative" id="pharmacy-notification-bell">
                            <a href="<?php echo e(route('pharmacy.notifications')); ?>" class="p-2 rounded-lg hover:bg-gray-100 relative inline-flex items-center text-gray-500 hover:text-gray-900 transition-colors" id="pharmacy-notifications-btn">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <?php if($pharmacy->unreadNotificationsCount() > 0): ?>
                                    <span class="absolute -top-0.5 -left-0.5 w-4 h-4 bg-emerald-500 text-white text-[10px] rounded-full flex items-center justify-center font-bold" id="bell-notifications-count"><?php echo e($pharmacy->unreadNotificationsCount()); ?></span>
                                <?php endif; ?>
                            </a>
                        </div>

                        
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                                <span class="text-sm font-bold text-emerald-600"><?php echo e(mb_substr($pharmacy->name ?? 'ص', 0, 1)); ?></span>
                            </div>
                            <span class="text-sm font-medium text-gray-700 hidden sm:block"><?php echo e($pharmacy->name ?? 'صيدلية'); ?></span>
                        </div>
                        
                        <form method="POST" action="<?php echo e(route('pharmacy.logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="p-2 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-500 transition-colors" id="logout-btn">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            
            <div class="px-4 lg:px-8">
                <?php if(session('success')): ?>
                <div class="flex items-center gap-3 bg-emerald-50 text-emerald-700 p-4 rounded-xl mt-4 animate-fadeIn" id="flash-success">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
                </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                <div class="flex items-center gap-3 bg-red-50 text-red-700 p-4 rounded-xl mt-4 animate-fadeIn" id="flash-error">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm font-medium"><?php echo e(session('error')); ?></span>
                </div>
                <?php endif; ?>
            </div>

            
            <main class="flex-1 p-4 lg:p-8">
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
    }
    // Auto-dismiss flash messages
    setTimeout(() => {
        document.querySelectorAll('[id^="flash-"]').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 5000);
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/layouts/pharmacy.blade.php ENDPATH**/ ?>