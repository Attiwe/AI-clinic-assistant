<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status', 'label']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['status', 'label']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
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
?>

<span class="badge bg-<?php echo e($color); ?>-100 text-<?php echo e($color); ?>-800">
    <?php echo e($label); ?>

</span>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/status-badge.blade.php ENDPATH**/ ?>