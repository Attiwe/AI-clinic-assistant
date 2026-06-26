<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',
    'value',
    'icon',
    'color' => 'blue'
]));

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

foreach (array_filter(([
    'title',
    'value',
    'icon',
    'color' => 'blue'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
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
?>

<div class="bg-white rounded-2xl p-5 border <?php echo e($colorClasses['border']); ?> shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
    <div class="w-12 h-12 rounded-xl <?php echo e($colorClasses['bg']); ?> <?php echo e($colorClasses['text']); ?> flex items-center justify-center text-xl shrink-0">
        <?php echo e($icon); ?>

    </div>
    <div>
        <p class="text-xs text-gray-400 font-semibold"><?php echo e($title); ?></p>
        <p class="text-2xl font-bold text-gray-900"><?php echo $value; ?></p>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/stat-card.blade.php ENDPATH**/ ?>