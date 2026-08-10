<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> سجل الأشعة والتحاليل العام <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                    🩻 الأشعة والتحاليل الطبية
                </h2>
                <p class="text-gray-500 mt-1 text-sm">
                    تصفح وإدارة كافة الأشعات والتحاليل المخبرية لجميع المرضى في مكان واحد.
                </p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-8">
        
        
        <?php
            $totalCount = \App\Models\Radiology::where('doctor_id', auth()->id())->count();
            $abnormalCount = \App\Models\Radiology::where('doctor_id', auth()->id())->where('status', 'abnormal')->count();
            $pendingCount = \App\Models\Radiology::where('doctor_id', auth()->id())->where('status', 'pending')->count();
        ?>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">🩻</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الفحوصات والتحاليل</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($totalCount); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-inner shrink-0">⚠️</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">نتائج غير طبيعية</p>
                    <p class="text-2xl font-bold text-red-600 mt-1"><?php echo e($abnormalCount); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">⏳</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">تحت الإجراء / قيد الانتظار</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1"><?php echo e($pendingCount); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            
            
            <div class="p-6 md:p-8 border-b border-gray-100/60 bg-gray-50/20">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-6">
                    
                    
                    <div class="flex flex-col md:flex-row gap-4 items-stretch md:items-center flex-1">
                        
                        
                        <form action="<?php echo e(route('radiologies.global-index')); ?>" method="GET" id="radiologies-search-form" class="w-full md:w-80 relative">
                            <?php if($statusFilter): ?>
                                <input type="hidden" name="status" id="radiologies-filter-input" value="<?php echo e($statusFilter); ?>">
                            <?php endif; ?>
                            <input type="text" name="search" id="radiologies-search-input" value="<?php echo e($searchTerm); ?>" 
                                placeholder="ابحث باسم المريض، عنوان الأشعة، أو العضو..." 
                                class="w-full pl-4 pr-11 py-3 text-sm rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white" autocomplete="off">
                            <span class="absolute right-4 top-3.5 text-gray-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                        </form>

                        
                        <div class="w-full md:w-48">
                            <select name="type" id="radiologies-type-filter" 
                                class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all bg-white font-semibold text-gray-700">
                                <option value="">كل أنواع الفحوصات</option>
                                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type->value); ?>" <?php echo e($typeFilter === $type->value ? 'selected' : ''); ?>>
                                        <?php echo e($type->icon()); ?> <?php echo e($type->label()); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    
                    <div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 self-start lg:self-auto shrink-0 shadow-inner overflow-x-auto max-w-full">
                        <a href="<?php echo e(route('radiologies.global-index', ['status' => '', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e(empty($statusFilter) ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">الكل</a>
                        <a href="<?php echo e(route('radiologies.global-index', ['status' => 'pending', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="pending" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e($statusFilter === 'pending' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">قيد الانتظار</a>
                        <a href="<?php echo e(route('radiologies.global-index', ['status' => 'normal', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="normal" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e($statusFilter === 'normal' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">طبيعي</a>
                        <a href="<?php echo e(route('radiologies.global-index', ['status' => 'abnormal', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="abnormal" class="radiology-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e($statusFilter === 'abnormal' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">غير طبيعي</a>
                    </div>
                </div>
            </div>

            
            <div id="radiologies-table-container" class="p-6 md:p-8">
                <?php echo $__env->make('radiologies.partials.table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Instantiate SaaSFilterManager for Radiologies global page
            window.radiologiesFilterManagerInstance = new SaaSFilterManager({
                containerId: 'radiologies-table-container',
                searchFormId: 'radiologies-search-form',
                searchInputId: 'radiologies-search-input',
                filterTabClass: 'radiology-filter-tab',
                filterInputId: 'radiologies-filter-input',
                endpoint: '/radiologies'
            });

            // Bind Type Filter dropdown change event to reload via AJAX
            const typeFilterSelect = document.getElementById('radiologies-type-filter');
            if (typeFilterSelect) {
                typeFilterSelect.addEventListener('change', () => {
                    const searchInput = document.getElementById('radiologies-search-input');
                    const search = searchInput ? encodeURIComponent(searchInput.value) : '';
                    
                    const filterInput = document.getElementById('radiologies-filter-input');
                    const status = filterInput ? filterInput.value : '';
                    
                    const type = typeFilterSelect.value;
                    const url = `/radiologies?status=${status}&search=${search}&type=${type}`;
                    
                    window.radiologiesFilterManagerInstance.fetchData(url);
                });
            }
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/radiologies/global_index.blade.php ENDPATH**/ ?>