<?php
    $patientsForModal = \App\Models\Patient::where('doctor_id', auth()->id())->orderBy('name')->get();
?>

<div x-data="{
    open: <?php echo e($errors->has('patient_id') || $errors->has('appointment_date') || $errors->has('appointment_time') || $errors->has('type') || $errors->has('chief_complaint') ? 'true' : 'false'); ?>,
    patients: [
        <?php $__currentLoopData = $patientsForModal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            { id: '<?php echo e($patient->id); ?>', name: '<?php echo e(addslashes($patient->name)); ?>', phone: '<?php echo e($patient->phone); ?>' },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ],
    searchQuery: '',
    selectedPatientId: '<?php echo e(old('patient_id')); ?>',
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

    openModal(detail) {
        this.open = true;
        if (detail && detail.patientId) {
            this.selectedPatientId = detail.patientId;
            const patient = this.patients.find(p => p.id == detail.patientId);
            if (patient) {
                this.selectedPatientName = patient.name;
                this.searchQuery = patient.name;
            }
        }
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
}" @open-booking-modal.window="openModal($event.detail)" x-show="open" class="fixed inset-0 z-50"
    style="display: none;">

    
    <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity" x-show="open"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="open = false"></div>

    
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-start justify-center p-4 md:p-8">
            
            <div class="relative bg-white w-full max-w-4xl rounded-[2rem] shadow-[0_25px_60px_-12px_rgba(0,0,0,0.15)] text-right my-4 md:my-8 overflow-hidden border border-gray-100"
                x-show="open" @click.stop x-transition:enter="transition ease-out duration-400 transform"
                x-transition:enter-start="opacity-0 translate-y-12 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-12 scale-95">

                
                <div class="relative bg-gradient-to-l from-blue-600 via-blue-700 to-sky-800 px-8 py-7 overflow-hidden">
                    
                    <div
                        class="absolute top-0 left-0 w-40 h-40 bg-white/5 rounded-full -translate-x-16 -translate-y-16">
                    </div>
                    <div
                        class="absolute bottom-0 right-0 w-32 h-32 bg-white/5 rounded-full translate-x-10 translate-y-10">
                    </div>
                    <div class="absolute top-1/2 left-1/3 w-20 h-20 bg-white/[0.03] rounded-full"></div>

                    
                    <button type="button" @click="open = false"
                        class="absolute top-5 left-5 w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white/70 hover:text-white flex items-center justify-center transition-all backdrop-blur-sm cursor-pointer z-20 border border-white/10">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <div class="relative z-10 flex items-center gap-4">
                        <div
                            class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center text-2xl shrink-0 border border-white/10 shadow-lg">
                            <span class="animate-pulse">📅</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-extrabold text-white tracking-tight">حجز موعد طبي جديد</h2>
                            <p class="text-xs text-blue-100 mt-1 font-medium">تحديد بيانات المريض وتوقيت الزيارة والشكوى
                                بدقة لتأكيد الحجز الفوري</p>
                        </div>
                    </div>
                </div>

                
                <form method="POST" action="<?php echo e(route('appointments.store')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="p-8 space-y-8">

                        
                        <div>
                            <div class="flex items-center gap-2.5 mb-4">
                                <div
                                    class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                                    👤</div>
                                <h3 class="text-sm font-extrabold text-gray-900">اختيار المريض</h3>
                                <div class="flex-1 h-px bg-gradient-to-l from-transparent via-gray-200 to-transparent">
                                </div>
                                <button type="button" @click="showQuickAdd = !showQuickAdd"
                                    class="text-[11px] font-bold text-blue-600 hover:text-white bg-blue-50/80 hover:bg-blue-600 px-3 py-1.5 rounded-lg transition-all duration-300 cursor-pointer flex items-center gap-1.5 border border-blue-100 hover:border-blue-600 hover:shadow-md hover:shadow-blue-600/20">
                                    <span x-text="showQuickAdd ? '✖️ إغلاق' : '➕ مريض جديد'"></span>
                                </button>
                            </div>

                            <div class="relative">
                                <input type="hidden" name="patient_id" x-model="selectedPatientId" required>

                                <div class="relative flex items-center group">
                                    <input type="text" x-model="searchQuery" @focus="dropdownOpen = true"
                                        @click.away="setTimeout(() => { if (!selectedPatientId) searchQuery = '' }, 200); dropdownOpen = false"
                                        placeholder="ابحث باسم المريض أو رقم الهاتف للبدء..."
                                        class="w-full rounded-2xl border-2 border-gray-200 pl-12 pr-12 py-3.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-gray-50/50 hover:bg-white focus:bg-white placeholder-gray-400/70 text-right font-semibold"
                                        :class="selectedPatientId ? 'bg-emerald-50/50 !border-emerald-300 text-emerald-900 !ring-emerald-100' : ''"
                                        id="modal-patient-search-input">

                                    <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center">
                                        <template x-if="!selectedPatientId">
                                            <span
                                                class="text-gray-400 group-focus-within:text-blue-500 transition-colors">🔍</span>
                                        </template>
                                        <template x-if="selectedPatientId">
                                            <button type="button" @click="clearPatient()"
                                                class="text-[10px] font-bold text-rose-500 hover:text-white bg-rose-50 hover:bg-rose-500 px-2 py-1 rounded-lg transition-all duration-200 cursor-pointer border border-rose-100 hover:border-rose-500">
                                                مسح ✕
                                            </button>
                                        </template>
                                    </div>

                                    <div class="absolute right-4 shrink-0 pointer-events-none">
                                        <template x-if="!selectedPatientId">
                                            <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </template>
                                        <template x-if="selectedPatientId">
                                            <span class="text-emerald-500 text-lg">✅</span>
                                        </template>
                                    </div>
                                </div>

                                
                                <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 translate-y-2"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="absolute z-20 w-full mt-2 bg-white rounded-2xl border border-gray-100 shadow-2xl shadow-gray-900/10 max-h-60 overflow-y-auto text-right"
                                    style="display: none;">

                                    <template x-for="p in filteredPatients" :key="p.id">
                                        <button type="button" @click="selectPatient(p)"
                                            class="w-full text-right px-5 py-3.5 hover:bg-blue-50 flex items-center justify-between text-sm transition-all cursor-pointer border-b border-gray-50 last:border-0">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold shrink-0"
                                                    x-text="p.name.charAt(0)"></div>
                                                <span class="font-bold text-gray-800" x-text="p.name"></span>
                                            </div>
                                            <span
                                                class="text-[11px] font-semibold text-gray-400 bg-gray-100 px-2.5 py-1 rounded-lg"
                                                x-text="p.phone" dir="ltr"></span>
                                        </button>
                                    </template>

                                    <div x-show="filteredPatients.length === 0"
                                        class="p-5 text-center text-xs text-gray-400 font-semibold bg-gray-50/50">
                                        لا توجد نتائج مطابقة.
                                        <button type="button"
                                            @click="showQuickAdd = true; newPatientName = searchQuery; dropdownOpen = false;"
                                            class="text-blue-600 hover:underline font-bold bg-transparent border-0 cursor-pointer">
                                            إضافة مريض جديد ➕
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php $__errorArgs = ['patient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-rose-500 mt-2 font-bold flex items-center gap-1"><span>⚠️</span>
                                    <?php echo e($message); ?>

                            </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div>
                            <div class="flex items-center gap-2.5 mb-4">
                                <div
                                    class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                                    📅</div>
                                <h3 class="text-sm font-extrabold text-gray-900">التاريخ والوقت</h3>
                                <div class="flex-1 h-px bg-gradient-to-l from-transparent via-gray-200 to-transparent">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-2">تاريخ الموعد <span
                                            class="text-rose-400">*</span></label>
                                    <div class="relative flex items-center group">
                                        <input type="date" name="appointment_date" x-model="appointmentDate"
                                            min="<?php echo e(date('Y-m-d')); ?>" required
                                            class="w-full rounded-2xl border-2 border-gray-200 pr-12 pl-4 py-3.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-gray-50/50 hover:bg-white focus:bg-white font-semibold text-gray-800"
                                            dir="ltr">
                                        <span
                                            class="absolute right-4 text-gray-300 group-focus-within:text-blue-500 transition-colors pointer-events-none">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️
                                            <?php echo e($message); ?>

                                    </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-2">وقت الموعد <span
                                            class="text-rose-400">*</span></label>
                                    <div class="relative flex items-center group">
                                        <input type="time" name="appointment_time" x-model="appointmentTime" required
                                            class="w-full rounded-2xl border-2 border-gray-200 pr-12 pl-4 py-3.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-gray-50/50 hover:bg-white focus:bg-white font-semibold text-gray-800"
                                            dir="ltr">
                                        <span
                                            class="absolute right-4 text-gray-300 group-focus-within:text-blue-500 transition-colors pointer-events-none">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <?php $__errorArgs = ['appointment_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️
                                            <?php echo e($message); ?>

                                    </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>

                        
                        <label for="allow_override_modal"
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
                                        :class="allowOverride ? 'text-amber-900' : 'text-gray-900'">تفعيل تمديد المواعيد
                                        (موعد إضافي)</span>
                                    <p class="text-[10px] font-medium mt-0.5 transition-colors duration-300"
                                        :class="allowOverride ? 'text-amber-700/85' : 'text-gray-400'">يسمح بحجز المريض
                                        حتى لو كانت جميع المواعيد محجوزة بالكامل أو في حالة تعارض الوقت</p>
                                </div>
                            </div>
                            <div class="relative inline-flex items-center shrink-0">
                                <input type="checkbox" id="allow_override_modal" name="allow_override" value="1"
                                    x-model="allowOverride" class="sr-only peer">
                                <div
                                    class="w-12 h-6.5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-amber-500 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5.5 after:w-5.5 after:transition-all peer-checked:after:translate-x-[22px] rtl:peer-checked:after:-translate-x-[22px] transition-all duration-300">
                                </div>
                            </div>
                        </label>

                        
                        <div x-show="(hasConflict || isBookedSelected()) && !allowOverride"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="bg-gradient-to-l from-rose-50 to-red-50 border-2 border-rose-200 text-rose-700 rounded-2xl p-4 flex items-center gap-3 text-xs font-bold shadow-sm animate-pulse"
                            style="display: none;">
                            <div
                                class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center shrink-0 text-base">
                                ⚠️</div>
                            <span>هذا الميعاد محجوز بالفعل، اختر وقتاً آخر.</span>
                        </div>

                        
                        <div x-show="(hasConflict || isBookedSelected()) && allowOverride"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="bg-gradient-to-l from-amber-50/50 to-orange-50/50 border-2 border-amber-200 text-amber-800 rounded-2xl p-4 flex items-center gap-3 text-xs font-bold shadow-sm"
                            style="display: none;">
                            <div
                                class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-base">
                                ℹ️</div>
                            <span>هذا الوقت محجوز بالفعل، ولكن سيتم الحجز كموعد إضافي متداخل لأن خيار التمديد
                                مفعّل.</span>
                        </div>

                        
                        <div
                            class="bg-gradient-to-br from-gray-50/80 to-blue-50/30 rounded-2xl border border-gray-200/60 p-5 relative overflow-hidden">
                            <div
                                class="absolute top-0 right-0 w-24 h-24 bg-blue-100/20 rounded-full -translate-y-8 translate-x-8">
                            </div>
                            <h4 class="text-xs font-extrabold text-gray-700 mb-4 flex items-center gap-2 relative z-10">
                                <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center text-xs">🕒
                                </div>
                                <span>المواعيد المتاحة لهذا اليوم</span>
                                <span
                                    class="text-[10px] font-medium text-gray-400 bg-white px-2 py-0.5 rounded-full border border-gray-100">(المدة:
                                    25 دقيقة)</span>
                                <template x-if="isLoadingSlots">
                                    <span
                                        class="text-[10px] text-blue-500 font-semibold animate-pulse mr-auto flex items-center gap-1">
                                        <span
                                            class="w-3 h-3 border-2 border-blue-500 border-t-transparent rounded-full animate-spin"></span>
                                        جاري التحميل...
                                    </span>
                                </template>
                            </h4>

                            
                            <div x-show="isClinicClosed"
                                class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl p-4 font-semibold text-center"
                                style="display: none;">
                                ⚠️ العيادة مغلقة في هذا اليوم. يرجى اختيار تاريخ آخر.
                            </div>

                            
                            <div x-show="noWorkingHours"
                                class="text-xs text-blue-700 bg-blue-50 border border-blue-200 rounded-xl p-4 font-semibold text-center"
                                style="display: none;">
                                ℹ️ لم يتم ضبط ساعات العمل لهذا اليوم. يرجى ضبطها في <a
                                    href="<?php echo e(route('settings.edit')); ?>"
                                    class="underline font-bold text-blue-800 hover:text-blue-900">الإعدادات</a>.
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
                                    <p class="font-extrabold text-amber-900 text-xs">جميع مواعيد هذا اليوم محجوزة
                                        بالكامل</p>
                                    <p class="text-[10px] text-amber-700/90 mt-1 font-medium leading-relaxed">
                                        لتمديد المواعيد وإضافة مريض إضافي، قم بتفعيل خيار **"تفعيل تمديد المواعيد (موعد
                                        إضافي)"** بالأسفل، ثم اختر التوقيت الذي ترغب في الحجز عليه.
                                    </p>
                                </div>
                            </div>

                            
                            <div x-show="!isLoadingSlots && !isClinicClosed && !noWorkingHours && slots.length > 0"
                                class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2.5 relative z-10"
                                style="display: none;">
                                <template x-for="slot in slots" :key="slot.time">
                                    <button type="button"
                                        @click="if (slot.is_available || allowOverride) { appointmentTime = slot.time; }"
                                        :disabled="!slot.is_available && !allowOverride"
                                        class="py-3 px-3 rounded-xl text-xs font-bold text-center border-2 transition-all duration-200 cursor-pointer flex flex-col items-center justify-center min-h-[4.5rem]"
                                        :class="(!slot.is_available && !allowOverride) 
                                                ? 'bg-gray-100/80 border-gray-200/50 text-gray-300 line-through cursor-not-allowed opacity-40' 
                                                : (appointmentTime === slot.time 
                                                    ? 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-600/25 scale-[0.97] ring-4 ring-blue-200/50' 
                                                    : (!slot.is_available 
                                                        ? 'bg-amber-50 border-amber-200 text-amber-700 hover:border-amber-300 hover:bg-amber-100 hover:scale-105 active:scale-95' 
                                                        : 'bg-white border-gray-200/80 text-gray-700 hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 hover:scale-105 hover:shadow-md active:scale-95'))">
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
                                class="text-xs text-gray-400 bg-white/80 rounded-xl p-4 font-semibold text-center border border-gray-100"
                                style="display: none;">
                                لا توجد مواعيد متاحة في هذا اليوم.
                            </div>
                        </div>

                        
                        <div>
                            <div class="flex items-center gap-2.5 mb-4">
                                <div
                                    class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                                    🩺</div>
                                <h3 class="text-sm font-extrabold text-gray-900">تفاصيل الزيارة</h3>
                                <div class="flex-1 h-px bg-gradient-to-l from-transparent via-gray-200 to-transparent">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-2">نوع الزيارة <span
                                            class="text-rose-400">*</span></label>
                                    <div class="relative flex items-center group">
                                        <select name="type" x-model="type" required
                                            class="w-full rounded-2xl border-2 border-gray-200 pr-12 pl-4 py-3.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-gray-50/50 hover:bg-white focus:bg-white appearance-none text-right font-semibold text-gray-800">
                                            <option value="first_visit">🟢 كشف جديد (زيارة أولى)</option>
                                            <option value="follow_up">🔵 متابعة طبية (إعادة)</option>
                                            <option value="emergency">🔴 حالة طارئة</option>
                                            <option value="routine_check">🟡 فحص دوري</option>
                                        </select>
                                        <span
                                            class="absolute right-4 text-gray-300 group-focus-within:text-blue-500 transition-colors pointer-events-none">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?>

                                    </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-2">الشكوى الرئيسية</label>
                                    <div class="relative flex items-center group">
                                        <input type="text" name="chief_complaint" x-model="chiefComplaint"
                                            placeholder="مثال: ألم في الصدر، كحة شديدة..."
                                            class="w-full rounded-2xl border-2 border-gray-200 pr-12 pl-4 py-3.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-gray-50/50 hover:bg-white focus:bg-white placeholder-gray-400/60 text-right font-semibold text-gray-800">
                                        <span
                                            class="absolute right-4 text-gray-300 group-focus-within:text-blue-500 transition-colors pointer-events-none">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M8 10h.01M12 14h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <?php $__errorArgs = ['chief_complaint'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️
                                            <?php echo e($message); ?>

                                    </p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>

                            <div class="mt-5">
                                <label class="block text-xs font-bold text-gray-600 mb-2">ملاحظات سريرية إضافية</label>
                                <textarea name="notes" x-model="notes" rows="3"
                                    placeholder="اكتب أي تفاصيل أو توصيات سريرية أولية هنا..."
                                    class="w-full rounded-2xl border-2 border-gray-200 px-5 py-3.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300 bg-gray-50/50 hover:bg-white focus:bg-white placeholder-gray-400/60 text-right font-semibold text-gray-800 resize-none"></textarea>
                                <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-xs text-rose-500 mt-1.5 font-bold">⚠️ <?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                    </div>

                    
                    <div
                        class="px-8 py-5 bg-gray-50/80 border-t border-gray-100 flex items-center justify-between gap-3">
                        <p class="text-[11px] text-gray-400 font-medium hidden md:block">تأكد من صحة جميع البيانات قبل
                            الحفظ</p>
                        <div class="flex items-center gap-3 mr-auto">
                            
                            <button type="button" @click="open = false"
                                class="px-6 py-3 rounded-xl bg-white hover:bg-gray-100 text-gray-600 border-2 border-gray-200 hover:border-gray-300 flex items-center justify-center gap-2 font-bold text-sm transition-all duration-200 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>إلغاء</span>
                            </button>
                            
                            <button type="submit"
                                class="px-8 py-3 rounded-xl bg-gradient-to-l from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white flex items-center justify-center gap-2.5 font-bold text-sm shadow-lg shadow-blue-600/25 hover:shadow-xl hover:shadow-blue-600/30 transition-all duration-200 cursor-pointer active:scale-[0.97]">
                                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>حفظ وتأكيد الحجز</span>
                            </button>
                        </div>
                    </div>
                </form>

            </div> 
        </div>
    </div>

    
    <div class="fixed inset-y-0 right-0 flex max-w-full z-50" x-show="showQuickAdd" style="display: none;"
        x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-200">

        
        <div class="fixed inset-0 bg-black/30 backdrop-blur-xs lg:hidden" @click="showQuickAdd = false"></div>

        
        <div class="relative w-screen max-w-lg transform bg-white shadow-2xl transition-all duration-500 ease-in-out flex flex-col h-full rounded-r-none rounded-l-[2.5rem] border-l border-gray-100/80 overflow-hidden"
            x-show="showQuickAdd" x-transition:enter="transform transition ease-in-out duration-500"
            x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in-out duration-500" x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full">

            
            <div
                class="px-6 py-5 bg-gradient-to-l from-blue-50/60 via-blue-50/10 to-transparent border-b border-gray-100/60 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-500 to-blue-600 text-white flex items-center justify-center text-xl shadow-lg shadow-blue-500/25 shrink-0">
                        👤
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900" id="slide-over-title">تسجيل مريض جديد سريعاً</h2>
                        <p class="text-[10px] text-gray-400 mt-1 font-semibold">إدخال البيانات الأساسية والسريرية بدقة
                            لمزامنتها فورياً</p>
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

            
            <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6 space-y-6 text-right">

                
                <div
                    class="bg-blue-50/10 border border-blue-100/25 rounded-3xl p-4 sm:p-5 space-y-4 shadow-sm shadow-blue-900/[0.01]">
                    <div class="flex items-center gap-2 pb-2 border-b border-blue-100/30">
                        <span class="text-base">📝</span>
                        <span class="text-xs font-bold text-blue-900">البيانات الأساسية للمريض</span>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 mb-1.5"
                            :class="quickAddSubmitted && !newPatientName ? 'text-rose-600' : 'text-gray-500'">اسم المريض
                            بالكامل *</label>
                        <div class="relative flex items-center">
                            <input type="text" x-model="newPatientName" placeholder="اسم المريض بالكامل..."
                                class="w-full rounded-xl border pr-10 pl-4 py-2.5 text-xs outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm"
                                :class="quickAddSubmitted && !newPatientName ? 'border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-100' : 'border-gray-200/80 focus:border-blue-500 focus:ring-4 focus:ring-blue-100'">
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
                            <input type="text" x-model="newPatientPhone" placeholder="رقم الهاتف (مثل: 010...)..."
                                class="w-full rounded-xl border pr-10 pl-4 py-2.5 text-xs outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm text-right"
                                dir="ltr"
                                :class="quickAddSubmitted && !newPatientPhone ? 'border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-100' : 'border-gray-200/80 focus:border-blue-500 focus:ring-4 focus:ring-blue-100'">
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
                                :class="quickAddSubmitted && !newPatientAddress ? 'border-rose-500 focus:border-rose-500 focus:ring-4 focus:ring-rose-100' : 'border-gray-200/80 focus:border-blue-500 focus:ring-4 focus:ring-blue-100'">
                            <span class="absolute right-3.5 text-sm pointer-events-none"
                                :class="quickAddSubmitted && !newPatientAddress ? 'text-rose-500' : 'text-gray-400'">📍</span>
                        </div>
                        <p x-show="quickAddSubmitted && !newPatientAddress"
                            class="text-[9px] text-rose-500 mt-1 font-bold">⚠️ العنوان بالتفصيل مطلوب.</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 mb-1.5">الطبيب المرشِح / المحيل
                            (اختياري)</label>
                        <div class="relative flex items-center">
                            <input type="text" x-model="newPatientReferredByDoctor" placeholder="مثال: د. أحمد محمد..."
                                class="w-full rounded-xl border border-gray-200/80 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 pr-10 pl-4 py-2.5 text-xs outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm">
                            <span class="absolute right-3.5 text-sm pointer-events-none text-gray-400">🩺</span>
                        </div>
                    </div>
                </div>

                
                <div
                    class="bg-blue-50/10 border border-blue-100/25 rounded-3xl p-4 sm:p-5 space-y-4 shadow-sm shadow-blue-900/[0.01]">
                    <div class="flex items-center gap-2 pb-2 border-b border-blue-100/30">
                        <span class="text-base">🩺</span>
                        <span class="text-xs font-bold text-blue-900">المعلومات الديموغرافية والطبية</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 mb-1.5">العمر (سنوات)</label>
                            <div class="relative flex items-center">
                                <input type="number" x-model="newPatientAge" placeholder="مثال: 35..."
                                    class="w-full rounded-xl border border-gray-200/80 pr-10 pl-4 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all bg-white font-semibold text-gray-800 shadow-sm">
                                <span class="absolute right-3.5 text-gray-400 text-sm pointer-events-none">📅</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 mb-1.5">النوع *</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label
                                    class="relative flex items-center justify-center gap-1.5 py-2.5 rounded-xl border cursor-pointer transition-all duration-200 shadow-sm"
                                    :class="newPatientGender === 'male' 
                                            ? 'border-blue-600 bg-blue-50/40 text-blue-900 shadow-md shadow-blue-600/5 ring-1 ring-blue-200' 
                                            : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'">
                                    <input type="radio" x-model="newPatientGender" value="male" class="sr-only">
                                    <span class="text-xs font-bold">ذكر 👨</span>
                                </label>

                                <label
                                    class="relative flex items-center justify-center gap-1.5 py-2.5 rounded-xl border cursor-pointer transition-all duration-200 shadow-sm"
                                    :class="newPatientGender === 'female' 
                                            ? 'border-blue-600 bg-blue-50/40 text-blue-900 shadow-md shadow-blue-600/5 ring-1 ring-blue-200' 
                                            : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'">
                                    <input type="radio" x-model="newPatientGender" value="female" class="sr-only">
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
                    class="bg-blue-50/10 border border-blue-100/25 rounded-3xl p-4 sm:p-5 space-y-5 shadow-sm shadow-blue-900/[0.01]">
                    <div class="flex items-center gap-2 pb-2 border-b border-blue-100/30">
                        <span class="text-base">📋</span>
                        <span class="text-xs font-bold text-blue-900">الملف الصحي والتحذيرات الطبية</span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-600 mb-1.5">الأمراض المزمنة (مفصولة
                                بفاصلة ,)</label>
                            <textarea x-model="newPatientChronicDiseases" rows="2"
                                placeholder="مثال: ضغط الدم, السكري..."
                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all bg-white placeholder-gray-400/80 text-right font-semibold text-gray-800 shadow-sm"></textarea>

                            <div class="mt-2.5">
                                <span class="text-[9px] text-gray-400 block mb-1.5 font-bold">أمثلة شائعة (اضغط للإضافة
                                    / الإلغاء السريع):</span>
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
                                                     ? 'bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-600/10'
                                                     : 'bg-blue-50/40 border-blue-100/40 text-blue-600 hover:bg-blue-100/60'">
                                            <span x-text="preset.label"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <label class="block text-[10px] font-bold text-gray-600 mb-1.5">الحساسية المسبقة (مفصولة
                                بفاصلة ,)</label>
                            <textarea x-model="newPatientAllergies" rows="2"
                                placeholder="مثال: حساسية البنسلين, حساسية الألبان..."
                                class="w-full rounded-xl border border-gray-200/80 px-4 py-3 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all bg-white placeholder-gray-400/80 text-right font-semibold text-gray-800 shadow-sm"></textarea>

                            <div class="mt-2.5">
                                <span class="text-[9px] text-gray-400 block mb-1.5 font-bold">حساسية شائعة (اضغط للإضافة
                                    / الإلغاء السريع):</span>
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

                
                <div x-show="quickAddError" x-text="quickAddError" x-transition:enter="transition ease-out duration-300"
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
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/15 hover:shadow-lg transition-all cursor-pointer flex items-center gap-2 active:scale-95">
                    <template x-if="isSavingPatient">
                        <span
                            class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                    </template>
                    <span>تسجيل المريض وحفظه 👤</span>
                </button>
            </div>

        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/appointments/partials/booking-modal.blade.php ENDPATH**/ ?>