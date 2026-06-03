<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'value', 'icon', 'color' => 'blue', 'trend' => null, 'subtext' => null]));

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

foreach (array_filter((['title', 'value', 'icon', 'color' => 'blue', 'trend' => null, 'subtext' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="stat-card-<?php echo e($color); ?>">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-<?php echo e($color); ?>-100/80 text-<?php echo e($color); ?>-600 shadow-sm border border-<?php echo e($color); ?>-200/30 text-lg">
        <?php echo e($icon); ?>

    </div>
    <div class="flex-1 min-w-0">
        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider truncate"><?php echo e($title); ?></p>
        <div class="flex items-baseline gap-2 mt-1 flex-wrap">
            <h3 class="text-2xl font-bold text-gray-900 leading-none"><?php echo e($value); ?></h3>
            <?php if($trend): ?>
                <span class="text-xs font-bold px-1.5 py-0.5 rounded <?php echo e(str_contains($trend, '+') || str_contains($trend, 'جديد') || str_contains($trend, 'عاجل') ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'); ?>">
                    <?php echo e($trend); ?>

                </span>
            <?php endif; ?>
        </div>
        <?php if($subtext): ?>
            <p class="text-xs text-gray-400 mt-1 truncate"><?php echo e($subtext); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/stat-card.blade.php ENDPATH**/ ?>