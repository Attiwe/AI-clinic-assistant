@props(['title', 'value', 'icon', 'color' => 'blue', 'trend' => null, 'subtext' => null])

@php
    $colors = [
        'blue' => ['icon' => 'bg-blue-100/80 text-blue-600', 'trend' => 'text-blue-700 bg-blue-100'],
        'yellow' => ['icon' => 'bg-amber-100/80 text-amber-600', 'trend' => 'text-amber-700 bg-amber-100'],
        'green' => ['icon' => 'bg-emerald-100/80 text-emerald-600', 'trend' => 'text-emerald-700 bg-emerald-100'],
        'red' => ['icon' => 'bg-rose-100/80 text-rose-600', 'trend' => 'text-rose-700 bg-rose-100'],
        'indigo' => ['icon' => 'bg-indigo-100/80 text-indigo-600', 'trend' => 'text-indigo-700 bg-indigo-100'],
    ];
    $c = $colors[$color] ?? $colors['blue'];
@endphp

<div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 flex items-center gap-4">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 {{ $c['icon'] }} shadow-sm text-lg">
        {{ $icon }}
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-[10px] font-extrabold text-slate-400 tracking-wider truncate">{{ $title }}</p>
        <div class="flex items-baseline gap-2 mt-1 flex-wrap">
            <h3 class="text-2xl font-black text-slate-800 leading-none">{{ $value }}</h3>
            @if($trend)
                <span class="text-[10px] font-extrabold px-2 py-0.5 rounded {{ str_contains($trend, '+') || str_contains($trend, '-') ? $c['trend'] : $colors['green']['trend'] }}">
                    {{ $trend }}
                </span>
            @endif
        </div>
        @if($subtext)
            <p class="text-[10px] text-slate-400 font-bold mt-0.5 truncate">{{ $subtext }}</p>
        @endif
    </div>
</div>
