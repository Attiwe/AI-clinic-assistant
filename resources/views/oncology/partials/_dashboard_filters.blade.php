@php
    $filterChips = [
        'all' => ['label' => 'الكل', 'count' => $directoryCounts['all'] ?? 0],
        'needs_attention' => ['label' => 'يحتاج مراجعة', 'count' => $directoryCounts['needs_attention'] ?? 0],
        'active' => ['label' => 'تحت العلاج', 'count' => $directoryCounts['active'] ?? 0],
        'progression' => ['label' => 'تقدم المرض', 'count' => $directoryCounts['progression'] ?? 0],
        'remission' => ['label' => 'هدأة', 'count' => $directoryCounts['remission'] ?? 0],
        'surveillance' => ['label' => 'مراقبة', 'count' => $directoryCounts['surveillance'] ?? 0],
        'no_profile' => ['label' => 'بدون ملف أورام', 'count' => $directoryCounts['no_profile'] ?? 0],
    ];
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 shadow-inner overflow-x-auto max-w-full">
        @foreach($filterChips as $key => $chip)
            @php $isActive = $statusFilter === $key; @endphp
            <a href="{{ route('oncology.dashboard', array_filter(['search' => $search !== '' ? $search : null, 'status' => $key !== 'all' ? $key : null])) }}"
                data-onc-nav
                data-onc-status="{{ $key }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 whitespace-nowrap {{ $isActive ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900' }}">
                <span>{{ $chip['label'] }}</span>
                <span class="tabular-nums text-[10px] px-1.5 py-0.5 rounded-full {{ $isActive ? 'bg-blue-50 text-blue-600' : 'bg-gray-200/70 text-gray-600' }}">{{ $chip['count'] }}</span>
            </a>
        @endforeach
    </div>

    @if($patients->total() > 0)
        <div class="text-xs font-semibold text-gray-500 tabular-nums whitespace-nowrap">
            عرض {{ $patients->firstItem() }}–{{ $patients->lastItem() }} من أصل {{ $patients->total() }} مريض
        </div>
    @endif
</div>
