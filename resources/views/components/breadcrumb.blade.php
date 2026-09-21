@props(['items' => null])

@php
    $breadcrumbItems = app(\App\Services\BreadcrumbService::class)->generate($items);
@endphp

@if(!empty($breadcrumbItems) && count($breadcrumbItems) > 1)
<nav aria-label="مسار التنقل" class="clinic-breadcrumb-nav mb-5 py-2.5 px-4 bg-white/90 backdrop-blur-md border border-slate-200/80 rounded-2xl shadow-xs transition-all duration-200">
    <ol itemscope itemtype="https://schema.org/BreadcrumbList" class="flex items-center flex-wrap gap-1.5 text-xs sm:text-sm font-medium text-slate-500 overflow-x-auto whitespace-nowrap scrollbar-none py-0.5">
        @foreach($breadcrumbItems as $index => $item)
            @php
                $isLast = $loop->last;
                $hasUrl = !empty($item['url']) && !$isLast;
            @endphp
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" 
                class="inline-flex items-center gap-1.5 {{ $isLast ? 'text-slate-900 font-bold' : 'hover:text-emerald-600 transition-colors' }}">
                
                @if($hasUrl)
                    <a href="{{ $item['url'] }}" itemprop="item" 
                       class="inline-flex items-center gap-1.5 transition-colors duration-150 hover:text-emerald-600 focus:outline-hidden focus:text-emerald-700">
                        @if(($item['icon'] ?? null) === 'home')
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        @endif
                        <span itemprop="name">{{ $item['label'] }}</span>
                    </a>
                @else
                    <span class="inline-flex items-center gap-1.5">
                        @if(($item['icon'] ?? null) === 'home')
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        @endif
                        <span itemprop="name" 
                              class="{{ $isLast ? 'text-slate-800 font-bold' : '' }} truncate max-w-[200px] sm:max-w-xs md:max-w-md inline-block align-bottom" 
                              title="{{ $item['label'] }}" 
                              @if($isLast) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </span>
                    </span>
                    @if(!$hasUrl)
                        <meta itemprop="item" content="{{ url()->current() }}" />
                    @endif
                @endif

                <meta itemprop="position" content="{{ $loop->iteration }}" />

                @if(!$isLast)
                    <svg class="w-3.5 h-3.5 text-slate-300 rtl:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
