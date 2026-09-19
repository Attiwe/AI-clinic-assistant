<x-app-layout>
    <x-slot name="title">طلب فحص طبي - {{ $patient ? $patient->name : 'جديد' }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">إنشاء طلب فحص طبي جديد</h2>
                @if($patient)
                    <p class="text-gray-500 mt-1 text-sm">
                        المريض: <a href="{{ route('patients.show', $patient) }}" class="text-indigo-600 hover:underline font-bold">{{ $patient->name }}</a>
                    </p>
                @else
                    <p class="text-gray-500 mt-1 text-sm">تحديد المريض واختيار المركز لتوجيه طلب الفحص</p>
                @endif
            </div>
            <a href="{{ $patient ? route('medical-requests.index', $patient) : route('medical-requests.global-index') }}" class="btn btn-secondary flex items-center gap-1.5">
                ← العودة للطلبات
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form action="{{ $patient ? route('medical-requests.store', $patient) : route('medical-requests.store-global') }}" method="POST" class="space-y-6"
            onsubmit="const pid = document.querySelector('input[name=\'patient_id\']'); if(pid && !pid.value) { alert('يرجى اختيار المريض من القائمة أولاً'); document.getElementById('patient-search-input')?.focus(); return false; }">
            @csrf

            @if(!$patient)
                {{-- Patient Selection Card with Live Search --}}
                <div class="card" x-data="{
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
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                        <x-icon name="user" class="w-5 h-5 text-indigo-600" />
                        تحديد المريض <span class="text-red-500">*</span>
                    </h3>

                    <div class="relative">
                        <label for="patient-search-input" class="block text-sm font-bold text-gray-700 mb-2">
                            اختر المريض من قائمتك <span class="text-xs font-normal text-gray-500">(اكتب اسم المريض أو رقم الهاتف للبحث السريع)</span>
                        </label>

                        <input type="hidden" name="patient_id" :value="selectedPatientId">

                        <div class="relative flex items-center">
                            {{-- Search Icon on right side (RTL) --}}
                            <div class="absolute right-4 text-gray-400 pointer-events-none flex items-center">
                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                                class="w-full rounded-xl border border-gray-200 pr-11 pl-28 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-200 text-right"
                                :class="selectedPatientId ? 'bg-indigo-50/40 border-indigo-300 text-indigo-900 font-bold' : 'bg-white text-gray-800'">

                            {{-- Actions on left side (RTL) --}}
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                                <template x-if="selectedPatientId">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-1 rounded-lg">
                                            ✓ تم الاختيار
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
                                    class="px-4 py-3 hover:bg-indigo-50/70 flex items-center justify-between cursor-pointer transition-colors"
                                    :class="selectedPatientId == p.id ? 'bg-indigo-50/60 font-bold text-indigo-900' : ''">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs shrink-0">
                                            <span x-text="p.name.charAt(0)"></span>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-800" x-text="p.name"></span>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg" dir="ltr" x-text="p.phone"></span>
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
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <x-icon name="file-medical" class="w-5 h-5 text-indigo-600" />
                    نوع الفحص المطلوب <span class="text-red-500">*</span>
                </h3>
                
                <input type="hidden" name="request_type" id="request_type" value="{{ old('request_type', 'radiology') }}">
                <div class="grid grid-cols-2 gap-4" id="type-selector">
                    <button type="button" data-value="radiology"
                        class="type-card flex flex-col items-center justify-center p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-300 hover:bg-indigo-50/10 transition-all text-center cursor-pointer">
                        <x-icon name="bone" class="w-8 h-8 text-indigo-600 mb-2" />
                        <span class="text-sm font-bold text-slate-700">طلب أشعة (Radiology)</span>
                    </button>
                    <button type="button" data-value="lab_test"
                        class="type-card flex flex-col items-center justify-center p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-300 hover:bg-indigo-50/10 transition-all text-center cursor-pointer">
                        <x-icon name="vial" class="w-8 h-8 text-teal-600 mb-2" />
                        <span class="text-sm font-bold text-slate-700">طلب تحليل (Laboratory)</span>
                    </button>
                </div>
                @error('request_type') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            {{-- Service Provider Selection Card --}}
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <x-icon name="hospital" class="w-5 h-5 text-indigo-600" />
                    توجيه الطلب إلى مقدم الخدمة (المركز) <span class="text-red-500">*</span>
                </h3>
                
                <div>
                    <label for="service_provider_id" class="block text-sm font-bold text-gray-700 mb-2">اختر المركز الطبي الموجه إليه الطلب</label>
                    <select name="service_provider_id" id="service_provider_id" required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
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

                <div class="mt-4 p-4 rounded-xl bg-slate-50 text-xs text-slate-500 border border-slate-100" id="no-provider-notice" style="display:none;">
                    💡 تنبيه: لا توجد مراكز مسجلة من هذا النوع. يمكنك إضافة مراكز جديدة من صفحة إعدادات المراكز الطبية.
                </div>
            </div>

            {{-- Main Form Fields --}}
            <div class="card space-y-5">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-2 flex items-center gap-2">
                    <x-icon name="file-medical" class="w-5 h-5 text-indigo-600" />
                    بيانات طلب الفحص الأساسية
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-bold text-gray-700 mb-2">اسم الفحص المطلـوب <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                            placeholder="مثال: أشعة مقطعية على الصدر أو صورة دم كاملة"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Body Part --}}
                    <div>
                        <label for="body_part" class="block text-sm font-bold text-gray-700 mb-2">المنطقة / العضو (اختياري)</label>
                        <input type="text" name="body_part" id="body_part" value="{{ old('body_part') }}"
                            placeholder="مثال: الصدر، البطن، الركبة اليمنى"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                        @error('body_part') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Priority --}}
                    <div>
                        <label for="priority" class="block text-sm font-bold text-gray-700 mb-2">أولوية الطلب <span class="text-red-500">*</span></label>
                        <select name="priority" id="priority" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                            <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>🟢 عادي (Normal)</option>
                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>🟠 عاجل (Urgent)</option>
                            <option value="emergency" {{ old('priority') == 'emergency' ? 'selected' : '' }}>🔴 طوارئ قصوى (Emergency)</option>
                        </select>
                        @error('priority') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Appointment --}}
                    <div>
                        <label for="appointment_id" class="block text-sm font-bold text-gray-700 mb-2">ربط بزيارة المريض (اختياري)</label>
                        <select name="appointment_id" id="appointment_id"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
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

                {{-- Clinical Info --}}
                <div class="mt-4">
                    <label for="clinical_info" class="block text-sm font-bold text-gray-700 mb-2">التشخيص أو الأعراض السريرية للمريض</label>
                    <textarea name="clinical_info" id="clinical_info" rows="3"
                        placeholder="اكتب تشخيص مبدئي أو شكوى المريض لتسهيل عمل المركز الطبي..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all resize-y">{{ old('clinical_info') }}</textarea>
                    @error('clinical_info') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Notes --}}
                <div class="mt-4">
                    <label for="description" class="block text-sm font-bold text-gray-700 mb-2">توجيهات أو ملاحظات للطبيب الفاحص / المعمل</label>
                    <textarea name="description" id="description" rows="3"
                        placeholder="أي توجيهات مخصصة بخصوص الجرعات، التحضيرات للتحليل، أو طريقة الفحص..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all resize-y">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center gap-3">
                <button type="submit" class="btn btn-primary px-8 py-3 text-center justify-center font-bold flex items-center gap-2">
                    <x-icon name="save" class="w-4 h-4" /> إرسال الطلب للمركز فورا
                </button>
                <a href="{{ $patient ? route('medical-requests.index', $patient) : route('medical-requests.global-index') }}" class="btn btn-secondary px-6 py-3 font-bold">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeInput = document.getElementById('request_type');
            const typeCards = document.querySelectorAll('.type-card');
            const providerSelect = document.getElementById('service_provider_id');
            const noProviderNotice = document.getElementById('no-provider-notice');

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
                    if (card.dataset.value === value) {
                        card.classList.remove('border-slate-100', 'bg-white');
                        card.classList.add('border-indigo-500', 'bg-indigo-50/20', 'ring-4', 'ring-indigo-100/50');
                    } else {
                        card.classList.remove('border-indigo-500', 'bg-indigo-50/20', 'ring-4', 'ring-indigo-100/50');
                        card.classList.add('border-slate-100', 'bg-white');
                    }
                });
                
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
