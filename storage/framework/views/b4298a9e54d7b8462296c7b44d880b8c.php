<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - <?php echo e($title ?? 'لوحة التحكم'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <style>
        body { font-family: 'Cairo', sans-serif; }
        [x-cloak] { display: none !important; }
        .toast-enter { animation: toast-in 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes toast-in {
            from { transform: translate(-50%, -100%); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-slate-50/50 text-slate-800 flex h-screen overflow-hidden relative">

    
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none bg-slate-50/50">
        <div class="absolute -top-[30%] -right-[10%] w-[900px] h-[900px] rounded-full bg-gradient-to-br from-blue-200/20 to-indigo-200/10 blur-[130px]"></div>
        <div class="absolute -bottom-[20%] -left-[15%] w-[700px] h-[700px] rounded-full bg-gradient-to-tr from-emerald-100/20 to-teal-100/10 blur-[110px]"></div>
    </div>

    
    <div x-data="pendingDoctorsPoller()" x-init="startPolling()" x-cloak>
        
        <template x-if="showToast">
            <div class="fixed top-6 left-1/2 -translate-x-1/2 z-[9999] toast-enter">
                <div class="bg-slate-900/95 backdrop-blur-md text-white px-6 py-4 rounded-2xl shadow-2xl border border-white/10 flex items-center gap-4 min-w-[380px] hover:scale-[1.02] transition-transform">
                    <div class="w-10 h-10 bg-gradient-to-tr from-amber-500 to-orange-400 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-orange-500/20">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                    </div>
                    <div>
                        <div class="font-extrabold text-sm tracking-wide">طبيب جديد ينتظر الموافقة!</div>
                        <div class="text-xs text-slate-300 mt-0.5" x-text="toastDoctorName"></div>
                    </div>
                    <button @click="showToast = false" class="mr-auto text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>
        </template>
    </div>

    <!-- Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 right-0 z-30 w-66 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-white flex-shrink-0 flex flex-col transform transition-transform duration-300 md:translate-x-0 md:static md:inset-auto translate-x-full border-l border-slate-800/40">
        <!-- Brand / Header -->
        <div class="p-6 bg-slate-950/40 border-b border-slate-900/60 flex items-center gap-3">
            <div class="w-9 h-9 bg-gradient-to-tr from-blue-600 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
            </div>
            <div>
                <span class="font-black text-sm tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-200">التحكم بالمنصة</span>
                <span class="block text-[9px] text-slate-500 font-extrabold uppercase mt-0.5 tracking-widest">Super Admin</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
            <a href="<?php echo e(route('admin.dashboard')); ?>" 
               class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-300 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-600 to-indigo-650 text-white shadow-lg shadow-blue-600/15 border border-blue-500/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100'); ?>">
                <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-110 <?php echo e(request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>الرئيسية</span>
            </a>

            <a href="<?php echo e(route('admin.doctors.index')); ?>" 
               class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-300 <?php echo e(request()->routeIs('admin.doctors.*') ? 'bg-gradient-to-r from-blue-600 to-indigo-650 text-white shadow-lg shadow-blue-600/15 border border-blue-500/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100'); ?>">
                <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-110 <?php echo e(request()->routeIs('admin.doctors.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>الأطباء</span>
                
                <span x-data x-text="window._pendingCount || '<?php echo e($pendingCount ?? 0); ?>'"
                      x-show="(window._pendingCount || <?php echo e($pendingCount ?? 0); ?>) > 0"
                      class="mr-auto bg-amber-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full shadow-md shadow-amber-500/20"></span>
            </a>

            <a href="#" class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-650 cursor-not-allowed transition-colors">
                <svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>التقارير</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-900/60 bg-slate-950/20">
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-500/10 text-red-400 hover:text-red-350 transition-all duration-300 font-bold text-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    
    <div id="admin-sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden md:hidden" onclick="toggleAdminSidebar()"></div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="sticky top-0 z-20 backdrop-blur-md bg-white/70 border-b border-slate-100/80 p-4 flex justify-between items-center shadow-sm">
            <div class="flex items-center gap-3">
                <button onclick="toggleAdminSidebar()" class="md:hidden p-2 rounded-xl hover:bg-slate-100 text-gray-650 transition-colors" id="admin-menu-toggle">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <h2 class="text-lg font-black text-slate-800 tracking-tight"><?php echo e($title ?? 'لوحة التحكم'); ?></h2>
            </div>
            
            <div class="flex items-center gap-4">
                
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="relative p-2 rounded-xl hover:bg-slate-100/80 text-slate-650 transition-colors">
                        <svg class="w-5.5 h-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        <span x-show="(window._pendingCount || <?php echo e($pendingCount ?? 0); ?>) > 0"
                              x-text="window._pendingCount || '<?php echo e($pendingCount ?? 0); ?>'"
                              class="absolute top-0.5 left-0.5 bg-red-500 text-white text-[10px] font-extrabold w-4.5 h-4.5 rounded-full flex items-center justify-center shadow-md shadow-red-500/25 animate-pulse"></span>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute left-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden">
                        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                            <span class="font-extrabold text-xs text-slate-800">طلبات تسجيل معلقة</span>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-blue-600 text-xs font-bold hover:underline">عرض الكل</a>
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-slate-100" id="pending-dropdown-list">
                            <div class="p-4 text-center text-xs text-slate-400">
                                يتم التحديث تلقائياً...
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="flex items-center gap-3 pl-2 border-r border-slate-150 pr-4">
                    <div class="text-left hidden sm:block">
                        <span class="block text-[10px] font-bold text-gray-400">مرحباً بك</span>
                        <span class="text-sm font-extrabold text-gray-800"><?php echo e(auth('admin')->user()->name); ?></span>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-br from-slate-800 to-slate-950 text-white rounded-xl flex items-center justify-center font-black shadow-md shadow-slate-900/10 border border-slate-700/50 select-none">
                        <?php echo e(mb_substr(auth('admin')->user()->name, 0, 1)); ?>

                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto p-6 md:p-8">
            <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-xl flex items-center gap-3 shadow-sm animate-fadeIn">
                    <div class="w-6 h-6 rounded-lg bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <span class="text-sm font-bold"><?php echo e(session('success')); ?></span>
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
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        const data = await response.json();

                        // Update global count
                        const oldCount = window._previousPendingCount;
                        window._pendingCount = data.count;
                        window._previousPendingCount = data.count;

                        // Update all Alpine-reactive badge elements
                        document.querySelectorAll('[x-text*="_pendingCount"]').forEach(el => {
                            el.textContent = data.count;
                            el.style.display = data.count > 0 ? '' : 'none';
                        });
                        document.querySelectorAll('[x-show*="_pendingCount"]').forEach(el => {
                            el.style.display = data.count > 0 ? '' : 'none';
                        });

                        // Update dropdown list
                        const dropdown = document.getElementById('pending-dropdown-list');
                        if (dropdown && data.doctors.length > 0) {
                            dropdown.innerHTML = data.doctors.slice(0, 5).map(doc => `
                                <div class="p-3.5 hover:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-gradient-to-tr from-amber-500 to-orange-400 text-white rounded-lg flex items-center justify-center font-black text-sm shadow-sm shadow-orange-500/10">${doc.name.charAt(0)}</div>
                                        <div class="flex-1 min-w-0">
                                            <div class="font-extrabold text-xs text-gray-900 truncate">${doc.name}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">${doc.email} · ${doc.registered_at}</div>
                                        </div>
                                    </div>
                                </div>
                            `).join('');
                        } else if (dropdown) {
                            dropdown.innerHTML = '<div class="p-4 text-center text-xs text-gray-400">لا توجد طلبات معلقة</div>';
                        }

                        // Show toast if new doctor arrived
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