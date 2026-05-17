@props(['level' => 'info', 'message', 'icon' => null])

@php
    $classes = match($level) {
        'success' => 'alert-success',
        'error', 'critical' => 'alert-error',
        'warning' => 'alert-warning',
        'info' => 'alert-info',
        default => 'alert-info',
    };
    
    $defaultIcon = match($level) {
        'success' => '✅',
        'error', 'critical' => '🔴',
        'warning' => '🟡',
        'info' => '🔵',
        default => '🔵',
    };
@endphp

<div class="alert {{ $classes }} animate-fadeIn mb-4">
    <div class="shrink-0 text-lg">
        {{ $icon ?? $defaultIcon }}
    </div>
    <div class="flex-1 font-medium">
        {{ $message }}
    </div>
    {{ $slot }}
</div>
