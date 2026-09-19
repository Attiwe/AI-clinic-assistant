<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="مساعد العيادة الذكي — نظام إدارة العيادات بالذكاء الاصطناعي">
    <title><?php echo e($title ?? 'مساعد العيادة الذكي'); ?> — AI Clinic Assistant</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 font-sans text-gray-900 antialiased min-h-screen">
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
                    <?php if(staff_can('dashboard.view')): ?>
                        <a href="<?php echo e(route('dashboard')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" id="nav-dashboard">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>لوحة التحكم</span>
                        </a>
                    <?php endif; ?>
                    <?php if(staff_can('patients.view')): ?>
                        <a href="<?php echo e(route('patients.index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('patients.*') && !request()->routeIs('patients.import') ? 'active' : ''); ?>"
                            id="nav-patients">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>المرضى</span>
                        </a>
                    <?php endif; ?>
                    <?php if(staff_can('patients.create')): ?>
                        <a href="<?php echo e(route('patients.import')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('patients.import') ? 'active' : ''); ?>"
                            id="nav-import">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>استيراد المرضى</span>
                        </a>
                    <?php endif; ?>
                    <?php if(staff_can('appointments.view')): ?>
                        <a href="<?php echo e(route('appointments.index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('appointments.*') ? 'active' : ''); ?>"
                            id="nav-appointments">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>المواعيد</span>
                        </a>
                    <?php endif; ?>
                    <?php if(staff_can('follow_ups.view')): ?>
                        <a href="<?php echo e(route('follow-ups.index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('follow-ups.*') ? 'active' : ''); ?>"
                            id="nav-followups">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <span>المتابعات</span>
                            <?php
                                $unreadFollowupsCount = current_user()->unreadFollowupsCount();
                            ?>
                            <?php if($unreadFollowupsCount > 0): ?>
                                <span class="mr-auto bg-rose-500 text-white text-xs px-2.5 py-0.5 rounded-full font-bold"
                                    id="sidebar-followups-count">
                                    <?php echo e($unreadFollowupsCount); ?>

                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <?php if(staff_can('radiologies.view')): ?>
                        <a href="<?php echo e(route('radiologies.global-index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('radiologies.*') ? 'active' : ''); ?>"
                            id="nav-radiologies">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>الأشعة والتحاليل</span>
                        </a>
                    <?php endif; ?>

                    <?php if(is_doctor()): ?>
                        <a href="<?php echo e(route('branches.index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('branches.*') ? 'active' : ''); ?>" id="nav-branches">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>الفروع والعيادات</span>
                        </a>
                    <?php endif; ?>

                    <?php if(current_branch()?->specialty?->isPhysio()): ?>
                        <a href="<?php echo e(route('physio.sessions.global-index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('physio.sessions.global-index') || request()->routeIs('physio.sessions.show') || request()->routeIs('physio.sessions.edit') || request()->routeIs('physio.sessions.index') ? 'active' : ''); ?>"
                            id="nav-physio-sessions">
                            <span class="w-5 h-5 flex items-center justify-center text-lg">🏋️</span>
                            <span>جلسات العلاج الطبيعي</span>
                        </a>
                    <?php endif; ?>

                    <?php if(current_doctor()?->hasFeature('external_pharmacy_connection') || current_doctor()?->hasFeature('clinic_pharmacy') || current_doctor()?->hasFeature('sales')): ?>
                        <div x-data="{ open: <?php echo json_encode(request()->routeIs('settings.pharmacies.*') || request()->routeIs('clinic-medicines.*') || request()->routeIs('clinic-sales.*'), 15, 512) ?> ? true : (localStorage.getItem('sidebar_pharmacy_open') === 'true') }"
                            class="space-y-1">
                            
                            <button @click="open = !open; localStorage.setItem('sidebar_pharmacy_open', open)" type="button"
                                class="w-full flex items-center justify-between px-4 pt-3 pb-1.5 text-[11px] font-black text-gray-600 hover:text-gray-900 uppercase tracking-wider cursor-pointer select-none group focus:outline-none">
                                <span class="flex items-center gap-1">
                                    <span>صيدلية العيادة</span>
                                </span>
                                <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            
                            <div x-show="open" x-transition.duration.200ms class="space-y-1">
                                <?php if(staff_can('clinic_pharmacy.view') && current_doctor()?->hasFeature('external_pharmacy_connection')): ?>
                                    <a href="<?php echo e(route('settings.pharmacies.index')); ?>"
                                        class="sidebar-link <?php echo e(request()->routeIs('settings.pharmacies.*') ? 'active' : ''); ?>"
                                        id="nav-pharmacies">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                        <span>الصيدليات المرتبطة</span>
                                    </a>
                                <?php endif; ?>

                                <?php if(staff_can('clinic_pharmacy.view') && current_doctor()?->hasFeature('clinic_pharmacy')): ?>
                                    <a href="<?php echo e(route('clinic-medicines.index')); ?>"
                                        class="sidebar-link <?php echo e(request()->routeIs('clinic-medicines.*') ? 'active' : ''); ?>"
                                        id="nav-clinic-medicines">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                        <span>أدوية العيادة</span>
                                    </a>
                                <?php endif; ?>

                                <?php if(staff_can('sales.view') && current_doctor()?->hasFeature('sales')): ?>
                                    <a href="<?php echo e(route('clinic-sales.index')); ?>"
                                        class="sidebar-link <?php echo e(request()->routeIs('clinic-sales.*') ? 'active' : ''); ?>"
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

                    <?php if(staff_can('medical_requests.view') && current_doctor()?->hasFeature('service_providers')): ?>
                        <div x-data="{ open: <?php echo json_encode(request()->routeIs('settings.service-providers.*') || request()->routeIs('medical-requests.*'), 15, 512) ?> ? true : (localStorage.getItem('sidebar_sp_open') === 'true') }"
                            class="space-y-1">
                            
                            <button @click="open = !open; localStorage.setItem('sidebar_sp_open', open)" type="button"
                                class="w-full flex items-center justify-between px-4 pt-3 pb-1.5 text-[11px] font-black text-gray-600 hover:text-gray-900 uppercase tracking-wider cursor-pointer select-none group focus:outline-none">
                                <span class="flex items-center gap-1">
                                    <span>مراكز الفحوصات</span>
                                </span>
                                <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            
                            <div x-show="open" x-transition.duration.200ms class="space-y-1">
                                <a href="<?php echo e(route('medical-requests.create-global')); ?>"
                                    class="sidebar-link <?php echo e(request()->routeIs('medical-requests.create-global') ? 'active' : ''); ?>"
                                    id="nav-medical-requests-create">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>طلب فحص خارجي</span>
                                </a>

                                <a href="<?php echo e(route('medical-requests.global-index')); ?>"
                                    class="sidebar-link <?php echo e(request()->routeIs('medical-requests.global-index') || (request()->routeIs('medical-requests.show') && !request()->routeIs('medical-requests.create-global')) ? 'active' : ''); ?>"
                                    id="nav-medical-requests">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    <span>الطلبات المرسلة</span>
                                </a>

                                <a href="<?php echo e(route('settings.service-providers.index')); ?>"
                                    class="sidebar-link <?php echo e(request()->routeIs('settings.service-providers.*') ? 'active' : ''); ?>"
                                    id="nav-settings-service-providers">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>إدارة المراكز</span>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if(staff_can('accounting.view') || staff_can('expenses.view') || staff_can('cash_register.view')): ?>
                        <div x-data="{ open: <?php echo json_encode(request()->routeIs('accounting.*') || request()->routeIs('expenses.*') || request()->routeIs('cash-register.*'), 15, 512) ?> ? true : (localStorage.getItem('sidebar_accounting_open') === 'true') }"
                            class="space-y-1">
                            
                            <button @click="open = !open; localStorage.setItem('sidebar_accounting_open', open)"
                                type="button"
                                class="w-full flex items-center justify-between px-4 pt-3 pb-1.5 text-[11px] font-black text-gray-600 hover:text-gray-900 uppercase tracking-wider cursor-pointer select-none group focus:outline-none">
                                <span class="flex items-center gap-1">
                                    <span>الحسابات</span>
                                </span>
                                <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            
                            <div x-show="open" x-transition.duration.200ms class="space-y-1">
                                <?php if(staff_can('accounting.view')): ?>
                                    <a href="<?php echo e(route('accounting.dashboard')); ?>"
                                        class="sidebar-link <?php echo e(request()->routeIs('accounting.*') ? 'active' : ''); ?>"
                                        id="nav-accounting">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>لوحة الحسابات</span>
                                    </a>
                                <?php endif; ?>
                                <?php if(staff_can('expenses.view')): ?>
                                    <a href="<?php echo e(route('expenses.index')); ?>"
                                        class="sidebar-link <?php echo e(request()->routeIs('expenses.*') ? 'active' : ''); ?>"
                                        id="nav-expenses">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <span>المصروفات</span>
                                    </a>
                                <?php endif; ?>
                                <?php if(staff_can('cash_register.view')): ?>
                                    <a href="<?php echo e(route('cash-register.today')); ?>"
                                        class="sidebar-link <?php echo e(request()->routeIs('cash-register.*') ? 'active' : ''); ?>"
                                        id="nav-cash-register">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                        <span>الخزينة</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if(is_doctor()): ?>
                        <div x-data="{ open: <?php echo json_encode(request()->routeIs('settings.edit') || request()->routeIs('settings.password.edit') || request()->routeIs('settings.pharmacies.*') || request()->routeIs('subscription.*') || request()->routeIs('staff.*'), 15, 512) ?> ? true : (localStorage.getItem('sidebar_settings_open') === 'true') }"
                            class="space-y-1">
                            
                            <button @click="open = !open; localStorage.setItem('sidebar_settings_open', open)" type="button"
                                class="w-full flex items-center justify-between px-4 pt-3 pb-1.5 text-[11px] font-black text-gray-600 hover:text-gray-900 uppercase tracking-wider cursor-pointer select-none group focus:outline-none">
                                <span class="flex items-center gap-1">
                                    <span>الإعدادات</span>
                                </span>
                                <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            
                            <div x-show="open" x-transition.duration.200ms class="space-y-1">
                                <a href="<?php echo e(route('settings.edit')); ?>"
                                    class="sidebar-link <?php echo e(request()->routeIs('settings.edit') ? 'active' : ''); ?>"
                                    id="nav-settings">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>إعدادات العيادة</span>
                                </a>

                                <a href="<?php echo e(route('staff.index')); ?>"
                                    class="sidebar-link <?php echo e(request()->routeIs('staff.*') ? 'active' : ''); ?>" id="nav-staff">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>إدارة الموظفين</span>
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

                                <?php if(is_doctor()): ?>
                                    <a href="<?php echo e(route('subscription.index')); ?>"
                                        class="sidebar-link <?php echo e(request()->routeIs('subscription.*') ? 'active' : ''); ?>"
                                        id="nav-subscription">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                        <span>الاشتراكات</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </nav>

                
                <?php if(is_doctor() && current_doctor() && current_doctor()->isOnTrial()): ?>
                    <div class="px-4 py-3 border-t border-gray-100">
                        <div class="bg-amber-50 rounded-lg p-3 text-center">
                            <p class="text-xs text-amber-600 font-medium">فترة تجريبية</p>
                            <p class="text-lg font-bold text-amber-700"><?php echo e(current_doctor()->trialDaysRemaining()); ?> يوم</p>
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
                        <h2 class="text-sm sm:text-lg font-semibold text-gray-800 truncate max-w-[120px] sm:max-w-none"
                            title="<?php echo e(strip_tags($header ?? 'لوحة التحكم')); ?>"><?php echo e($header ?? 'لوحة التحكم'); ?></h2>
                    </div>
                    <div class="flex items-center gap-1.5 sm:gap-3">
                        
                        <?php if(is_doctor()): ?>
                            <div class="relative" id="notification-bell">
                                <a href="<?php echo e(route('notifications.index')); ?>"
                                    class="p-2 rounded-lg hover:bg-gray-100 relative inline-flex items-center"
                                    id="notifications-btn">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    <?php if(current_doctor() && current_doctor()->unreadNotificationsCount() > 0): ?>
                                        <span
                                            class="absolute -top-0.5 -left-0.5 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold"><?php echo e(current_doctor()->unreadNotificationsCount()); ?></span>
                                    <?php endif; ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        
                        <?php if(is_doctor()): ?>
                            <?php
                                $allBranches = current_doctor() ? current_doctor()->branches()->where('is_active', true)->orderByDesc('is_default')->orderBy('name')->get() : collect();
                                $activeBranch = current_branch();
                            ?>
                            <?php if($allBranches->count() > 0): ?>
                                <div class="relative" x-data="{ open: false }" id="branch-switcher">
                                    <button @click="open = !open" @click.outside="open = false"
                                        class="flex items-center gap-1.5 sm:gap-2 px-2 py-1.5 sm:px-3 sm:py-2 rounded-xl border border-gray-200 hover:border-blue-300 hover:bg-blue-50/50 transition-all group"
                                        id="branch-switcher-btn">
                                        
                                        <?php if($activeBranch && $activeBranch->logo): ?>
                                            <img src="<?php echo e(asset('storage/' . $activeBranch->logo)); ?>" alt="<?php echo e($activeBranch->name); ?>"
                                                class="w-6 h-6 rounded-lg object-cover">
                                        <?php else: ?>
                                            <div
                                                class="w-6 h-6 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                        <span
                                            class="text-sm font-semibold text-gray-700 max-w-[120px] truncate hidden sm:block">
                                            <?php echo e($activeBranch ? $activeBranch->name : 'اختر الفرع'); ?>

                                        </span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform"
                                            :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    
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
                                            <?php $__currentLoopData = $allBranches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branchItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <form method="POST" action="<?php echo e(route('branches.switch', $branchItem)); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit"
                                                        class="w-full flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 transition-colors text-right <?php echo e($activeBranch && $activeBranch->id === $branchItem->id ? 'bg-blue-50' : ''); ?>"
                                                        id="switch-to-branch-<?php echo e($branchItem->id); ?>">
                                                        <?php if($branchItem->logo): ?>
                                                            <img src="<?php echo e(asset('storage/' . $branchItem->logo)); ?>"
                                                                class="w-8 h-8 rounded-lg object-cover shrink-0">
                                                        <?php else: ?>
                                                            <div
                                                                class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center shrink-0">
                                                                <span
                                                                    class="text-white text-xs font-bold"><?php echo e(mb_substr($branchItem->name, 0, 1)); ?></span>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="flex-1 min-w-0 text-right">
                                                            <p class="text-sm font-semibold text-gray-800 truncate">
                                                                <?php echo e($branchItem->name); ?>

                                                            </p>
                                                            <?php if($branchItem->specialty): ?>
                                                                <p class="text-xs text-gray-400 truncate">
                                                                    <?php echo e($branchItem->specialty->icon()); ?>

                                                                    <?php echo e($branchItem->specialty->label()); ?>

                                                                </p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php if($activeBranch && $activeBranch->id === $branchItem->id): ?>
                                                            <svg class="w-4 h-4 text-blue-500 shrink-0" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        <?php endif; ?>
                                                        <?php if($branchItem->is_default): ?>
                                                            <span
                                                                class="text-[10px] px-1.5 py-0.5 bg-amber-100 text-amber-700 rounded-full font-bold shrink-0">افتراضي</span>
                                                        <?php endif; ?>
                                                    </button>
                                                </form>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>

                                        <div class="border-t border-gray-50 px-4 py-3">
                                            <a href="<?php echo e(route('branches.index')); ?>"
                                                class="flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-semibold"
                                                id="manage-branches-link">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31c(2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                إدارة الفروع
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if($activeBranch = current_branch()): ?>
                                <div
                                    class="px-3 py-2 bg-slate-50 border border-slate-200/50 rounded-xl text-xs font-bold text-gray-700 flex items-center gap-1.5 shadow-2xs">
                                    🏢 <?php echo e($activeBranch->name); ?>

                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        
                        <div class="flex items-center gap-1.5 sm:gap-2.5">
                            <div
                                class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100/85 flex items-center justify-center shrink-0 shadow-2xs">
                                <span
                                    class="text-xs sm:text-sm font-black text-blue-600"><?php echo e(mb_substr(current_user()?->name ?? '', 0, 1)); ?></span>
                            </div>
                            <div class="hidden sm:flex flex-col text-right">
                                <span
                                    class="text-xs font-bold text-gray-800 leading-tight"><?php echo e(current_user()?->name); ?></span>
                                <?php if(is_staff()): ?>
                                    <span
                                        class="text-[9px] font-bold text-purple-600 mt-0.5 flex items-center gap-1 bg-purple-50/50 px-1.5 py-0.5 rounded-md border border-purple-100/30">
                                        <span>💼</span>
                                        <span><?php echo e(current_user()?->job_title ?? 'موظف'); ?></span>
                                    </span>
                                <?php elseif(current_user() && method_exists(current_user(), 'specialtyType') && current_user()->specialtyType()): ?>
                                    <span
                                        class="text-[9px] font-bold text-blue-600 mt-0.5 flex items-center gap-1 bg-blue-50/50 px-1.5 py-0.5 rounded-md border border-blue-100/30">
                                        <span><?php echo e(current_user()->specialtyType()->icon()); ?></span>
                                        <span><?php echo e(current_user()->specialtyType()->label()); ?></span>
                                    </span>
                                <?php elseif(current_user() && isset(current_user()->specialty)): ?>
                                    <span
                                        class="text-[9px] font-bold text-blue-600 mt-0.5 flex items-center gap-1 bg-blue-50/50 px-1.5 py-0.5 rounded-md border border-blue-100/30">
                                        <span><?php echo e(current_user()->specialty); ?></span>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <form method="POST" action="<?php echo e(is_staff() ? route('staff.logout') : route('logout')); ?>">
                            <?php echo csrf_field(); ?>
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

            
            <div class="px-4 lg:px-8">
                <?php if(session('success')): ?>
                    <div class="alert alert-success mt-4 animate-fadeIn" id="flash-success">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span><?php echo e(session('success')); ?></span>
                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="alert alert-error mt-4 animate-fadeIn" id="flash-error">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <span><?php echo e(session('error')); ?></span>
                    </div>
                <?php endif; ?>
                <?php if(session('warning')): ?>
                    <div class="alert alert-warning mt-4 animate-fadeIn" id="flash-warning">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <span><?php echo e(session('warning')); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            
            <main class="flex-1 p-4 lg:p-8">
                <?php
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
                    <?php echo e($breadcrumbs); ?>

                <?php elseif(!empty($breadcrumbsArray)): ?>
                    <nav class="flex items-center flex-wrap gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-semibold text-gray-500 mb-4 bg-white/60 backdrop-blur-xs py-2 px-3 sm:px-4 rounded-xl border border-gray-100/50 shadow-2xs max-w-full overflow-x-auto whitespace-nowrap scrollbar-none"
                        aria-label="Breadcrumb">
                        <ol
                            class="inline-flex items-center space-x-1 space-x-reverse md:space-x-2 md:space-x-reverse w-full">
                            <?php $__currentLoopData = $breadcrumbsArray; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="inline-flex items-center">
                                    <?php if($index > 0): ?>
                                        <svg class="w-3 h-3 text-gray-400 ml-1.5 mr-0.5 sm:ml-2 sm:mr-1 shrink-0 transform scale-x-[-1]"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    <?php endif; ?>

                                    <?php if($item['url'] && $index < count($breadcrumbsArray) - 1): ?>
                                        <a href="<?php echo e($item['url']); ?>"
                                            class="inline-flex items-center text-gray-500 hover:text-blue-600 transition-colors duration-200">
                                            <?php if($index === 0): ?>
                                                <span class="ml-1 text-xs sm:text-sm">🏠</span>
                                            <?php endif; ?>
                                            <span><?php echo e($item['label']); ?></span>
                                        </a>
                                    <?php else: ?>
                                        <span
                                            class="inline-flex items-center text-gray-850 font-bold truncate max-w-[150px] sm:max-w-none">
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
    <?php if (isset($component)) { $__componentOriginal7db2afc348f39d3d92fbf7ae4049a02d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7db2afc348f39d3d92fbf7ae4049a02d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.extend-followup-modal','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('extend-followup-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7db2afc348f39d3d92fbf7ae4049a02d)): ?>
<?php $attributes = $__attributesOriginal7db2afc348f39d3d92fbf7ae4049a02d; ?>
<?php unset($__attributesOriginal7db2afc348f39d3d92fbf7ae4049a02d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7db2afc348f39d3d92fbf7ae4049a02d)): ?>
<?php $component = $__componentOriginal7db2afc348f39d3d92fbf7ae4049a02d; ?>
<?php unset($__componentOriginal7db2afc348f39d3d92fbf7ae4049a02d); ?>
<?php endif; ?>



    <!-- Realtime Float Alert Container for Doctor -->
    <div id="doctor-toast-container" class="fixed top-5 left-5 z-50 space-y-3 max-w-sm w-full pointer-events-none">
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let knownNotificationIds = new Set();
            let isFirstLoad = true;

            async function syncDoctorNotifications() {
                try {
                    const response = await fetch("<?php echo e(route('notifications.sync')); ?>");
                    if (!response.ok) return;
                    const data = await response.json();

                    // Update bell count badge
                    const badge = document.querySelector('#notification-bell span');
                    const bellBtn = document.getElementById('notifications-btn');
                    if (data.unread_count > 0) {
                        if (badge) {
                            badge.innerText = data.unread_count;
                            badge.style.display = 'flex';
                        } else if (bellBtn) {
                            const span = document.createElement('span');
                            span.className = 'absolute -top-0.5 -left-0.5 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold';
                            span.innerText = data.unread_count;
                            bellBtn.appendChild(span);
                        }
                    } else if (badge) {
                        badge.remove();
                    }

                    // Update sidebar followups count badge
                    const followupsBadge = document.getElementById('sidebar-followups-count');
                    const followupsLink = document.getElementById('nav-followups');
                    if (data.unread_followups_count !== undefined) {
                        if (data.unread_followups_count > 0) {
                            if (followupsBadge) {
                                followupsBadge.innerText = data.unread_followups_count;
                                followupsBadge.style.display = 'inline-flex';
                            } else if (followupsLink) {
                                const span = document.createElement('span');
                                span.id = 'sidebar-followups-count';
                                span.className = 'mr-auto bg-rose-500 text-white text-xs px-2.5 py-0.5 rounded-full font-bold';
                                span.innerText = data.unread_followups_count;
                                followupsLink.appendChild(span);
                            }
                        } else if (followupsBadge) {
                            followupsBadge.remove();
                        }
                    }

                    // Process notifications
                    if (data.notifications && data.notifications.length > 0) {
                        data.notifications.forEach(n => {
                            if (!knownNotificationIds.has(n.id)) {
                                knownNotificationIds.add(n.id);

                                // Show toast alert if not first load and notification is unread
                                if (!isFirstLoad && !n.is_read) {
                                    // Play sound
                                    try {
                                        const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-120.wav');
                                        audio.play();
                                    } catch (e) { }

                                    // Create toast element
                                    const toast = document.createElement('div');
                                    toast.className = 'bg-white border border-gray-150 shadow-xl rounded-2xl p-4 flex gap-3 text-right pointer-events-auto transition-all duration-300 transform translate-y-2 opacity-0 hover:shadow-2xl';
                                    toast.style.direction = 'rtl';

                                    toast.innerHTML = `
                                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 text-lg">🔔</div>
                                        <div class="flex-1">
                                            <h4 class="text-xs font-bold text-gray-900">${n.title}</h4>
                                            <p class="text-[11px] text-gray-600 mt-1">${n.body}</p>
                                        </div>
                                        <button type="button" onclick="this.closest('.transition-all').remove()" class="text-gray-400 hover:text-gray-600 self-start shrink-0 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    `;

                                    document.getElementById('doctor-toast-container').appendChild(toast);

                                    // Animate in
                                    setTimeout(() => {
                                        toast.classList.remove('translate-y-2', 'opacity-0');
                                    }, 50);

                                    // Auto-dismiss after 6 seconds
                                    setTimeout(() => {
                                        toast.classList.add('opacity-0', 'translate-y-2');
                                        setTimeout(() => toast.remove(), 300);
                                    }, 6000);
                                }
                            }
                        });
                    }
                    isFirstLoad = false;
                } catch (e) {
                    console.error("Doctor notifications sync error:", e);
                }
            }

            // Start polling every 5 seconds
            setInterval(syncDoctorNotifications, 5000);
            // Run initial check
            syncDoctorNotifications();
        });
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/layouts/app.blade.php ENDPATH**/ ?>