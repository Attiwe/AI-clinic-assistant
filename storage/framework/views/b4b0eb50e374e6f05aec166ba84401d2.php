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
     <?php $__env->slot('title', null, []); ?> إدارة المواعيد والحجوزات <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> المواعيد والحجوزات <?php $__env->endSlot(); ?>

    
    <div x-data="{
        
        cancelOpen: false,
        cancelAction: '',
        cancelPatientName: '',
        cancelReason: 'بناءً على طلب المريض المسبق',

        openCancelModal(data) {
            this.cancelAction = data.action;
            this.cancelPatientName = data.patient_name;
            this.cancelReason = 'بناءً على طلب المريض المسبق';
            this.cancelOpen = true;
        },

        
        archiveOpen: false,
        archiveAction: '',
        archivePatientName: '',
        archiveDate: '',

        openArchiveModal(data) {
            this.archiveAction = data.action;
            this.archivePatientName = data.patient_name;
            this.archiveDate = data.date;
            this.archiveOpen = true;
        },

        
        archivedInfoOpen: false,
        archivedApt: {
            id: '',
            patient_name: '',
            date: '',
            time: '',
            type: '',
            status: '',
            notes: '',
            cancellation_reason: '',
            restore_url: '',
            force_delete_url: ''
        },

        openArchivedInfo(data) {
            this.archivedApt = { ...data };
            this.archivedInfoOpen = true;
        },

        
        bookingOpen: false,

        openBookingModal() {
            this.bookingOpen = true;
        },

        
        paymentOpen: false,
        paymentAction: '',
        paymentPatientName: '',
        paymentFee: 0,
        paymentPaidAmount: 0,
        paymentMethod: 'cash',

        openPaymentModal(data) {
            this.paymentAction = data.action;
            this.paymentPatientName = data.patient_name;
            this.paymentFee = data.fee;
            this.paymentPaidAmount = data.paid_amount;
            this.paymentMethod = data.payment_method || 'cash';
            this.paymentOpen = true;
        },

        
        searchText: '<?php echo e($search ?? ''); ?>',

        init() {
            // Listen for changes on search input to update searchText for export links
            const searchInput = document.getElementById('appointments-search-input');
            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    this.searchText = e.target.value;
                });
            }
        }
    }" @open-cancel-apt-modal.window="openCancelModal($event.detail)"
        @open-archive-apt-modal.window="openArchiveModal($event.detail)"
        @open-archived-apt-info.window="openArchivedInfo($event.detail)"
        @open-booking-modal.window="openBookingModal()"
        @open-payment-modal.window="openPaymentModal($event.detail)"
        class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm">

        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <div
                class="bg-white rounded-3xl p-6 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
                <div
                    class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    📅</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي المواعيد</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">
                        <?php echo e(\App\Models\Appointment::withTrashed()->where('doctor_id', auth()->id())->count()); ?></p>
                </div>
            </div>
            <div
                class="bg-white rounded-3xl p-6 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
                <div
                    class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    ✅</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">المواعيد المكتملة</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">
                        <?php echo e(\App\Models\Appointment::where('doctor_id', auth()->id())->where('status', 'completed')->count()); ?>

                    </p>
                </div>
            </div>
            <div
                class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div
                    class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    ⏳</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">المواعيد القادمة</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">
                        <?php echo e(\App\Models\Appointment::where('doctor_id', auth()->id())->whereIn('status', ['scheduled', 'confirmed'])->count()); ?>

                    </p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">

            
            <div class="p-6 md:p-8 border-b border-gray-100/60 bg-gray-50/20">
                <div class="flex flex-col xl:flex-row justify-between items-stretch xl:items-center gap-6 w-full">

                    
                    <div class="flex flex-col lg:flex-row gap-4 items-stretch lg:items-center flex-1">

                        
                        <form action="<?php echo e(route('appointments.index')); ?>" method="GET" id="appointments-search-form"
                            class="w-full lg:w-72 relative">
                            <input type="hidden" name="filter" id="appointments-filter-input" value="<?php echo e($filter); ?>">
                            <input type="text" name="search" id="appointments-search-input" value="<?php echo e($search ?? ''); ?>"
                                placeholder="ابحث باسم المريض أو الهاتف..."
                                class="w-full pl-4 pr-11 py-3 text-xs rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white font-semibold"
                                autocomplete="off" x-model="searchText">
                            <span class="absolute right-4 top-3.5 text-gray-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                        </form>

                        
                        <div
                            class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 self-start lg:self-auto shrink-0 shadow-inner overflow-x-auto max-w-full">
                            <a href="<?php echo e(route('appointments.index', ['filter' => 'active', 'search' => $search ?? ''])); ?>"
                                data-filter="active"
                                class="filter-tab px-3.5 py-2 rounded-xl text-[10px] font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter === 'active' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">النشطة</a>
                            <a href="<?php echo e(route('appointments.index', ['filter' => 'today_registered', 'search' => $search ?? ''])); ?>"
                                data-filter="today_registered"
                                class="filter-tab px-3.5 py-2 rounded-xl text-[10px] font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter === 'today_registered' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">مسجلو
                                اليوم</a>

                            <a href="<?php echo e(route('appointments.index', ['filter' => 'today_waiting', 'search' => $search ?? ''])); ?>"
                                data-filter="today_waiting"
                                class="filter-tab px-3.5 py-2 rounded-xl text-[10px] font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter === 'today_waiting' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">لم
                                تدخل بعد ⏳</a>
                            <a href="<?php echo e(route('appointments.index', ['filter' => 'today_completed', 'search' => $search ?? ''])); ?>"
                                data-filter="today_completed"
                                class="filter-tab px-3.5 py-2 rounded-xl text-[10px] font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter === 'today_completed' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">دخلت
                                للطبيب ✅</a>
                            <a href="<?php echo e(route('appointments.index', ['filter' => 'cancelled_missed', 'search' => $search ?? ''])); ?>"
                                data-filter="cancelled_missed"
                                class="filter-tab px-3.5 py-2 rounded-xl text-[10px] font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter === 'cancelled_missed' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">لم
                                يحضر / ملغي ❌</a>
                             <a href="<?php echo e(route('appointments.index', ['filter' => 'archived', 'search' => $search ?? ''])); ?>"
                                data-filter="archived"
                                class="filter-tab px-3.5 py-2 rounded-xl text-[10px] font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter === 'archived' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">المؤرشفة</a>
                            <a href="<?php echo e(route('appointments.index', ['filter' => 'all', 'search' => $search ?? ''])); ?>"
                                data-filter="all"
                                class="filter-tab px-3.5 py-2 rounded-xl text-[10px] font-bold transition-all duration-300 whitespace-nowrap <?php echo e($filter === 'all' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">الكل</a>
                        </div>

                    </div>

                    
                    <div
                        class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 self-stretch xl:self-auto justify-start sm:justify-end w-full sm:w-auto">

                        
                        <div x-data="{ open: false }" @click.away="open = false" class="relative w-full sm:w-auto">
                            <button type="button" @click="open = !open"
                                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white hover:bg-gray-50 text-gray-700 border border-gray-200/85 font-bold text-sm shadow-sm hover:shadow transition-all duration-300 cursor-pointer w-full sm:w-auto shrink-0 focus:outline-none focus:ring-4 focus:ring-blue-50 whitespace-nowrap">
                                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>تصدير المواعيد</span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute left-0 mt-2 w-full sm:w-52 rounded-2xl bg-white border border-gray-100 shadow-xl py-2 z-50 text-right origin-top-left"
                                style="display: none;">

                                <a :href="'<?php echo e(route('appointments.export.excel')); ?>?filter=' + '<?php echo e($filter); ?>' + '&search=' + encodeURIComponent(searchText)"
                                    class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-gray-600 hover:text-blue-600 hover:bg-blue-50/50 transition-colors">
                                    <span class="text-base shrink-0">📊</span>
                                    <span>تصدير إلى Excel (CSV)</span>
                                </a>

                                <a :href="'<?php echo e(route('appointments.export.pdf')); ?>?filter=' + '<?php echo e($filter); ?>' + '&search=' + encodeURIComponent(searchText)"
                                    target="_blank"
                                    class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-gray-600 hover:text-blue-600 hover:bg-blue-50/50 border-t border-gray-50/60 transition-colors">
                                    <span class="text-base shrink-0">📄</span>
                                    <span>تصدير تقرير (PDF)</span>
                                </a>
                            </div>
                        </div>

                        
                        <button type="button" @click="$dispatch('open-booking-modal')"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/10 hover:shadow-lg transition-all duration-300 cursor-pointer w-full sm:w-auto shrink-0 whitespace-nowrap">
                            <svg class="w-5 h-5 ml-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span>حجز موعد جديد</span>
                        </button>
                    </div>

                </div>
            </div>

            
            <div id="appointments-table-container" class="p-6 md:p-8">
                <?php echo $__env->make('appointments.partials.table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

        </div>

        
        <div x-show="cancelOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" style="display: none;">

            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" @click="cancelOpen = false">
            </div>

            <div x-show="cancelOpen" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                class="relative bg-white w-full max-w-md rounded-[2.5rem] border border-gray-100 shadow-2xl p-6 sm:p-8 text-right z-10">

                
                <button type="button" @click="cancelOpen = false"
                    class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                    <div
                        class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-xl shadow-inner shrink-0">
                        ⚠️</div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">إلغاء حجز الموعد</h2>
                        <p class="text-xs text-gray-400 mt-1">سيتم تغيير حالة الموعد إلى ملغي</p>
                    </div>
                </div>

                <form :action="cancelAction" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <p class="text-sm text-gray-600">
                        هل أنت متأكد من إلغاء حجز المريض: <strong class="text-gray-900"
                            x-text="cancelPatientName"></strong>؟
                    </p>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">سبب إلغاء الحجز *</label>
                        <input type="text" name="reason" x-model="cancelReason" required
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                            placeholder="مثال: بناءً على طلب المريض...">
                    </div>

                    <div class="pt-6 flex justify-end gap-3 border-t border-gray-100 mt-6">
                        <button type="button" @click="cancelOpen = false"
                            class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>تراجع</span>
                        </button>
                        <button type="submit"
                            class="px-7 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-orange-600/15 hover:shadow-lg transition-all cursor-pointer">
                            تأكيد الإلغاء
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="archiveOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" style="display: none;">

            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" @click="archiveOpen = false">
            </div>

            <div x-show="archiveOpen" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                class="relative bg-white w-full max-w-md rounded-[2.5rem] border border-gray-100 shadow-2xl p-6 sm:p-8 text-right z-10">

                
                <button type="button" @click="archiveOpen = false"
                    class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                    <div
                        class="w-12 h-12 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center text-xl shadow-inner shrink-0">
                        📦</div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">أرشفة الموعد</h2>
                        <p class="text-xs text-gray-400 mt-1">سيتم نقل حجز الموعد للأرشيف</p>
                    </div>
                </div>

                <form :action="archiveAction" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        هل أنت متأكد من نقل حجز المريض <strong class="text-gray-900"
                            x-text="archivePatientName"></strong> بتاريخ <strong class="text-blue-600"
                            x-text="archiveDate"></strong> إلى الأرشيف؟
                    </p>

                    <div class="pt-6 flex justify-end gap-3 border-t border-gray-100 mt-6">
                        <button type="button" @click="archiveOpen = false"
                            class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>إلغاء</span>
                        </button>
                        <button type="submit"
                            class="px-7 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-rose-600/15 hover:shadow-lg transition-all cursor-pointer">
                            تأكيد الأرشفة
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="archivedInfoOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" style="display: none;">

            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity"
                @click="archivedInfoOpen = false"></div>

            <div x-show="archivedInfoOpen" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                class="relative bg-white w-full max-w-lg rounded-[2.5rem] border border-gray-100 shadow-2xl p-6 sm:p-8 text-right z-10">

                
                <button type="button" @click="archivedInfoOpen = false"
                    class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                    <div
                        class="w-12 h-12 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                        📦</div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">سجل موعد مؤرشف - تفاصيل البيانات</h2>
                        <p class="text-xs text-gray-400 mt-1">حجز مؤرشف خارج لوحة المواعيد النشطة</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 space-y-2.5">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400 font-bold">اسم المريض</span>
                            <span class="text-gray-800 font-bold" x-text="archivedApt.patient_name"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400 font-bold">تاريخ الحجز</span>
                            <span class="text-gray-800 font-bold" x-text="archivedApt.date"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400 font-bold">توقيت الحجز</span>
                            <span class="text-gray-800 font-bold" x-text="archivedApt.time"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400 font-bold">نوع الكشف</span>
                            <span class="text-gray-800 font-bold" x-text="archivedApt.type"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400 font-bold">الحالة عند الأرشفة</span>
                            <span class="text-gray-800 font-bold" x-text="archivedApt.status"></span>
                        </div>

                        <div class="border-t border-gray-200/50 my-2 pt-2"
                            x-show="archivedApt.cancellation_reason && archivedApt.cancellation_reason !== 'لا يوجد سبب محدد'">
                            <span class="text-xs text-gray-400 font-bold block mb-1">سبب إلغاء الموعد المسبق</span>
                            <p class="text-xs text-rose-700 bg-rose-50 p-2.5 rounded-xl border border-rose-100 leading-relaxed font-semibold"
                                x-text="archivedApt.cancellation_reason"></p>
                        </div>

                        <div class="border-t border-gray-200/50 my-2 pt-2">
                            <span class="text-xs text-gray-400 font-bold block mb-1">ملاحظات الحجز</span>
                            <p class="text-xs text-gray-600 bg-white p-2.5 rounded-xl border leading-relaxed"
                                x-text="archivedApt.notes"></p>
                        </div>
                    </div>

                    <div class="pt-6 flex justify-between items-center gap-2 border-t border-gray-100 mt-6">
                        
                        <form :action="archivedApt.force_delete_url" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button"
                                @click="openDeleteModal($el.closest('form'), 'حذف الموعد نهائياً', 'هل أنت متأكد من حذف هذا الموعد نهائياً؟ لا يمكن التراجع عن هذا الإجراء وسيتم إزالته من التقويم وسجلات المريض نهائياً.')"
                                class="px-5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors cursor-pointer">
                                حذف نهائي
                            </button>
                        </form>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="archivedInfoOpen = false"
                                class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                                إغلاق
                            </button>

                            
                            <form :action="archivedApt.restore_url" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="px-7 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-emerald-600/15 hover:shadow-lg transition-all cursor-pointer">
                                    استعادة الحجز
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div x-show="bookingOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" style="display: none;">

            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" @click="bookingOpen = false">
            </div>

            <div x-show="bookingOpen" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                class="relative bg-white w-full max-w-lg rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right z-10">

                
                <button type="button" @click="bookingOpen = false"
                    class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                    <div
                        class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                        📅</div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">حجز موعد جديد</h2>
                        <p class="text-xs text-gray-400 mt-1">أدخل بيانات المريض وتفاصيل الموعد</p>
                    </div>
                </div>

                <form action="<?php echo e(route('appointments.store')); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('POST'); ?>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">اسم المريض *</label>
                        <input type="text" name="patient_name" required
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                            placeholder="أدخل اسم المريض">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">رقم الهاتف *</label>
                        <input type="tel" name="phone" required
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                            placeholder="أدخل رقم الهاتف">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">تاريخ الموعد *</label>
                            <input type="date" name="date" required
                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">توقيت الموعد *</label>
                            <input type="time" name="time" required
                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-white font-semibold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">نوع الكشف *</label>
                        <select name="type" required
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-white font-semibold">
                            <option value="كشف عادي">كشف عادي</option>
                            <option value="استشارة">استشارة</option>
                            <option value="متابعة">متابعة</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">ملاحظات إضافية</label>
                        <textarea name="notes" rows="3"
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                            placeholder="أي ملاحظات إضافية..."></textarea>
                    </div>

                    <div class="pt-6 flex justify-end gap-3 border-t border-gray-100 mt-6">
                        <button type="button" @click="bookingOpen = false"
                            class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>إلغاء</span>
                        </button>
                        <button type="submit"
                            class="px-7 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-blue-600/15 hover:shadow-lg transition-all cursor-pointer">
                            تأكيد الحجز
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="paymentOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" style="display: none;">

            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" @click="paymentOpen = false">
            </div>

            <div x-show="paymentOpen" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                class="relative bg-white w-full max-w-lg rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right z-10">

                
                <button type="button" @click="paymentOpen = false"
                    class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                    <div
                        class="w-12 h-12 rounded-full bg-violet-50 text-violet-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                        💵</div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">تسجيل وتعديل الدفع</h2>
                        <p class="text-xs text-gray-400 mt-1">تحديث بيانات الرسوم والمدفوعات للموعد</p>
                    </div>
                </div>

                <form :action="paymentAction" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        تسجيل الدفع للمريض: <strong class="text-gray-900" x-text="paymentPatientName"></strong>
                    </p>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">قيمة الكشف / الخدمة (ج.م) *</label>
                        <input type="number" name="fee" x-model="paymentFee" min="0" step="0.01" required
                            @input="paymentPaidAmount = paymentFee"
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">المبلغ المدفوع (ج.م) *</label>
                        <input type="number" name="paid_amount" x-model="paymentPaidAmount" min="0" step="0.01" required
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">طريقة الدفع *</label>
                        <select name="payment_method" x-model="paymentMethod" required
                            class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white font-semibold">
                            <option value="cash">نقداً (خزينة)</option>
                            <option value="card">فيزا / كارت ائتمان</option>
                            <option value="bank_transfer">تحويل بنكي</option>
                            <option value="mobile_wallet">محفظة الكترونية</option>
                        </select>
                    </div>

                    <div class="pt-6 flex justify-end gap-3 border-t border-gray-100 mt-6">
                        <button type="button" @click="paymentOpen = false"
                            class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>إلغاء</span>
                        </button>
                        <button type="submit"
                            class="px-7 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-indigo-600/15 hover:shadow-lg transition-all cursor-pointer">
                            حفظ وتأكيد الدفع
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-data="{
            toasts: [],
            addToast(message, type = 'success') {
                const id = Date.now();
                this.toasts.push({ id, message, type });
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 4000);
            }
        }" x-init="
            <?php if(session('success')): ?> addToast('<?php echo e(session('success')); ?>', 'success'); <?php endif; ?>
            <?php if(session('error')): ?> addToast('<?php echo e(session('error')); ?>', 'error'); <?php endif; ?>
            <?php if(session('warning')): ?> addToast('<?php echo e(session('warning')); ?>', 'warning'); <?php endif; ?>
        " class="fixed bottom-6 left-6 z-50 flex flex-col gap-3 max-w-sm pointer-events-none">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-y-4 scale-90"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200 transform"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/90 backdrop-blur-xl border border-gray-100 shadow-2xl min-w-[320px] pointer-events-auto">

                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" :class="{
                              'bg-emerald-50 text-emerald-600': toast.type === 'success',
                              'bg-rose-50 text-rose-600': toast.type === 'error',
                              'bg-amber-50 text-amber-600': toast.type === 'warning'
                          }">
                        <template x-if="toast.type === 'success'">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </template>
                        <template x-if="toast.type === 'error'">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </template>
                        <template x-if="toast.type === 'warning'">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </template>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800" x-text="toast.message"></p>
                    </div>
                </div>
            </template>
        </div>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/appointments/index.blade.php ENDPATH**/ ?>