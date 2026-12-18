<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'لوحة المركز' }} — مساعد العيادة الذكي</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased min-h-screen">
    @php
        $provider = auth('service_provider')->user();
    @endphp
    <div class="flex min-h-screen" id="app-layout" x-data="{ sidebarOpen: false }">
        {{-- Sidebar --}}
        <aside id="sidebar" :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full'" class="fixed inset-y-0 right-0 z-30 w-64 bg-white border-l border-slate-200 transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-auto">
            <div class="flex flex-col h-full">
                {{-- Logo --}}
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col gap-3">
                    <a href="{{ route('service-provider.dashboard') }}" class="flex items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Clinova" class="h-8 w-auto max-w-[140px] object-contain">
                    </a>
                    <div class="flex items-center gap-2.5 pt-2 border-t border-slate-100/80">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <x-icon :name="$provider?->providerType?->icon ?? 'hospital'" class="w-4 h-4" />
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-xs font-bold text-slate-900 truncate">{{ $provider?->name ?? 'بوابة الخدمات' }}</h1>
                            <p class="text-[10px] text-slate-400 font-medium truncate">{{ $provider?->providerType?->name ?? 'مركز طبي' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Navigation --}}
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    <a href="{{ route('service-provider.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('service-provider.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <x-icon name="chart-line" class="w-5 h-5 {{ request()->routeIs('service-provider.dashboard') ? 'text-indigo-600' : 'text-slate-400' }}" />
                        <span>الرئيسية</span>
                    </a>
                    <a href="{{ route('service-provider.requests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('service-provider.requests.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <x-icon name="file-medical" class="w-5 h-5 {{ request()->routeIs('service-provider.requests.*') ? 'text-indigo-600' : 'text-slate-400' }}" />
                        <span>الطلبات الواردة</span>
                    </a>
                    <a href="{{ route('service-provider.notifications.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('service-provider.notifications.index') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <x-icon name="bell" class="w-5 h-5 {{ request()->routeIs('service-provider.notifications.index') ? 'text-indigo-600' : 'text-slate-400' }}" />
                        <span>التنبيهات</span>
                        @if($provider && $provider->unreadNotificationsCount() > 0)
                            <span class="mr-auto bg-indigo-600 text-white text-xs px-2.5 py-0.5 rounded-full font-bold" id="sidebar-notifications-count">{{ $provider->unreadNotificationsCount() }}</span>
                        @endif
                    </a>
                    <a href="{{ route('service-provider.profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('service-provider.profile.edit') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <x-icon name="user-gear" class="w-5 h-5 {{ request()->routeIs('service-provider.profile.edit') ? 'text-indigo-600' : 'text-slate-400' }}" />
                        <span>الملف الشخصي</span>
                    </a>
                    <a href="{{ route('service-provider.settings.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('service-provider.settings.edit') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <x-icon name="sliders" class="w-5 h-5 {{ request()->routeIs('service-provider.settings.edit') ? 'text-indigo-600' : 'text-slate-400' }}" />
                        <span>الإعدادات</span>
                    </a>
                </nav>
            </div>
        </aside>

        {{-- Overlay for mobile sidebar --}}
        <div id="sidebar-overlay" x-show="sidebarOpen" x-transition x-cloak class="fixed inset-0 bg-slate-900/40 z-20 lg:hidden" @click="sidebarOpen = false"></div>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="sticky top-0 z-10 bg-white/80 backdrop-blur-md border-b border-slate-200/80">
                <div class="flex items-center justify-between px-4 lg:px-8 py-3">
                    <div class="flex items-center gap-1.5 sm:gap-3">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl hover:bg-slate-100 text-slate-500 hover:text-slate-900" id="menu-toggle">
                            <x-icon name="bars" class="w-5 h-5" />
                        </button>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800 truncate max-w-[150px] sm:max-w-none" title="{{ strip_tags($header ?? 'لوحة التحكم') }}">{{ $header ?? 'لوحة التحكم' }}</h2>
                    </div>
                    <div class="flex items-center gap-1.5 sm:gap-4">
                        {{-- Notifications Bell --}}
                        <div class="relative" id="provider-notification-bell">
                            <a href="{{ route('service-provider.notifications.index') }}" class="p-2 rounded-xl hover:bg-slate-100 relative inline-flex items-center text-slate-500 hover:text-slate-900 transition-colors" id="provider-notifications-btn">
                                <x-icon name="bell" class="w-5 h-5" />
                                @if($provider && $provider->unreadNotificationsCount() > 0)
                                    <span class="absolute -top-0.5 -left-0.5 w-4.5 h-4.5 bg-indigo-600 text-white text-[10px] rounded-full flex items-center justify-center font-bold" id="bell-notifications-count">{{ $provider->unreadNotificationsCount() }}</span>
                                @endif
                            </a>
                        </div>

                        {{-- Provider Name --}}
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center">
                                <span class="text-sm font-bold text-indigo-600">{{ mb_substr($provider->name ?? 'م', 0, 1) }}</span>
                            </div>
                            <span class="text-sm font-medium text-slate-700 hidden sm:block">{{ $provider->name ?? 'مركز طبي' }}</span>
                        </div>
                        
                        {{-- Logout --}}
                        <form method="POST" action="{{ route('service-provider.logout') }}">
                            @csrf
                            <button type="submit" class="p-2 rounded-xl hover:bg-red-50 text-slate-400 hover:text-red-500 transition-colors" id="logout-btn" title="تسجيل الخروج">
                                <x-icon name="logout" class="w-5 h-5" />
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Flash Messages --}}
            <div class="px-4 lg:px-8">
                @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 text-emerald-700 p-4 rounded-xl mt-4 border border-emerald-100 animate-fadeIn" id="flash-success">
                    <x-icon name="circle-check" class="w-5 h-5 shrink-0 text-emerald-600" />
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
                @endif
                @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 text-red-700 p-4 rounded-xl mt-4 border border-red-100 animate-fadeIn" id="flash-error">
                    <x-icon name="warning" class="w-5 h-5 shrink-0 text-red-600" />
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
                @endif
            </div>

            {{-- Page Content --}}
            <main class="flex-1 p-4 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
    // Auto-dismiss flash messages
    setTimeout(() => {
        document.querySelectorAll('[id^="flash-"]').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 5000);
    </script>

    <!-- Realtime Toast Container for Service Provider -->
    <div id="sp-toast-container" class="fixed top-5 left-5 z-50 space-y-3 max-w-sm w-full pointer-events-none">
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.__spNotificationsSyncInitialized) {
                return;
            }
            window.__spNotificationsSyncInitialized = true;

            const SYNC_INTERVAL_MS = 20000;
            let knownNotificationIds = new Set();
            let isFirstLoad = true;
            let isSyncing = false;

            async function syncProviderNotifications() {
                if (isSyncing || document.hidden) {
                    return;
                }
                isSyncing = true;

                try {
                    const response = await fetch("{{ route('service-provider.notifications.sync') }}");
                    if (!response.ok) return;
                    const data = await response.json();

                    // Update bell count badge in header
                    const bellBadge = document.getElementById('bell-notifications-count');
                    const bellBtn = document.getElementById('provider-notifications-btn');
                    if (data.unread_count > 0) {
                        if (bellBadge) {
                            bellBadge.innerText = data.unread_count;
                            bellBadge.style.display = 'flex';
                        } else if (bellBtn) {
                            const span = document.createElement('span');
                            span.id = 'bell-notifications-count';
                            span.className = 'absolute -top-0.5 -left-0.5 w-4.5 h-4.5 bg-indigo-600 text-white text-[10px] rounded-full flex items-center justify-center font-bold';
                            span.innerText = data.unread_count;
                            bellBtn.appendChild(span);
                        }
                    } else if (bellBadge) {
                        bellBadge.remove();
                    }

                    // Update sidebar notifications count
                    const sidebarBadge = document.getElementById('sidebar-notifications-count');
                    const sidebarLink = document.querySelector('a[href*="notifications"]');
                    if (data.unread_count > 0) {
                        if (sidebarBadge) {
                            sidebarBadge.innerText = data.unread_count;
                            sidebarBadge.style.display = 'inline-flex';
                        } else if (sidebarLink) {
                            const existing = sidebarLink.querySelector('#sidebar-notifications-count');
                            if (!existing) {
                                const span = document.createElement('span');
                                span.id = 'sidebar-notifications-count';
                                span.className = 'mr-auto bg-indigo-600 text-white text-xs px-2.5 py-0.5 rounded-full font-bold';
                                span.innerText = data.unread_count;
                                sidebarLink.appendChild(span);
                            }
                        }
                    } else if (sidebarBadge) {
                        sidebarBadge.remove();
                    }

                    // Process notifications and show toasts for new ones
                    if (data.notifications && data.notifications.length > 0) {
                        data.notifications.forEach(n => {
                            if (!knownNotificationIds.has(n.id)) {
                                knownNotificationIds.add(n.id);

                                // Show toast alert if not first load and notification is unread
                                if (!isFirstLoad && !n.is_read) {
                                    // Play notification sound
                                    try {
                                        const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-120.wav');
                                        audio.volume = 0.5;
                                        audio.play();
                                    } catch (e) { }

                                    // Create toast element
                                    const toast = document.createElement('div');
                                    toast.className = 'bg-white border border-indigo-100 shadow-xl rounded-2xl p-4 flex gap-3 text-right pointer-events-auto transition-all duration-300 transform translate-y-2 opacity-0 hover:shadow-2xl';
                                    toast.style.direction = 'rtl';

                                    const requestLink = (n.data && n.data.request_id)
                                        ? `/service-provider/requests/${n.data.request_id}`
                                        : '{{ route("service-provider.notifications.index") }}';

                                    toast.innerHTML = `
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 text-lg">🔔</div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-xs font-bold text-gray-900">${n.title}</h4>
                                            <p class="text-[11px] text-gray-600 mt-1 truncate">${n.body}</p>
                                            <a href="${requestLink}" class="inline-block mt-2 text-[10px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline">عرض التفاصيل ←</a>
                                        </div>
                                        <button type="button" onclick="this.closest('.transition-all').remove()" class="text-gray-400 hover:text-gray-600 self-start shrink-0 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    `;

                                    document.getElementById('sp-toast-container').appendChild(toast);

                                    // Animate in
                                    setTimeout(() => {
                                        toast.classList.remove('translate-y-2', 'opacity-0');
                                    }, 50);

                                    // Auto-dismiss after 8 seconds
                                    setTimeout(() => {
                                        toast.classList.add('opacity-0', 'translate-y-2');
                                        setTimeout(() => toast.remove(), 300);
                                    }, 8000);
                                }
                            }
                        });
                    }
                    isFirstLoad = false;
                } catch (e) {
                    console.error("SP notifications sync error:", e);
                } finally {
                    isSyncing = false;
                }
            }

            function stopProviderNotificationsPolling() {
                if (window.__spNotificationsSyncTimer) {
                    clearInterval(window.__spNotificationsSyncTimer);
                    window.__spNotificationsSyncTimer = null;
                }
            }

            function startProviderNotificationsPolling() {
                stopProviderNotificationsPolling();
                if (document.hidden) {
                    return;
                }
                window.__spNotificationsSyncTimer = setInterval(syncProviderNotifications, SYNC_INTERVAL_MS);
            }

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopProviderNotificationsPolling();
                } else {
                    syncProviderNotifications();
                    startProviderNotificationsPolling();
                }
            });

            window.addEventListener('beforeunload', stopProviderNotificationsPolling);

            if (!document.hidden) {
                syncProviderNotifications();
                startProviderNotificationsPolling();
            }
        });
    </script>
</body>
</html>

