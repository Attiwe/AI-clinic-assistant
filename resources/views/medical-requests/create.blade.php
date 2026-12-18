<x-app-layout>
    <x-slot name="title">طلب فحص طبي - {{ $patient ? $patient->name : 'جديد' }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4">
            <div class="min-w-0">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 truncate">إنشاء طلب فحص طبي جديد</h2>
                @if($patient)
                    <p class="text-gray-500 mt-1 text-xs sm:text-sm">
                        المريض: <a href="{{ route('patients.show', $patient) }}" class="text-indigo-600 hover:underline font-bold">{{ $patient->name }}</a>
                    </p>
                @else
                    <p class="text-gray-500 mt-1 text-xs sm:text-sm">تحديد المريض واختيار المركز لتوجيه طلب الفحص</p>
                @endif
            </div>
            <a href="{{ $patient ? route('medical-requests.index', $patient) : route('medical-requests.global-index') }}"
                class="w-full sm:w-auto btn btn-secondary flex items-center justify-center gap-1.5 text-sm shrink-0">
                ← العودة للطلبات
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-3 sm:px-6 lg:px-8 py-2 sm:py-4">
        <form action="{{ $patient ? route('medical-requests.store', $patient) : route('medical-requests.store-global') }}" method="POST"
            onsubmit="const pid = document.querySelector('input[name=\'patient_id\']'); if(pid && !pid.value) { alert('يرجى اختيار المريض من القائمة أولاً'); document.getElementById('patient-search-input')?.focus(); return false; }">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6 items-start">
                {{-- Main Column --}}
                <div class="lg:col-span-2 space-y-5 sm:space-y-6">
                    @if(!$patient)
                        {{-- Patient Selection Card with Live Search --}}
                        <div class="card p-4 sm:p-6" x-data="{
                            patients: {{ Js::from($patients->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'phone' => $p->phone ?? 'غير مسجل'])) }},
                            selectedPatientId: '{{ old('patient_id') }}',
                            selectedPatientName: '',
                            searchQuery: '',
                            dropdownOpen: false,

                            init() {
                                if (this.selectedPatientId) {
                                    const found = this.patients.find(p => p.id == this.selectedPatientId);
                                    if (found) {
                                        this.selectedPatientName = found.name;
                                        this.searchQuery = found.name;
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
                                this.dropdownOpen = true;
                                this.$nextTick(() => this.$refs.patientSearchInput?.focus());
                            },

                            get filteredPatients() {
                                if (!this.searchQuery || this.searchQuery === this.selectedPatientName) {
                                    return this.patients;
                                }
                                const q = this.searchQuery.toLowerCase().trim();
                                return this.patients.filter(p =>
                                    (p.name && p.name.toLowerCase().includes(q)) ||
                                    (p.phone && p.phone.toLowerCase().includes(q))
                                );
                            }
                        }">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 sm:mb-5 flex items-center gap-2 text-sm sm:text-base">
                                <x-icon name="user" class="w-5 h-5 text-indigo-600 shrink-0" />
                                <span>تحديد المريض <span class="text-red-500">*</span></span>
                            </h3>

                            <div class="relative">
                                <label for="patient-search-input" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">
                                    اختر المريض من قائمتك
                                    <span class="block sm:inline text-[11px] sm:text-xs font-normal text-gray-500 mt-0.5 sm:mt-0">(اكتب اسم المريض أو رقم الهاتف للبحث السريع)</span>
                                </label>

                                <input type="hidden" name="patient_id" :value="selectedPatientId">

                                <div class="relative flex items-center">
                                    {{-- Search Icon on right side (RTL) --}}
                                    <div class="absolute right-3.5 sm:right-4 text-gray-400 pointer-events-none flex items-center">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>

                                    <input type="text"
                                        id="patient-search-input"
                                        x-ref="patientSearchInput"
                                        x-model="searchQuery"
                                        @focus="dropdownOpen = true"
                                        @input="dropdownOpen = true; if(selectedPatientName && searchQuery !== selectedPatientName) { selectedPatientId = ''; selectedPatientName = ''; }"
                                        @keydown.escape="dropdownOpen = false"
                                        @click.away="setTimeout(() => { if (!selectedPatientId) { searchQuery = ''; } }, 200); dropdownOpen = false;"
                                        placeholder="اكتب اسم المريض للبحث..."
                                        autocomplete="off"
                                        class="w-full rounded-xl border border-gray-200 pr-10 sm:pr-11 pl-20 sm:pl-32 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-200 text-right"
                                        :class="selectedPatientId ? 'bg-indigo-50/40 border-indigo-300 text-indigo-900 font-bold' : 'bg-white text-gray-800'">

                                    {{-- Actions on left side (RTL) --}}
                                    <div class="absolute left-2.5 sm:left-3 top-1/2 -translate-y-1/2 flex items-center gap-1 sm:gap-1.5">
                                        <template x-if="selectedPatientId">
                                            <div class="flex items-center gap-1 sm:gap-1.5">
                                                <span class="text-[11px] sm:text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 sm:px-2 py-1 rounded-lg">
                                                    ✓ <span class="hidden sm:inline">تم الاختيار</span>
                                                </span>
                                                <button type="button" @click="clearPatient()"
                                                    title="تغيير المريض"
                                                    class="text-xs font-bold text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-2 py-1 rounded-lg transition-colors cursor-pointer">
                                                    ✕
                                                </button>
                                            </div>
                                        </template>
                                        <template x-if="!selectedPatientId && searchQuery">
                                            <button type="button" @click="searchQuery = ''"
                                                title="مسح البحث"
                                                class="text-xs text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer">
                                                ✕
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                {{-- Search Results Dropdown List --}}
                                <div x-show="dropdownOpen"
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="absolute z-30 w-full mt-1.5 bg-white rounded-2xl border border-gray-200 shadow-2xl max-h-64 overflow-y-auto divide-y divide-gray-100 text-right"
                                    style="display: none;">

                                    <template x-for="p in filteredPatients" :key="p.id">
                                        <div @click="selectPatient(p)"
                                            class="px-3.5 sm:px-4 py-2.5 sm:py-3 hover:bg-indigo-50/70 flex items-center justify-between gap-2 cursor-pointer transition-colors"
                                            :class="selectedPatientId == p.id ? 'bg-indigo-50/60 font-bold text-indigo-900' : ''">
                                            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs shrink-0">
                                                    <span x-text="p.name.charAt(0)"></span>
                                                </div>
                                                <span class="text-sm font-semibold text-gray-800 truncate" x-text="p.name"></span>
                                            </div>
                                            <span class="text-[11px] sm:text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-lg shrink-0" dir="ltr" x-text="p.phone"></span>
                                        </div>
                                    </template>

                                    <div x-show="filteredPatients.length === 0" class="p-5 text-center text-sm text-gray-500 bg-gray-50">
                                        <p class="font-medium text-gray-600">🔍 لم يتم العثور على مريض بهذا الاسم</p>
                                    </div>
                                </div>

                                @error('patient_id') <p class="text-red-500 text-xs mt-1.5 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    {{-- Interactive Request Type Selection Card --}}
                    <div class="card p-4 sm:p-6">
                        <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 sm:mb-5 flex items-center gap-2 text-sm sm:text-base">
                            <x-icon name="file-medical" class="w-5 h-5 text-indigo-600 shrink-0" />
                            <span>نوع الفحص المطلوب <span class="text-red-500">*</span></span>
                        </h3>

                        <input type="hidden" name="request_type" id="request_type" value="{{ old('request_type', 'radiology') }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4" id="type-selector">
                            <button type="button" data-value="radiology"
                                class="type-card group flex sm:flex-col items-center sm:justify-center gap-3.5 sm:gap-2 p-4 sm:p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-300 hover:bg-indigo-50/10 transition-all text-right sm:text-center cursor-pointer">
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                    <x-icon name="bone" class="w-6 h-6 sm:w-7 sm:h-7" />
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-sm font-bold text-slate-800">طلب أشعة (Radiology)</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">أشعة عادية، مقطعية، رنين، سونار</span>
                                </div>
                            </button>
                            <button type="button" data-value="lab_test"
                                class="type-card group flex sm:flex-col items-center sm:justify-center gap-3.5 sm:gap-2 p-4 sm:p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-teal-300 hover:bg-teal-50/10 transition-all text-right sm:text-center cursor-pointer">
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                    <x-icon name="vial" class="w-6 h-6 sm:w-7 sm:h-7" />
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-sm font-bold text-slate-800">طلب تحليل (Laboratory)</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">تحاليل الدم، البول، الهرمونات والعينات</span>
                                </div>
                            </button>
                        </div>
                        @error('request_type') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                    </div>

                    {{-- Main Form Fields --}}
                    <div class="card p-4 sm:p-6 space-y-5">
                        <h3 class="font-bold text-gray-900 border-b pb-3 mb-2 flex flex-wrap items-center justify-between gap-2 text-sm sm:text-base">
                            <span class="flex items-center gap-2">
                                <x-icon name="file-medical" class="w-5 h-5 text-indigo-600 shrink-0" />
                                <span id="form-section-title">بيانات طلب الأشعة</span>
                            </span>
                            <span id="form-type-badge" class="text-[11px] sm:text-xs font-bold px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100">
                                أشعة (Radiology)
                            </span>
                        </h3>

                        <div class="grid grid-cols-1 gap-4 sm:gap-5">
                            {{-- Title --}}
                            <div>
                                <label for="title" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">
                                    <span id="title-label">اسم فحص الأشعة المطلوب</span> <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                    placeholder="مثال: أشعة مقطعية على الصدر، رنين مغناطيسي على الركبة"
                                    class="w-full rounded-xl border border-gray-200 px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                                {{-- Dynamic Quick Tags --}}
                                <div id="quick-title-tags" class="mt-2.5 flex flex-wrap items-center gap-1.5">
                                    <span class="text-[11px] text-gray-400 font-bold ml-1">اختيارات سريعة:</span>
                                    <div id="quick-tags-container" class="flex flex-wrap gap-1.5"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Radiology-Specific Fields --}}
                        <div id="radiology-specific-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 p-3.5 sm:p-4 rounded-2xl bg-indigo-50/30 border border-indigo-100">
                            {{-- Body Part --}}
                            <div class="sm:col-span-2">
                                <label for="body_part" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">المنطقة / العضو المطلوب تصويره (اختياري)</label>
                                <input type="text" name="body_part" id="body_part" value="{{ old('body_part') }}"
                                    placeholder="مثال: الصدر، البطن، الركبة اليمنى"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                @error('body_part') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach(['الصدر', 'البطن والحوض', 'الرأس / المخ', 'الركبة اليمنى', 'الركبة اليسرى', 'العمود الفقري'] as $suggestion)
                                        <button type="button" onclick="document.getElementById('body_part').value = '{{ $suggestion }}'"
                                            class="text-[11px] bg-white hover:bg-indigo-50 hover:text-indigo-700 text-slate-600 px-2.5 py-1 rounded-lg transition-colors border border-slate-200 cursor-pointer">
                                            {{ $suggestion }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Radiology Modality --}}
                            <div>
                                <label for="radiology_modality" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">نوع الأشعة / التقنية (اختياري)</label>
                                <select name="radiology_modality" id="radiology_modality"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                    <option value="">غير محدد</option>
                                    <option value="xray" {{ old('radiology_modality') == 'xray' ? 'selected' : '' }}>☢️ أشعة عادية (X-Ray)</option>
                                    <option value="ct_scan" {{ old('radiology_modality') == 'ct_scan' ? 'selected' : '' }}>🔬 أشعة مقطعية (CT Scan)</option>
                                    <option value="mri" {{ old('radiology_modality') == 'mri' ? 'selected' : '' }}>🧲 رنين مغناطيسي (MRI)</option>
                                    <option value="ultrasound" {{ old('radiology_modality') == 'ultrasound' ? 'selected' : '' }}>📡 موجات صوتية / سونار (Ultrasound)</option>
                                    <option value="other" {{ old('radiology_modality') == 'other' ? 'selected' : '' }}>📋 أشعة أخرى</option>
                                </select>
                                @error('radiology_modality') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Contrast Required --}}
                            <div>
                                <label for="contrast_required" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">استخدام الصبغة (اختياري)</label>
                                <select name="contrast_required" id="contrast_required"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                    <option value="">غير محدد</option>
                                    <option value="without_contrast" {{ old('contrast_required') == 'without_contrast' ? 'selected' : '' }}>بدون صبغة (Without Contrast)</option>
                                    <option value="with_contrast" {{ old('contrast_required') == 'with_contrast' ? 'selected' : '' }}>بصبغة (With Contrast)</option>
                                </select>
                                @error('contrast_required') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Lab-Specific Fields --}}
                        <div id="lab-specific-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 p-3.5 sm:p-4 rounded-2xl bg-teal-50/30 border border-teal-100" style="display: none;">
                            {{-- Sample Type --}}
                            <div>
                                <label for="sample_type" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">نوع العينة المطلوبة (اختياري)</label>
                                <select name="sample_type" id="sample_type"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-teal-500 focus:ring-4 focus:ring-teal-100 outline-none transition-all">
                                    <option value="">غير محدد</option>
                                    <option value="blood" {{ old('sample_type') == 'blood' ? 'selected' : '' }}>🩸 دم (Blood)</option>
                                    <option value="urine" {{ old('sample_type') == 'urine' ? 'selected' : '' }}>🧪 بول (Urine)</option>
                                    <option value="stool" {{ old('sample_type') == 'stool' ? 'selected' : '' }}>🧫 براز (Stool)</option>
                                    <option value="swab" {{ old('sample_type') == 'swab' ? 'selected' : '' }}>🩻 مسحة (Swab)</option>
                                    <option value="sputum" {{ old('sample_type') == 'sputum' ? 'selected' : '' }}>💧 بصاق (Sputum)</option>
                                    <option value="other" {{ old('sample_type') == 'other' ? 'selected' : '' }}>📋 عينة أخرى</option>
                                </select>
                                @error('sample_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Fasting Required --}}
                            <div>
                                <label for="fasting_required" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">التحضير / الصيام (اختياري)</label>
                                <select name="fasting_required" id="fasting_required"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-teal-500 focus:ring-4 focus:ring-teal-100 outline-none transition-all">
                                    <option value="">غير محدد</option>
                                    <option value="none" {{ old('fasting_required') == 'none' ? 'selected' : '' }}>لا يشترط الصيام</option>
                                    <option value="6_hours" {{ old('fasting_required') == '6_hours' ? 'selected' : '' }}>صيام 6 ساعات</option>
                                    <option value="8_12_hours" {{ old('fasting_required') == '8_12_hours' ? 'selected' : '' }}>صيام 8 - 12 ساعة</option>
                                </select>
                                @error('fasting_required') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Clinical Info --}}
                        <div>
                            <label for="clinical_info" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">التشخيص أو الأعراض السريرية للمريض</label>
                            <textarea name="clinical_info" id="clinical_info" rows="3"
                                placeholder="اكتب تشخيص مبدئي أو شكوى المريض لتسهيل عمل المركز الطبي..."
                                class="w-full rounded-xl border border-gray-200 px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all resize-y">{{ old('clinical_info') }}</textarea>
                            @error('clinical_info') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label for="description" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">
                                <span id="description-label">توجيهات أو ملاحظات لمركز الأشعة</span>
                            </label>
                            <textarea name="description" id="description" rows="3"
                                placeholder="أي توجيهات مخصصة بخصوص الزوايا، الصبغة، أو تحضيرات الأشعة..."
                                class="w-full rounded-xl border border-gray-200 px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all resize-y">{{ old('description') }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Side Column: Provider, Priority/Appointment & Submit --}}
                <div class="lg:col-span-1 space-y-5 sm:space-y-6 lg:sticky lg:top-6">
                    {{-- Service Provider Selection Card --}}
                    <div class="card p-4 sm:p-6">
                        <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-2 text-sm sm:text-base">
                            <x-icon name="hospital" class="w-5 h-5 text-indigo-600 shrink-0" />
                            <span>المركز الموجه إليه <span class="text-red-500">*</span></span>
                        </h3>

                        <div>
                            <label for="service_provider_id" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">اختر المركز الطبي</label>
                            <select name="service_provider_id" id="service_provider_id" required
                                class="w-full rounded-xl border border-gray-200 px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                <option value="">اختر المركز...</option>
                                @foreach($serviceProviders as $sp)
                                    @php
                                        $isDefault = in_array($sp->id, auth()->user()->default_service_provider_ids ?? []);
                                    @endphp
                                    <option value="{{ $sp->id }}"
                                            data-type="{{ $sp->providerType?->slug->value }}"
                                            {{ old('service_provider_id') == $sp->id ? 'selected' : ($isDefault ? 'selected' : '') }}>
                                        {{ $sp->name }} ({{ $sp->providerType?->name }}) {{ $isDefault ? '★ افتراضي' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_provider_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mt-3 p-3 rounded-xl bg-amber-50/70 text-xs text-amber-800 border border-amber-100 leading-relaxed" id="no-provider-notice" style="display:none;">
                            💡 تنبيه: لا توجد مراكز مسجلة من هذا النوع. يمكنك إضافة مراكز جديدة من صفحة إعدادات المراكز الطبية.
                        </div>
                    </div>

                    {{-- Priority & Appointment Card --}}
                    <div class="card p-4 sm:p-6 space-y-4">
                        <h3 class="font-bold text-gray-900 border-b pb-3 flex items-center gap-2 text-sm sm:text-base">
                            <x-icon name="clipboard-list" class="w-5 h-5 text-indigo-600 shrink-0" />
                            <span>إعدادات الطلب</span>
                        </h3>

                        {{-- Priority --}}
                        <div>
                            <label for="priority" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">أولوية الطلب <span class="text-red-500">*</span></label>
                            <select name="priority" id="priority" required
                                class="w-full rounded-xl border border-gray-200 px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>🟢 عادي (Normal)</option>
                                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>🟠 عاجل (Urgent)</option>
                                <option value="emergency" {{ old('priority') == 'emergency' ? 'selected' : '' }}>🔴 طوارئ قصوى (Emergency)</option>
                            </select>
                            @error('priority') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Appointment --}}
                        <div>
                            <label for="appointment_id" class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">ربط بزيارة المريض (اختياري)</label>
                            <select name="appointment_id" id="appointment_id"
                                class="w-full rounded-xl border border-gray-200 px-3.5 sm:px-4 py-2.5 sm:py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                <option value="">لا يوجد ربط بزيارة</option>
                                @foreach($appointments as $apt)
                                    <option value="{{ $apt->id }}" {{ old('appointment_id') == $apt->id ? 'selected' : '' }}>
                                        📅 {{ $apt->appointment_date->format('Y-m-d') }} — {{ $apt->type_label }} ({{ $apt->status_label }})
                                    </option>
                                @endforeach
                            </select>
                            @error('appointment_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Submit Actions --}}
                    <div class="card p-4 sm:p-5 bg-slate-50/80 border-slate-200/80">
                        <div class="flex flex-col sm:flex-row lg:flex-col gap-2.5 sm:gap-3">
                            <button type="submit" class="w-full btn btn-primary px-6 py-3 text-center justify-center font-bold flex items-center gap-2 text-sm shadow-sm">
                                <x-icon name="save" class="w-4 h-4" /> إرسال الطلب للمركز فوراً
                            </button>
                            <a href="{{ $patient ? route('medical-requests.index', $patient) : route('medical-requests.global-index') }}"
                                class="w-full btn btn-secondary px-6 py-2.5 font-bold text-center justify-center text-sm">
                                إلغاء
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeInput = document.getElementById('request_type');
            const typeCards = document.querySelectorAll('.type-card');
            const providerSelect = document.getElementById('service_provider_id');
            const noProviderNotice = document.getElementById('no-provider-notice');

            const radiologyFields = document.getElementById('radiology-specific-fields');
            const labFields = document.getElementById('lab-specific-fields');
            const formSectionTitle = document.getElementById('form-section-title');
            const formTypeBadge = document.getElementById('form-type-badge');
            const titleLabel = document.getElementById('title-label');
            const titleInput = document.getElementById('title');
            const descriptionLabel = document.getElementById('description-label');
            const descriptionInput = document.getElementById('description');
            const quickTagsContainer = document.getElementById('quick-tags-container');

            const typeConfig = {
                radiology: {
                    sectionTitle: 'بيانات طلب الأشعة',
                    badgeText: 'أشعة (Radiology)',
                    badgeClasses: 'text-xs font-bold px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100',
                    titleLabel: 'اسم فحص الأشعة المطلوب',
                    titlePlaceholder: 'مثال: أشعة مقطعية على الصدر، رنين مغناطيسي على الركبة',
                    descriptionLabel: 'توجيهات أو ملاحظات لمركز الأشعة',
                    descriptionPlaceholder: 'أي توجيهات مخصصة بخصوص الزوايا، الصبغة، أو تحضيرات الأشعة...',
                    tags: [
                        'أشعة صدر (Chest X-Ray)',
                        'أشعة مقطعية (CT Scan)',
                        'رنين مغناطيسي (MRI)',
                        'سونار على البطن والحوض',
                        'إيكو على القلب (Echo)',
                        'أشعة عمود فقري',
                        'أشعة ركبة',
                    ],
                    tagHoverClass: 'hover:bg-indigo-50 hover:text-indigo-700',
                },
                lab_test: {
                    sectionTitle: 'بيانات طلب التحليل',
                    badgeText: 'تحليل (Laboratory)',
                    badgeClasses: 'text-xs font-bold px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 border border-teal-100',
                    titleLabel: 'اسم التحليل المطلوب',
                    titlePlaceholder: 'مثال: صورة دم كاملة (CBC)، سكر تراكمي (HbA1c)',
                    descriptionLabel: 'توجيهات أو ملاحظات لمعمل التحاليل',
                    descriptionPlaceholder: 'أي توجيهات مخصصة بخصوص التحضيرات، الصيام، أو توقيت أخذ العينة...',
                    tags: [
                        'صورة دم كاملة (CBC)',
                        'سكر تراكمي (HbA1c)',
                        'وظائف كبد (AST/ALT)',
                        'وظائف كلى (Creatinine)',
                        'دهون وثلاثي (Lipid Profile)',
                        'تحليل بول كامل',
                        'فيتامين د (Vitamin D)',
                        'غدة درقية (TSH)',
                    ],
                    tagHoverClass: 'hover:bg-teal-50 hover:text-teal-700',
                },
            };

            function setContainerEnabled(container, enabled) {
                if (!container) return;
                container.style.display = enabled ? '' : 'none';
                container.querySelectorAll('input, select, textarea').forEach(el => {
                    el.disabled = !enabled;
                });
            }

            function updateQuickTags(type) {
                const config = typeConfig[type] || typeConfig.radiology;
                if (!quickTagsContainer) return;

                quickTagsContainer.innerHTML = '';
                config.tags.forEach(tag => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `text-[11px] bg-slate-100 ${config.tagHoverClass} text-slate-700 px-2.5 py-1 rounded-lg transition-colors border border-slate-200 cursor-pointer font-medium`;
                    btn.textContent = tag;
                    btn.addEventListener('click', () => {
                        if (titleInput) {
                            titleInput.value = tag;
                            titleInput.focus();
                        }
                    });
                    quickTagsContainer.appendChild(btn);
                });
            }

            function toggleTypeFields(type) {
                const isRadiology = type === 'radiology';
                const config = typeConfig[type] || typeConfig.radiology;

                setContainerEnabled(radiologyFields, isRadiology);
                setContainerEnabled(labFields, !isRadiology);

                if (formSectionTitle) formSectionTitle.textContent = config.sectionTitle;
                if (formTypeBadge) {
                    formTypeBadge.textContent = config.badgeText;
                    formTypeBadge.className = config.badgeClasses;
                }
                if (titleLabel) titleLabel.textContent = config.titleLabel;
                if (titleInput) titleInput.placeholder = config.titlePlaceholder;
                if (descriptionLabel) descriptionLabel.textContent = config.descriptionLabel;
                if (descriptionInput) descriptionInput.placeholder = config.descriptionPlaceholder;

                updateQuickTags(type);
            }

            function filterProviders(type) {
                let optionsCount = 0;
                let firstMatchVal = "";

                // Map frontend selection values to backend provider type slug
                const typeMap = {
                    'radiology': 'radiology',
                    'lab_test': 'laboratory'
                };
                const mappedType = typeMap[type] || type;

                Array.from(providerSelect.options).forEach(option => {
                    if (option.value === "") return;

                    const optionType = option.getAttribute('data-type');

                    if (optionType === mappedType) {
                        option.style.display = "";
                        optionsCount++;
                        if (firstMatchVal === "") {
                            firstMatchVal = option.value;
                        }
                    } else {
                        option.style.display = "none";
                        if (option.selected) {
                            option.selected = false;
                        }
                    }
                });

                if (optionsCount === 0) {
                    noProviderNotice.style.display = "block";
                    providerSelect.value = "";
                } else {
                    noProviderNotice.style.display = "none";
                    if (providerSelect.value === "") {
                        providerSelect.value = firstMatchVal;
                    }
                }
            }

            function selectType(value) {
                typeInput.value = value;
                typeCards.forEach(card => {
                    card.classList.remove(
                        'border-indigo-500', 'bg-indigo-50/20', 'ring-4', 'ring-indigo-100/50',
                        'border-teal-500', 'bg-teal-50/20', 'ring-teal-100/50',
                        'border-slate-100', 'bg-white'
                    );

                    if (card.dataset.value === value) {
                        if (value === 'lab_test') {
                            card.classList.add('border-teal-500', 'bg-teal-50/20', 'ring-4', 'ring-teal-100/50');
                        } else {
                            card.classList.add('border-indigo-500', 'bg-indigo-50/20', 'ring-4', 'ring-indigo-100/50');
                        }
                    } else {
                        card.classList.add('border-slate-100', 'bg-white');
                    }
                });

                toggleTypeFields(value);
                filterProviders(value);
            }

            typeCards.forEach(card => {
                card.addEventListener('click', () => {
                    selectType(card.dataset.value);
                });
            });

            // Initial trigger
            selectType(typeInput.value || 'radiology');
        });
    </script>
</x-app-layout>
