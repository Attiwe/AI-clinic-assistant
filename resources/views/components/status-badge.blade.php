@props(['status', 'label'])

@php
    $color = match($status) {
        'scheduled' => 'blue',
        'confirmed' => 'green',
        'completed' => 'gray',
        'cancelled' => 'red',
        'missed' => 'amber',
        'rescheduled' => 'purple',
        'pending' => 'yellow',
        'sent' => 'blue',
        'replied' => 'green',
        'escalated' => 'red',
        'normal' => 'green',
        'warning' => 'amber',
        'critical' => 'red',
        default => 'gray',
    };
@endphp

<span class="badge bg-{{ $color }}-100 text-{{ $color }}-800">
    {{ $label }}
</span>
