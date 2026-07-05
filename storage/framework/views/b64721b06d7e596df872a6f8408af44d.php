<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="مساعد العيادة الذكي — نظام إدارة العيادات بالذكاء الاصطناعي">
    <title><?php echo e($title ?? 'مساعد العيادة الذكي'); ?> — AI Clinic Assistant</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php if(request()->routeIs('dashboard')): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <?php echo $__env->yieldPushContent('head-scripts'); ?>
</head>

<body class="bg-gray-50 font-sans text-gray-900 antialiased min-h-screen">
    <?php
        // Pre-compute sidebar data once to avoid repeated auth()/query calls throughout the layout
        $doctor = auth()->user();
        $activeBranch = current_branch();
        $allBranches = $doctor?->branches()->where('is_active', true)->orderByDesc('is_default')->orderBy('name')->get() ?? collect();
        $unreadCount = $doctor?->unreadNotificationsCount() ?? 0;
        $doctorIsOnTrial = $doctor?->isOnTrial() ?? false;
        $hasPharmacyFeature = $doctor?->hasFeature('external_pharmacy_connection') ?? false;
        $hasClinicPharmacy = $doctor?->hasFeature('clinic_pharmacy') ?? false;
        $hasSalesFeature = $doctor?->hasFeature('sales') ?? false;
    ?>
    <div class="flex min-h-screen" id="app-layout" x-data>
        
        <aside id="sidebar"
            class="fixed inset-y-0 right-0 z-30 w-64 bg-white border-l border-gray-200 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-auto translate-x-full">
            <div class="flex flex-col h-full">
                
                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-gray-900">مساعد العيادة</h1>
                        <p class="text-xs text-gray-400">AI Clinic Assistant</p>
                    </div>
                </div>

                
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    <a href="<?php echo e(route('dashboard')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" id="nav-dashboard">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>لوحة التحكم</span>
                    </a>
                    <a href="<?php echo e(route('patients.index')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('patients.*') && !request()->routeIs('patients.import') ? 'active' : ''); ?>"
                        id="nav-patients">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>المرضى</span>
                    </a>
                    <a href="<?php echo e(route('patients.import')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('patients.import') ? 'active' : ''); ?>"
                        id="nav-import">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>استيراد المرضى</span>
                    </a>
                    <a href="<?php echo e(route('appointments.index')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('appointments.*') ? 'active' : ''); ?>"
                        id="nav-appointments">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>المواعيد</span>
                    </a>
                    <a href="<?php echo e(route('follow-ups.index')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('follow-ups.*') ? 'active' : ''); ?>"
                        id="nav-followups">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>المتابعات</span>
                    </a>
                    <a href="<?php echo e(route('radiologies.global-index')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('radiologies.*') ? 'active' : ''); ?>"
                        id="nav-radiologies">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>الأشعة والتحاليل</span>
                    </a>

                    <a href="<?php echo e(route('service-requests.index')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('service-requests.*') ? 'active' : ''); ?>"
                        id="nav-service-requests">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>طلبات الخدمات الخارجية</span>
                    </a>

                    <a href="<?php echo e(route('branches.index')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('branches.*') ? 'active' : ''); ?>" id="nav-branches">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>الفروع والعيادات</span>
                    </a>

                    <?php if($activeBranch?->specialty?->isPhysio()): ?>
                        <a href="<?php echo e(route('physio.sessions.global-index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('physio.sessions.global-index') || request()->routeIs('physio.sessions.show') || request()->routeIs('physio.sessions.edit') || request()->routeIs('physio.sessions.index') ? 'active' : ''); ?>"
                            id="nav-physio-sessions">
                            <span class="w-5 h-5 flex items-center justify-center text-lg">🏋️</span>
                            <span>جلسات العلاج الطبيعي</span>
                        </a>
                    <?php endif; ?>

                    <?php if($hasPharmacyFeature || $hasClinicPharmacy || $hasSalesFeature): ?>
                        <div x-data="{ open: <?php echo json_encode(request()->routeIs('settings.pharmacies.*') || request()->routeIs('clinic-medicines.*') || request()->routeIs('clinic-sales.*'), 15, 512) ?> ? true : (localStorage.getItem('sidebar_pharmacy_open') === 'true') }" class="space-y-1">
                            
                            <button @click="open = !open; localStorage.setItem('sidebar_pharmacy_open', open)"
                                type="button"
                                class="w-full flex items-center justify-between px-4 pt-3 pb-1.5 text-[11px] font-black text-gray-600 hover:text-gray-900 uppercase tracking-wider cursor-pointer select-none group focus:outline-none">
                                <span class="flex items-center gap-1">
                                    <span>صيدلية العيادة</span>
                                </span>
                                <svg class="w-3 h-3 transition-transform duration-200"
                                     :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            
                            <div x-show="open" x-transition.duration.200ms class="space-y-1">
                                <?php if($hasPharmacyFeature): ?>
                                    <a href="<?php echo e(route('settings.pharmacies.index')); ?>"
                                        class="sidebar-link-pharmacy <?php echo e(request()->routeIs('settings.pharmacies.*') ? 'active' : ''); ?>"
                                        id="nav-pharmacies">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                        <span>الصيدليات المرتبطة</span>
                                    </a>
                                <?php endif; ?>

                                <?php if($hasClinicPharmacy): ?>
                                    <a href="<?php echo e(route('clinic-medicines.index')); ?>"
                                        class="sidebar-link-pharmacy <?php echo e(request()->routeIs('clinic-medicines.*') ? 'active' : ''); ?>"
                                        id="nav-clinic-medicines">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                        <span>أدوية العيادة</span>
                                    </a>
                                <?php endif; ?>

                                <?php if($hasSalesFeature): ?>
                                    <a href="<?php echo e(route('clinic-sales.index')); ?>"
                                        class="sidebar-link-pharmacy <?php echo e(request()->routeIs('clinic-sales.*') ? 'active' : ''); ?>"
                                        id="nav-clinic-sales">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span>مبيعات العيادة</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <div x-data="{ open: <?php echo json_encode(request()->routeIs('accounting.*') || request()->routeIs('expenses.*') || request()->routeIs('cash-register.*'), 15, 512) ?> ? true : (localStorage.getItem('sidebar_accounting_open') === 'true') }" class="space-y-1">
                        
                        <button @click="open = !open; localStorage.setItem('sidebar_accounting_open', open)"
                            type="button"
                            class="w-full flex items-center justify-between px-4 pt-3 pb-1.5 text-[11px] font-black text-gray-600 hover:text-gray-900 uppercase tracking-wider cursor-pointer select-none group focus:outline-none">
                            <span class="flex items-center gap-1">
                                <span>الحسابات</span>
                            </span>
                            <svg class="w-3 h-3 transition-transform duration-200"
                                 :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        
                        <div x-show="open" x-transition.duration.200ms class="space-y-1">
                            <a href="<?php echo e(route('accounting.dashboard')); ?>"
                                class="sidebar-link <?php echo e(request()->routeIs('accounting.*') ? 'active' : ''); ?>"
                                id="nav-accounting">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>لوحة الحسابات</span>
                            </a>
                            <a href="<?php echo e(route('expenses.index')); ?>"
                                class="sidebar-link <?php echo e(request()->routeIs('expenses.*') ? 'active' : ''); ?>"
                                id="nav-expenses">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>المصروفات</span>
                            </a>
                            <a href="<?php echo e(route('cash-register.today')); ?>"
                                class="sidebar-link <?php echo e(request()->routeIs('cash-register.*') ? 'active' : ''); ?>"
                                id="nav-cash-register">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                <span>الخزينة</span>
                            </a>
                        </div>
                    </div>

                    
                    <div x-data="{ open: <?php echo json_encode(request()->routeIs('settings.edit') || request()->routeIs('settings.password.edit') || request()->routeIs('settings.pharmacies.*') || request()->routeIs('subscription.*'), 15, 512) ?> ? true : (localStorage.getItem('sidebar_settings_open') === 'true') }" class="space-y-1">
                        
                        <button @click="open = !open; localStorage.setItem('sidebar_settings_open', open)"
                            type="button"
                            class="w-full flex items-center justify-between px-4 pt-3 pb-1.5 text-[11px] font-black text-gray-600 hover:text-gray-900 uppercase tracking-wider cursor-pointer select-none group focus:outline-none">
                            <span class="flex items-center gap-1">
                                <span>الإعدادات</span>
                            </span>
                            <svg class="w-3 h-3 transition-transform duration-200"
                                 :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        
                        <div x-show="open" x-transition.duration.200ms class="space-y-1">
                            <a href="<?php echo e(route('settings.edit')); ?>"
                                class="sidebar-link <?php echo e(request()->routeIs('settings.edit') ? 'active' : ''); ?>"
                                id="nav-settings">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>إعدادات العيادة</span>
                            </a>

                            <a href="<?php echo e(route('settings.password.edit')); ?>"
                                class="sidebar-link <?php echo e(request()->routeIs('settings.password.edit') ? 'active' : ''); ?>"
                                id="nav-change-password">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>تغيير كلمة المرور</span>
                            </a>

                            <a href="<?php echo e(route('subscription.index')); ?>"
                                class="sidebar-link <?php echo e(request()->routeIs('subscription.*') ? 'active' : ''); ?>"
                                id="nav-subscription">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                <span>الاشتراكات</span>
                            </a>
                        </div>
                    </div>
                </nav>

                
                <?php if($doctorIsOnTrial): ?>
                    <div class="px-4 py-3 border-t border-gray-100">
                        <div class="bg-amber-50 rounded-lg p-3 text-center">
                            <p class="text-xs text-amber-600 font-medium">فترة تجريبية</p>
                            <p class="text-lg font-bold text-amber-700"><?php echo e($doctor->trialDaysRemaining()); ?> يوم</p>
                            <a href="<?php echo e(route('subscription.index')); ?>" class="text-xs text-blue-600 hover:underline">ترقية
                                الخطة</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </aside>

        
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden" onclick="toggleSidebar()">
        </div>

        
        <div class="flex-1 flex flex-col min-w-0">
            
            <header class="sticky top-0 z-10 bg-white/70 backdrop-blur-md border-b border-gray-100/80">
                
                <div id="global-loader" class="hidden loading-bar">
                    <div class="loading-bar-inner"></div>
                </div>
                <div class="flex items-center justify-between px-4 lg:px-8 py-3">
                    <div class="flex items-center gap-1.5 sm:gap-3">
                        <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-gray-100"
                            id="menu-toggle">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <h2 class="text-sm sm:text-lg font-semibold text-gray-800 truncate max-w-[120px] sm:max-w-none" title="<?php echo e(strip_tags($header ?? 'لوحة التحكم')); ?>"><?php echo e($header ?? 'لوحة التحكم'); ?></h2>
                    </div>
                    <div class="flex items-center gap-1.5 sm:gap-3">
                        
                        <div class="relative" id="notification-bell">
                            <a href="<?php echo e(route('notifications.index')); ?>"
                                class="p-2 rounded-lg hover:bg-gray-100 relative inline-flex items-center"
                                id="notifications-btn">
                                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <?php if($unreadCount > 0): ?>
                                    <span
                                        class="absolute -top-0.5 -left-0.5 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold"><?php echo e($unreadCount); ?></span>
                                <?php endif; ?>
                            </a>
                        </div>

                        <?php echo e(-- Branch Switcher Dropdown — uses $allBranches and $activeBranch from top <?php block --}}
                        @if($allBranches->count() > 0)
                            <div class="relative" x-data="{ open: false }" id="branch-switcher">
                                <button @click="open = !open" @click.outside="open = false"
                                    class="flex items-center gap-1.5 sm:gap-2 px-2 py-1.5 sm:px-3 sm:py-2 rounded-xl border border-gray-200 hover:border-blue-300 hover:bg-blue-50/50 transition-all group"
                                    id="branch-switcher-btn">
                                    {{-- Branch Icon --}}
                                    @if($activeBranch && $activeBranch->logo)
                                        <img src="{{ asset('storage/' . $activeBranch->logo) }}" alt="{{ $activeBranch->name }}"
                                            class="w-6 h-6 rounded-lg object-cover">
                                    @else
                                        <div
                                            class="w-6 h-6 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        </div>
                                    @endif
                                    <span
                                        class="text-sm font-semibold text-gray-700 max-w-[120px] truncate hidden sm:block">
                                        {{ $activeBranch ? $activeBranch->name : 'اختر الفرع' }}
                                    </span>
                                    <svg class="w-4 h-4 text-gray-400 transition-transform"
                                        :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                {{-- Dropdown Panel --}}
                                <div x-show="open" x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute left-0 mt-2 w-64 bg-white rounded-2xl border border-gray-100 shadow-xl z-50 overflow-hidden"
                                    style="display:none;">

                                    <div class="px-4 pt-3 pb-2">
                                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">الفروع
                                            والعيادات</p>
                                    </div>

                                    <div class="max-h-64 overflow-y-auto">
                                        @foreach($allBranches as $branchItem)
                                            <form method="POST" action="{{ route('branches.switch', $branchItem) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 transition-colors text-right {{ $activeBranch && $activeBranch->id === $branchItem->id ? 'bg-blue-50' : '' }}"
                                                    id="switch-to-branch-{{ $branchItem->id }}">
                                                    @if($branchItem->logo)
                                                        <img src="{{ asset('storage/' . $branchItem->logo) }}"
                                                            class="w-8 h-8 rounded-lg object-cover shrink-0">
                                                    @else
                                                        <div
                                                            class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center shrink-0">
                                                            <span
                                                                class="text-white text-xs font-bold">{{ mb_substr($branchItem->name, 0, 1) }}</span>
                                                        </div>
                                                    @endif
                                                    <div class="flex-1 min-w-0 text-right">
                                                        <p class="text-sm font-semibold text-gray-800 truncate">
                                                            {{ $branchItem->name }}</p>
                                                        @if($branchItem->specialty)
                                                            <p class="text-xs text-gray-400 truncate">
                                                                {{ $branchItem->specialty->icon() }} {{ $branchItem->specialty->label() }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                    @if($activeBranch && $activeBranch->id === $branchItem->id)
                                                        <svg class="w-4 h-4 text-blue-500 shrink-0" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    @endif
                                                    @if($branchItem->is_default)
                                                        <span
                                                            class="text-[10px] px-1.5 py-0.5 bg-amber-100 text-amber-700 rounded-full font-bold shrink-0">افتراضي</span>
                                                    @endif
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>

                                    <div class="border-t border-gray-50 px-4 py-3">
                                        <a href="{{ route('branches.index') }}"
                                            class="flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-semibold"
                                            id="manage-branches-link">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            إدارة الفروع
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Doctor Name & Specialty --}}
                        <div class="flex items-center gap-1.5 sm:gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100/85 flex items-center justify-center shrink-0 shadow-2xs">
                                <span
                                    class="text-xs sm:text-sm font-black text-blue-600">{{ mb_substr($doctor->name, 0, 1) }}</span>
                            </div>
                            <div class="hidden sm:flex flex-col text-right">
                                <span class="text-xs font-bold text-gray-800 leading-tight">{{ $doctor->name }}</span>
                                @if($doctor->specialtyType())
                                    <span class="text-[9px] font-bold text-blue-600 mt-0.5 flex items-center gap-1 bg-blue-50/50 px-1.5 py-0.5 rounded-md border border-blue-100/30">
                                        <span>{{ $doctor->specialtyType()->icon() }}</span>
                                        <span>{{ $doctor->specialtyType()->label() }}</span>
                                    </span>
                                @elseif($doctor->specialty)
                                    <span class="text-[9px] font-bold text-blue-600 mt-0.5 flex items-center gap-1 bg-blue-50/50 px-1.5 py-0.5 rounded-md border border-blue-100/30">
                                        <span>{{ $doctor->specialty }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="p-2 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-500 transition-colors"
                                id="logout-btn">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Flash Messages --}}
            <div class="px-4 lg:px-8">
                @if(session('success'))
                    <div class="alert alert-success mt-4 animate-fadeIn" id="flash-success">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error mt-4 animate-fadeIn" id="flash-error">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning mt-4 animate-fadeIn" id="flash-warning">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif
            </div>

            {{-- Page Content --}}
            <main class="flex-1 p-4 lg:p-8">
                @php
                    $routeName = request()->route()?->getName();
                    $breadcrumbsArray = [];

                    // Check if $breadcrumbs is a custom component slot
                    $hasCustomSlot = isset($breadcrumbs) && $breadcrumbs instanceof \Illuminate\View\ComponentSlot && $breadcrumbs->isNotEmpty();

                    if (!$hasCustomSlot) {
                        if (isset($breadcrumbs) && is_array($breadcrumbs) && !empty($breadcrumbs)) {
                            $breadcrumbsArray = $breadcrumbs;
                        } elseif ($routeName !== 'dashboard') {
                            // Base Home Item
                            $breadcrumbsArray[] = ['label' => 'لوحة التحكم', 'url' => route('dashboard')];

                            // Match pages
                            if (str_starts_with($routeName, 'patients.')) {
                                $breadcrumbsArray[] = ['label' => 'المرضى', 'url' => route('patients.index')];
                                if ($routeName === 'patients.create') {
                                    $breadcrumbsArray[] = ['label' => 'إضافة مريض جديد', 'url' => null];
                                } elseif ($routeName === 'patients.edit') {
                                    $breadcrumbsArray[] = ['label' => 'تعديل بيانات مريض', 'url' => null];
                                } elseif ($routeName === 'patients.show') {
                                    $patient = request()->route('patient');
                                    $breadcrumbsArray[] = ['label' => $patient ? $patient->name : 'ملف المريض', 'url' => null];
                                } elseif ($routeName === 'patients.import') {
                                    $breadcrumbsArray[] = ['label' => 'استيراد المرضى', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'appointments.')) {
                                $breadcrumbsArray[] = ['label' => 'المواعيد', 'url' => route('appointments.index')];
                                if ($routeName === 'appointments.show') {
                                    $breadcrumbsArray[] = ['label' => 'تفاصيل الموعد والروشتة', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'follow-ups.')) {
                                $breadcrumbsArray[] = ['label' => 'المتابعات', 'url' => route('follow-ups.index')];
                            } elseif (str_starts_with($routeName, 'radiologies.')) {
                                $breadcrumbsArray[] = ['label' => 'الأشعة والتحاليل', 'url' => route('radiologies.global-index')];
                                if ($routeName === 'radiologies.show') {
                                    $breadcrumbsArray[] = ['label' => 'تفاصيل الفحص', 'url' => null];
                                } elseif ($routeName === 'radiologies.create') {
                                    $breadcrumbsArray[] = ['label' => 'إضافة فحص', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'physio.sessions.')) {
                                $breadcrumbsArray[] = ['label' => 'جلسات العلاج الطبيعي', 'url' => route('physio.sessions.global-index')];
                                if ($routeName === 'physio.sessions.create') {
                                    $breadcrumbsArray[] = ['label' => 'بدء جلسة جديدة', 'url' => null];
                                } elseif ($routeName === 'physio.sessions.show') {
                                    $breadcrumbsArray[] = ['label' => 'تفاصيل الجلسة', 'url' => null];
                                } elseif ($routeName === 'physio.sessions.index') {
                                    $patient = request()->route('patient');
                                    if ($patient) {
                                        $breadcrumbsArray[] = ['label' => $patient->name, 'url' => route('patients.show', $patient)];
                                    }
                                    $breadcrumbsArray[] = ['label' => 'تاريخ الجلسات', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'nutrition.sessions.')) {
                                $breadcrumbsArray[] = ['label' => 'جلسات التغذية', 'url' => route('patients.index')];
                                if ($routeName === 'nutrition.sessions.create') {
                                    $breadcrumbsArray[] = ['label' => 'بدء جلسة جديدة', 'url' => null];
                                } elseif ($routeName === 'nutrition.sessions.show') {
                                    $breadcrumbsArray[] = ['label' => 'تفاصيل الجلسة', 'url' => null];
                                } elseif ($routeName === 'nutrition.sessions.index') {
                                    $patient = request()->route('patient');
                                    if ($patient) {
                                        $breadcrumbsArray[] = ['label' => $patient->name, 'url' => route('patients.show', $patient)];
                                    }
                                    $breadcrumbsArray[] = ['label' => 'تاريخ الزيارات', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'clinic-medicines.')) {
                                $breadcrumbsArray[] = ['label' => 'أدوية العيادة', 'url' => route('clinic-medicines.index')];
                                if ($routeName === 'clinic-medicines.create') {
                                    $breadcrumbsArray[] = ['label' => 'إضافة دواء جديد', 'url' => null];
                                } elseif ($routeName === 'clinic-medicines.edit') {
                                    $breadcrumbsArray[] = ['label' => 'تعديل بيانات دواء', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'clinic-sales.')) {
                                $breadcrumbsArray[] = ['label' => 'مبيعات العيادة', 'url' => route('clinic-sales.index')];
                                if ($routeName === 'clinic-sales.create') {
                                    $breadcrumbsArray[] = ['label' => 'تسجيل عملية بيع جديدة', 'url' => null];
                                } elseif ($routeName === 'clinic-sales.show') {
                                    $breadcrumbsArray[] = ['label' => 'تفاصيل الفاتورة', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'settings.pharmacies.')) {
                                $breadcrumbsArray[] = ['label' => 'الإعدادات', 'url' => route('settings.edit')];
                                $breadcrumbsArray[] = ['label' => 'الصيدليات المرتبطة', 'url' => route('settings.pharmacies.index')];
                            } elseif (str_starts_with($routeName, 'settings.')) {
                                $breadcrumbsArray[] = ['label' => 'الإعدادات', 'url' => route('settings.edit')];
                            } elseif (str_starts_with($routeName, 'branches.')) {
                                $breadcrumbsArray[] = ['label' => 'الفروع والعيادات', 'url' => route('branches.index')];
                                if ($routeName === 'branches.create') {
                                    $breadcrumbsArray[] = ['label' => 'إضافة فرع جديد', 'url' => null];
                                } elseif ($routeName === 'branches.edit') {
                                    $breadcrumbsArray[] = ['label' => 'تعديل بيانات فرع', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'subscription.')) {
                                $breadcrumbsArray[] = ['label' => 'الاشتراك', 'url' => route('subscription.index')];
                            } elseif ($routeName === 'dental.chart') {
                                $breadcrumbsArray[] = ['label' => 'المرضى', 'url' => route('patients.index')];
                                $patient = request()->route('patient');
                                if ($patient) {
                                    $breadcrumbsArray[] = ['label' => $patient->name, 'url' => route('patients.show', $patient)];
                                }
                                $breadcrumbsArray[] = ['label' => 'خريطة الأسنان', 'url' => null];
                            } elseif (str_starts_with($routeName, 'ortho.')) {
                                $breadcrumbsArray[] = ['label' => 'تقويم الأسنان', 'url' => route('ortho.dashboard')];
                                if ($routeName === 'ortho.cases.show') {
                                    $breadcrumbsArray[] = ['label' => 'متابعة الحالة', 'url' => null];
                                } elseif ($routeName === 'ortho.cases.create') {
                                    $breadcrumbsArray[] = ['label' => 'بدء حالة تقويم جديدة', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'accounting.')) {
                                $breadcrumbsArray[] = ['label' => 'الحسابات', 'url' => route('accounting.dashboard')];
                                if ($routeName === 'accounting.transactions') {
                                    $breadcrumbsArray[] = ['label' => 'سجل المعاملات', 'url' => null];
                                } elseif ($routeName === 'accounting.report-pdf') {
                                    $breadcrumbsArray[] = ['label' => 'تقرير مالي', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'expenses.')) {
                                $breadcrumbsArray[] = ['label' => 'المصروفات', 'url' => route('expenses.index')];
                                if ($routeName === 'expenses.create') {
                                    $breadcrumbsArray[] = ['label' => 'إضافة مصروف', 'url' => null];
                                } elseif ($routeName === 'expenses.edit') {
                                    $breadcrumbsArray[] = ['label' => 'تعديل مصروف', 'url' => null];
                                }
                            } elseif (str_starts_with($routeName, 'cash-register.')) {
                                $breadcrumbsArray[] = ['label' => 'الخزينة', 'url' => route('cash-register.index')];
                                if ($routeName === 'cash-register.today') {
                                    $breadcrumbsArray[] = ['label' => 'خزينة اليوم', 'url' => null];
                                }
                            }
                        }
                    }
                ?>

                <?php if($hasCustomSlot): ?>
                    {{ $breadcrumbs); ?>

                <?php elseif(!empty($breadcrumbsArray)): ?>
                    <nav class="flex items-center flex-wrap gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-semibold text-gray-500 mb-4 bg-white/60 backdrop-blur-xs py-2 px-3 sm:px-4 rounded-xl border border-gray-100/50 shadow-2xs max-w-full overflow-x-auto whitespace-nowrap scrollbar-none" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 space-x-reverse md:space-x-2 md:space-x-reverse w-full">
                            <?php $__currentLoopData = $breadcrumbsArray; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="inline-flex items-center">
                                    <?php if($index > 0): ?>
                                        <svg class="w-3 h-3 text-gray-400 ml-1.5 mr-0.5 sm:ml-2 sm:mr-1 shrink-0 transform scale-x-[-1]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                        </svg>
                                    <?php endif; ?>

                                    <?php if($item['url'] && $index < count($breadcrumbsArray) - 1): ?>
                                        <a href="<?php echo e($item['url']); ?>" class="inline-flex items-center text-gray-500 hover:text-blue-600 transition-colors duration-200">
                                            <?php if($index === 0): ?>
                                                <span class="ml-1 text-xs sm:text-sm">🏠</span>
                                            <?php endif; ?>
                                            <span><?php echo e($item['label']); ?></span>
                                        </a>
                                    <?php else: ?>
                                        <span class="inline-flex items-center text-gray-850 font-bold truncate max-w-[150px] sm:max-w-none">
                                            <?php if($index === 0): ?>
                                                <span class="ml-1 text-xs sm:text-sm">🏠</span>
                                            <?php endif; ?>
                                            <span><?php echo e($item['label']); ?></span>
                                        </span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    </nav>
                <?php endif; ?>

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

        // ── SaaS Filter Manager with AJAX, Debounce, Skeleton Loaders ──
        class SaaSFilterManager {
            constructor(config) {
                this.containerId = config.containerId;
                this.searchFormId = config.searchFormId;
                this.searchInputId = config.searchInputId;
                this.filterTabClass = config.filterTabClass;
                this.filterInputId = config.filterInputId;
                this.endpoint = config.endpoint;

                this.debounceTimer = null;
                this.init();
            }

            init() {
                const container = document.getElementById(this.containerId);
                if (!container) return; // This page doesn't have this table

                const searchInput = document.getElementById(this.searchInputId);
                if (searchInput) {
                    searchInput.addEventListener('input', () => {
                        clearTimeout(this.debounceTimer);
                        this.debounceTimer = setTimeout(() => this.fetchData(), 300);
                    });
                    // Disable default submit
                    const form = document.getElementById(this.searchFormId);
                    if (form) {
                        form.addEventListener('submit', (e) => e.preventDefault());
                    }
                }

                // Tab click handlers
                document.querySelectorAll(`.${this.filterTabClass}`).forEach(tab => {
                    // Only bind to elements that belong to this section/container
                    if (tab.getAttribute('href').includes(this.endpoint)) {
                        tab.addEventListener('click', (e) => {
                            e.preventDefault();

                            // Highlight active tab
                            document.querySelectorAll(`.${this.filterTabClass}`).forEach(t => {
                                if (t.getAttribute('href').includes(this.endpoint)) {
                                    t.classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
                                    t.classList.add('text-gray-500', 'hover:text-gray-900');
                                }
                            });
                            tab.classList.add('bg-white', 'text-blue-600', 'shadow-sm');
                            tab.classList.remove('text-gray-500', 'hover:text-gray-900');

                            // Update filter hidden input if any
                            const filterInput = document.getElementById(this.filterInputId);
                            if (filterInput) {
                                filterInput.value = tab.getAttribute('data-filter');
                            }

                            this.fetchData(tab.getAttribute('href'));
                        });
                    }
                });

                // Event delegation for pagination links
                document.addEventListener('click', (e) => {
                    const link = e.target.closest(`#${this.containerId} .pagination a`);
                    if (link) {
                        e.preventDefault();
                        this.fetchData(link.getAttribute('href'));
                    }
                });

                // Handle AJAX form actions inside the table (restore, force delete, archive) without reload
                document.addEventListener('submit', (e) => {
                    const form = e.target.closest(`#${this.containerId} .ajax-action-form`);
                    if (form) {
                        e.preventDefault();
                        this.submitActionForm(form);
                    }
                });
            }

            showLoadingState() {
                const globalLoader = document.getElementById('global-loader');
                if (globalLoader) globalLoader.classList.remove('hidden');

                const container = document.getElementById(this.containerId);
                if (container) {
                    container.classList.add('table-fade-out');

                    // Pulsing skeleton row loaders
                    const tbody = container.querySelector('tbody');
                    if (tbody) {
                        const colCount = container.querySelectorAll('thead th').length || 6;
                        let skeletonHtml = '';
                        for (let i = 0; i < 3; i++) {
                            skeletonHtml += `<tr class="border-b border-gray-50">`;
                            for (let j = 0; j < colCount; j++) {
                                skeletonHtml += `<td class="py-4 px-4"><div class="h-4 skeleton-pulse ${j === 0 ? 'w-32' : 'w-20'}"></div></td>`;
                            }
                            skeletonHtml += `</tr>`;
                        }
                        tbody.innerHTML = skeletonHtml;
                    }
                }
            }

            hideLoadingState() {
                const globalLoader = document.getElementById('global-loader');
                if (globalLoader) globalLoader.classList.add('hidden');

                const container = document.getElementById(this.containerId);
                if (container) {
                    container.classList.remove('table-fade-out');
                }
            }

            fetchData(customUrl = null) {
                this.showLoadingState();

                let url = customUrl;
                if (!url) {
                    const filterInput = document.getElementById(this.filterInputId);
                    const filter = filterInput ? filterInput.value : 'active';
                    const searchInput = document.getElementById(this.searchInputId);
                    const search = searchInput ? encodeURIComponent(searchInput.value) : '';
                    url = `${this.endpoint}?filter=${filter}&search=${search}`;
                }

                // Sync browser URL history
                window.history.pushState(null, '', url);

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.text();
                    })
                    .then(html => {
                        document.getElementById(this.containerId).innerHTML = html;
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                    })
                    .finally(() => {
                        this.hideLoadingState();
                    });
            }

            submitActionForm(form) {
                this.showLoadingState();
                const action = form.getAttribute('action');
                const formData = new FormData(form);

                fetch(action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        this.fetchData();
                    })
                    .catch(err => {
                        console.error('Action submit error:', err);
                        this.hideLoadingState();
                    });
            }
        }

        // Bind managers on load
        document.addEventListener('DOMContentLoaded', () => {
            window.patientsFilterManagerInstance = new SaaSFilterManager({
                containerId: 'patients-table-container',
                searchFormId: 'patients-search-form',
                searchInputId: 'patients-search-input',
                filterTabClass: 'filter-tab',
                filterInputId: 'patients-filter-input',
                endpoint: '/patients'
            });

            window.appointmentsFilterManagerInstance = new SaaSFilterManager({
                containerId: 'appointments-table-container',
                searchFormId: 'appointments-search-form', // none
                searchInputId: 'appointments-search-input', // none
                filterTabClass: 'filter-tab',
                filterInputId: 'appointments-filter-input',
                endpoint: '/appointments'
            });
        });
    </script>
    <?php if(request()->routeIs('appointments.index') || request()->routeIs('patients.show') || request()->routeIs('dashboard')): ?>
        <?php echo $__env->make('appointments.partials.booking-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginalb7eac87efb73c0c2c26fe03ec80faafd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb7eac87efb73c0c2c26fe03ec80faafd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.delete-modal','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('delete-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb7eac87efb73c0c2c26fe03ec80faafd)): ?>
<?php $attributes = $__attributesOriginalb7eac87efb73c0c2c26fe03ec80faafd; ?>
<?php unset($__attributesOriginalb7eac87efb73c0c2c26fe03ec80faafd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb7eac87efb73c0c2c26fe03ec80faafd)): ?>
<?php $component = $__componentOriginalb7eac87efb73c0c2c26fe03ec80faafd; ?>
<?php unset($__componentOriginalb7eac87efb73c0c2c26fe03ec80faafd); ?>
<?php endif; ?>



    <!-- Toast container — SSE notifications are appended here -->
    <div id="doctor-toast-container" class="fixed top-5 left-5 z-50 space-y-3 max-w-sm w-full pointer-events-none">
    </div>

    <!-- Real-Time Doctor Notifications via Server-Sent Events (SSE) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Track which notification IDs we've already shown a toast for
            const shownToastIds = new Set();
            let isFirstConnect = true;

            // ── Bell badge helper ──────────────────────────────────────
            function updateBellBadge(unreadCount) {
                const bellBtn = document.getElementById('notifications-btn');
                if (!bellBtn) { return; }

                let badge = bellBtn.querySelector('span');
                if (unreadCount > 0) {
                    if (badge) {
                        badge.innerText = unreadCount;
                        badge.style.display = 'flex';
                    } else {
                        badge = document.createElement('span');
                        badge.className = 'absolute -top-0.5 -left-0.5 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold';
                        badge.innerText = unreadCount;
                        bellBtn.appendChild(badge);
                    }
                } else if (badge) {
                    badge.remove();
                }
            }

            // ── Toast helper ───────────────────────────────────────────
            function showToast(notification) {
                if (shownToastIds.has(notification.id)) { return; }
                shownToastIds.add(notification.id);

                // Play a subtle notification sound
                try {
                    const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-120.wav');
                    audio.volume = 0.5;
                    audio.play();
                } catch (_) {}

                const iconMap = {
                    completed: '✅',
                    accepted:  '👍',
                    rejected:  '❌',
                    scheduled: '📅',
                    started:   '▶️',
                    cancelled: '🚫',
                };
                const priorityColors = {
                    critical: 'border-red-400 bg-red-50',
                    high:     'border-orange-400 bg-orange-50',
                    normal:   'border-gray-200 bg-white',
                };
                const bodyText   = notification.body   ?? '';
                const titleText  = notification.title  ?? 'إشعار جديد';
                const priority   = notification.priority ?? 'normal';
                const changeType = bodyText.includes('مكتمل') || bodyText.includes('النتائج') ? 'completed'
                                 : bodyText.includes('قبول') ? 'accepted'
                                 : bodyText.includes('رفض')  ? 'rejected'
                                 : bodyText.includes('موعد') ? 'scheduled'
                                 : bodyText.includes('بدأ')  ? 'started'
                                 : bodyText.includes('إلغاء') ? 'cancelled' : 'normal';

                const icon  = iconMap[changeType] ?? '🔔';
                const color = priorityColors[priority] ?? priorityColors.normal;

                const toast = document.createElement('div');
                toast.className = `border shadow-2xl rounded-2xl p-4 flex gap-3 text-right pointer-events-auto
                                   transition-all duration-300 transform translate-y-3 opacity-0 hover:shadow-xl
                                   cursor-pointer ${color}`;
                toast.style.direction = 'rtl';
                toast.innerHTML = `
                    <div class="w-10 h-10 rounded-xl bg-white/80 flex items-center justify-center shrink-0 text-xl shadow-sm border border-gray-100">${icon}</div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-bold text-gray-900 truncate">${titleText}</h4>
                        <p class="text-[11px] text-gray-600 mt-0.5 leading-relaxed line-clamp-2">${bodyText}</p>
                        <p class="text-[10px] text-gray-400 mt-1">${notification.created_at_human ?? 'الآن'}</p>
                    </div>
                    <button type="button"
                        onclick="event.stopPropagation(); this.closest('[data-toast]').remove()"
                        class="text-gray-400 hover:text-gray-600 self-start shrink-0 cursor-pointer mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
                toast.setAttribute('data-toast', notification.id);

                document.getElementById('doctor-toast-container').appendChild(toast);

                // Animate in
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        toast.classList.remove('translate-y-3', 'opacity-0');
                    });
                });

                // Auto-dismiss after 7 seconds
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-3');
                    setTimeout(() => toast.remove(), 350);
                }, 7000);
            }

            // ── Process a batch of notifications from the server ───────
            function processNotifications(data) {
                if (data.unread_count !== undefined) {
                    updateBellBadge(data.unread_count);
                }
                if (Array.isArray(data.notifications)) {
                    data.notifications.forEach(n => {
                        if (!n.is_read) {
                            showToast(n);
                        }
                    });
                }
            }

            // ── SSE Connection ─────────────────────────────────────────
            let sseActive = false;
            let fallbackTimer = null;

            function startSSE() {
                if (!window.EventSource) {
                    startFallbackPolling();
                    return;
                }

                const es = new EventSource("<?php echo e(route('notifications.stream')); ?>");
                sseActive = true;

                es.addEventListener('connected', async () => {
                    // On first connect: seed shownToastIds so we don't re-toast old notifications
                    isFirstConnect = false;
                    clearFallbackPolling();
                    try {
                        const resp = await fetch("<?php echo e(route('notifications.sync')); ?>");
                        if (resp.ok) {
                            const data = await resp.json();
                            updateBellBadge(data.unread_count ?? 0);
                            if (Array.isArray(data.notifications)) {
                                data.notifications.forEach(n => shownToastIds.add(n.id));
                            }
                        }
                    } catch (_) {}
                });

                es.addEventListener('notification', (event) => {
                    try {
                        const data = JSON.parse(event.data);
                        processNotifications(data);
                    } catch (_) {}
                });

                es.onerror = () => {
                    // SSE dropped — reconnect in 3 seconds (browser also auto-reconnects)
                    sseActive = false;
                    es.close();
                    setTimeout(startSSE, 3000);
                };
            }

            // ── Fallback Polling (if SSE unavailable / blocked) ────────
            function startFallbackPolling() {
                if (fallbackTimer) { return; }
                fallbackPollingRound();
                fallbackTimer = setInterval(fallbackPollingRound, 30000);
            }

            function clearFallbackPolling() {
                if (fallbackTimer) {
                    clearInterval(fallbackTimer);
                    fallbackTimer = null;
                }
            }

            async function fallbackPollingRound() {
                try {
                    const resp = await fetch("<?php echo e(route('notifications.sync')); ?>");
                    if (!resp.ok) { return; }
                    const data = await resp.json();
                    processNotifications(data);
                } catch (_) {}
            }

            // ── Boot ───────────────────────────────────────────────────
            // Start SSE directly — skip initial sync fetch to avoid extra DB query on page load.
            // The SSE 'connected' handler seeds existing notification IDs to prevent re-toasting.
            startSSE();
        });
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/layouts/app.blade.php ENDPATH**/ ?>