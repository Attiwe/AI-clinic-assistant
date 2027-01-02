<x-app-layout>
    <x-slot name="title">لوحة تحكم طب الأورام</x-slot>
    <x-slot name="header">
        <span class="inline-flex items-center gap-2">
            {!! \App\Enums\SpecialtyType::Oncology->icon('w-5 h-5 text-blue-600') !!}
            <span>لوحة تحكم طب الأورام</span>
            @if(current_branch())
                <span class="text-sm font-normal text-gray-400 mr-1">— {{ current_branch()->name }}</span>
            @endif
        </span>
    </x-slot>

    <div
        id="oncology-dashboard-root"
        data-base-url="{{ route('oncology.dashboard') }}"
        data-status="{{ $statusFilter }}"
        class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm"
    >
        {{-- Subtle Live Toast --}}
        <div id="onc-toast" class="hidden fixed bottom-6 left-6 z-50 rounded-2xl bg-emerald-600 text-white px-4 py-2.5 text-xs font-bold shadow-xl"></div>

        {{-- Top System-Style Stat Cards (AJAX-refreshed) --}}
        <div id="onc-kpis-region" class="mb-6">
            @include('oncology.partials._dashboard_kpis')
        </div>

        {{-- Core Controller Card --}}
        <div class="relative bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            {{-- Top Loading Bar --}}
            <div id="onc-loading-bar" class="loading-bar hidden z-20">
                <span class="loading-bar-inner"></span>
            </div>

            {{-- Header, Search & Filter Panel --}}
            <div class="p-6 md:p-7 border-b border-gray-100/60 bg-gray-50/20 space-y-4">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
                    {{-- Live Search Form (never replaced so focus/cursor stay intact) --}}
                    <form id="onc-search-form" method="GET" action="{{ route('oncology.dashboard') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1">
                        <input type="hidden" id="onc-status-input" name="status" value="{{ $statusFilter }}">
                        <div class="relative w-full md:w-80">
                            <input
                                type="text"
                                id="onc-search-input"
                                name="search"
                                value="{{ $search }}"
                                placeholder="ابحث بالاسم أو رقم الهاتف..."
                                aria-label="بحث عن مريض أورام"
                                class="w-full pl-9 pr-11 py-3 text-sm rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white"
                                autocomplete="off"
                            >
                            <span class="pointer-events-none absolute right-4 top-3.5 text-gray-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <button
                                type="button"
                                id="onc-clear-search"
                                title="مسح البحث"
                                class="{{ $search !== '' ? '' : 'hidden' }} absolute left-3 top-3.5 text-gray-400 hover:text-gray-700 cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="submit" class="px-4 py-2.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition-colors cursor-pointer">بحث</button>
                            <button type="submit" name="open" value="1" class="px-4 py-2.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition-colors cursor-pointer">فتح مباشر</button>
                            <a href="{{ route('oncology.dashboard') }}" id="onc-reset-btn" data-onc-nav
                                class="{{ ($search !== '' || $statusFilter !== 'all') ? '' : 'hidden' }} px-3.5 py-2.5 rounded-2xl bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 text-xs font-bold transition-colors">
                                إعادة ضبط
                            </a>
                        </div>
                    </form>

                    {{-- Quick Settings Links --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('oncology.protocols.index') }}" class="px-4 py-2.5 rounded-2xl bg-white border border-gray-200 hover:border-blue-300 hover:text-blue-600 text-gray-700 text-xs font-bold transition-colors">
                            البروتوكولات
                        </a>
                        <a href="{{ route('oncology.thresholds.index') }}" class="px-4 py-2.5 rounded-2xl bg-white border border-gray-200 hover:border-blue-300 hover:text-blue-600 text-gray-700 text-xs font-bold transition-colors">
                            عتبات التحاليل
                        </a>
                    </div>
                </div>

                {{-- Filter Tabs & Counter (AJAX-refreshed) --}}
                <div id="onc-filters-region">
                    @include('oncology.partials._dashboard_filters')
                </div>
            </div>

            {{-- Table & Pagination (AJAX-refreshed) --}}
            <div id="onc-table-region" class="transition-opacity duration-200">
                @include('oncology.partials._dashboard_table')
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.getElementById('oncology-dashboard-root');
            if (!root) { return; }

            const baseUrl = root.dataset.baseUrl;
            const searchForm = document.getElementById('onc-search-form');
            const searchInput = document.getElementById('onc-search-input');
            const statusInput = document.getElementById('onc-status-input');
            const clearSearchBtn = document.getElementById('onc-clear-search');
            const resetBtn = document.getElementById('onc-reset-btn');
            const kpisRegion = document.getElementById('onc-kpis-region');
            const filtersRegion = document.getElementById('onc-filters-region');
            const tableRegion = document.getElementById('onc-table-region');
            const loadingBar = document.getElementById('onc-loading-bar');
            const toast = document.getElementById('onc-toast');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

            let activeController = null;
            let debounceTimer = null;
            let toastTimer = null;

            const showToast = (message, isError = false) => {
                if (!toast) { return; }
                toast.textContent = message;
                toast.className = `fixed bottom-6 left-6 z-50 rounded-2xl px-4 py-2.5 text-xs font-bold shadow-xl text-white ${isError ? 'bg-rose-600' : 'bg-emerald-600'}`;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
            };

            const syncControls = (search, status) => {
                if (searchInput && document.activeElement !== searchInput) {
                    searchInput.value = search || '';
                }
                if (statusInput) {
                    statusInput.value = status || 'all';
                }
                if (clearSearchBtn) {
                    clearSearchBtn.classList.toggle('hidden', !search);
                }
                if (resetBtn) {
                    resetBtn.classList.toggle('hidden', !search && (!status || status === 'all'));
                }
            };

            const buildUrl = ({ search, status, page } = {}) => {
                const url = new URL(baseUrl, window.location.origin);
                const s = (search ?? searchInput.value ?? '').trim();
                const st = status ?? statusInput.value ?? 'all';
                if (s !== '') { url.searchParams.set('search', s); }
                if (st && st !== 'all') { url.searchParams.set('status', st); }
                if (page && Number(page) > 1) { url.searchParams.set('page', String(page)); }
                return url.toString();
            };

            const setLoading = (busy) => {
                if (loadingBar) { loadingBar.classList.toggle('hidden', !busy); }
                if (tableRegion) { tableRegion.classList.toggle('table-fade-out', busy); }
            };

            const fetchDashboard = async (targetUrl, { pushHistory = true } = {}) => {
                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();
                setLoading(true);

                try {
                    const reqUrl = new URL(targetUrl, window.location.origin);
                    const response = await fetch(reqUrl.toString(), {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        signal: activeController.signal,
                    });

                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    const data = await response.json();

                    if (kpisRegion && data.kpis_html !== undefined) {
                        kpisRegion.innerHTML = data.kpis_html;
                    }
                    if (filtersRegion && data.filters_html !== undefined) {
                        filtersRegion.innerHTML = data.filters_html;
                    }
                    if (tableRegion && data.table_html !== undefined) {
                        tableRegion.innerHTML = data.table_html;
                    }

                    syncControls(data.search ?? '', data.status ?? 'all');

                    if (pushHistory) {
                        window.history.pushState({ url: reqUrl.toString() }, '', reqUrl.toString());
                    }
                } catch (err) {
                    if (err.name === 'AbortError') { return; }
                    showToast('تعذر تحديث البيانات، يرجى المحاولة مرة أخرى.', true);
                } finally {
                    setLoading(false);
                }
            };

            // Live debounced search without losing focus
            searchInput?.addEventListener('input', () => {
                const value = searchInput.value.trim();
                clearSearchBtn?.classList.toggle('hidden', value === '');
                resetBtn?.classList.toggle('hidden', value === '' && statusInput.value === 'all');

                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    fetchDashboard(buildUrl({ search: value, page: 1 }));
                }, 280);
            });

            clearSearchBtn?.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.focus();
                clearSearchBtn.classList.add('hidden');
                fetchDashboard(buildUrl({ search: '', page: 1 }));
            });

            // Form submit: allow "فتح مباشر" (open=1) to navigate normally, otherwise AJAX
            searchForm?.addEventListener('submit', (event) => {
                const submitter = event.submitter;
                if (submitter && submitter.name === 'open') {
                    return;
                }
                event.preventDefault();
                clearTimeout(debounceTimer);
                fetchDashboard(buildUrl({ page: 1 }));
            });

            // Intercept KPI cards, filter tabs, reset, and pagination links
            root.addEventListener('click', (event) => {
                const link = event.target.closest('a[data-onc-nav]');
                if (!link) { return; }
                event.preventDefault();
                clearTimeout(debounceTimer);

                const url = new URL(link.href, window.location.origin);
                const nextStatus = url.searchParams.get('status') || 'all';
                if (link.id === 'onc-reset-btn') {
                    searchInput.value = '';
                }
                statusInput.value = nextStatus;

                fetchDashboard(url.toString());
            });

            // Intercept quick-review actions (lab review / symptom review) via AJAX
            root.addEventListener('submit', async (event) => {
                const form = event.target.closest('form[data-onc-action]');
                if (!form) { return; }
                event.preventDefault();
                setLoading(true);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: new FormData(form),
                    });

                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw new Error(data.message || 'Action failed');
                    }

                    showToast(data.message || 'تم تحديث السجل بنجاح.');
                    await fetchDashboard(window.location.href, { pushHistory: false });
                } catch (err) {
                    setLoading(false);
                    showToast('تعذر تنفيذ الإجراء، يرجى المحاولة مرة أخرى.', true);
                }
            });

            // Browser back/forward button support
            window.addEventListener('popstate', () => {
                fetchDashboard(window.location.href, { pushHistory: false });
            });
        });
    </script>
</x-app-layout>
