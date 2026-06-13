<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'value', 'icon' => null, 'color' => 'blue', 'trend' => null, 'subtext' => null]));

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

foreach (array_filter((['title', 'value', 'icon' => null, 'color' => 'blue', 'trend' => null, 'subtext' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $colors = [
        'blue' => [
            'bg' => 'from-blue-50/60 via-indigo-50/10 to-white border-blue-100/40 hover:border-blue-200 hover:shadow-blue-500/5',
            'icon' => 'bg-blue-50 text-blue-600 border border-blue-100/50', 
            'trend' => 'text-blue-700 bg-blue-50'
        ],
        'yellow' => [
            'bg' => 'from-amber-50/50 via-yellow-50/10 to-white border-amber-100/40 hover:border-amber-200 hover:shadow-amber-500/5',
            'icon' => 'bg-amber-50 text-amber-600 border border-amber-100/50', 
            'trend' => 'text-amber-700 bg-amber-50'
        ],
        'green' => [
            'bg' => 'from-emerald-50/50 via-teal-50/10 to-white border-emerald-100/40 hover:border-emerald-200 hover:shadow-emerald-500/5',
            'icon' => 'bg-emerald-50 text-emerald-600 border border-emerald-100/50', 
            'trend' => 'text-emerald-700 bg-emerald-50'
        ],
        'red' => [
            'bg' => 'from-rose-50/50 via-red-50/10 to-white border-rose-100/40 hover:border-rose-200 hover:shadow-rose-500/5',
            'icon' => 'bg-rose-50 text-rose-600 border border-rose-100/50', 
            'trend' => 'text-rose-700 bg-rose-50'
        ],
        'indigo' => [
            'bg' => 'from-indigo-50/50 via-violet-50/10 to-white border-indigo-100/40 hover:border-indigo-200 hover:shadow-indigo-500/5',
            'icon' => 'bg-indigo-50 text-indigo-600 border border-indigo-100/50', 
            'trend' => 'text-indigo-700 bg-indigo-50'
        ],
    ];
    $c = $colors[$color] ?? $colors['blue'];
?>

<div class="border bg-gradient-to-br <?php echo e($c['bg']); ?> p-5 rounded-2xl shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex items-center gap-4">
    <?php if($icon): ?>
        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 <?php echo e($c['icon']); ?> shadow-sm text-xl">
            <?php echo e($icon); ?>

        </div>
    <?php endif; ?>
    <div class="flex-1 min-w-0">
        <p class="text-[11px] font-extrabold text-slate-400 tracking-wider uppercase truncate"><?php echo e($title); ?></p>
        <div class="flex items-baseline gap-2 mt-1.5 flex-wrap">
            <h3 class="text-2xl font-black text-slate-800 leading-none tracking-tight"><?php echo e($value); ?></h3>
            <?php if($trend): ?>
                <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full <?php echo e(str_contains($trend, '+') || str_contains($trend, '-') ? $c['trend'] : $colors['green']['trend']); ?>">
                    <?php echo e($trend); ?>

                </span>
            <?php endif; ?>
        </div>
        <?php if($subtext): ?>
            <p class="text-[10px] text-slate-400 font-bold mt-1.5 truncate"><?php echo e($subtext); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/stat-card.blade.php ENDPATH**/ ?>