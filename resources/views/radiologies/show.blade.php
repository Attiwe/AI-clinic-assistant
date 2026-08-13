<x-app-layout>
    <x-slot name="title">{{ $radiology->title }} - أشعة المريض</x-slot>

    <x-slot name="header">{{ $radiology->title }} - أشعة المريض</x-slot>

    {{-- Radiology Page Header & Action Buttons --}}
    <div class="mb-6 bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                    <span>{{ $radiology->type_icon }}</span>
                    {{ $radiology->title }}
                </h2>
                <p class="text-gray-500 mt-1 text-sm">
                    @if($radiology->patient)
                        <a href="{{ route('patients.show', $radiology->patient) }}"
                            class="text-blue-600 hover:underline">{{ $radiology->patient->name }}</a>
                    @else
                        <span class="text-gray-400">مريض محذوف</span>
                    @endif
                    — {{ $radiology->type_label }}
                    — {{ $radiology->radiology_date->format('Y-m-d') }}
                </p>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
                <a href="{{ route('radiologies.edit', $radiology) }}"
                    class="btn btn-secondary text-amber-600 border-amber-200 hover:bg-amber-50 justify-center w-full sm:w-auto">
                    ✏️ تعديل
                </a>
                <a href="{{ route('radiologies.index', $radiology->patient) }}"
                    class="btn btn-secondary justify-center w-full sm:w-auto">
                    ← العودة للسجل
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto space-y-6">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left Column: Details --}}
            <div class="lg:col-span-1 space-y-6">

                {{-- Basic Info --}}
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                        <span class="text-lg">📋</span>
                        بيانات الأشعة
                    </h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex justify-between">
                            <span class="text-gray-500">النوع:</span>
                            <span class="font-medium text-gray-900 flex items-center gap-1">
                                {{ $radiology->type_icon }} {{ $radiology->type_label }}
                            </span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-500">التاريخ:</span>
                            <span class="font-medium text-gray-900"
                                dir="ltr">{{ $radiology->radiology_date->format('Y-m-d') }}</span>
                        </li>
                        @if($radiology->body_part)
                            <li class="flex justify-between">
                                <span class="text-gray-500">المنطقة:</span>
                                <span class="font-medium text-gray-900">{{ $radiology->body_part }}</span>
                            </li>
                        @endif
                        <li class="flex justify-between">
                            <span class="text-gray-500">الحالة:</span>
                            @php
                                $statusClass = match ($radiology->status->value) {
                                    'normal' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    'abnormal' => 'bg-red-50 text-red-700 border-red-100',
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    default => 'bg-gray-50 text-gray-600 border-gray-100'
                                };
                            @endphp
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0"
                                    style="background-color: currentColor;"></span>
                                {{ $radiology->status_label }}
                            </span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-500">الملفات:</span>
                            <span class="font-medium text-gray-900">{{ $radiology->files->count() }} ملف</span>
                        </li>
                        @if($radiology->appointment)
                            <li class="flex justify-between">
                                <span class="text-gray-500">الزيارة:</span>
                                <a href="{{ route('appointments.show', $radiology->appointment) }}"
                                    class="text-blue-600 hover:underline text-xs font-bold">
                                    📅 {{ $radiology->appointment->appointment_date->format('Y-m-d') }}
                                </a>
                            </li>
                        @endif
                        <li class="flex justify-between">
                            <span class="text-gray-500">تاريخ التسجيل:</span>
                            <span class="font-medium text-gray-900 text-xs"
                                dir="ltr">{{ $radiology->created_at->format('Y-m-d H:i') }}</span>
                        </li>
                    </ul>
                </div>

                {{-- Notes --}}
                @if($radiology->notes)
                    <div class="card bg-amber-50/30 border-amber-100">
                        <h3
                            class="font-bold text-amber-900 border-b border-amber-200 pb-2 mb-3 flex items-center gap-2 text-sm">
                            📝 ملاحظات الطبيب السرية
                        </h3>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $radiology->notes }}</p>
                    </div>
                @endif

                {{-- Doctor Note (Visible to Patient) --}}
                @if($radiology->doctor_note)
                    <div class="card bg-emerald-50/30 border-emerald-100">
                        <h3
                            class="font-bold text-emerald-900 border-b border-emerald-200 pb-2 mb-3 flex items-center gap-2 text-sm">
                            💬 رد الطبيب / توجيهات للمريض (تظهر في البوابة)
                        </h3>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $radiology->doctor_note }}</p>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="card">
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('radiologies.edit', $radiology) }}"
                            class="btn btn-secondary w-full text-center text-amber-600 border-amber-200 hover:bg-amber-50">
                            ✏️ تعديل البيانات
                        </a>
                        <form action="{{ route('radiologies.destroy', $radiology) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                onclick="openDeleteModal(this.closest('form'), 'حذف الأشعة', 'هل أنت متأكد من حذف «{{ $radiology->title }}»؟ سيتم حذف جميع الملفات المرفقة نهائياً.')"
                                class="btn btn-secondary w-full text-center text-red-600 border-red-200 hover:bg-red-50 cursor-pointer">
                                🗑️ حذف الأشعة
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Right Column: Result & Files --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Result --}}
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        نتيجة / تقرير الأشعة
                    </h3>

                    @if($radiology->result)
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-line">{{ $radiology->result }}
                            </p>
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-400">
                            <p class="text-sm">لم يتم إدخال نتيجة بعد.</p>
                            <a href="{{ route('radiologies.edit', $radiology) }}"
                                class="text-blue-600 hover:underline text-xs font-bold mt-1 inline-block">
                                أضف النتيجة الآن ←
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Direct Upload PDF Report Card --}}
                <div class="card border-blue-100 bg-gradient-to-br from-white via-slate-50/50 to-blue-50/30">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <span class="text-xl">📄</span>
                            <span>رفع تقرير الأشعة والنتيجة (PDF / صور)</span>
                        </span>
                        <span class="text-xs text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-0.5 rounded-full font-bold">PDF, JPG, PNG, DCM</span>
                    </h3>

                    <form action="{{ route('radiologies.upload-files', $radiology) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">ملخص نتيجة التقرير الطبي (اختياري):</label>
                            <textarea name="result" rows="2" class="form-input text-xs w-full rounded-xl border-gray-200" placeholder="أدخل ملخص النتيجة الطبية للأشعة هنا...">{{ old('result', $radiology->result) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">اختر ملف تقرير الأشعة (PDF أو صور):</label>
                            <input type="file" name="files[]" multiple accept="application/pdf,image/*,.dcm,.dicom" required class="w-full text-xs text-gray-500 file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer bg-white p-2 border border-gray-200 rounded-xl">
                            <p class="text-[11px] text-gray-400 mt-1">يمكنك إرفاق تقرير الأشعة بصيغة PDF أو الصور الطبية (الحد الأقصى 15 ميجابايت لكل ملف).</p>
                        </div>

                        <button type="submit" class="btn btn-primary text-xs py-2.5 px-5 font-bold shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                            📤 رفع التقرير والملفات الآن
                        </button>
                    </form>
                </div>

                {{-- Files Gallery --}}
                <div class="card">
                    <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <span class="text-lg">📎</span>
                        الملفات المرفقة والتقارير ({{ $radiology->files->count() }})
                    </h3>

                    @if($radiology->files->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($radiology->files as $file)
                                <div
                                    class="bg-gray-50 rounded-xl border border-gray-100 overflow-hidden group hover:shadow-md transition-all">
                                    @if($file->is_image)
                                        <div class="aspect-video bg-gray-100 flex items-center justify-center overflow-hidden">
                                            <img src="{{ route('radiology-files.download', $file) }}"
                                                alt="{{ $file->original_name }}"
                                                class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                                        </div>
                                    @elseif($file->is_pdf)
                                        <div class="aspect-video bg-red-50 flex items-center justify-center">
                                            <div class="text-center">
                                                <span class="text-5xl block mb-2">📄</span>
                                                <span class="text-xs text-red-600 font-bold bg-white px-2 py-0.5 rounded-full border border-red-200">تقرير PDF</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="aspect-video bg-blue-50 flex items-center justify-center">
                                            <div class="text-center">
                                                <span class="text-5xl block mb-2">📁</span>
                                                <span class="text-xs text-blue-600 font-bold">ملف</span>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="p-3">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-700 truncate" title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                                                <p class="text-[10px] text-gray-400">{{ $file->formatted_size }}</p>
                                            </div>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                            <a href="{{ route('radiology-files.view', $file) }}"
                                                target="_blank"
                                                class="p-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white transition-all"
                                                title="معاينة الملف">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('radiology-files.download', $file) }}"
                                                class="p-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white transition-all"
                                                title="تحميل">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('radiology-files.destroy', $file) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'حذف الملف', 'هل أنت متأكد من حذف الملف «{{ $file->original_name }}»؟')"
                                                    class="p-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white transition-all cursor-pointer"
                                                    title="حذف">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- AI File Analyzer Integration -->
                                    <div class="px-3 pb-3">
                                        <x-ai-file-analyzer :fileId="$file->id" :existingAnalysis="$file->extra_data['ai_analysis'] ?? null" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <span class="text-4xl block mb-2">📂</span>
                            <p class="text-sm">لا توجد ملفات تقارير مرفقة بعد.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>