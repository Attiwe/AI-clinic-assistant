@props(['title', 'value', 'icon' => null, 'color' => 'blue', 'trend' => null, 'subtext' => null])

@php
    $colors = [
        'blue' => [
            'icon' => 'bg-blue-50 text-blue-600 border border-blue-100/50', 
            'trend' => 'text-blue-700 bg-blue-50'
        ],
        'yellow' => [
            'icon' => 'bg-amber-50 text-amber-600 border border-amber-100/50', 
            'trend' => 'text-amber-700 bg-amber-50'
        ],
        'green' => [
            'icon' => 'bg-emerald-50 text-emerald-600 border border-emerald-100/50', 
            'trend' => 'text-emerald-700 bg-emerald-50'
        ],
        'red' => [
            'icon' => 'bg-rose-50 text-rose-600 border border-rose-100/50', 
            'trend' => 'text-rose-700 bg-rose-50'
        ],
        'teal' => [
            'icon' => 'bg-teal-50 text-teal-650 border border-teal-100/50', 
            'trend' => 'text-teal-700 bg-teal-50'
        ],
        'indigo' => [
            'icon' => 'bg-indigo-50 text-indigo-650 border border-indigo-100/50', 
            'trend' => 'text-indigo-700 bg-indigo-50'
        ],
    ];
    $c = $colors[$color] ?? $colors['blue'];
@endphp

<div class="bg-white border border-slate-150 p-5 rounded-2xl shadow-sm hover:border-slate-300 transition-colors flex items-center gap-4">
    @if($icon)
        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 {{ $c['icon'] }} text-xl">
            {{ $icon }}
        </div>
    @endif
    <div class="flex-1 min-w-0">
        <p class="text-[10px] font-bold text-slate-400 tracking-wider uppercase truncate">{{ $title }}</p>
        <div class="flex items-baseline gap-2 mt-1 flex-wrap">
            <h3 class="text-2xl font-black text-slate-800 leading-none tracking-tight">{{ $value }}</h3>
            @if($trend)
                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ str_contains($trend, '+') || str_contains($trend, '-') ? $c['trend'] : $colors['green']['trend'] }}">
                    {{ $trend }}
                </span>
            @endif
        </div>
        @if($subtext)
            <p class="text-[10px] text-slate-400 font-medium mt-1 truncate">{{ $subtext }}</p>
        @endif
    </div>
</div>

