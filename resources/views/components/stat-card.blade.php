@props(['title', 'value', 'icon', 'color' => 'blue', 'trend' => null, 'subtext' => null])

<div class="stat-card-{{ $color }}">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-{{ $color }}-100/80 text-{{ $color }}-600 shadow-sm border border-{{ $color }}-200/30 text-lg">
        {{ $icon }}
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider truncate">{{ $title }}</p>
        <div class="flex items-baseline gap-2 mt-1 flex-wrap">
            <h3 class="text-2xl font-bold text-gray-900 leading-none">{{ $value }}</h3>
            @if($trend)
                <span class="text-xs font-bold px-1.5 py-0.5 rounded {{ str_contains($trend, '+') || str_contains($trend, 'جديد') || str_contains($trend, 'عاجل') ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                    {{ $trend }}
                </span>
            @endif
        </div>
        @if($subtext)
            <p class="text-xs text-gray-400 mt-1 truncate">{{ $subtext }}</p>
        @endif
    </div>
</div>
