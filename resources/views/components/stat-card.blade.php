@props([
    'title',
    'value',
    'icon',
    'color' => 'blue'
])

@php
    $colorClasses = match($color) {
        'emerald' => [
            'border' => 'border-emerald-50',
            'bg' => 'bg-emerald-50',
            'text' => 'text-emerald-600'
        ],
        'blue' => [
            'border' => 'border-blue-50',
            'bg' => 'bg-blue-50',
            'text' => 'text-blue-600'
        ],
        'purple' => [
            'border' => 'border-purple-50',
            'bg' => 'bg-purple-50',
            'text' => 'text-purple-600'
        ],
        'rose' => [
            'border' => 'border-rose-50',
            'bg' => 'bg-rose-50',
            'text' => 'text-rose-600'
        ],
        'amber' => [
            'border' => 'border-amber-50',
            'bg' => 'bg-amber-50',
            'text' => 'text-amber-600'
        ],
        default => [
            'border' => 'border-gray-50',
            'bg' => 'bg-gray-50',
            'text' => 'text-gray-600'
        ]
    };
@endphp

<div class="bg-white rounded-2xl p-5 border {{ $colorClasses['border'] }} shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
    <div class="w-12 h-12 rounded-xl {{ $colorClasses['bg'] }} {{ $colorClasses['text'] }} flex items-center justify-center text-xl shrink-0">
        {{ $icon }}
    </div>
    <div>
        <p class="text-xs text-gray-400 font-semibold">{{ $title }}</p>
        <p class="text-2xl font-bold text-gray-900">{!! $value !!}</p>
    </div>
</div>
