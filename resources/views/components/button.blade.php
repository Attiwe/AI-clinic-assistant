@props(['variant' => 'primary', 'size' => 'md'])

@php
    $sizeClass = match($size) {
        'sm' => 'btn-sm',
        default => '',
    };

    $variantClass = match($variant) {
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'danger' => 'btn-danger',
        'success' => 'btn-success',
        default => 'btn-primary',
    };
@endphp

<button {{ $attributes->merge(['type' => 'submit', 'class' => "btn $variantClass $sizeClass"]) }}>
    {{ $slot }}
</button>