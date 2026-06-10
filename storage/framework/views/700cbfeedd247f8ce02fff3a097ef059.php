<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['number']));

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

foreach (array_filter((['number']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $isMolar = in_array($number, [1, 2, 3, 14, 15, 16, 17, 18, 19, 30, 31, 32]);
    $isUpper = $number <= 16;
?>

<div class="flex flex-col items-center gap-1 cursor-pointer select-none group"
     x-on:click="selectTooth(<?php echo e($number); ?>)"
     title="السن <?php echo e($number); ?>"
>
    <div class="relative w-9 flex flex-col items-center transition-transform duration-200 group-hover:scale-105">
        <?php if($isUpper): ?>
            
            
            <div class="flex gap-0.5 justify-center h-3 w-full">
                <?php if($isMolar): ?>
                    <div class="w-1.5 h-3 rounded-t-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>) + 'aa'"></div>
                    <div class="w-1.5 h-3 rounded-t-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>) + 'aa'"></div>
                <?php else: ?>
                    <div class="w-2 h-3 rounded-t-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>) + 'aa'"></div>
                <?php endif; ?>
            </div>

            
            <div class="w-8 h-6 rounded-b-xl rounded-t-xs border-2 border-white/90 shadow-sm transition-all duration-205 flex items-center justify-center relative overflow-hidden"
                 x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>)"
                 x-bind:class="selectedTooth === <?php echo e($number); ?> ? 'ring-2 ring-sky-500 ring-offset-1 scale-110 shadow-md z-10' : 'group-hover:shadow-md'">
                
                
                <div class="absolute inset-0.5 border border-white/20 rounded-b-lg rounded-t-xs pointer-events-none"></div>
                <div class="absolute inset-x-2 top-1 h-px bg-white/10 pointer-events-none"></div>

                <template x-if="getToothData(<?php echo e($number); ?>).condition === 'missing'">
                    <span class="text-white text-xs font-black leading-none drop-shadow-sm">✕</span>
                </template>
                
                
                <template x-if="getToothData(<?php echo e($number); ?>).treatment_status === 'completed'">
                    <span class="absolute bottom-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-emerald-400 border border-white"></span>
                </template>
                <template x-if="getToothData(<?php echo e($number); ?>).treatment_status === 'in_progress'">
                    <span class="absolute bottom-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-amber-400 border border-white"></span>
                </template>
                <template x-if="getToothData(<?php echo e($number); ?>).treatment_status === 'planned'">
                    <span class="absolute bottom-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-sky-400 border border-white"></span>
                </template>
            </div>
        <?php else: ?>
            
            
            <div class="w-8 h-6 rounded-t-xl rounded-b-xs border-2 border-white/90 shadow-sm transition-all duration-205 flex items-center justify-center relative overflow-hidden"
                 x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>)"
                 x-bind:class="selectedTooth === <?php echo e($number); ?> ? 'ring-2 ring-sky-500 ring-offset-1 scale-110 shadow-md z-10' : 'group-hover:shadow-md'">
                
                
                <div class="absolute inset-0.5 border border-white/20 rounded-t-lg rounded-b-xs pointer-events-none"></div>
                <div class="absolute inset-x-2 bottom-1 h-px bg-white/10 pointer-events-none"></div>

                <template x-if="getToothData(<?php echo e($number); ?>).condition === 'missing'">
                    <span class="text-white text-xs font-black leading-none drop-shadow-sm">✕</span>
                </template>
                
                
                <template x-if="getToothData(<?php echo e($number); ?>).treatment_status === 'completed'">
                    <span class="absolute top-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-emerald-400 border border-white"></span>
                </template>
                <template x-if="getToothData(<?php echo e($number); ?>).treatment_status === 'in_progress'">
                    <span class="absolute top-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-amber-400 border border-white"></span>
                </template>
                <template x-if="getToothData(<?php echo e($number); ?>).treatment_status === 'planned'">
                    <span class="absolute top-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-sky-400 border border-white"></span>
                </template>
            </div>

            
            <div class="flex gap-0.5 justify-center h-3 w-full">
                <?php if($isMolar): ?>
                    <div class="w-1.5 h-3 rounded-b-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>) + 'aa'"></div>
                    <div class="w-1.5 h-3 rounded-b-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>) + 'aa'"></div>
                <?php else: ?>
                    <div class="w-2 h-3 rounded-b-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor(<?php echo e($number); ?>) + 'aa'"></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    
    <span class="text-[10px] font-black leading-none transition-colors"
          x-bind:class="selectedTooth === <?php echo e($number); ?> ? 'text-sky-600 font-extrabold' : 'text-gray-400 group-hover:text-gray-700'">
        <?php echo e($number); ?>

    </span>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/dental-tooth.blade.php ENDPATH**/ ?>