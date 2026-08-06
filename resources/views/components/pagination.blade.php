@props([
    'paginator',
    'label' => 'عنصر'
])

@if ($paginator->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 bg-gray-50/30">
        {{-- Results Info --}}
        <div class="text-xs font-medium text-gray-500 flex items-center gap-1">
            <span>عرض</span>
            <span class="font-bold text-gray-900 bg-white px-2 py-0.5 rounded-lg border border-gray-200/80 shadow-2xs" dir="ltr">{{ number_format($paginator->firstItem()) }}</span>
            <span>إلى</span>
            <span class="font-bold text-gray-900 bg-white px-2 py-0.5 rounded-lg border border-gray-200/80 shadow-2xs" dir="ltr">{{ number_format($paginator->lastItem()) }}</span>
            <span>من أصل</span>
            <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-100 shadow-2xs" dir="ltr">{{ number_format($paginator->total()) }}</span>
            <span>{{ $label }}</span>
        </div>

        {{-- Pagination Controls --}}
        <nav class="flex items-center gap-1.5 pagination select-none" role="navigation" aria-label="Pagination Navigation">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="w-9 h-9 rounded-xl bg-gray-100/60 text-gray-300 border border-gray-200/40 flex items-center justify-center cursor-not-allowed text-xs" title="الصفحة السابقة">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/50 flex items-center justify-center transition-all duration-200 text-xs shadow-2xs hover:shadow-xs"
                   title="الصفحة السابقة">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @endif

            {{-- First Page if out of range --}}
            @php
                $currentPage = $paginator->currentPage();
                $lastPage = $paginator->lastPage();
                $start = max(1, $currentPage - 2);
                $end = min($lastPage, $currentPage + 2);
            @endphp

            @if ($start > 1)
                <a href="{{ $paginator->url(1) }}"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs font-bold shadow-2xs hover:shadow-xs">
                    1
                </a>
                @if ($start > 2)
                    <span class="w-6 h-9 flex items-center justify-center text-xs text-gray-400 font-bold">...</span>
                @endif
            @endif

            {{-- Page Numbers --}}
            @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                @if ($page == $currentPage)
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-md shadow-blue-500/25 border border-blue-600" aria-current="page">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                       class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/50 flex items-center justify-center transition-all duration-200 text-xs font-bold shadow-2xs hover:shadow-xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Last Page if out of range --}}
            @if ($end < $lastPage)
                @if ($end < $lastPage - 1)
                    <span class="w-6 h-9 flex items-center justify-center text-xs text-gray-400 font-bold">...</span>
                @endif
                <a href="{{ $paginator->url($lastPage) }}"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs font-bold shadow-2xs hover:shadow-xs">
                    {{ $lastPage }}
                </a>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/50 flex items-center justify-center transition-all duration-200 text-xs shadow-2xs hover:shadow-xs"
                   title="الصفحة التالية">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @else
                <span class="w-9 h-9 rounded-xl bg-gray-100/60 text-gray-300 border border-gray-200/40 flex items-center justify-center cursor-not-allowed text-xs" title="الصفحة التالية">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            @endif
        </nav>
    </div>
@endif
