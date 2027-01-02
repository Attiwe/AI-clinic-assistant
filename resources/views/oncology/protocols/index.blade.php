<x-app-layout>
    <x-slot name="title">بروتوكولات علاج الأورام</x-slot>
    <x-slot name="header">بروتوكولات علاج الأورام (قابلة للتهيئة)</x-slot>

    <div class="space-y-6 animate-fadeIn">
        <div class="alert alert-info">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <strong>ملاحظة سريرية:</strong> القوالب المرجعية أدناه لا تحتوي على جرعات محسوبة تلقائياً. يتم تحديد الجرعات الفعلية واعتمادها وتعديلها حصراً بواسطة طبيب الأورام المعالج داخل خطة علاج كل مريض.
            </div>
        </div>

        @if(staff_can('oncology.manage'))
            <div class="card">
                <h3 class="font-black text-slate-800 mb-4">إضافة بروتوكول مخصص للعيادة</h3>
                <form method="POST" action="{{ route('oncology.protocols.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    <div>
                        <label class="form-label">اسم البروتوكول *</label>
                        <input type="text" name="name" class="form-input" required placeholder="مثال: FOLFOX Modified">
                    </div>
                    <div>
                        <label class="form-label">الرمز (Code)</label>
                        <input type="text" name="code" class="form-input" placeholder="مثال: CLINIC-FOLFOX">
                    </div>
                    <div>
                        <label class="form-label">نوع العلاج *</label>
                        <select name="modality" class="form-input" required>
                            @foreach($modalities as $mod)
                                <option value="{{ $mod->value }}">{{ $mod->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">نوع السرطان المستهدف</label>
                        <input type="text" name="cancer_type" class="form-input" placeholder="مثال: سرطان القولون">
                    </div>
                    <div>
                        <label class="form-label">طول الدورة (بالأيام)</label>
                        <input type="number" name="cycle_length_days" class="form-input" min="1" max="365">
                    </div>
                    <div>
                        <label class="form-label">العدد الافتراضي للدورات</label>
                        <input type="number" name="default_total_cycles" class="form-input" min="1" max="200">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">المرجع السريري المعتمد</label>
                        <input type="text" name="reference_source" class="form-input" placeholder="مثال: NCCN / ESMO / دليل المستشفى">
                    </div>
                    <div class="md:col-span-3">
                        <label class="form-label">أدوية البروتوكول (سطر لكل دواء: الاسم | المسار | الأيام | ملاحظات)</label>
                        <textarea name="regimen_drugs_text" rows="3" class="form-input" placeholder="Oxaliplatin | IV | Day 1 | يحدد الطبيب الجرعة&#10;Fluorouracil | IV | Day 1-2 |"></textarea>
                    </div>
                    <div class="md:col-span-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" rows="2" class="form-input"></textarea>
                    </div>
                    <div class="md:col-span-3 flex justify-end">
                        <button type="submit" class="btn btn-primary">حفظ البروتوكول</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="card">
            <h3 class="font-black text-slate-800 mb-4">البروتوكولات المتاحة</h3>
            <div class="space-y-4">
                @forelse($protocols as $protocol)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/40">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-black text-slate-900">{{ $protocol->name }}</h4>
                                    @if($protocol->code)
                                        <span class="badge bg-slate-200 text-slate-700 font-mono">{{ $protocol->code }}</span>
                                    @endif
                                    <span class="badge bg-{{ $protocol->modality->color() }}-100 text-{{ $protocol->modality->color() }}-800">
                                        {{ $protocol->modality->label() }}
                                    </span>
                                    <span class="badge {{ $protocol->isGlobalTemplate() ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $protocol->isGlobalTemplate() ? 'قالب مرجعي عام' : 'بروتوكول مخصص للعيادة' }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-500 mt-1.5 flex flex-wrap gap-x-4 gap-y-1">
                                    @if($protocol->cancer_type) <span>الورم: {{ $protocol->cancer_type }}</span> @endif
                                    @if($protocol->cycle_length_days) <span>مدة الدورة: {{ $protocol->cycle_length_days }} يوم</span> @endif
                                    @if($protocol->default_total_cycles) <span>الدورات الافتراضية: {{ $protocol->default_total_cycles }}</span> @endif
                                    @if($protocol->reference_source) <span>المرجع: {{ $protocol->reference_source }}</span> @endif
                                </div>
                            </div>
                            @if(staff_can('oncology.manage'))
                                <form method="POST" action="{{ route('oncology.protocols.copy', $protocol) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">نسخ القالب</button>
                                </form>
                            @endif
                            @if(! $protocol->isGlobalTemplate() && staff_can('oncology.manage'))
                                <form method="POST" action="{{ route('oncology.protocols.destroy', $protocol) }}" onsubmit="return confirm('حذف هذا البروتوكول المخصص؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                                </form>
                            @endif
                        </div>

                        @if(! empty($protocol->regimen_drugs))
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($protocol->regimen_drugs as $drug)
                                    <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-xs font-medium text-slate-700">
                                        {{ $drug['name'] ?? '' }}
                                        @if(! empty($drug['route'])) <span class="text-slate-400">({{ $drug['route'] }})</span> @endif
                                        @if(! empty($drug['schedule_days'])) <span class="text-blue-600">• {{ $drug['schedule_days'] }}</span> @endif
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        @if(! $protocol->isGlobalTemplate() && staff_can('oncology.manage'))
                            @php
                                $lines = collect($protocol->regimen_drugs)
                                    ->map(fn ($d) => implode(' | ', [$d['name'] ?? '', $d['route'] ?? '', $d['schedule_days'] ?? '', $d['notes'] ?? '']))
                                    ->implode("\n");
                            @endphp
                            <details class="mt-3">
                                <summary class="cursor-pointer text-sm font-bold text-blue-700">تعديل</summary>
                                <form method="POST" action="{{ route('oncology.protocols.update', $protocol) }}" class="grid gap-3 md:grid-cols-2 mt-3">
                                    @csrf @method('PUT')
                                    <label class="form-label">الاسم
                                        <input name="name" value="{{ $protocol->name }}" required class="form-input">
                                    </label>
                                    <label class="form-label">نوع العلاج
                                        <select name="modality" class="form-input">
                                            @foreach($modalities as $mod)
                                                <option value="{{ $mod->value }}" @selected($protocol->modality === $mod)>{{ $mod->label() }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <label class="form-label">نوع السرطان
                                        <input name="cancer_type" value="{{ $protocol->cancer_type }}" class="form-input">
                                    </label>
                                    <label class="form-label">المرجع
                                        <input name="reference_source" value="{{ $protocol->reference_source }}" class="form-input">
                                    </label>
                                    <label class="form-label">طول الدورة (أيام)
                                        <input type="number" name="cycle_length_days" value="{{ $protocol->cycle_length_days }}" class="form-input">
                                    </label>
                                    <label class="form-label">عدد الدورات
                                        <input type="number" name="default_total_cycles" value="{{ $protocol->default_total_cycles }}" class="form-input">
                                    </label>
                                    <label class="form-label md:col-span-2">الأدوية (الاسم | المسار | الأيام | ملاحظات)
                                        <textarea name="regimen_drugs_text" rows="4" class="form-input" dir="ltr">{{ $lines }}</textarea>
                                    </label>
                                    <label class="form-label md:col-span-2">ملاحظات
                                        <textarea name="notes" rows="2" class="form-input">{{ $protocol->notes }}</textarea>
                                    </label>
                                    <button type="submit" class="btn btn-primary md:col-span-2 justify-center">حفظ التعديل</button>
                                </form>
                            </details>
                        @endif

                        @if($protocol->notes)
                            <p class="text-xs text-slate-600 mt-2">{{ $protocol->notes }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-center text-slate-400 py-6">لا توجد بروتوكولات مسجلة.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
