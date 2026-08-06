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
     <?php $__env->slot('title', null, []); ?> حجز موعد جديد <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> حجز موعد جديد <?php $__env->endSlot(); ?>

    
    <div x-data="{
        patients: [
            <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                { id: '<?php echo e($patient->id); ?>', name: '<?php echo e(addslashes($patient->name)); ?>', phone: '<?php echo e($patient->phone); ?>' },
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ],
        searchQuery: '',
        selectedPatientId: '<?php echo e(old('patient_id', $patientId ?? '')); ?>',
        selectedPatientName: '',
        dropdownOpen: false,
        appointmentDate: '<?php echo e(old('appointment_date', date('Y-m-d'))); ?>',
        appointmentTime: '<?php echo e(old('appointment_time')); ?>',
        type: '<?php echo e(old('type', 'first_visit')); ?>',
        chiefComplaint: '<?php echo e(old('chief_complaint')); ?>',
        notes: '<?php echo e(old('notes')); ?>',
        hasConflict: false,
        isCheckingConflict: false,
        allowOverride: false,
        slots: [],
        isLoadingSlots: false,
        isClinicClosed: false,
        noWorkingHours: false,
        showQuickAdd: false,
        newPatientName: '',
        newPatientPhone: '',
        newPatientAddress: '',
        newPatientAge: '',
        newPatientGender: 'male',
        newPatientBloodType: '',
        newPatientChronicDiseases: '',
        newPatientAllergies: '',
        newPatientReferredByDoctor: '',
        quickAddError: '',
        isSavingPatient: false,
        quickAddSuccessMsg: '',
        quickAddSubmitted: false,

        togglePreset(type, value) {
            let currentVal = type === 'chronic' ? this.newPatientChronicDiseases : this.newPatientAllergies;
            let items = currentVal.split(',').map(i => i.trim()).filter(i => i.length > 0);
            const index = items.indexOf(value);
            if (index > -1) {
                items.splice(index, 1);
            } else {
                items.push(value);
            }
            const newVal = items.join(', ');
            if (type === 'chronic') {
                this.newPatientChronicDiseases = newVal;
            } else {
                this.newPatientAllergies = newVal;
            }
        },

        isPresetSelected(type, value) {
            let currentVal = type === 'chronic' ? this.newPatientChronicDiseases : this.newPatientAllergies;
            let items = currentVal.split(',').map(i => i.trim()).filter(i => i.length > 0);
            return items.includes(value);
        },

        async submitQuickPatient() {
            this.quickAddSubmitted = true;
            if (!this.newPatientName || !this.newPatientPhone || !this.newPatientAddress) {
                this.quickAddError = 'يرجى ملء جميع الحقول المطلوبة (الاسم، رقم الهاتف، والعنوان بالتفصيل).';
                return;
            }
            this.isSavingPatient = true;
            this.quickAddError = '';
            this.quickAddSuccessMsg = '';
            try {
                const response = await fetch('<?php echo e(route('patients.quick-store')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({
                        name: this.newPatientName,
                        phone: this.newPatientPhone,
                        address: this.newPatientAddress,
                        age: this.newPatientAge,
                        gender: this.newPatientGender,
                        blood_type: this.newPatientBloodType,
                        chronic_diseases: this.newPatientChronicDiseases,
                        allergies: this.newPatientAllergies,
                        referred_by_doctor: this.newPatientReferredByDoctor
                    })
                });
                const data = await response.json();
                if (response.ok && data.success) {
                    const newPatient = data.patient;
                    this.patients.unshift(newPatient);
                    
                    this.selectedPatientId = newPatient.id;
                    this.selectedPatientName = newPatient.name;
                    this.searchQuery = newPatient.name;
                    
                    this.quickAddSuccessMsg = 'تم تسجيل المريض بنجاح واختياره! 🎉';
                    this.quickAddSubmitted = false;
                    
                    this.newPatientName = '';
                    this.newPatientPhone = '';
                    this.newPatientAddress = '';
                    this.newPatientAge = '';
                    this.newPatientGender = 'male';
                    this.newPatientBloodType = '';
                    this.newPatientChronicDiseases = '';
                    this.newPatientAllergies = '';
                    this.newPatientReferredByDoctor = '';
                    
                    setTimeout(() => {
                        this.showQuickAdd = false;
                        this.quickAddSuccessMsg = '';
                    }, 1500);
                } else {
                    this.quickAddError = data.message || 'حدث خطأ أثناء حفظ المريض. يرجى التحقق من البيانات.';
                }
            } catch (error) {
                console.error('Error saving patient:', error);
                this.quickAddError = 'فشل الاتصال بالخادم.';
            } finally {
                this.isSavingPatient = false;
            }
        },

        async fetchAvailableSlots() {
            if (!this.appointmentDate) {
                this.slots = [];
                this.isClinicClosed = false;
                this.noWorkingHours = false;
                return;
            }
            this.isLoadingSlots = true;
            this.isClinicClosed = false;
            this.noWorkingHours = false;
            try {
                const url = `<?php echo e(route('appointments.available-slots')); ?>?date=${this.appointmentDate}`;
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    }
                });
                const data = await response.json();
                if (data.closed) {
                    this.isClinicClosed = true;
                    this.slots = [];
                } else if (data.no_working_hours) {
                    this.noWorkingHours = true;
                    this.slots = [];
                } else {
                    this.slots = data.slots || [];
                    }
            } catch (error) {
                console.error('Error fetching slots:', error);
            } finally {
                this.isLoadingSlots = false;
            }
        },

        async checkSlotConflict() {
            if (!this.appointmentDate || !this.appointmentTime) {
                this.hasConflict = false;
                return;
            }
            this.isCheckingConflict = true;
            try {
                const response = await fetch('<?php echo e(route('appointments.check-conflict')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({
                        appointment_date: this.appointmentDate,
                        appointment_time: this.appointmentTime
                    })
                });
                const data = await response.json();
                this.hasConflict = !!data.conflict;
            } catch (error) {
                console.error('Error checking conflict:', error);
            } finally {
                this.isCheckingConflict = false;
            }
        },

        isBookedSelected() {
            return this.slots.some(s => s.time === this.appointmentTime && !s.is_available);
        },

        init() {
            if (this.selectedPatientId) {
                const patient = this.patients.find(p => p.id == this.selectedPatientId);
                if (patient) {
                    this.selectedPatientName = patient.name;
                    this.searchQuery = patient.name;
                }
            }
            this.$watch('appointmentDate', () => {
                this.fetchAvailableSlots();
                this.checkSlotConflict();
            });
            this.$watch('appointmentTime', () => this.checkSlotConflict());
            this.$watch('showQuickAdd', value => {
                if (!value) {
                    this.quickAddSubmitted = false;
                    this.quickAddError = '';
                }
            });
            this.fetchAvailableSlots();
            this.checkSlotConflict();
        },

        selectPatient(p) {
            this.selectedPatientId = p.id;
            this.selectedPatientName = p.name;
            this.searchQuery = p.name;
            this.dropdownOpen = false;
        },

        clearPatient() {
            this.selectedPatientId = '';
            this.selectedPatientName = '';
            this.searchQuery = '';
        },

        get filteredPatients() {
            if (!this.searchQuery || this.searchQuery === this.selectedPatientName) {
                return this.patients;
            }
            const q = this.searchQuery.toLowerCase();
            return this.patients.filter(p => p.name.toLowerCase().includes(q) || p.phone.includes(q));
        }
    }"
        class="relative bg-white w-full max-w-4xl mx-auto rounded-[2.5rem] border border-gray-100 shadow-2xl p-8 text-right overflow-hidden">

        
        <div
            class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-100/60">
            <div class="flex items-center gap-3">
                <div
                    class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    📅
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">حجز موعد طبي جديد</h2>
                    <p class="text-xs text-gray-400 mt-1">تحديد بيانات المريض وتوقيت الزيارة والشكوى بدقة لتأكيد الحجز
                        الفوري</p>
                </div>
            </div>
        </div>

        
        <form method="POST" action="<?php echo e(route('appointments.store')); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>

            
            <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm shadow-indigo-900/[0.01]">
                <div class="space-y-6">

                    
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-gray-700">المريض *</label>
                        <button type="button" @click="showQuickAdd = !showQuickAdd"
                            class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100/80 px-2.5 py-1 rounded-lg transition-all cursor-pointer flex items-center gap-1">
                            <span x-text="showQuickAdd ? '✖️ إغلاق النموذج' : '➕ إضافة مريض سريع'"></span>
                        </button>
                    </div>
                    <div class="relative">
                        <input type="hidden" name="patient_id" x-model="selectedPatientId" required>

                        
                        <div class="relative flex items-center">
                            <input type="text" x-model="searchQuery" @focus="dropdownOpen = true"
                                @click.away="setTimeout(() => { if (!selectedPatientId) searchQuery = '' }, 200); dropdownOpen = false"
                                placeholder="ابحث باسم المريض أو رقم الهاتف للبدء..."
                                class="w-full rounded-xl border border-gray-200/80 pl-10 pr-11 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold"
                                :class="selectedPatientId ? 'bg-indigo-50/20 border-indigo-200 text-indigo-900' : 'bg-white'"
                                id="patient-search-input">

                            
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center text-gray-400">
                                <template x-if="!selectedPatientId">
                                    🔍
                                </template>
                                <template x-if="selectedPatientId">
                                    <button type="button" @click="clearPatient()"
                                        class="text-xs font-bold text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 p-1.5 rounded-lg transition-colors cursor-pointer">
                                        مسح ❌
                                    </button>
                                </template>
                            </div>

                            
                            <div class="absolute right-4 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>

                        
                        <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute z-20 w-full mt-2 bg-white rounded-2xl border border-gray-100 shadow-2xl max-h-60 overflow-y-auto divide-y divide-gray-50 text-right"
                            style="display: none;">

                            <template x-for="p in filteredPatients" :key="p.id">
                                <button type="button" @click="selectPatient(p)"
                                    class="w-full text-right px-5 py-3 hover:bg-indigo-50/50 flex items-center justify-between text-sm transition-colors cursor-pointer">
                                    <span class="font-bold text-gray-800" x-text="p.name"></span>
                                    <span class="text-xs font-semibold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-lg"
                                        x-text="p.phone" dir="ltr"></span>
                                </button>
                            </template>

                            <div x-show="filteredPatients.length === 0"
                                class="p-4 text-center text-xs text-gray-400 font-semibold bg-gray-50/50">
                                لا توجد نتائج مطابقة.
                                <button type="button"
                                    @click="showQuickAdd = true; newPatientName = searchQuery; dropdownOpen = false;"
                                    class="text-indigo-600 hover:underline font-bold bg-transparent border-0 cursor-pointer">
                                    إضافة مريض جديد ➕
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php $__errorArgs = ['patient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </p>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">تاريخ الموعد *</label>
                        <div class="relative flex items-center">
                            <input type="date" name="appointment_date" x-model="appointmentDate"
                                min="<?php echo e(date('Y-m-d')); ?>" required
                                class="w-full rounded-xl border border-gray-200/80 pr-11 pl-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white font-semibold text-gray-800"
                                dir="ltr">
                            <span class="absolute right-4 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?>

                        </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">وقت الموعد *</label>
                        <div class="relative flex items-center">
                            <input type="time" name="appointment_time" x-model="appointmentTime" required
                                class="w-full rounded-xl border border-gray-200/80 pr-11 pl-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white font-semibold text-gray-800"
                                dir="ltr">
                            <span class="absolute right-4 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['appointment_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?>

                        </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                
                <label for="allow_override_create"
                    class="border rounded-2xl p-4 flex items-center justify-between transition-all duration-300 cursor-pointer select-none block"
                    :class="allowOverride 
                               ? 'bg-gradient-to-l from-amber-50/80 via-orange-50/40 to-white border-amber-300 shadow-md shadow-amber-500/[0.04] scale-[1.005]' 
                               : 'bg-gray-50/50 hover:bg-gray-50/80 border-gray-200/80 hover:border-gray-300'">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg font-bold shadow-sm shrink-0 transition-all duration-300"
                            :class="allowOverride 
                                     ? 'bg-gradient-to-tr from-amber-500 to-orange-500 text-white rotate-12 scale-110 shadow-amber-500/20' 
                                     : 'bg-amber-50 text-amber-600'">
                            ➕
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-extrabold block transition-colors duration-300"
                                :class="allowOverride ? 'text-amber-900' : 'text-gray-900'">تفعيل تمديد المواعيد (موعد
                                إضافي)</span>
                            <p class="text-[10px] font-medium mt-0.5 transition-colors duration-300"
                                :class="allowOverride ? 'text-amber-700/85' : 'text-gray-400'">يسمح بحجز المريض حتى لو
                                كانت جميع المواعيد محجوزة بالكامل أو في حالة تعارض الوقت</p>
                        </div>
                    </div>
                    <div class="relative inline-flex items-center shrink-0">
                        <input type="checkbox" id="allow_override_create" name="allow_override" value="1"
                            x-model="allowOverride" class="sr-only peer">
                        <div
                            class="w-12 h-6.5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-amber-500 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5.5 after:w-5.5 after:transition-all peer-checked:after:translate-x-[22px] rtl:peer-checked:after:-translate-x-[22px] transition-all duration-300">
                        </div>
                    </div>
                </label>

                
                <div x-show="(hasConflict || isBookedSelected()) && !allowOverride"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl p-4 flex items-center gap-3 text-xs font-bold shadow-sm shadow-rose-900/[0.02]"
                    style="display: none;">
                    <span class="text-base">⚠️</span>
                    <span>هذا الميعاد محجوز بالفعل، اختر وقتاً آخر.</span>
                </div>

                
                <div x-show="(hasConflict || isBookedSelected()) && allowOverride"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="bg-gradient-to-l from-amber-50/50 to-orange-50/50 border-2 border-amber-200 text-amber-800 rounded-2xl p-4 flex items-center gap-3 text-xs font-bold shadow-sm"
                    style="display: none;">
                    <span class="text-base">ℹ️</span>
                    <span>هذا الوقت محجوز بالفعل، ولكن سيتم الحجز كموعد إضافي متداخل لأن خيار التمديد مفعّل.</span>
                </div>

                
                <div class="bg-white rounded-3xl border border-gray-100 p-5 shadow-sm shadow-indigo-900/[0.01]">
                    <h4 class="text-xs font-bold text-gray-700 mb-3 flex items-center gap-1.5">
                        <span>🕒</span>
                        <span>المواعيد المتاحة لهذا اليوم (المدة: 25 دقيقة)</span>
                        <template x-if="isLoadingSlots">
                            <span class="text-[10px] text-indigo-500 font-semibold animate-pulse mr-auto">جاري
                                التحميل...</span>
                        </template>
                    </h4>

                    
                    <div x-show="isClinicClosed"
                        class="text-xs text-amber-600 bg-amber-50 border border-amber-100 rounded-xl p-3 font-semibold text-center"
                        style="display: none;">
                        ⚠️ العيادة مغلقة في هذا اليوم. يرجى اختيار تاريخ آخر.
                    </div>

                    
                    <div x-show="noWorkingHours"
                        class="text-xs text-blue-600 bg-blue-50 border border-blue-100 rounded-xl p-3 font-semibold text-center"
                        style="display: none;">
                        ℹ️ لم يتم ضبط ساعات العمل لهذا اليوم. يرجى ضبطها في <a href="<?php echo e(route('settings.edit')); ?>"
                            class="underline font-bold text-blue-700 hover:text-blue-900">الإعدادات</a>.
                    </div>

                    
                    <div x-show="slots.length > 0 && slots.every(slot => !slot.is_available) && !allowOverride"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="mb-4 bg-gradient-to-l from-amber-50 to-orange-50/60 border border-amber-200 text-amber-800 p-4 rounded-2xl text-xs font-semibold flex items-start gap-3 shadow-sm text-right"
                        style="display: none;">
                        <div
                            class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-base">
                            💡</div>
                        <div class="text-right">
                            <p class="font-extrabold text-amber-900 text-xs">جميع مواعيد هذا اليوم محجوزة بالكامل</p>
                            <p class="text-[10px] text-amber-700/90 mt-1 font-medium leading-relaxed">
                                لتمديد المواعيد وإضافة مريض إضافي، قم بتفعيل خيار **"تفعيل تمديد المواعيد (موعد
                                إضافي)"** بالأسفل، ثم اختر التوقيت الذي ترغب في الحجز عليه.
                            </p>
                        </div>
                    </div>

                    
                    <div x-show="!isLoadingSlots && !isClinicClosed && !noWorkingHours && slots.length > 0"
                        class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2" style="display: none;">
                        <template x-for="slot in slots" :key="slot.time">
                            <button type="button"
                                @click="if (slot.is_available || allowOverride) { appointmentTime = slot.time; }"
                                :disabled="!slot.is_available && !allowOverride"
                                class="py-2.5 px-3 rounded-xl text-xs font-bold text-center border transition-all cursor-pointer flex flex-col items-center justify-center min-h-[4rem]"
                                :class="(!slot.is_available && !allowOverride) 
                                            ? 'bg-gray-50 border-gray-100 text-gray-300 line-through cursor-not-allowed opacity-50' 
                                            : (appointmentTime === slot.time 
                                                ? 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-600/10 scale-95 ring-2 ring-indigo-200' 
                                                : (!slot.is_available 
                                                    ? 'bg-amber-50 border-amber-200 text-amber-700 hover:border-amber-300 hover:bg-amber-100 hover:scale-105 active:scale-95' 
                                                    : 'bg-indigo-50/40 border-indigo-100/60 text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200 hover:scale-105 active:scale-95'))">
                                <span x-text="slot.formatted_time"></span>
                                <template x-if="!slot.is_available">
                                    <span class="text-[8px] block mt-0.5 font-bold transition-colors"
                                        :class="appointmentTime === slot.time ? 'text-white/95' : 'text-amber-600/90'">(محجوز
                                        👥)</span>
                                </template>
                            </button>
                        </template>
                    </div>

                    
                    <div x-show="!isLoadingSlots && !isClinicClosed && !noWorkingHours && slots.length === 0"
                        class="text-xs text-gray-400 bg-gray-50/50 rounded-xl p-3 font-semibold text-center"
                        style="display: none;">
                        لا توجد مواعيد متاحة في هذا اليوم.
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">نوع الزيارة *</label>
                        <div class="relative flex items-center">
                            <select name="type" x-model="type" required
                                class="w-full rounded-xl border border-gray-200/80 pr-11 pl-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white appearance-none text-right font-semibold text-gray-800">
                                <option value="first_visit">كشف جديد (زيارة أولى) 🟢</option>
                                <option value="follow_up">متابعة طبية (إعادة) 🔵</option>
                                <option value="emergency">حالة طارئة 🔴</option>
                                <option value="routine_check">فحص دوري 🟡</option>
                            </select>
                            <span class="absolute right-4 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">الشكوى الرئيسية</label>
                        <div class="relative flex items-center">
                            <input type="text" name="chief_complaint" x-model="chiefComplaint"
                                placeholder="مثال: ألم في الصدر، كحة شديدة..."
                                class="w-full rounded-xl border border-gray-200/80 pr-11 pl-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold text-gray-800">
                            <span class="absolute right-4 text-gray-400 shrink-0 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 10h.01M12 14h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                            </span>
                        </div>
                        <?php $__errorArgs = ['chief_complaint'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?>

                        </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">ملاحظات سريرية إضافية</label>
                    <textarea name="notes" x-model="notes" rows="3"
                        placeholder="اكتب أي تفاصيل أو توصيات سريرية أولية هنا..."
                        class="w-full rounded-xl border border-gray-200/80 px-5 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold text-gray-800"></textarea>
                    <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

            </div>
    </div>

    
    <div class="pt-6 flex flex-col sm:flex-row justify-end gap-3 border-t border-gray-100 mt-6">
        
        <a href="<?php echo e(route('appointments.index')); ?>"
            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 flex items-center justify-center gap-2 font-bold text-sm transition-all">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>إلغاء</span>
        </a>
        
        <button type="submit"
            class="w-full sm:w-auto px-7 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white flex items-center justify-center gap-2 font-bold text-sm shadow-md shadow-indigo-600/15 hover:shadow-lg transition-all cursor-pointer">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4h.01M9 16h.01M15 16h.01M9 12h.01M15 12h.01" />
            </svg>
            <span>حفظ وتأكيد الحجز</span>
        </button>
    </div>
    </form>
    
    <div x-show="showQuickAdd" class="fixed inset-0 z-50 overflow-hidden" aria-labelledby="slide-over-title"
        role="dialog" aria-modal="true" style="display: none;">

        <div class="absolute inset-0 overflow-hidden">
            
            <div class="absolute inset-0 bg-black/40 backdrop-blur-md transition-opacity" x-show="showQuickAdd"
                x-transition:enter="ease-in-out duration-500" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-500"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="showQuickAdd = false">
            </div>

            <div class="fixed inset-y-0 right-0 flex max-w-full pl-0 sm:pl-10">
                
                <div class="w-screen max-w-lg transform bg-white shadow-2xl transition-all duration-500 ease-in-out flex flex-col h-full rounded-r-none rounded-l-[2.5rem] border-l border-gray-100/80 overflow-hidden"
                    x-show="showQuickAdd" x-transition:enter="transform transition ease-in-out duration-500"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">

                    
                    <div
                        class="px-6 py-5 bg-gradient-to-l from-indigo-50/60 via-indigo-50/10 to-transparent border-b border-gray-100/60 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-500 to-indigo-600 text-white flex items-center justify-center text-xl shadow-lg shadow-indigo-500/25 shrink-0">
                                👤
                            </div>
                            <div>
                                <h2 class="text-base font-bold text-gray-900" id="slide-over-title">تسجيل مريض جديد
                                    سريعاً</h2>
                                <p class="text-[10px] text-gray-400 mt-1 font-semibold">إدخال البيانات الأساسية
                                    والسريرية بدقة لمزامنتها فورياً</p>
                            </div>
                        </div>
                        <button type="button" @click="showQuickAdd = false"
                            class="w-8 h-8 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center transition-all border border-gray-200/40 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    
                    <div class="flex-1 overflow-y-auto px-6 py-6 space-y-6 text-right">

                        
                        <div
                            class="bg-indigo-50/10 border border-indigo-100/25 rounded-3xl p-5 space-y-4 shadow-sm shadow-indigo-900/[0.01]">
                            <div class="flex items-center gap-2 pb-2 border-b border-indigo-100/30">
                                <span class="text-base">📝</span>
                                <span class="text-xs font-bold text-indigo-900">البيانات الأساسية للمريض</span>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1.5"
                                    :class="quickAddSubmitted && !newPatientName ? 'text-rose-600' : 'text-gray-500'">اسم
                                    المريض بالكامل *</label>
                                <div class="relative flex items-center">
                                    <input type="text" x-model="newPatientName" placeholder="اسم المريض بالكامل..."
                                        class="w-full rounded-xl border pr-10 pl-4 py-2.5 text-xs outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm"
                                        :class="quickAddSubmitted && !newPatientName ? 'border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-100' : 'border-gray-200/80 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100'">
                                    <span class="absolute right-3.5 text-sm pointer-events-none"
                                        :class="quickAddSubmitted && !newPatientName ? 'text-rose-500' : 'text-gray-400'">👤</span>
                                </div>
                                <p x-show="quickAddSubmitted && !newPatientName"
                                    class="text-[9px] text-rose-500 mt-1 font-bold">⚠️ اسم المريض مطلوب.</p>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1.5"
                                    :class="quickAddSubmitted && !newPatientPhone ? 'text-rose-600' : 'text-gray-500'">رقم
                                    الهاتف *</label>
                                <div class="relative flex items-center">
                                    <input type="text" x-model="newPatientPhone"
                                        placeholder="رقم الهاتف (مثل: 010...)..."
                                        class="w-full rounded-xl border pr-10 pl-4 py-2.5 text-xs outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm text-right"
                                        dir="ltr"
                                        :class="quickAddSubmitted && !newPatientPhone ? 'border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-100' : 'border-gray-200/80 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100'">
                                    <span class="absolute right-3.5 text-sm pointer-events-none"
                                        :class="quickAddSubmitted && !newPatientPhone ? 'text-rose-500' : 'text-gray-400'">📞</span>
                                </div>
                                <p x-show="quickAddSubmitted && !newPatientPhone"
                                    class="text-[9px] text-rose-500 mt-1 font-bold">⚠️ رقم الهاتف مطلوب.</p>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1.5"
                                    :class="quickAddSubmitted && !newPatientAddress ? 'text-rose-600' : 'text-gray-500'">العنوان
                                    بالتفصيل *</label>
                                <div class="relative flex items-center">
                                    <input type="text" x-model="newPatientAddress"
                                        placeholder="المحافظة، المدينة، اسم الشارع، رقم العقار..."
                                        class="w-full rounded-xl border pr-10 pl-4 py-2.5 text-xs outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm"
                                        :class="quickAddSubmitted && !newPatientAddress ? 'border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-100' : 'border-gray-200/80 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100'">
                                    <span class="absolute right-3.5 text-sm pointer-events-none"
                                        :class="quickAddSubmitted && !newPatientAddress ? 'text-rose-500' : 'text-gray-400'">📍</span>
                                </div>
                                <p x-show="quickAddSubmitted && !newPatientAddress"
                                    class="text-[9px] text-rose-500 mt-1 font-bold">⚠️ العنوان بالتفصيل مطلوب.</p>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1.5">الطبيب المرشِح / المحيل (اختياري)</label>
                                <div class="relative flex items-center">
                                    <input type="text" x-model="newPatientReferredByDoctor"
                                        placeholder="مثال: د. أحمد محمد..."
                                        class="w-full rounded-xl border border-gray-200/80 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 pr-10 pl-4 py-2.5 text-xs outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm">
                                    <span class="absolute right-3.5 text-sm pointer-events-none text-gray-400">🩺</span>
                                </div>
                            </div>
                        </div>

                        
                        <div
                            class="bg-indigo-50/10 border border-indigo-100/25 rounded-3xl p-5 space-y-4 shadow-sm shadow-indigo-900/[0.01]">
                            <div class="flex items-center gap-2 pb-2 border-b border-indigo-100/30">
                                <span class="text-base">🩺</span>
                                <span class="text-xs font-bold text-indigo-900">المعلومات الديموغرافية والطبية</span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 mb-1.5">العمر
                                        (سنوات)</label>
                                    <div class="relative flex items-center">
                                        <input type="number" x-model="newPatientAge" placeholder="مثال: 35..."
                                            class="w-full rounded-xl border border-gray-200/80 pr-10 pl-4 py-2.5 text-xs focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm">
                                        <span
                                            class="absolute right-3.5 text-gray-400 text-sm pointer-events-none">📅</span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 mb-1.5">النوع *</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <label
                                            class="relative flex items-center justify-center gap-1.5 py-2.5 rounded-xl border cursor-pointer transition-all duration-200 shadow-sm"
                                            :class="newPatientGender === 'male' 
                                                   ? 'border-indigo-600 bg-indigo-50/40 text-indigo-900 shadow-md shadow-indigo-600/5 ring-1 ring-indigo-200' 
                                                   : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'">
                                            <input type="radio" x-model="newPatientGender" value="male" class="sr-only">
                                            <span class="text-xs font-bold">ذكر 👨</span>
                                        </label>

                                        <label
                                            class="relative flex items-center justify-center gap-1.5 py-2.5 rounded-xl border cursor-pointer transition-all duration-200 shadow-sm"
                                            :class="newPatientGender === 'female' 
                                                   ? 'border-indigo-600 bg-indigo-50/40 text-indigo-900 shadow-md shadow-indigo-600/5 ring-1 ring-indigo-200' 
                                                   : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'">
                                            <input type="radio" x-model="newPatientGender" value="female"
                                                class="sr-only">
                                            <span class="text-xs font-bold">أنثى 👩</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-2">
                                <label class="block text-[10px] font-bold text-gray-500 mb-2">فصيلة الدم</label>
                                <div class="grid grid-cols-4 gap-2">
                                    <template x-for="bt in ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']">
                                        <button type="button"
                                            @click="newPatientBloodType = (newPatientBloodType === bt ? '' : bt)"
                                            class="py-2.5 rounded-xl text-xs font-bold border transition-all duration-200 cursor-pointer flex items-center justify-center gap-1 shadow-sm active:scale-95"
                                            :class="newPatientBloodType === bt 
                                                    ? 'bg-rose-500 border-rose-500 text-white shadow-md shadow-rose-500/20 scale-95 ring-2 ring-rose-100' 
                                                    : 'bg-white border-gray-200 text-gray-700 hover:bg-gray-50 hover:border-gray-300'">
                                            <span x-show="newPatientBloodType === bt" class="animate-pulse">🩸</span>
                                            <span x-text="bt"></span>
                                        </button>
                                    </template>
                                </div>
                                <input type="hidden" x-model="newPatientBloodType">
                            </div>
                        </div>

                        
                        <div
                            class="bg-indigo-50/10 border border-indigo-100/25 rounded-3xl p-5 space-y-5 shadow-sm shadow-indigo-900/[0.01]">
                            <div class="flex items-center gap-2 pb-2 border-b border-indigo-100/30">
                                <span class="text-base">📋</span>
                                <span class="text-xs font-bold text-indigo-900">الملف الصحي والتحذيرات الطبية</span>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-600 mb-1.5">الأمراض المزمنة
                                        (مفصولة بفاصلة ,)</label>
                                    <textarea x-model="newPatientChronicDiseases" rows="2"
                                        placeholder="مثال: ضغط الدم, السكري..."
                                        class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-xs focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white placeholder-gray-400/80 text-right font-semibold text-gray-800 shadow-sm"></textarea>

                                    <div class="mt-2.5">
                                        <span class="text-[9px] text-gray-400 block mb-1.5 font-bold">أمثلة شائعة (اضغط
                                            للإضافة / الإلغاء السريع):</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            <template x-for="preset in [
                                                { label: '🩺 ضغط الدم', value: 'ضغط الدم' },
                                                { label: '🍬 السكري', value: 'السكري' },
                                                { label: '🫁 الربو', value: 'الربو' },
                                                { label: '🫀 القلب', value: 'أمراض القلب' },
                                                { label: '🧠 الصرع', value: 'الصرع' },
                                                { label: '📉 الغدة الدرقية', value: 'الغدة الدرقية' },
                                                { label: '🧬 الكوليسترول', value: 'الكوليسترول' }
                                            ]">
                                                <button type="button" @click="togglePreset('chronic', preset.value)"
                                                    class="px-2.5 py-1.5 rounded-full text-[10px] font-semibold transition-all border cursor-pointer active:scale-95 flex items-center gap-1 shadow-sm"
                                                    :class="isPresetSelected('chronic', preset.value)
                                                            ? 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-600/10'
                                                            : 'bg-indigo-50/40 border-indigo-100/40 text-indigo-600 hover:bg-indigo-100/60'">
                                                    <span x-text="preset.label"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-2">
                                    <label class="block text-[10px] font-bold text-gray-600 mb-1.5">الحساسية المسبقة
                                        (مفصولة بفاصلة ,)</label>
                                    <textarea x-model="newPatientAllergies" rows="2"
                                        placeholder="مثال: حساسية البنسلين, حساسية الألبان..."
                                        class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-xs focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white placeholder-gray-400/80 text-right font-semibold text-gray-800 shadow-sm"></textarea>

                                    <div class="mt-2.5">
                                        <span class="text-[9px] text-gray-400 block mb-1.5 font-bold">حساسية شائعة (اضغط
                                            للإضافة / الإلغاء السريع):</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            <template x-for="preset in [
                                                { label: '💊 البنسلين', value: 'حساسية البنسلين' },
                                                { label: '🥜 الفول السوداني', value: 'حساسية الفول السوداني' },
                                                { label: '🌾 الجلوتين', value: 'حساسية الجلوتين' },
                                                { label: '🥚 البيض', value: 'حساسية البيض' },
                                                { label: '🥛 الألبان', value: 'حساسية الألبان' },
                                                { label: '🐝 الحشرات', value: 'حساسية لدغات الحشرات' },
                                                { label: '🍊 الموالح', value: 'حساسية الفواكه الحمضية' }
                                            ]">
                                                <button type="button" @click="togglePreset('allergy', preset.value)"
                                                    class="px-2.5 py-1.5 rounded-full text-[10px] font-semibold transition-all border cursor-pointer active:scale-95 flex items-center gap-1 shadow-sm"
                                                    :class="isPresetSelected('allergy', preset.value)
                                                            ? 'bg-amber-600 border-amber-600 text-white shadow-md shadow-amber-600/10'
                                                            : 'bg-amber-50/40 border-amber-100/40 text-amber-600 hover:bg-amber-100/60'">
                                                    <span x-text="preset.label"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div x-show="quickAddError" x-text="quickAddError"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="text-xs text-rose-600 font-bold bg-rose-50 border border-rose-100 rounded-2xl p-4 shadow-sm shadow-rose-900/[0.01]"
                            style="display: none;"></div>

                        <div x-show="quickAddSuccessMsg" x-text="quickAddSuccessMsg"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="text-xs text-emerald-600 font-bold bg-emerald-50 border border-emerald-100 rounded-2xl p-4 shadow-sm shadow-emerald-900/[0.01]"
                            style="display: none;"></div>

                    </div>

                    
                    <div
                        class="px-6 py-4 bg-gray-50/80 backdrop-blur-md border-t border-gray-100 flex justify-end gap-2 shrink-0">
                        <button type="button" @click="showQuickAdd = false"
                            class="px-5 py-2.5 rounded-xl bg-white hover:bg-gray-100 text-gray-600 border border-gray-200/60 text-xs font-bold transition-all cursor-pointer shadow-sm active:scale-95">
                            إلغاء
                        </button>
                        <button type="button" @click="submitQuickPatient()" :disabled="isSavingPatient"
                            class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-600/15 hover:shadow-lg transition-all cursor-pointer flex items-center gap-2 active:scale-95">
                            <template x-if="isSavingPatient">
                                <span
                                    class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            </template>
                            <span>تسجيل المريض وحفظه 👤</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/appointments/create.blade.php ENDPATH**/ ?>