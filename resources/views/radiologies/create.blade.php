<x-app-layout>
    <x-slot name="title">إضافة نتيجة أشعة / تحليل - {{ $patient->name }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900">تسجيل نتيجة أشعة / تحليل مُجرى للمريض</h2>
                <p class="text-gray-500 mt-1 text-xs sm:text-sm">
                    توثيق الفحوصات والتحاليل والأشعة التي قام بها المريض وإرفاق نتائجها في سجله الطبي — 
                    المريض: <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:underline font-bold">{{ $patient->name }}</a>
                </p>
            </div>
            <a href="{{ route('radiologies.index', $patient) }}" class="w-full sm:w-auto btn btn-secondary flex items-center justify-center gap-1.5 text-center">
                ← العودة للسجل
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-2 sm:py-6">
        <form action="{{ route('radiologies.store', $patient) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                {{-- Main Form Fields --}}
                <div class="lg:col-span-2 space-y-6">
                    
                    {{-- Interactive Type Selection Card --}}
                    <div class="card">
                        <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                            <span class="text-lg">🩻</span>
                            نوع الأشعة / التحاليل <span class="text-red-500">*</span>
                        </h3>
                        
                        <input type="hidden" name="type" id="type" value="{{ old('type') }}">
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3" id="type-selector">
                            @foreach($types as $type)
                                <button type="button" data-value="{{ $type->value }}"
                                    class="type-card flex flex-col items-center justify-center p-3 sm:p-4 rounded-2xl border-2 border-gray-100 bg-white hover:border-blue-300 hover:bg-blue-50/10 transition-all text-center cursor-pointer">
                                    <span class="text-2xl sm:text-3xl mb-1.5 sm:mb-2">{{ $type->icon() }}</span>
                                    <span class="text-xs sm:text-sm font-bold text-gray-700">{{ $type->label() }}</span>
                                </button>
                            @endforeach
                        </div>
                        @error('type') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                    </div>

                    {{-- Main Info --}}
                    <div class="card">
                        <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                            <span class="text-lg">📝</span>
                            بيانات الأشعة / التحليل الأساسية
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            {{-- Title --}}
                            <div>
                                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">اسم الفحص / العنوان <span class="text-red-500">*</span></label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                    placeholder="اكتب اسم الفحص أو اختر من الاختيارات السريعة"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                                {{-- Dynamic Optional Quick Tags Container --}}
                                <div id="quick-title-tags" class="mt-2.5 flex flex-wrap gap-1.5 hidden">
                                    <span class="text-[10px] text-gray-400 font-bold self-center">اختيارات سريعة:</span>
                                    <div id="quick-tags-container" class="flex flex-wrap gap-1.5"></div>
                                </div>
                            </div>

                            {{-- Body Part --}}
                            <div>
                                <label for="body_part" class="block text-sm font-bold text-gray-700 mb-2">المنطقة / العضو (اختياري)</label>
                                <input type="text" name="body_part" id="body_part" value="{{ old('body_part') }}"
                                    placeholder="مثال: الصدر، الركبة اليمنى"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                @error('body_part') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                
                                {{-- Quick suggestions for body part --}}
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach(['الصدر', 'البطن', 'الركبة اليمنى', 'الركبة اليسرى', 'الظهر', 'الرأس'] as $suggestion)
                                        <button type="button" onclick="document.getElementById('body_part').value = '{{ $suggestion }}'" 
                                            class="text-[10px] bg-gray-50 hover:bg-blue-50 hover:text-blue-600 px-2 py-0.5 rounded-md transition-colors border border-gray-200">
                                            {{ $suggestion }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Date --}}
                            <div>
                                <label for="radiology_date" class="block text-sm font-bold text-gray-700 mb-2">تاريخ إجراء الفحص <span class="text-red-500">*</span></label>
                                <input type="date" name="radiology_date" id="radiology_date" value="{{ old('radiology_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                @error('radiology_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Appointment --}}
                            <div>
                                <label for="appointment_id" class="block text-sm font-bold text-gray-700 mb-2">ربط بزيارة (اختياري)</label>
                                <select name="appointment_id" id="appointment_id"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                    <option value="">بدون ربط بزيارة</option>
                                    @foreach($appointments as $apt)
                                        <option value="{{ $apt->id }}" {{ old('appointment_id') == $apt->id ? 'selected' : '' }}>
                                            📅 {{ $apt->appointment_date->format('Y-m-d') }} — {{ $apt->type_label }} ({{ $apt->status_label }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('appointment_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Interactive Status Selection (Neutral Default) --}}
                        <div class="mt-6">
                            <label class="block text-sm font-bold text-gray-700 mb-3">حالة النتيجة <span class="text-red-500">*</span></label>
                            <input type="hidden" name="status" id="status" value="{{ old('status', 'pending') }}">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3" id="status-selector">
                                <button type="button" data-value="pending"
                                    class="status-btn py-3 px-4 rounded-xl border-2 border-gray-200 bg-white text-gray-600 font-bold text-sm text-center transition-all cursor-pointer flex items-center justify-center gap-1.5">
                                    ⏳ لم يتم تحديد النتيجة
                                </button>
                                <button type="button" data-value="normal"
                                    class="status-btn py-3 px-4 rounded-xl border-2 border-gray-200 bg-white text-gray-600 font-bold text-sm text-center transition-all cursor-pointer flex items-center justify-center gap-1.5">
                                    🟢 طبيعي
                                </button>
                                <button type="button" data-value="abnormal"
                                    class="status-btn py-3 px-4 rounded-xl border-2 border-gray-200 bg-white text-gray-600 font-bold text-sm text-center transition-all cursor-pointer flex items-center justify-center gap-1.5">
                                    🔴 غير طبيعي
                                </button>
                            </div>
                            @error('status') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Result & Notes Card --}}
                    <div class="card">
                        <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                            <span class="text-lg">📋</span>
                            التقرير والنتيجة
                        </h3>

                        {{-- Neutral Quick Result Templates --}}
                        <div class="mb-3 flex flex-wrap items-center gap-1.5">
                            <span class="text-[11px] text-gray-500 font-bold">قوالب سريعة:</span>
                            @foreach(['التقرير مرفق بالملف المرفق.', 'تمت مراجعة التقرير.', 'راجع التقرير المرفق مع المريض.'] as $tmpl)
                                <button type="button" onclick="const res = document.getElementById('result'); res.value = res.value ? res.value + '\n' + '{{ $tmpl }}' : '{{ $tmpl }}';"
                                    class="text-[11px] bg-slate-100 hover:bg-blue-50 hover:text-blue-700 text-slate-700 px-2.5 py-1 rounded-lg transition-colors border border-slate-200 cursor-pointer font-medium">
                                    {{ $tmpl }}
                                </button>
                            @endforeach
                        </div>

                        {{-- Result --}}
                        <div>
                            <label for="result" class="block text-sm font-bold text-gray-700 mb-2">نتيجة / تقرير الفحص الطبي</label>
                            <textarea name="result" id="result" rows="4"
                                placeholder="اكتب نتيجة الفحص أو ملخص التقرير الطبي هنا..."
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y">{{ old('result') }}</textarea>
                            @error('result') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Result PDF Report File Upload --}}
                        <div class="mt-5 bg-gradient-to-r from-blue-50/60 via-slate-50/40 to-blue-50/30 p-3.5 sm:p-4 rounded-xl border border-blue-100/80">
                            <label class="block text-sm font-bold text-gray-800 mb-1.5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-1.5">
                                <span class="flex items-center gap-2">
                                    <span class="text-base">📄</span>
                                    <span>إرفاق تقرير الأشعة / التحاليل بصيغة PDF أو صور</span>
                                </span>
                                <span class="text-[11px] font-bold text-blue-700 bg-blue-100/60 px-2.5 py-0.5 rounded-full">PDF, JPG, PNG</span>
                            </label>
                            <p class="text-xs text-gray-500 mb-2.5">يمكنك اختيار ملف التقرير الطبي (PDF) مباشرة ليرفق مع النتيجة المسجلة.</p>
                            <input type="file" name="files[]" id="result_pdf_file" multiple accept="application/pdf,image/*" 
                                class="w-full text-xs text-gray-500 file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer bg-white p-2 border border-gray-200 rounded-xl"
                                onchange="handleFileSelect(this)">
                        </div>

                        {{-- Notes --}}
                        <div class="mt-5">
                            <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">ملاحظات الطبيب السرية (لا تظهر للمريض)</label>
                            <textarea name="notes" id="notes" rows="3"
                                placeholder="أي ملاحظات إضافية..."
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y">{{ old('notes') }}</textarea>
                            @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Doctor Note (Visible to Patient) --}}
                        <div class="mt-5">
                            <label for="doctor_note" class="block text-sm font-bold text-emerald-700 mb-2">
                                💬 رد الطبيب / توجيهات للمريض (تظهر للمريض في البوابة الرقمية)
                            </label>
                            <textarea name="doctor_note" id="doctor_note" rows="3"
                                placeholder="أي توجيهات أو نصائح للمريض بناءً على التقرير..."
                                class="w-full rounded-xl border border-emerald-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none transition-all resize-y">{{ old('doctor_note') }}</textarea>
                            @error('doctor_note') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                </div>

                {{-- Sidebar: Files Upload --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="card lg:sticky lg:top-6">
                        <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-2">
                            <span class="text-lg">📎</span>
                            ملفات الأشعة المرفقة
                        </h3>

                        {{-- Dropzone --}}
                        <div id="dropzone"
                            class="border-2 border-dashed border-gray-200 rounded-2xl p-4 sm:p-6 text-center hover:border-blue-400 hover:bg-blue-50/10 transition-all cursor-pointer relative">
                            <input type="file" name="files[]" id="files" multiple accept="image/*,.pdf"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="handleFileSelect(this)">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-xl">📤</div>
                                <div>
                                    <p class="font-bold text-gray-700 text-sm">اسحب الملفات هنا أو اضغط للاختيار</p>
                                    <p class="text-[10px] text-gray-400 mt-1">JPG, PNG, PDF (الحد الأقصى 10MB لكل ملف)</p>
                                </div>
                            </div>
                        </div>

                        {{-- Premium Thumbnail Live Preview Grid --}}
                        <div id="file-preview" class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2 hidden"></div>

                        @error('files') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                        @error('files.*') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror

                        <hr class="my-5 border-gray-100">

                        {{-- Submit Buttons --}}
                        <div class="flex flex-col gap-2">
                            <button type="submit" class="btn btn-primary w-full py-3 justify-center shadow-md">
                                💾 حفظ نتيجة الفحص
                            </button>
                            <a href="{{ route('radiologies.index', $patient) }}" class="btn btn-secondary w-full py-3 justify-center">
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
            // Type selection logic
            const typeInput = document.getElementById('type');
            const typeCards = document.querySelectorAll('.type-card');

            const tagMap = {
                'lab_test': ['صورة دم كاملة (CBC)', 'سكر تراكمي (HbA1c)', 'وظائف كبد (AST/ALT)', 'وظائف كلى (Creatinine)', 'دهون وثلاثي (Lipid Profile)', 'تحليل بول كامل', 'فيتامين د (Vitamin D)'],
                'xray': ['أشعة صدر (Chest X-Ray)', 'أشعة ركبة يمنى', 'أشعة ركبة يسرى', 'أشعة عمود فقري', 'أشعة حوض'],
                'ct_scan': ['أشعة مقطعية للمخ (Brain CT)', 'أشعة مقطعية للصدر والبطن', 'أشعة مقطعية للفقرات'],
                'mri': ['رنين مغناطيسي للمخ (Brain MRI)', 'رنين للفقرات القطنية', 'رنين للفقرات العنقية', 'رنين على الركبة'],
                'ultrasound': ['سونار على البطن والحوض', 'إيكو على القلب (Echo)', 'سونار غدة درقية', 'دوبلر شرايين وأوردة'],
                'other': ['تقرير طبي خاص', 'فحص شامل']
            };

            function updateQuickTags(typeValue) {
                const container = document.getElementById('quick-tags-container');
                const parent = document.getElementById('quick-title-tags');
                if (!container || !parent) return;

                container.innerHTML = '';
                const tags = tagMap[typeValue] || [];
                if (tags.length === 0) {
                    parent.classList.add('hidden');
                    return;
                }

                tags.forEach(tag => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'text-[11px] bg-slate-100 hover:bg-blue-100 hover:text-blue-800 text-slate-700 px-2.5 py-1 rounded-lg transition-colors border border-slate-200 cursor-pointer font-medium';
                    btn.textContent = tag;
                    btn.onclick = () => {
                        const titleInput = document.getElementById('title');
                        if (titleInput) {
                            titleInput.value = tag;
                            titleInput.focus();
                        }
                    };
                    container.appendChild(btn);
                });
                parent.classList.remove('hidden');
            }
            
            function selectType(value) {
                typeInput.value = value;
                typeCards.forEach(card => {
                    if (card.dataset.value === value) {
                        card.classList.remove('border-gray-100', 'bg-white');
                        card.classList.add('border-blue-500', 'bg-blue-50/20', 'ring-4', 'ring-blue-100/50');
                    } else {
                        card.classList.remove('border-blue-500', 'bg-blue-50/20', 'ring-4', 'ring-blue-100/50');
                        card.classList.add('border-gray-100', 'bg-white');
                    }
                });

                // Update optional quick tags for the selected type
                updateQuickTags(value);

                // Fill default title if empty
                const titleInput = document.getElementById('title');
                if (titleInput && (!titleInput.value || titleInput.value.trim() === '')) {
                    const labelMap = {
                        'xray': 'أشعة عادية (X-Ray)',
                        'ct_scan': 'أشعة مقطعية (CT Scan)',
                        'mri': 'رنين مغناطيسي (MRI)',
                        'ultrasound': 'موجات صوتية (Sonar)',
                        'lab_test': 'تحليل مخبري (Lab Report)',
                        'other': 'تقرير طبي'
                    };
                    titleInput.value = labelMap[value] || '';
                }
            }

            typeCards.forEach(card => {
                card.addEventListener('click', () => {
                    selectType(card.dataset.value);
                });
            });

            if (typeInput.value) {
                selectType(typeInput.value);
            }

            // Status selection logic (Neutral Default)
            const statusInput = document.getElementById('status');
            const statusBtns = document.querySelectorAll('.status-btn');

            function selectStatus(value) {
                statusInput.value = value;
                statusBtns.forEach(btn => {
                    btn.classList.remove(
                        'border-amber-500', 'bg-amber-50/50', 'text-amber-700',
                        'border-emerald-500', 'bg-emerald-50/50', 'text-emerald-700',
                        'border-rose-500', 'bg-rose-50/50', 'text-rose-700'
                    );
                    btn.classList.add('border-gray-200', 'bg-white', 'text-gray-600');

                    if (btn.dataset.value === value) {
                        btn.classList.remove('border-gray-200', 'bg-white', 'text-gray-600');
                        if (value === 'pending') {
                            btn.classList.add('border-amber-500', 'bg-amber-50/50', 'text-amber-700');
                        } else if (value === 'normal') {
                            btn.classList.add('border-emerald-500', 'bg-emerald-50/50', 'text-emerald-700');
                        } else if (value === 'abnormal') {
                            btn.classList.add('border-rose-500', 'bg-rose-50/50', 'text-rose-700');
                        }
                    }
                });
            }

            statusBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    selectStatus(btn.dataset.value);
                });
            });

            selectStatus(statusInput.value || 'pending');
        });

        // Premium Live Preview Handler
        function handleFileSelect(input) {
            const preview = document.getElementById('file-preview');
            preview.innerHTML = '';
            preview.classList.remove('hidden');

            if (input.files.length === 0) {
                preview.classList.add('hidden');
                return;
            }

            Array.from(input.files).forEach(file => {
                const item = document.createElement('div');
                item.className = 'bg-gray-50 rounded-xl p-2.5 flex items-center gap-2.5 border border-gray-100 overflow-hidden';

                const isImage = file.type.startsWith('image/');
                const size = (file.size / 1024 / 1024).toFixed(1);

                if (isImage) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        item.innerHTML = `
                            <div class="w-10 h-10 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
                                <img src="${e.target.result}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-bold text-gray-700 truncate" title="${file.name}">${file.name}</p>
                                <p class="text-[9px] text-gray-400">${size} MB</p>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    item.innerHTML = `
                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-500 border border-red-100 flex items-center justify-center text-lg shrink-0">📄</div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-bold text-gray-700 truncate" title="${file.name}">${file.name}</p>
                            <p class="text-[9px] text-gray-400">${size} MB</p>
                        </div>
                    `;
                }
                
                preview.appendChild(item);
            });
        }
    </script>
</x-app-layout>
