<x-app-layout>
    <x-slot name="title">سجل الأشعة والتحاليل العام</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                    🩻 الأشعة والتحاليل الطبية
                </h2>
                <p class="text-gray-500 mt-1 text-sm">
                    تصفح وإدارة كافة الأشعات والتحاليل المخبرية لجميع المرضى في مكان واحد.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-8">
        
        {{-- Stats Cards --}}
        @php
            $totalCount = \App\Models\Radiology::where('doctor_id', auth()->id())->count();
            $abnormalCount = \App\Models\Radiology::where('doctor_id', auth()->id())->where('status', 'abnormal')->count();
            $pendingCount = \App\Models\Radiology::where('doctor_id', auth()->id())->where('status', 'pending')->count();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">🩻</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الفحوصات والتحاليل</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-inner shrink-0">⚠️</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">نتائج غير طبيعية</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $abnormalCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">⏳</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">تحت الإجراء / قيد الانتظار</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }}</p>
                </div>
            </div>
        </div>

        {{-- Core Controller Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            
            {{-- Header, Search and Filter panel --}}
            <div class="p-6 md:p-8 border-b border-gray-100/60 bg-gray-50/20">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-6">
                    
                    {{-- Search Input & Filters --}}
                    <div class="flex flex-col md:flex-row gap-4 items-stretch md:items-center flex-1">
                        
                        {{-- Elegant Search Input --}}
                        <form action="{{ route('radiologies.global-index') }}" method="GET" id="radiologies-search-form" class="w-full md:w-80 relative">
                            @if($statusFilter)
                                <input type="hidden" name="status" id="radiologies-filter-input" value="{{ $statusFilter }}">
                            @endif
                            <input type="text" name="search" id="radiologies-search-input" value="{{ $searchTerm }}" 
                                placeholder="ابحث باسم المريض، عنوان الأشعة، أو العضو..." 
                                class="w-full pl-4 pr-11 py-3 text-sm rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white" autocomplete="off">
                            <span class="absolute right-4 top-3.5 text-gray-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                        </form>

                        {{-- Type Filter Select dropdown --}}
                        <div class="w-full md:w-48">
                            <select name="type" id="radiologies-type-filter" 
                                class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all bg-white font-semibold text-gray-700">
                                <option value="">كل أنواع الفحوصات</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->value }}" {{ $typeFilter === $type->value ? 'selected' : '' }}>
                                        {{ $type->icon() }} {{ $type->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Active/Archived pill switcher --}}
                    <div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 self-start lg:self-auto shrink-0 shadow-inner overflow-x-auto max-w-full">
                        <a href="{{ route('radiologies.global-index', ['status' => '', 'search' => $searchTerm, 'type' => $typeFilter]) }}" data-filter="" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap {{ empty($statusFilter) ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900' }}">الكل</a>
                        <a href="{{ route('radiologies.global-index', ['status' => 'pending', 'search' => $searchTerm, 'type' => $typeFilter]) }}" data-filter="pending" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap {{ $statusFilter === 'pending' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900' }}">قيد الانتظار</a>
                        <a href="{{ route('radiologies.global-index', ['status' => 'normal', 'search' => $searchTerm, 'type' => $typeFilter]) }}" data-filter="normal" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap {{ $statusFilter === 'normal' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900' }}">طبيعي</a>
                        <a href="{{ route('radiologies.global-index', ['status' => 'abnormal', 'search' => $searchTerm, 'type' => $typeFilter]) }}" data-filter="abnormal" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap {{ $statusFilter === 'abnormal' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900' }}">غير طبيعي</a>
                    </div>
                </div>
            </div>

            {{-- Table Container for AJAX swap --}}
            <div id="radiologies-table-container" class="p-6 md:p-8">
                @include('radiologies.partials.table')
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Instantiate SaaSFilterManager for Radiologies global page
            window.radiologiesFilterManagerInstance = new SaaSFilterManager({
                containerId: 'radiologies-table-container',
                searchFormId: 'radiologies-search-form',
                searchInputId: 'radiologies-search-input',
                filterTabClass: 'radiology-filter-tab',
                filterInputId: 'radiologies-filter-input',
                endpoint: '/radiologies'
            });

            // Bind Type Filter dropdown change event to reload via AJAX
            const typeFilterSelect = document.getElementById('radiologies-type-filter');
            if (typeFilterSelect) {
                typeFilterSelect.addEventListener('change', () => {
                    const searchInput = document.getElementById('radiologies-search-input');
                    const search = searchInput ? encodeURIComponent(searchInput.value) : '';
                    
                    const filterInput = document.getElementById('radiologies-filter-input');
                    const status = filterInput ? filterInput.value : '';
                    
                    const type = typeFilterSelect.value;
                    const url = `/radiologies?status=${status}&search=${search}&type=${type}`;
                    
                    window.radiologiesFilterManagerInstance.fetchData(url);
                });
            }
        });
    </script>
</x-app-layout>
