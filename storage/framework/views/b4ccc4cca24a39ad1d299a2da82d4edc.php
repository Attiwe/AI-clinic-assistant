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
     <?php $__env->slot('title', null, []); ?> إدارة سجلات المرضى <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> سجلات المرضى <?php $__env->endSlot(); ?>

    
    <div x-data="{
        
        isOpen: false,
        isEdit: false,
        actionUrl: '<?php echo e(route('patients.store')); ?>',
        methodField: 'POST',
        patient: {
            id: '',
            name: '',
            phone: '',
            age: '',
            gender: '',
            blood_type: '',
            national_id: '',
            address: '',
            emergency_contact_name: '',
            emergency_contact_phone: '',
            notes: '',
            chronic_disease: '',
            allergies: ''
        },

        openAdd() {
            this.isEdit = false;
            this.actionUrl = '<?php echo e(route('patients.store')); ?>';
            this.methodField = 'POST';
            this.patient = { id: '', name: '', phone: '', age: '', gender: '', blood_type: '', national_id: '', address: '', emergency_contact_name: '', emergency_contact_phone: '', notes: '', chronic_disease: '', allergies: '' };
            this.isOpen = true;
        },

        openEdit(data) {
            this.isEdit = true;
            this.actionUrl = '/patients/' + data.id;
            this.methodField = 'PUT';
            this.patient = { ...data };
            this.isOpen = true;
        },

        
        archiveOpen: false,
        archiveName: '',
        archiveAction: '',
        archiveReason: 'أرشفة روتينية بناءً على رغبة الطبيب',

        openArchive(data) {
            this.archiveName = data.name;
            this.archiveAction = data.action;
            this.archiveReason = 'أرشفة روتينية بناءً على رغبة الطبيب';
            this.archiveOpen = true;
        },

        
        archivedInfoOpen: false,
        archivedPatient: {
            id: '',
            name: '',
            deleted_at: '',
            archive_reason: '',
            restore_url: '',
            force_delete_url: ''
        },

        openArchivedInfo(data) {
            this.archivedPatient = { ...data };
            this.archivedInfoOpen = true;
        }
    }" 
    @open-edit-modal.window="openEdit($event.detail)"
    @open-archive-modal.window="openArchive($event.detail)"
    @open-archived-info.window="openArchivedInfo($event.detail)"
    class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm">

        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-3xl p-6 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">👥</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي المرضى</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e(\App\Models\Patient::withTrashed()->where('doctor_id', auth()->id())->count()); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner shrink-0">✨</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">المرضى النشطون</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e(\App\Models\Patient::where('doctor_id', auth()->id())->count()); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-inner shrink-0">📦</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">سجلات مؤرشفة</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e(\App\Models\Patient::onlyTrashed()->where('doctor_id', auth()->id())->count()); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            
            
            <div class="p-6 md:p-8 border-b border-gray-100/60 bg-gray-50/20">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-6">
                    
                    
                    <div class="flex flex-col md:flex-row gap-4 items-stretch md:items-center flex-1">
                        
                        
                        <form action="<?php echo e(route('patients.index')); ?>" method="GET" id="patients-search-form" class="w-full md:w-80 relative">
                            <?php if($filter): ?>
                                <input type="hidden" name="filter" id="patients-filter-input" value="<?php echo e($filter); ?>">
                            <?php endif; ?>
                            <?php if($appointmentStatus): ?>
                                <input type="hidden" name="status" id="patients-status-input" value="<?php echo e($appointmentStatus); ?>">
                            <?php endif; ?>
                            <input type="text" name="search" id="patients-search-input" value="<?php echo e($searchTerm); ?>" placeholder="ابحث بالاسم، الهاتف، أو الحالة الطبية..." class="w-full pl-4 pr-11 py-3 text-sm rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white" autocomplete="off">
                            <span class="absolute right-4 top-3.5 text-gray-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                        </form>

                        
                        <div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 self-start md:self-auto shrink-0 shadow-inner">
                            <a href="<?php echo e(route('patients.index', ['filter' => 'active', 'search' => $searchTerm, 'status' => $appointmentStatus])); ?>" data-filter="active" class="filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 <?php echo e($filter === 'active' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">النشطون</a>
                            <a href="<?php echo e(route('patients.index', ['filter' => 'imported', 'search' => $searchTerm, 'status' => $appointmentStatus])); ?>" data-filter="imported" class="filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 <?php echo e($filter === 'imported' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">المستوردون</a>
                            <a href="<?php echo e(route('patients.index', ['filter' => 'archived', 'search' => $searchTerm, 'status' => $appointmentStatus])); ?>" data-filter="archived" class="filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 <?php echo e($filter === 'archived' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">المؤرشفون</a>
                            <a href="<?php echo e(route('patients.index', ['filter' => 'all', 'search' => $searchTerm, 'status' => $appointmentStatus])); ?>" data-filter="all" class="filter-tab px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 <?php echo e($filter === 'all' ? 'bg-white text-blue-600 shadow-sm border border-gray-100' : 'text-gray-500 hover:text-gray-900'); ?>">الكل</a>
                        </div>

                    </div>

                    
                    <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
                        
                        
                        <a href="<?php echo e(route('patients.import')); ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-emerald-50 hover:bg-emerald-100/80 text-emerald-700 border border-emerald-200/60 font-bold text-sm shadow-sm hover:shadow transition-all duration-300 cursor-pointer shrink-0 focus:outline-none focus:ring-4 focus:ring-emerald-50">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>استيراد من Excel</span>
                        </a>

                        
                        <div x-data="{ open: false }" @click.away="open = false" class="relative">
                            <button type="button" @click="open = !open" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white hover:bg-gray-50 text-gray-700 border border-gray-200/85 font-bold text-sm shadow-sm hover:shadow transition-all duration-300 cursor-pointer shrink-0 focus:outline-none focus:ring-4 focus:ring-blue-50">
                                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>تصدير السجلات</span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-100" 
                                 x-transition:enter-start="transform opacity-0 scale-95" 
                                 x-transition:enter-end="transform opacity-100 scale-100" 
                                 x-transition:leave="transition ease-in duration-75" 
                                 x-transition:leave-start="transform opacity-100 scale-100" 
                                 x-transition:leave-end="transform opacity-0 scale-95" 
                                 class="absolute left-0 mt-2 w-52 rounded-2xl bg-white border border-gray-100 shadow-xl py-2 z-50 text-right origin-top-left" 
                                 style="display: none;">
                                 
                                <a :href="'<?php echo e(route('patients.export-csv')); ?>?filter=' + '<?php echo e($filter); ?>' + '&status=' + '<?php echo e($appointmentStatus ?? ''); ?>' + '&search=' + encodeURIComponent(document.getElementById('patients-search-input').value)" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-gray-600 hover:text-blue-600 hover:bg-blue-50/50 transition-colors">
                                    <span class="text-base shrink-0">📊</span>
                                    <span>تصدير إلى Excel (CSV)</span>
                                </a>
                                
                                <a :href="'<?php echo e(route('patients.export-pdf')); ?>?filter=' + '<?php echo e($filter); ?>' + '&status=' + '<?php echo e($appointmentStatus ?? ''); ?>' + '&search=' + encodeURIComponent(document.getElementById('patients-search-input').value)" target="_blank" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-gray-600 hover:text-blue-600 hover:bg-blue-50/50 border-t border-gray-50/60 transition-colors">
                                    <span class="text-base shrink-0">📄</span>
                                    <span>تصدير تقرير (PDF)</span>
                                </a>
                            </div>
                        </div>

                        <button type="button" @click="openAdd()" class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/10 hover:shadow-lg transition-all duration-300 cursor-pointer shrink-0">
                            <svg class="w-5 h-5 ml-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            <span>إضافة مريض جديد</span>
                        </button>
                    </div>


                </div>

                
                <div class="my-6 border-t border-gray-100"></div>

                
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-gray-400 ml-2">حالة المواعيد:</span>
                    
                    <?php
                        $appointmentTabs = [
                            ['key' => null, 'label' => 'الكل', 'bg' => 'hover:bg-gray-100', 'activeBg' => 'bg-gray-800 text-white border-gray-800'],
                            ['key' => 'completed', 'label' => 'مكتمل', 'bg' => 'hover:bg-emerald-50 hover:text-emerald-700', 'activeBg' => 'bg-emerald-500 text-white border-emerald-500'],
                            ['key' => 'scheduled', 'label' => 'مجدول', 'bg' => 'hover:bg-blue-50 hover:text-blue-700', 'activeBg' => 'bg-blue-500 text-white border-blue-500'],
                            ['key' => 'missed', 'label' => 'فائت', 'bg' => 'hover:bg-amber-50 hover:text-amber-700', 'activeBg' => 'bg-amber-500 text-white border-amber-500'],
                            ['key' => 'cancelled', 'label' => 'ملغي', 'bg' => 'hover:bg-rose-50 hover:text-rose-700', 'activeBg' => 'bg-rose-500 text-white border-rose-500'],
                        ];
                    ?>

                    <?php $__currentLoopData = $appointmentTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isActive = $appointmentStatus === $tab['key'];
                        ?>
                        <a href="<?php echo e(route('patients.index', ['filter' => $filter, 'search' => $searchTerm, 'status' => $tab['key']])); ?>" 
                           class="filter-tab px-4 py-2 rounded-xl text-xs font-bold border transition-all duration-300 shadow-sm cursor-pointer <?php echo e($isActive ? $tab['activeBg'] : 'bg-white border-gray-200 text-gray-600 ' . $tab['bg']); ?>"
                           data-filter="<?php echo e($tab['key'] ?? ''); ?>"
                           @click.prevent="
                               document.querySelectorAll('.filter-tab').forEach(t => {
                                   if (t.getAttribute('href') && t.getAttribute('href').includes('status=')) {
                                       t.classList.remove('bg-gray-800', 'bg-emerald-500', 'bg-blue-500', 'bg-amber-500', 'bg-rose-500', 'text-white');
                                       t.classList.add('bg-white', 'text-gray-600');
                                   }
                               });
                               $event.target.classList.add('<?php echo e(str_replace('text-white', '', explode(' ', $tab['activeBg'])[0])); ?>', 'text-white');
                               
                               const statusInput = document.getElementById('patients-status-input') || document.createElement('input');
                               if (!document.getElementById('patients-status-input')) {
                                   statusInput.type = 'hidden';
                                   statusInput.id = 'patients-status-input';
                                   statusInput.name = 'status';
                                   document.getElementById('patients-search-form').appendChild(statusInput);
                               }
                               statusInput.value = '<?php echo e($tab['key'] ?? ''); ?>';

                               // Fetch AJAX
                               const manager = window.patientsFilterManagerInstance;
                               if(manager) {
                                   manager.fetchData($event.target.getAttribute('href'));
                               }
                           ">
                            <?php echo e($tab['label']); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

            </div>

            
            <div id="patients-table-container" class="p-6 md:p-8">
                <?php echo $__env->make('patients.partials.table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

        </div>

        
        <div x-show="isOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
             style="display: none;">
             
            
            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" @click="isOpen = false"></div>

            
            <div x-show="isOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                 class="relative bg-white w-full max-w-5xl rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right overflow-hidden z-10 max-h-[92vh] overflow-y-auto">
                 
                
                <button type="button" @click="isOpen = false" class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                
                <div class="mb-8 flex items-center justify-between pb-4 border-b border-gray-100/60">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                            <template x-if="isEdit">
                                <svg class="w-6 h-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </template>
                            <template x-if="!isEdit">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                            </template>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900" x-text="isEdit ? 'تعديل سجل المريض' : 'تسجيل مريض جديد'"></h2>
                            <p class="text-xs text-gray-400 mt-1">تحديث التاريخ المرضي والمعلومات الحيوية للمريض بدقة تامة</p>
                        </div>
                    </div>
                </div>

                
                <form :action="actionUrl" method="POST" class="space-y-6">
                    <?php echo csrf_field(); ?>
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" :value="methodField">
                    </template>



                    
                    <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm shadow-indigo-900/[0.01]">
                        <div class="flex items-center gap-2 mb-6 border-r-4 border-indigo-600 pr-3">
                            <span class="text-indigo-600 text-base shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </span>
                            <h3 class="text-sm font-extrabold text-indigo-900">المعلومات الشخصية والأساسية</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">اسم المريض <span class="text-rose-500">*</span></label>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="name" x-model="patient.name" required class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="الاسم ثلاثي أو رباعي">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">رقم الهاتف (واتساب) <span class="text-rose-500">*</span></label>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="phone" x-model="patient.phone" required class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" dir="ltr" placeholder="01XXXXXXXXX">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">العمر</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="number" name="age" x-model="patient.age" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" min="1" max="150" placeholder="مثال: 32">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">الجنس</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <select name="gender" x-model="patient.gender" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right">
                                        <option value="">-- اختر الجنس --</option>
                                        <option value="male">ذكر</option>
                                        <option value="female">أنثى</option>
                                    </select>
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">فصيلة الدم</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <select name="blood_type" x-model="patient.blood_type" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right font-medium" dir="ltr">
                                        <option value="">-- اختر الفصيلة --</option>
                                        <template x-for="bt in ['A+','A-','B+','B-','AB+','AB-','O+','O-']">
                                            <option :value="bt" x-text="bt"></option>
                                        </template>
                                    </select>
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.483 19A9 9 0 0012 2.583 9 9 0 004.517 19h14.966z" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">الرقم القومي (14 رقم)</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="national_id" x-model="patient.national_id" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" maxlength="14" placeholder="مثال: 295XXXXXXXXXXX">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.333 0 4 .667 4 2v1H5v-1c0-1.333 2.667-2 4-2z" /></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm shadow-indigo-900/[0.01] mt-6">
                        <div class="flex items-center gap-2 mb-6 border-r-4 border-indigo-600 pr-3">
                            <span class="text-indigo-600 text-base shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </span>
                            <h3 class="text-sm font-extrabold text-indigo-900">العنوان وطرق الاتصال</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                            <div class="md:col-span-2">
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">العنوان بالتفصيل</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="address" x-model="patient.address" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="المحافظة، المدينة، اسم الشارع، رقم العقار">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">اسم شخص للطوارئ</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="emergency_contact_name" x-model="patient.emergency_contact_name" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: الزوج، الوالد...">
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">هاتف الطوارئ</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="emergency_contact_phone" x-model="patient.emergency_contact_phone" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-medium" dir="ltr" placeholder="01XXXXXXXXX">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm shadow-indigo-900/[0.01] mt-6">
                        <div class="flex items-center gap-2 mb-6 border-r-4 border-indigo-600 pr-3">
                            <span class="text-indigo-600 text-base shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </span>
                            <h3 class="text-sm font-extrabold text-indigo-900">الملف الطبي للمريض</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">الأمراض المزمنة (مفصولة بفاصلة)</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="conditions[0][value]" x-model="patient.chronic_disease" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: السكر، ضغط الدم...">
                                    <input type="hidden" name="conditions[0][type]" value="chronic_disease">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">الحساسية المسبقة</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="medical_info[allergies][]" x-model="patient.allergies" class="w-full rounded-xl border border-gray-200/80 pl-10 pr-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" placeholder="مثال: بنسلين، حساسية طعام...">
                                    <span class="absolute left-3.5 text-gray-400 shrink-0 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                    </span>
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="text-xs font-bold text-gray-700">ملاحظات الطبيب وتوصيات خاصة</label>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50/70 px-2.5 py-0.5 rounded-md">اختياري</span>
                                </div>
                                <textarea name="notes" x-model="patient.notes" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right" rows="3" placeholder="اكتب أي معلومات طبية إضافية هنا..."></textarea>
                            </div>
                        </div>
                    </div>

                    
                    <div class="pt-6 flex justify-end gap-3 border-t border-gray-100 mt-6">
                        
                        <button type="button" @click="isOpen = false" class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>إلغاء</span>
                        </button>
                        
                        <button type="submit" class="px-7 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-indigo-600/15 hover:shadow-lg transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4h.01M9 16h.01M15 16h.01M9 12h.01M15 12h.01" /></svg>
                            <span x-text="isEdit ? 'حفظ التعديلات' : 'حفظ البيانات'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="archiveOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
             style="display: none;">
             
            
            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" @click="archiveOpen = false"></div>

            
            <div x-show="archiveOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                 class="relative bg-white w-full max-w-md rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right z-10">
                 
                
                <button type="button" @click="archiveOpen = false" class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                    <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center text-xl shadow-inner shrink-0">⚠️</div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">أرشفة ملف المريض</h2>
                        <p class="text-xs text-gray-400 mt-1">سيتم تجميد السجل ونقله لقسم الأرشيف</p>
                    </div>
                </div>

                <form :action="archiveAction" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <p class="text-sm text-gray-600">
                        هل أنت متأكد من أرشفة سجل المريض: <strong class="text-gray-900" x-text="archiveName"></strong>؟
                    </p>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">سبب الأرشفة</label>
                        <select name="archive_reason" x-model="archiveReason" class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right font-semibold text-gray-800">
                            <option value="أرشفة روتينية بناءً على رغبة الطبيب">أرشفة روتينية بناءً على رغبة الطبيب</option>
                            <option value="شفاء المريض بالكامل">شفاء المريض بالكامل</option>
                            <option value="انتقال المريض لعيادة أخرى">انتقال المريض لعيادة أخرى</option>
                            <option value="انقطاع المريض عن الزيارة">انقطاع المريض عن الزيارة</option>
                            <option value="عدم التزام المريض بالتعليمات">عدم التزام المريض بالتعليمات</option>
                        </select>
                    </div>

                    <div class="pt-6 flex justify-end gap-3 border-t border-gray-100 mt-6">
                        <button type="button" @click="archiveOpen = false" class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>إلغاء</span>
                        </button>
                        <button type="submit" class="px-7 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-rose-600/15 hover:shadow-lg transition-all cursor-pointer">
                            تأكيد الأرشفة
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="archivedInfoOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
             style="display: none;">
             
            
            <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" @click="archivedInfoOpen = false"></div>

            
            <div x-show="archivedInfoOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                 class="relative bg-white w-full max-w-lg rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right z-10">
                 
                
                <button type="button" @click="archivedInfoOpen = false" class="absolute top-6 left-6 w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 shadow-sm cursor-pointer z-20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100/60 mb-6">
                    <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-xl shadow-inner shrink-0">📦</div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">سجل مؤرشف - تفاصيل الملف</h2>
                        <p class="text-xs text-gray-400 mt-1">ملف طبي مؤرشف ولا يظهر بالمرضى النشطين</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 space-y-2.5">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400 font-bold">اسم المريض</span>
                            <span class="text-gray-800 font-bold" x-text="archivedPatient.name"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400 font-bold">تاريخ الأرشفة</span>
                            <span class="text-gray-800 font-bold" x-text="archivedPatient.deleted_at"></span>
                        </div>
                        <div class="border-t border-gray-200/50 my-2 pt-2">
                            <span class="text-xs text-gray-400 font-bold block mb-1">سبب أرشفة الملف</span>
                            <p class="text-xs text-amber-700 bg-amber-50 p-2.5 rounded-xl border border-amber-100 leading-relaxed font-semibold" x-text="archivedPatient.archive_reason"></p>
                        </div>
                    </div>

                    <div class="p-3.5 bg-rose-50/50 rounded-2xl border border-rose-100 flex items-start gap-2.5">
                        <span class="text-sm shrink-0">⚠️</span>
                        <p class="text-[10px] text-rose-700 leading-relaxed font-semibold">
                            <strong>ملاحظة هامة:</strong> الحذف النهائي سيؤدي إلى مسح المريض وكافة المواعيد، السجلات الطبية والروشتات التابعة له بالكامل ولا يمكن التراجع عنه.
                        </p>
                    </div>

                    <div class="pt-6 flex justify-between items-center gap-2 border-t border-gray-100 mt-6">
                        
                        <form :action="archivedPatient.force_delete_url" method="POST" class="inline" @submit="return confirm('تحذير: هل أنت متأكد من حذف هذا المريض نهائياً؟ لا يمكن التراجع عن هذا الإجراء وسيتم مسح كافة سجلاته.');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors cursor-pointer">
                                حذف نهائي
                            </button>
                        </form>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="archivedInfoOpen = false" class="px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all cursor-pointer">
                                إغلاق
                            </button>
                            
                            
                            <form :action="archivedPatient.restore_url" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="px-7 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-emerald-600/15 hover:shadow-lg transition-all cursor-pointer">
                                    استعادة السجل
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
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
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/90 backdrop-blur-xl border border-gray-100 shadow-2xl min-w-[320px] pointer-events-auto">
                     
                     <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                          :class="{
                              'bg-emerald-50 text-emerald-600': toast.type === 'success',
                              'bg-rose-50 text-rose-600': toast.type === 'error',
                              'bg-amber-50 text-amber-600': toast.type === 'warning'
                          }">
                          <template x-if="toast.type === 'success'">
                              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                          </template>
                          <template x-if="toast.type === 'error'">
                              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                          </template>
                          <template x-if="toast.type === 'warning'">
                              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                          </template>
                     </div>
                     
                     <div class="flex-1">
                         <p class="text-sm font-bold text-gray-800" x-text="toast.message"></p>
                     </div>
                </div>
            </template>
        </div>

    </div>

    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Keep instance reference for Alpine components to use
            setTimeout(() => {
                const searchInput = document.getElementById('patients-search-input');
                if (searchInput) {
                    // Check if it's already instantiated
                    const activeManagers = Array.from(document.querySelectorAll('#patients-table-container')).map(el => {
                        // Locate the bound filter manager
                        return new SaaSFilterManager({
                            containerId: 'patients-table-container',
                            searchFormId: 'patients-search-form',
                            searchInputId: 'patients-search-input',
                            filterTabClass: 'filter-tab',
                            filterInputId: 'patients-filter-input',
                            endpoint: '/patients'
                        });
                    });
                    if (activeManagers.length > 0) {
                        window.patientsFilterManagerInstance = activeManagers[0];
                    }
                }
            }, 100);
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/index.blade.php ENDPATH**/ ?>