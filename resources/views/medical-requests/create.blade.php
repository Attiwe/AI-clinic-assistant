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
        <form action="{{ $patient ? route('medical-requests.store', $patient) : route('medical-requests.store-global') }}" method="POST" class="space-y-6">
            @csrf

            @if(!$patient)
                {{-- Patient Selection Card --}}
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-user-injured text-indigo-600"></i>
                        تحديد المريض <span class="text-red-500">*</span>
                    </h3>
                    <div>
                        <label for="patient_id" class="block text-sm font-bold text-gray-700 mb-2">اختر المريض من قائمتك</label>
                        <select name="patient_id" id="patient_id" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                            <option value="">اختر المريض...</option>
                            @foreach($patients as $p)
                                <option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} (هاتف: {{ $p->phone ?? 'غير مسجل' }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            {{-- Interactive Request Type Selection Card --}}
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-file-medical text-indigo-600"></i>
                    نوع الفحص المطلوب <span class="text-red-500">*</span>
                </h3>
                
                <input type="hidden" name="request_type" id="request_type" value="{{ old('request_type', 'radiology') }}">
                <div class="grid grid-cols-2 gap-4" id="type-selector">
                    <button type="button" data-value="radiology"
                        class="type-card flex flex-col items-center justify-center p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-300 hover:bg-indigo-50/10 transition-all text-center cursor-pointer">
                        <span class="text-3xl mb-2">☢️</span>
                        <span class="text-sm font-bold text-slate-700">طلب أشعة (Radiology)</span>
                    </button>
                    <button type="button" data-value="lab_test"
                        class="type-card flex flex-col items-center justify-center p-5 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-300 hover:bg-indigo-50/10 transition-all text-center cursor-pointer">
                        <span class="text-3xl mb-2">🧪</span>
                        <span class="text-sm font-bold text-slate-700">طلب تحليل (Laboratory)</span>
                    </button>
                </div>
                @error('request_type') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            {{-- Service Provider Selection Card --}}
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-hospital text-indigo-600"></i>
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
                    <i class="fa-solid fa-file-waveform text-indigo-600"></i>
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
                <button type="submit" class="btn btn-primary px-8 py-3 text-center justify-center font-bold">
                    💾 إرسال الطلب للمركز فورا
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
