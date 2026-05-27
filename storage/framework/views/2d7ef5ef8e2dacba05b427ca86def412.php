<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'value', 'icon', 'color' => 'blue', 'trend' => null]));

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

foreach (array_filter((['title', 'value', 'icon', 'color' => 'blue', 'trend' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="stat-card-<?php echo e($color); ?>">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-<?php echo e($color); ?>-100/80 text-<?php echo e($color); ?>-600 shadow-sm border border-<?php echo e($color); ?>-200/30">
        <?php echo e($icon); ?>

    </div>
    <div class="flex-1">
        <p class="text-sm font-medium text-gray-500"><?php echo e($title); ?></p>
        <div class="flex items-end gap-2">
            <h3 class="text-2xl font-bold text-gray-900"><?php echo e($value); ?></h3>
            <?php if($trend): ?>
                <span class="text-xs font-medium mb-1 <?php echo e(str_starts_with($trend, '+') ? 'text-green-600' : 'text-red-600'); ?>">
                    <?php echo e($trend); ?>

                </span>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/stat-card.blade.php ENDPATH**/ ?>