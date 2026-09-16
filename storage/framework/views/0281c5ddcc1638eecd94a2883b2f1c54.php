<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'paginator',
    'label' => 'عنصر'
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
    'paginator',
    'label' => 'عنصر'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if($paginator->hasPages()): ?>
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 bg-gray-50/30">
        
        <div class="text-xs font-medium text-gray-500 flex items-center gap-1">
            <span>عرض</span>
            <span class="font-bold text-gray-900 bg-white px-2 py-0.5 rounded-lg border border-gray-200/80 shadow-2xs" dir="ltr"><?php echo e(number_format($paginator->firstItem())); ?></span>
            <span>إلى</span>
            <span class="font-bold text-gray-900 bg-white px-2 py-0.5 rounded-lg border border-gray-200/80 shadow-2xs" dir="ltr"><?php echo e(number_format($paginator->lastItem())); ?></span>
            <span>من أصل</span>
            <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-100 shadow-2xs" dir="ltr"><?php echo e(number_format($paginator->total())); ?></span>
            <span><?php echo e($label); ?></span>
        </div>

        
        <nav class="flex items-center gap-1.5 pagination select-none" role="navigation" aria-label="Pagination Navigation">
            
            <?php if($paginator->onFirstPage()): ?>
                <span class="w-9 h-9 rounded-xl bg-gray-100/60 text-gray-300 border border-gray-200/40 flex items-center justify-center cursor-not-allowed text-xs" title="الصفحة السابقة">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/50 flex items-center justify-center transition-all duration-200 text-xs shadow-2xs hover:shadow-xs"
                   title="الصفحة السابقة">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            <?php endif; ?>

            
            <?php
                $currentPage = $paginator->currentPage();
                $lastPage = $paginator->lastPage();
                $start = max(1, $currentPage - 2);
                $end = min($lastPage, $currentPage + 2);
            ?>

            <?php if($start > 1): ?>
                <a href="<?php echo e($paginator->url(1)); ?>"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs font-bold shadow-2xs hover:shadow-xs">
                    1
                </a>
                <?php if($start > 2): ?>
                    <span class="w-6 h-9 flex items-center justify-center text-xs text-gray-400 font-bold">...</span>
                <?php endif; ?>
            <?php endif; ?>

            
            <?php $__currentLoopData = $paginator->getUrlRange($start, $end); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $currentPage): ?>
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-md shadow-blue-500/25 border border-blue-600" aria-current="page">
                        <?php echo e($page); ?>

                    </span>
                <?php else: ?>
                    <a href="<?php echo e($url); ?>"
                       class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/50 flex items-center justify-center transition-all duration-200 text-xs font-bold shadow-2xs hover:shadow-xs">
                        <?php echo e($page); ?>

                    </a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($end < $lastPage): ?>
                <?php if($end < $lastPage - 1): ?>
                    <span class="w-6 h-9 flex items-center justify-center text-xs text-gray-400 font-bold">...</span>
                <?php endif; ?>
                <a href="<?php echo e($paginator->url($lastPage)); ?>"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs font-bold shadow-2xs hover:shadow-xs">
                    <?php echo e($lastPage); ?>

                </a>
            <?php endif; ?>

            
            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>"
                   class="w-9 h-9 rounded-xl bg-white text-gray-700 border border-gray-200/80 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/50 flex items-center justify-center transition-all duration-200 text-xs shadow-2xs hover:shadow-xs"
                   title="الصفحة التالية">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            <?php else: ?>
                <span class="w-9 h-9 rounded-xl bg-gray-100/60 text-gray-300 border border-gray-200/40 flex items-center justify-center cursor-not-allowed text-xs" title="الصفحة التالية">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            <?php endif; ?>
        </nav>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/pagination.blade.php ENDPATH**/ ?>