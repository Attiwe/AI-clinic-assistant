<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - <?php echo e($title ?? 'لوحة التحكم'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Tailwind CSS Config for Custom Colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        medical: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <style>
        body { font-family: 'Cairo', sans-serif; }
        [x-cloak] { display: none !important; }
        .toast-enter { animation: toast-in 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes toast-in {
            from { transform: translate(50%, -100%); opacity: 0; }
            to { transform: translate(50%, 0); opacity: 1; }
        }
        .sidebar-scroll::-webkit-scrollbar { width: 3px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(20, 184, 166, 0.2); border-radius: 10px; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 flex h-screen overflow-hidden antialiased">

    <!-- Clean and simple layout background -->

    
    <div x-data="pendingDoctorsPoller()" x-init="startPolling()" x-cloak>
        <template x-if="showToast">
            <div class="fixed top-6 right-6 z-[9999] toast-enter">
                <div class="bg-slate-900/95 backdrop-blur-md text-white px-5 py-4 rounded-2xl shadow-2xl border border-teal-500/20 flex items-center gap-4 min-w-[340px] max-w-sm hover:scale-[1.01] transition-transform">
                    <div class="w-10 h-10 bg-gradient-to-tr from-teal-500 to-emerald-400 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-teal-500/20">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div class="flex-1 text-right">
                        <div class="font-extrabold text-xs text-teal-300 uppercase tracking-wider">طلب تسجيل جديد</div>
                        <div class="font-bold text-sm text-slate-100 mt-0.5" x-text="toastDoctorName"></div>
                    </div>
                    <button @click="showToast = false" class="text-slate-400 hover:text-white transition-colors mr-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </template>
    </div>

    
    <aside id="admin-sidebar" class="fixed inset-y-0 right-0 z-30 w-64 bg-slate-900 text-slate-100 flex-shrink-0 flex flex-col transform transition-transform duration-300 md:translate-x-0 md:static md:inset-auto translate-x-full border-l border-slate-800">
        <!-- Sidebar Brand Logo -->
        <div class="p-6 border-b border-slate-800 flex items-center gap-3">
            <div class="w-10 h-10 bg-medical-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.952 11.952 0 01-6.842 1.98.5.5 0 00-.47.382A11.952 11.952 0 0012 22.056a11.953 11.953 0 007.312-16.75.5.5 0 00-.47-.382z" />
                </svg>
            </div>
            <div>
                <span class="font-bold text-sm tracking-wide text-white">مساعد العيادة</span>
                <span class="block text-[9px] text-teal-400 font-bold uppercase mt-0.5 tracking-widest">Super Admin</span>
            </div>
        </div>

        <!-- Sidebar Navigation Menu -->
        <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto sidebar-scroll">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>لوحة التحكم الرئيسية</span>
            </a>

            <a href="<?php echo e(route('admin.doctors.index')); ?>" class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 <?php echo e(request()->routeIs('admin.doctors.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.doctors.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>الأطباء والعيادات</span>
                <span x-data x-text="window._pendingCount || '<?php echo e($pendingCount ?? 0); ?>'" x-show="(window._pendingCount || <?php echo e($pendingCount ?? 0); ?>) > 0" class="mr-auto bg-amber-500 text-white text-[10px] font-bold min-w-[20px] h-5 px-1.5 rounded-full flex items-center justify-center"></span>
            </a>

            <span class="block text-[9px] text-slate-550 font-extrabold uppercase tracking-widest px-4 pt-5 pb-1">التقارير والإحصائيات</span>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold text-slate-500 cursor-not-allowed transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>التقارير التحليلية</span>
                <span class="mr-auto text-[9px] bg-slate-800 text-slate-500 px-1.5 py-0.5 rounded font-bold">قريباً</span>
            </a>
        </nav>

        <!-- Sidebar Footer/Signout -->
        <div class="p-4 border-t border-slate-800">
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-rose-500/10 text-rose-450 hover:text-rose-450 transition-all duration-200 font-bold text-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    
    <div id="admin-sidebar-overlay" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-20 hidden md:hidden" onclick="toggleAdminSidebar()"></div>

    
    <main class="flex-1 flex flex-col overflow-hidden">
        
        <header class="sticky top-0 z-20 backdrop-blur-md bg-white/85 border-b border-slate-200/80 px-6 py-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <button onclick="toggleAdminSidebar()" class="md:hidden p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition-colors" id="admin-menu-toggle">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h2 class="text-base font-black text-slate-800 tracking-tight"><?php echo e($title ?? 'لوحة التحكم'); ?></h2>
            </div>

            <div class="flex items-center gap-4">
                
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="relative p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition-colors">
                        <svg class="w-5.5 h-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span x-show="(window._pendingCount || <?php echo e($pendingCount ?? 0); ?>) > 0" x-text="window._pendingCount || '<?php echo e($pendingCount ?? 0); ?>'" class="absolute top-1 left-1 bg-rose-500 text-white text-[9px] font-black min-w-[18px] h-[18px] rounded-full flex items-center justify-center shadow-md shadow-rose-500/20"></span>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition class="absolute left-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 z-50 overflow-hidden text-right">
                        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                            <span class="font-extrabold text-xs text-slate-800">طلبات تسجيل معلقة</span>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-teal-650 text-xs font-bold hover:underline">عرض الكل</a>
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-slate-150" id="pending-dropdown-list">
                            <div class="p-4 text-center text-xs text-slate-400">يتم التحديث تلقائياً...</div>
                        </div>
                    </div>
                </div>

                
                <div class="flex items-center gap-3 pr-4 border-r border-slate-200">
                    <div class="text-right hidden sm:block">
                        <span class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider">مرحباً بك</span>
                        <span class="text-xs font-extrabold text-slate-700"><?php echo e(auth('admin')->user()->name); ?></span>
                    </div>
                    <div class="w-10 h-10 bg-medical-50 text-medical-600 border border-medical-100 rounded-xl flex items-center justify-center font-bold shadow-sm shrink-0 select-none">
                        <?php echo e(mb_substr(auth('admin')->user()->name, 0, 1)); ?>

                    </div>
                </div>
            </div>
        </header>

        
        <div class="flex-1 overflow-y-auto p-5 md:p-8">
            <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-3 shadow-sm text-sm font-bold">
                    <div class="w-6 h-6 rounded-lg bg-emerald-550 text-white flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <?php echo e($slot); ?>

        </div>
    </main>

    <script>
        window._pendingCount = <?php echo e($pendingCount ?? 0); ?>;
        window._previousPendingCount = window._pendingCount;

        function pendingDoctorsPoller() {
            return {
                showToast: false,
                toastDoctorName: '',
                startPolling() {
                    setInterval(() => this.fetchPending(), 15000);
                },
                async fetchPending() {
                    try {
                        const response = await fetch('<?php echo e(route("admin.doctors.pending.poll")); ?>', {
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                        });
                        const data = await response.json();
                        const oldCount = window._previousPendingCount;
                        window._pendingCount = data.count;
                        window._previousPendingCount = data.count;

                        document.querySelectorAll('[x-text*="_pendingCount"]').forEach(el => { el.textContent = data.count; el.style.display = data.count > 0 ? '' : 'none'; });
                        document.querySelectorAll('[x-show*="_pendingCount"]').forEach(el => { el.style.display = data.count > 0 ? '' : 'none'; });

                        const dropdown = document.getElementById('pending-dropdown-list');
                        if (dropdown && data.doctors.length > 0) {
                            dropdown.innerHTML = data.doctors.slice(0, 5).map(doc => `
                                <div class="p-3.5 hover:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-gradient-to-tr from-teal-500 to-cyan-400 text-white rounded-lg flex items-center justify-center font-black text-sm shadow-sm shrink-0">${doc.name.charAt(0)}</div>
                                        <div class="flex-1 min-w-0 text-right">
                                            <div class="font-extrabold text-xs text-gray-900 truncate">${doc.name}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">${doc.email} · ${doc.registered_at}</div>
                                        </div>
                                    </div>
                                </div>
                            `).join('');
                        } else if (dropdown) {
                            dropdown.innerHTML = '<div class="p-4 text-center text-xs text-gray-450">لا توجد طلبات معلقة</div>';
                        }

                        if (data.count > oldCount && data.doctors.length > 0) {
                            this.toastDoctorName = data.doctors[0].name + ' — ' + data.doctors[0].specialty;
                            this.showToast = true;
                            setTimeout(() => this.showToast = false, 6000);
                        }
                    } catch (e) {
                        console.error('Polling error:', e);
                    }
                }
            };
        }

        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/layouts/admin.blade.php ENDPATH**/ ?>