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
     <?php $__env->slot('title', null, []); ?> طلبات الفحوصات الطبية <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                    <i class="fa-solid fa-file-waveform text-indigo-600"></i> طلبات الفحوصات الطبية المرسلة
                </h2>
                <p class="text-gray-500 mt-1 text-sm">
                    متابعة الطلبات الموجهة إلى مراكز الأشعة ومعامل التحاليل الخارجية وتلقي النتائج لحظياً.
                </p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-indigo-50/40 via-white to-indigo-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-8">
        
        
        <?php
            $totalCount = \App\Models\MedicalRequest::where('doctor_id', auth()->id())->count();
            $pendingCount = \App\Models\MedicalRequest::where('doctor_id', auth()->id())->whereIn('status', ['pending', 'received', 'under_review', 'in_progress'])->count();
            $completedCount = \App\Models\MedicalRequest::where('doctor_id', auth()->id())->where('status', 'completed')->count();
        ?>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-indigo-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-indigo-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الطلبات</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($totalCount); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">تحت التنفيذ / المعالجة</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1"><?php echo e($pendingCount); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">طلبات مكتملة</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1"><?php echo e($completedCount); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl shadow-indigo-900/5 border border-gray-100 overflow-hidden">
            
            
            <div class="p-6 md:p-8 border-b border-gray-100/60 bg-gray-50/20">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-6">
                    
                    
                    <div class="flex flex-col md:flex-row gap-4 items-stretch md:items-center flex-1">
                        
                        
                        <form action="<?php echo e(route('medical-requests.global-index')); ?>" method="GET" id="requests-search-form" class="w-full md:w-80 relative">
                            <?php if($statusFilter): ?>
                                <input type="hidden" name="status" id="requests-filter-input" value="<?php echo e($statusFilter); ?>">
                            <?php endif; ?>
                            <input type="text" name="search" id="requests-search-input" value="<?php echo e($searchTerm); ?>" 
                                placeholder="ابحث باسم المريض، المركز، أو الفحص..." 
                                class="w-full pl-4 pr-11 py-3 text-sm rounded-2xl border border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white" autocomplete="off">
                            <span class="absolute right-4 top-3.5 text-gray-400">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                        </form>

                        
                        <div class="w-full md:w-48">
                            <select name="type" id="requests-type-filter" 
                                class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white font-semibold text-gray-700">
                                <option value="">كل أنواع الطلبات</option>
                                <option value="radiology" <?php echo e($typeFilter === 'radiology' ? 'selected' : ''); ?>>☢️ أشعة</option>
                                <option value="lab_test" <?php echo e($typeFilter === 'lab_test' ? 'selected' : ''); ?>>🧪 تحليل مخبري</option>
                            </select>
                        </div>
                    </div>

                    
                    <div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 self-start lg:self-auto shrink-0 shadow-inner overflow-x-auto max-w-full">
                        <a href="<?php echo e(route('medical-requests.global-index', ['status' => '', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="" class="request-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e(empty($statusFilter) ? 'bg-white text-indigo-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">الكل</a>
                        <a href="<?php echo e(route('medical-requests.global-index', ['status' => 'pending', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="pending" class="request-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e($statusFilter === 'pending' ? 'bg-white text-indigo-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">بانتظار الاستلام</a>
                        <a href="<?php echo e(route('medical-requests.global-index', ['status' => 'in_progress', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="in_progress" class="request-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e($statusFilter === 'in_progress' ? 'bg-white text-indigo-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">جاري المعالجة</a>
                        <a href="<?php echo e(route('medical-requests.global-index', ['status' => 'completed', 'search' => $searchTerm, 'type' => $typeFilter])); ?>" data-filter="completed" class="request-filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 whitespace-nowrap <?php echo e($statusFilter === 'completed' ? 'bg-white text-indigo-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">مكتمل</a>
                    </div>
                </div>
            </div>

            
            <div id="requests-table-container" class="p-6 md:p-8">
                <?php echo $__env->make('medical-requests.partials.table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </div>

    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Live updates for filter changes
            const typeFilterSelect = document.getElementById('requests-type-filter');
            if (typeFilterSelect) {
                typeFilterSelect.addEventListener('change', () => {
                    const searchInput = document.getElementById('requests-search-input');
                    const search = searchInput ? encodeURIComponent(searchInput.value) : '';
                    
                    const filterInput = document.getElementById('requests-filter-input');
                    const status = filterInput ? filterInput.value : '';
                    
                    const type = typeFilterSelect.value;
                    window.location.href = `/medical-requests?status=${status}&search=${search}&type=${type}`;
                });
            }

            // Real-Time Pusher bindings
            const doctorId = <?php echo e(auth()->id()); ?>;
            try {
                const pusher = new Pusher('<?php echo e(env("PUSHER_APP_KEY", "app-key")); ?>', {
                    wsHost: '<?php echo e(env("PUSHER_HOST", "127.0.0.1")); ?>',
                    wsPort: <?php echo e(env("PUSHER_PORT", 6001)); ?>,
                    wssPort: <?php echo e(env("PUSHER_PORT", 6001)); ?>,
                    forceTLS: false,
                    disableStats: true,
                    enabledTransports: ['ws', 'wss'],
                    cluster: '<?php echo e(env("PUSHER_APP_CLUSTER", "mt1")); ?>'
                });

                const channel = pusher.subscribe('doctor.' + doctorId);
                channel.bind('medical-request.status-changed', function(data) {
                    const cell = document.getElementById('request-status-cell-' + data.id);
                    const badge = document.getElementById('request-status-badge-' + data.id);
                    if (cell && badge) {
                        cell.innerHTML = `
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-${data.status_color}-50 text-${data.status_color}-700 border border-${data.status_color}-100 animate-bounce" id="request-status-badge-${data.id}">
                                <span>${data.status_icon}</span>
                                <span>${data.status_label}</span>
                            </span>
                        `;
                        
                        // Play a notification sound when request status is updated
                        try {
                            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2019/2019-120.wav');
                            audio.play();
                        } catch(e) {}
                    }
                });
            } catch (e) {
                console.error('Pusher configuration error:', e);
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/medical-requests/global_index.blade.php ENDPATH**/ ?>