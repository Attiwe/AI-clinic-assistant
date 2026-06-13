<x-app-layout>
    <x-slot name="title">تعديل الموعد</x-slot>
    <x-slot name="header">تعديل بيانات الموعد</x-slot>

    <div x-data="{
        appointmentDate: '{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}',
        appointmentTime: '{{ old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i')) }}',
        hasConflict: false,
        isCheckingConflict: false,
        allowOverride: false,
        excludeId: {{ $appointment->id }},
        slots: [],
        isLoadingSlots: false,
        isClinicClosed: false,
        noWorkingHours: false,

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
                const url = `{{ route('appointments.available-slots') }}?date=${this.appointmentDate}&exclude_id=${this.excludeId}`;
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
                const response = await fetch('{{ route('appointments.check-conflict') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        appointment_date: this.appointmentDate,
                        appointment_time: this.appointmentTime,
                        exclude_id: this.excludeId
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
            this.$watch('appointmentDate', () => {
                this.fetchAvailableSlots();
                this.checkSlotConflict();
            });
            this.$watch('appointmentTime', () => this.checkSlotConflict());
            this.fetchAvailableSlots();
            this.checkSlotConflict();
        }
    }" class="card max-w-3xl mx-auto animate-fadeIn">
        <form method="POST" action="{{ route('appointments.update', $appointment) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="patient_id" class="form-label">المريض *</label>
                <select id="patient_id" name="patient_id" required class="form-input">
                    <option value="">-- اختر المريض --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} - {{ $patient->phone }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="appointment_date" class="form-label">تاريخ الموعد *</label>
                    <input type="date" id="appointment_date" name="appointment_date" x-model="appointmentDate"
                        min="{{ date('Y-m-d') }}" required class="form-input" dir="ltr">
                    @error('appointment_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="appointment_time" class="form-label">وقت الموعد *</label>
                    <input type="time" id="appointment_time" name="appointment_time" x-model="appointmentTime" required
                        class="form-input" dir="ltr">
                    @error('appointment_time')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Option to extend/overbook slots --}}
            <label for="allow_override_edit"
                class="border rounded-2xl p-4 flex items-center justify-between transition-all duration-300 mb-6 cursor-pointer select-none block"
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
                            :class="allowOverride ? 'text-amber-700/85' : 'text-gray-400'">يسمح بحجز المريض حتى لو كانت
                            جميع المواعيد محجوزة بالكامل أو في حالة تعارض الوقت</p>
                    </div>
                </div>
                <div class="relative inline-flex items-center shrink-0">
                    <input type="checkbox" id="allow_override_edit" name="allow_override" value="1"
                        x-model="allowOverride" class="sr-only peer">
                    <div
                        class="w-12 h-6.5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-amber-500 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5.5 after:w-5.5 after:transition-all peer-checked:after:translate-x-[22px] rtl:peer-checked:after:-translate-x-[22px] transition-all duration-300">
                    </div>
                </div>
            </label>

            {{-- Conflict Warning - Normal --}}
            <div x-show="(hasConflict || isBookedSelected()) && !allowOverride"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="bg-rose-50 border border-rose-100 text-rose-600 rounded-xl p-4 flex items-center gap-3 text-xs font-bold shadow-sm shadow-rose-900/[0.02] mb-6"
                style="display: none;">
                <span class="text-base">⚠️</span>
                <span>هذا الميعاد محجوز بالفعل، اختر وقتاً آخر.</span>
            </div>

            {{-- Conflict Warning - Overbooked --}}
            <div x-show="(hasConflict || isBookedSelected()) && allowOverride"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="bg-gradient-to-l from-amber-50/50 to-orange-50/50 border-2 border-amber-200 text-amber-800 rounded-xl p-4 flex items-center gap-3 text-xs font-bold shadow-sm mb-6"
                style="display: none;">
                <span class="text-base">ℹ️</span>
                <span>هذا الوقت محجوز بالفعل، ولكن سيتم الحجز كموعد إضافي متداخل لأن خيار التمديد مفعّل.</span>
            </div>

            {{-- Available Time Slots Pill Grid --}}
            <div class="bg-white rounded-3xl border border-gray-100 p-5 shadow-sm shadow-indigo-900/[0.01] mb-6">
                <h4 class="text-xs font-bold text-gray-700 mb-3 flex items-center gap-1.5">
                    <span>🕒</span>
                    <span>المواعيد المتاحة لهذا اليوم (المدة: 25 دقيقة)</span>
                    <template x-if="isLoadingSlots">
                        <span class="text-[10px] text-indigo-500 font-semibold animate-pulse mr-auto">جاري
                            التحميل...</span>
                    </template>
                </h4>

                {{-- Closed clinic message --}}
                <div x-show="isClinicClosed"
                    class="text-xs text-amber-600 bg-amber-50 border border-amber-100 rounded-xl p-3 font-semibold text-center"
                    style="display: none;">
                    ⚠️ العيادة مغلقة في هذا اليوم. يرجى اختيار تاريخ آخر.
                </div>

                {{-- No working hours configured --}}
                <div x-show="noWorkingHours"
                    class="text-xs text-blue-600 bg-blue-50 border border-blue-100 rounded-xl p-3 font-semibold text-center"
                    style="display: none;">
                    ℹ️ لم يتم ضبط ساعات العمل لهذا اليوم. يرجى ضبطها في <a href="{{ route('settings.edit') }}"
                        class="underline font-bold text-blue-700 hover:text-blue-900">الإعدادات</a>.
                </div>

                {{-- Guidance Tip when all slots are full --}}
                <div x-show="slots.length > 0 && slots.every(slot => !slot.is_available) && !allowOverride"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    class="mb-4 bg-gradient-to-l from-amber-50 to-orange-50/60 border border-amber-200 text-amber-800 p-4 rounded-2xl text-xs font-semibold flex items-start gap-3 shadow-sm text-right"
                    style="display: none;">
                    <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-base">💡
                    </div>
                    <div class="text-right">
                        <p class="font-extrabold text-amber-900 text-xs">جميع مواعيد هذا اليوم محجوزة بالكامل</p>
                        <p class="text-[10px] text-amber-700/90 mt-1 font-medium leading-relaxed">
                            لتمديد المواعيد وإضافة مريض إضافي، قم بتفعيل خيار **"تفعيل تمديد المواعيد (موعد إضافي)"**
                            بالأسفل، ثم اختر التوقيت الذي ترغب في الحجز عليه.
                        </p>
                    </div>
                </div>

                {{-- Slots Grid --}}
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

                {{-- Empty state --}}
                <div x-show="!isLoadingSlots && !isClinicClosed && !noWorkingHours && slots.length === 0"
                    class="text-xs text-gray-400 bg-gray-50/50 rounded-xl p-3 font-semibold text-center"
                    style="display: none;">
                    لا توجد مواعيد متاحة في هذا اليوم.
                </div>
            </div>

            <div>
                <label for="type" class="form-label">نوع الزيارة *</label>
                <select id="type" name="type" required class="form-input">
                    <option value="first_visit" {{ old('type', $appointment->type) == 'first_visit' ? 'selected' : '' }}>
                        كشف جديد (زيارة أولى)</option>
                    <option value="follow_up" {{ old('type', $appointment->type) == 'follow_up' ? 'selected' : '' }}>
                        متابعة طبية (إعادة)</option>
                    <option value="emergency" {{ old('type', $appointment->type) == 'emergency' ? 'selected' : '' }}>حالة
                        طارئة</option>
                    <option value="routine_check" {{ old('type', $appointment->type) == 'routine_check' ? 'selected' : '' }}>فحص دوري</option>
                </select>
                @error('type')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="chief_complaint" class="form-label">الشكوى الرئيسية</label>
                <input type="text" id="chief_complaint" name="chief_complaint"
                    value="{{ old('chief_complaint', $appointment->chief_complaint) }}" class="form-input"
                    placeholder="مثال: ألم في البطن، ارتفاع درجة الحرارة...">
                @error('chief_complaint')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="pt-4 flex flex-col sm:flex-row gap-3">
                <button type="submit" class="w-full sm:w-auto btn btn-primary px-8 text-center">حفظ التغييرات</button>
                <a href="{{ route('appointments.show', $appointment) }}"
                    class="w-full sm:w-auto btn btn-secondary text-center">إلغاء</a>
            </div>
        </form>
    </div>
</x-app-layout>