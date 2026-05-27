@props(['title', 'value', 'icon', 'color' => 'blue', 'trend' => null])

<div class="stat-card-{{ $color }}">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-{{ $color }}-100/80 text-{{ $color }}-600 shadow-sm border border-{{ $color }}-200/30">
        {{ $icon }}
    </div>
    <div class="flex-1">
        <p class="text-sm font-medium text-gray-500">{{ $title }}</p>
        <div class="flex items-end gap-2">
            <h3 class="text-2xl font-bold text-gray-900">{{ $value }}</h3>
            @if($trend)
                <span class="text-xs font-medium mb-1 {{ str_starts_with($trend, '+') ? 'text-green-600' : 'text-red-600' }}">
                    {{ $trend }}
                </span>
            @endif
        </div>
    </div>
</div>
