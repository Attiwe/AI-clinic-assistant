<x-service-provider-layout>
    <x-slot name="header">الرئيسية — لوحة تحكم مقدم الخدمة</x-slot>

    <div class="space-y-6">
        
        {{-- Overview Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs flex items-center gap-4 transition-all duration-300 hover:shadow-md">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                    <x-icon name="folder-open" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">إجمالي الطلبات</p>
                    <p class="text-2xl font-bold text-slate-900 mt-0.5" id="stat-total">
                        {{ $totalRequests }}
                    </p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs flex items-center gap-4 transition-all duration-300 hover:shadow-md">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                    <x-icon name="clock" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">جديد وارد</p>
                    <p class="text-2xl font-bold text-slate-900 mt-0.5" id="stat-pending">
                        {{ $pendingCount }}
                    </p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs flex items-center gap-4 transition-all duration-300 hover:shadow-md">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 font-bold">
                    <x-icon name="refresh" class="w-6 h-6 animate-spin" />
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">قيد المعالجة</p>
                    <p class="text-2xl font-bold text-slate-900 mt-0.5" id="stat-in-progress">
                        {{ $inProgressCount }}
                    </p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs flex items-center gap-4 transition-all duration-300 hover:shadow-md">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                    <x-icon name="circle-check" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium font-bold">مكتملة</p>
                    <p class="text-2xl font-bold text-slate-900 mt-0.5" id="stat-completed">
                        {{ $completedCount }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Recent Incoming Requests --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                    <x-icon name="clipboard-list" class="w-4 h-4 text-indigo-600" />
                    الطلبات الواردة حديثاً
                </h3>
                <a href="{{ route('service-provider.requests.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">عرض كل الطلبات ←</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-6 text-center">الرقم</th>
                            <th class="py-4 px-6">المريض</th>
                            <th class="py-4 px-6">الفحص / الطلب</th>
                            <th class="py-4 px-6">الطبيب المرسل</th>
                            <th class="py-4 px-6 text-center">الأولوية</th>
                            <th class="py-4 px-6 text-center">الحالة</th>
                            <th class="py-4 px-6 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm" id="dashboard-requests-list">
                        @forelse($recentRequests as $request)
                            <tr class="hover:bg-slate-50/20 transition-colors">
                                <td class="py-4 px-6 font-bold text-slate-800 text-center">#{{ $request->id }}</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900">{{ $request->patient?->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono mt-0.5" dir="ltr">{{ $request->patient?->phone }}</div>
                                </td>
                                <td class="py-4 px-6 font-bold text-indigo-950">
                                    {{ $request->title }}
                                    @if($request->body_part)
                                        <span class="text-xs text-slate-400 font-normal">({{ $request->body_part }})</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 font-medium text-slate-700">د. {{ $request->doctor?->name }}</td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $request->priority->badgeClass() }}">
                                        {{ $request->priority->label() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-{{ $request->status->color() }}-50 text-{{ $request->status->color() }}-700 border border-{{ $request->status->color() }}-100">
                                        <span>{{ $request->status->icon() }}</span>
                                        <span>{{ $request->status->label() }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <a href="{{ route('service-provider.requests.show', $request) }}" class="inline-flex px-4 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 font-bold text-xs transition-all shadow-2xs" id="view-request-{{ $request->id }}">
                                        فتح الطلب
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 shadow-inner text-indigo-600">
                                            <x-icon name="folder-open" class="w-8 h-8" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-700 text-sm">لا توجد طلبات مستلمة بعد</p>
                                            <p class="text-xs text-slate-400 mt-1">بمجرد قيام الطبيب بإرسال فحص لمركزك سيظهر هنا فوراً.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Realtime Banner Notification Alert --}}
    <div id="realtime-alert" class="fixed bottom-6 left-6 max-w-sm w-full bg-white border border-indigo-100 shadow-2xl rounded-2xl p-4 hidden animate-slideUp z-50">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <x-icon name="bell" class="w-5 h-5 animate-bounce" />
            </div>
            <div class="flex-1 min-w-0">
                <h4 class="text-sm font-bold text-slate-800">طلب فحص طبي جديد!</h4>
                <p class="text-xs text-slate-500 mt-0.5" id="realtime-alert-msg">تم استلام طلب فحص جديد للتو.</p>
                <div class="mt-2.5 flex items-center gap-2">
                    <a href="{{ route('service-provider.requests.index') }}" class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1 px-3 rounded-lg text-[10px] shadow-2xs">عرض الطلبات</a>
                    <button onclick="document.getElementById('realtime-alert').classList.add('hidden')" class="btn btn-secondary py-1 px-2.5 rounded-lg text-[10px]">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Realtime Notification & Polling Script --}}
    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script>
        const providerId = {{ auth('service_provider')->id() }};
        let knownRequestIds = new Set();

        // Populate already rendered rows in Set
        document.querySelectorAll('[id^="view-request-"]').forEach(el => {
            const id = el.id.replace('view-request-', '');
            knownRequestIds.add(parseInt(id));
        });

        // Function to handle new medical request event/poll data
        function handleNewRequest(req, isRealtime = true) {
            if (knownRequestIds.has(parseInt(req.id))) {
                return;
            }
            knownRequestIds.add(parseInt(req.id));

            if (isRealtime) {
                // Play notification sound
                try {
                    const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-120.wav');
                    audio.play();
                } catch(e) {}

                // Show banner alert
                const alertEl = document.getElementById('realtime-alert');
                const msgEl = document.getElementById('realtime-alert-msg');
                if (alertEl && msgEl) {
                    msgEl.innerText = `طلب جديد من د. ${req.doctor_name} للمريض ${req.patient_name}`;
                    alertEl.classList.remove('hidden');
                }
            }

            // Remove empty row if exists
            const tbody = document.getElementById('dashboard-requests-list');
            if (tbody) {
                const emptyRow = tbody.querySelector('tr td[colspan]');
                if (emptyRow) {
                    emptyRow.parentElement.remove();
                }

                // Add row to top of table
                const row = document.createElement('tr');
                row.className = 'hover:bg-slate-50/20 transition-colors animate-fadeIn';
                
                row.innerHTML = `
                    <td class="py-4 px-6 font-bold text-slate-800 text-center">#${req.id}</td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-slate-900">${req.patient_name}</div>
                        <div class="text-xs text-slate-400 font-mono mt-0.5" dir="ltr">${req.patient_phone || ''}</div>
                    </td>
                    <td class="py-4 px-6 font-bold text-indigo-950">
                        ${req.title}
                    </td>
                    <td class="py-4 px-6 font-medium text-slate-700">د. ${req.doctor_name}</td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700">
                            ${req.priority === 'urgent' ? 'عاجل' : (req.priority === 'emergency' ? 'طوارئ' : 'عادي')}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                            <span>⏳</span>
                            <span>بانتظار الاستلام</span>
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <a href="/service-provider/requests/${req.id}" class="inline-flex px-4 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 font-bold text-xs transition-all shadow-2xs" id="view-request-${req.id}">
                            فتح الطلب
                        </a>
                    </td>
                `;

                tbody.insertBefore(row, tbody.firstChild);
            }
        }

        // Dashboard background sync/polling function (stats only — bell badge is handled by layout)
        const DASHBOARD_SYNC_INTERVAL_MS = 15000;
        let isDashboardSyncing = false;

        async function syncDashboard() {
            if (isDashboardSyncing || document.hidden) {
                return;
            }
            isDashboardSyncing = true;

            try {
                const response = await fetch("{{ route('service-provider.requests.sync') }}");
                if (!response.ok) return;
                const data = await response.json();

                // Update stats counts
                const statPending = document.getElementById('stat-pending');
                if (statPending) statPending.innerText = data.pending_requests;
            } catch (e) {
                console.error("Dashboard sync error:", e);
            } finally {
                isDashboardSyncing = false;
            }
        }

        function stopDashboardPolling() {
            if (window.__spDashboardSyncTimer) {
                clearInterval(window.__spDashboardSyncTimer);
                window.__spDashboardSyncTimer = null;
            }
        }

        function startDashboardPolling() {
            stopDashboardPolling();
            if (document.hidden) {
                return;
            }
            window.__spDashboardSyncTimer = setInterval(syncDashboard, DASHBOARD_SYNC_INTERVAL_MS);
        }

        if (!window.__spDashboardSyncListenersBound) {
            window.__spDashboardSyncListenersBound = true;

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopDashboardPolling();
                } else {
                    syncDashboard();
                    startDashboardPolling();
                }
            });

            window.addEventListener('beforeunload', stopDashboardPolling);
        }

        if (!document.hidden) {
            startDashboardPolling();
        }

        // Bind Pusher websocket as a faster realtime fallback
        try {
            const pusher = new Pusher('{{ env("PUSHER_APP_KEY", "app-key") }}', {
                wsHost: '{{ env("PUSHER_HOST", "127.0.0.1") }}',
                wsPort: {{ env("PUSHER_PORT", 6001) }},
                wssPort: {{ env("PUSHER_PORT", 6001) }},
                forceTLS: false,
                disableStats: true,
                enabledTransports: ['ws', 'wss'],
                cluster: '{{ env("PUSHER_APP_CLUSTER", "mt1") }}'
            });

            const channel = pusher.subscribe('service-provider.' + providerId);
            channel.bind('medical-request.created', function(data) {
                handleNewRequest(data, true);
                syncDashboard();
            });
        } catch (e) {
            console.error('Pusher configuration error:', e);
        }
    </script>
</x-service-provider-layout>
