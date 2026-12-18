<x-service-provider-layout>
    <x-slot name="header">طلب فحص #{{ $request->id }} — {{ $request->patient?->name }}</x-slot>

    <div class="max-w-5xl mx-auto space-y-6">

        {{-- Status Bar --}}
        <div
            class="bg-white rounded-2xl border border-slate-100 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400">الحالة الحالية للطلب</span>
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-bold bg-{{ $request->status->color() }}-50 text-{{ $request->status->color() }}-700 border border-{{ $request->status->color() }}-100"
                        id="request-status-badge">
                        <span>{{ $request->status->icon() }}</span>
                        <span>{{ $request->status->label() }}</span>
                    </span>
                    <span class="text-xs text-slate-400 font-medium">الأولوية: {{ $request->priority->label() }}</span>
                </div>
            </div>

            {{-- Status Action Buttons --}}
            <div class="flex flex-wrap items-center gap-2">
                @if($request->status->value === 'pending')
                    <form method="POST" action="{{ route('service-provider.requests.update-status', $request) }}">
                        @csrf
                        <input type="hidden" name="status" value="received">
                        <button type="submit"
                            class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <x-icon name="arrow-down-long" class="w-3.5 h-3.5" /> تأكيد استلام الطلب
                        </button>
                    </form>

                    <button type="button" onclick="toggleRejectionForm()"
                        class="btn bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer">
                        <x-icon name="x-mark" class="w-3.5 h-3.5" /> رفض الطلب
                    </button>
                @endif

                @if($request->status->value === 'received')
                    <form method="POST" action="{{ route('service-provider.requests.update-status', $request) }}"
                        class="inline-block">
                        @csrf
                        <input type="hidden" name="status" value="under_review">
                        <button type="submit"
                            class="btn bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-100 py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer">
                            <x-icon name="search" class="w-3.5 h-3.5" /> قيد المراجعة والتحضير
                        </button>
                    </form>
                    <form method="POST" action="{{ route('service-provider.requests.update-status', $request) }}"
                        class="inline-block">
                        @csrf
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit"
                            class="btn bg-orange-600 hover:bg-orange-700 text-white py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <x-icon name="dna" class="w-3.5 h-3.5 animate-pulse" /> بدء تنفيذ الفحص
                        </button>
                    </form>
                @endif

                @if($request->status->value === 'under_review')
                    <form method="POST" action="{{ route('service-provider.requests.update-status', $request) }}">
                        @csrf
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit"
                            class="btn bg-orange-600 hover:bg-orange-700 text-white py-2 px-5 rounded-xl text-xs flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <x-icon name="dna" class="w-3.5 h-3.5 animate-pulse" /> بدء تنفيذ الفحص
                        </button>
                    </form>
                @endif

                <a href="{{ route('service-provider.requests.index') }}"
                    class="btn btn-secondary py-2 px-5 font-bold rounded-xl text-xs">قائمة الطلبات</a>
            </div>
        </div>

        {{-- Rejection Form (Hidden by default) --}}
        <div id="rejection-form-container" class="card bg-red-50 border-red-200" style="display: none;">
            <h4 class="font-bold text-red-950 text-sm mb-3">تأكيد رفض الطلب الطبي</h4>
            <form method="POST" action="{{ route('service-provider.requests.update-status', $request) }}"
                class="space-y-4">
                @csrf
                <input type="hidden" name="status" value="rejected">
                <div>
                    <label for="rejection_notes" class="block text-xs font-bold text-red-900 mb-1.5">سبب رفض الطلب أو
                        الاعتذار *</label>
                    <textarea id="rejection_notes" name="notes" required rows="3"
                        placeholder="مثال: الفحص غير متوفر حالياً بالمركز، أو يرجى تصحيح اسم العضو..."
                        class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm focus:border-red-500 focus:ring-4 focus:ring-red-100 outline-none transition-all bg-white text-right resize-y"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="btn bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-5 rounded-xl text-xs cursor-pointer">تأكيد
                        الرفض والإلغاء</button>
                    <button type="button" onclick="toggleRejectionForm()"
                        class="btn btn-secondary py-2 px-4 rounded-xl text-xs cursor-pointer">تراجع</button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left Column: Request & Patient Details --}}
            <div class="lg:col-span-1 space-y-6">

                {{-- Patient Info --}}
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <x-icon name="id-card" class="w-4 h-4 text-indigo-600" /> بيانات المريض
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-xs text-slate-400 block font-semibold">الاسم بالكامل:</span>
                            <span
                                class="font-bold text-slate-800 text-sm block mt-0.5">{{ $request->patient?->name }}</span>
                        </div>
                        @if($request->patient?->phone)
                            <div>
                                <span class="text-xs text-slate-400 block font-semibold">رقم الهاتف:</span>
                                <span class="font-bold text-slate-800 text-sm block mt-0.5 font-mono"
                                    dir="ltr">{{ $request->patient->phone }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Doctor Info --}}
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <x-icon name="user-doctor" class="w-4 h-4 text-indigo-600" /> الطبيب المرسل
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-xs text-slate-400 block font-semibold">الطبيب:</span>
                            <span class="font-bold text-slate-800 text-sm block mt-0.5">د.
                                {{ $request->doctor?->name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block font-semibold">العيادة / المركز:</span>
                            <span
                                class="font-bold text-slate-800 text-sm block mt-0.5">{{ $request->doctor?->clinic_name }}</span>
                        </div>
                    </div>
                </div>

                {{-- Timeline --}}
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <x-icon name="clock" class="w-4 h-4 text-indigo-600" /> جدول مسار الطلب
                    </h3>
                    <div class="relative pl-1 pr-5 border-r-2 border-slate-100 space-y-5 py-1">
                        @foreach($request->statusHistory->sortBy('created_at') as $history)
                            <div class="relative">
                                <div
                                    class="absolute -right-8 top-0.5 w-5 h-5 rounded-full bg-{{ $history->to_status->color() }}-100 flex items-center justify-center text-[9px] text-{{ $history->to_status->color() }}-700 ring-4 ring-white">
                                    <span>{{ $history->to_status->icon() }}</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center gap-2">
                                        <h4 class="font-bold text-slate-800 text-xs">{{ $history->to_status->label() }}</h4>
                                        <span class="text-[9px] text-slate-400 font-mono"
                                            dir="ltr">{{ $history->created_at->format('m-d H:i') }}</span>
                                    </div>
                                    @if($history->notes)
                                        <p
                                            class="text-[10px] bg-slate-50 border border-slate-100 p-2 rounded-lg text-slate-500 mt-1 leading-normal">
                                            {{ $history->notes }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- Right Column: Request details & completion form --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Request Details --}}
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <x-icon name="file-medical" class="w-4 h-4 text-indigo-600" /> بيانات الفحص المطلوبة
                    </h3>

                    <div class="space-y-5">
                        <div
                            class="grid grid-cols-2 gap-4 text-xs font-semibold bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div>
                                <span class="text-slate-400 block mb-0.5">الفحص المطلوب:</span>
                                <span class="font-bold text-slate-800 text-sm">{{ $request->title }}</span>
                            </div>
                            @if($request->request_type === 'radiology' || $request->body_part)
                                <div>
                                    <span class="text-slate-400 block mb-0.5">العضو / المنطقة:</span>
                                    <span class="font-bold text-slate-800 text-sm">{{ $request->body_part ?? '-' }}</span>
                                </div>
                            @endif
                            @foreach($request->formattedDetails() as $detailLabel => $detailValue)
                                <div>
                                    <span class="text-slate-400 block mb-0.5">{{ $detailLabel }}:</span>
                                    <span class="font-bold text-slate-800 text-sm">{{ $detailValue }}</span>
                                </div>
                            @endforeach
                        </div>

                        @if($request->clinical_info)
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">التشخيص والأعراض السريرية المرفقة:</h4>
                                <div
                                    class="p-3.5 bg-slate-50/50 border border-slate-100 rounded-xl text-slate-700 text-sm leading-relaxed">
                                    {{ $request->clinical_info }}</div>
                            </div>
                        @endif

                        @if($request->description)
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">توجيهات الطبيب المرسلة للمركز:</h4>
                                <div
                                    class="p-3.5 bg-slate-50/50 border border-slate-100 rounded-xl text-slate-700 text-sm leading-relaxed">
                                    {{ $request->description }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Completion form (only in_progress) --}}
                @if($request->status->value === 'in_progress')
                    <div class="card bg-gradient-to-br from-white via-indigo-50/5 to-white border-indigo-100 shadow-md">
                        <h3 class="font-bold text-indigo-950 border-b pb-3 mb-4 flex items-center gap-2">
                            <x-icon name="clipboard-list" class="w-4 h-4 text-indigo-600" /> رفع تقارير ونتائج
                            الفحص الطبي
                        </h3>

                        <form method="POST" action="{{ route('service-provider.requests.complete', $request) }}"
                            enctype="multipart/form-data" class="space-y-4" id="completion-form">
                            @csrf

                            {{-- Result Summary --}}
                            <div>
                                <label for="result_summary" class="block text-xs font-bold text-slate-700 mb-1.5">تقرير /
                                    نتيجة الفحص (التفاصيل والتشخيص النهائي للمركز) (اختياري)</label>
                                <textarea id="result_summary" name="result_summary"   rows="5"
                                    placeholder="اكتب التقرير الطبي الكامل والتشخيص هنا..."
                                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y">{{ old('result_summary') }}</textarea>
                                @error('result_summary') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Center Notes --}}
                            <div>
                                <label for="center_notes" class="block text-xs font-bold text-slate-700 mb-1.5">ملاحظات
                                    الفاحص الإضافية (اختياري)</label>
                                <textarea id="center_notes" name="center_notes" rows="2"
                                    placeholder="أي ملاحظات فنية بخصوص جهاز الفحص، أو ظروف التحضير..."
                                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y">{{ old('center_notes') }}</textarea>
                                @error('center_notes') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_abnormal" value="1"
                                        class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                    <span class="text-xs font-bold text-red-700 flex items-center gap-1">
                                        <x-icon name="warning" class="w-4 h-4 text-amber-500" />
                                        النتيجة غير طبيعية (Abnormal Result)
                                    </span>
                                </label>
                            </div>

                            {{-- File upload dropzone --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">رفع مستندات أو صور النتائج
                                    الطبية (PDF, صور) *</label>
                                <div id="dropzone" required
                                    class="border-2 border-dashed border-slate-200 bg-white rounded-2xl p-6 text-center hover:border-indigo-400 hover:bg-indigo-50/10 transition-all cursor-pointer relative">
                                    <input type="file" name="files[]" id="files" multiple accept="image/*,.pdf" required
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                        onchange="handleFileSelect(this)">
                                    <div class="flex flex-col items-center gap-3">
                                        <div
                                            class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                                            <x-icon name="upload" class="w-6 h-6 text-indigo-600" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-700 text-sm">اسحب التقارير/الصور هنا أو اضغط
                                                 للاختيار</p>
                                            <p class="text-[10px] text-slate-400 mt-1">PDF, JPG, PNG (الحد الأقصى 10MB للملف
                                                الواحد)</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Thumbnail Live Preview --}}
                                <div id="file-preview" class="mt-4 grid grid-cols-2 gap-2 hidden"></div>

                                @error('files') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                                @error('files.*') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-md transition-all duration-300 cursor-pointer">
                                <x-icon name="circle-check" class="w-4 h-4 text-white" /> إنهاء الطلب وتسليم التقرير للطبيب
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Completed View --}}
                @if($request->status->value === 'completed')
                    <div class="card bg-gradient-to-br from-white to-emerald-50/10 border-emerald-100 shadow-md">
                        <h3 class="font-bold text-emerald-950 border-b pb-3 mb-4 flex flex-wrap items-center justify-between gap-2">
                            <span class="flex items-center gap-2">
                                <x-icon name="clipboard-list" class="w-4 h-4 text-emerald-600" />
                                تقرير الفحص والنتائج المسلمة
                            </span>
                            <div class="flex items-center gap-3">
                                @if($request->completed_at)
                                    <span class="text-[10px] text-emerald-600 font-mono" dir="ltr">تاريخ التسليم:
                                        {{ $request->completed_at->format('Y-m-d H:i') }}</span>
                                @endif
                                <button type="button" onclick="toggleEditResultsForm()"
                                    class="btn bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 text-xs font-bold py-1.5 px-3 cursor-pointer flex items-center gap-1.5">
                                    <x-icon name="edit" class="w-3.5 h-3.5" />
                                    تعديل النتائج والمرفقات
                                </button>
                            </div>
                        </h3>

                        @if($request->result_summary)
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs">ملخص التقرير المسلّم:</h4>
                                <div
                                    class="bg-white border border-emerald-100 rounded-2xl p-4 leading-relaxed text-slate-800 font-medium select-all shadow-inner">
                                    {{ $request->result_summary }}</div>
                            </div>
                        @endif

                        @if($request->center_notes)
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs">ملاحظات الفني / المركز:</h4>
                                <div
                                    class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed text-slate-600 font-medium">
                                    {{ $request->center_notes }}</div>
                            </div>
                        @endif

                        {{-- Attachments --}}
                        @if($request->attachments->isNotEmpty())
                            <div class="space-y-3">
                                <h4 class="font-bold text-slate-800 text-xs">المرفقات والتقارير المرفوعة:</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($request->attachments as $file)
                                        <div
                                            class="flex items-center justify-between gap-3 p-3 bg-white border border-slate-100 rounded-xl shadow-2xs">
                                            <div class="flex items-center gap-2.5 overflow-hidden">
                                                <div
                                                    class="w-10 h-10 rounded-lg bg-slate-50 flex items-center justify-center shrink-0">
                                                    @if($file->is_image)
                                                        <x-icon name="image" class="w-5 h-5 text-slate-500" />
                                                    @else
                                                        <x-icon name="file-pdf" class="w-5 h-5 text-red-500" />
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-slate-700 truncate"
                                                        title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                                                    <span
                                                        class="text-[10px] text-slate-400 font-mono">{{ $file->formatted_size }}</span>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <a href="{{ route('service-provider.requests.download', [$request, $file]) }}"
                                                    class="w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-600 flex items-center justify-center shrink-0 transition-colors shadow-2xs"
                                                    title="تحميل">
                                                    <x-icon name="download" class="w-4 h-4" />
                                                </a>
                                                <form method="POST"
                                                    action="{{ route('service-provider.requests.destroy-attachment', [$request, $file]) }}"
                                                    onsubmit="return confirm('هل أنت متأكد من حذف هذا الملف؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-600 hover:text-white text-red-600 flex items-center justify-center shrink-0 transition-colors shadow-2xs cursor-pointer"
                                                        title="حذف الملف">
                                                        <x-icon name="trash" class="w-4 h-4" />
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Edit Completed Results Form --}}
                        <div id="edit-results-form-container"
                            style="display: {{ $errors->any() ? 'block' : 'none' }};"
                            class="mt-6 pt-6 border-t border-emerald-100">
                            <h4 class="font-bold text-indigo-950 text-sm mb-4 flex items-center gap-2">
                                <x-icon name="edit" class="w-4 h-4 text-indigo-600" />
                                تعديل النتائج وإضافة مرفقات جديدة
                            </h4>
                            <form method="POST" action="{{ route('service-provider.requests.update-results', $request) }}"
                                enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label for="edit_result_summary" class="block text-xs font-bold text-slate-700 mb-1.5">تقرير /
                                        نتيجة الفحص (التفاصيل والتشخيص النهائي للمركز) (اختياري)</label>
                                    <textarea id="edit_result_summary" name="result_summary" rows="5"
                                        placeholder="اكتب التقرير الطبي الكامل والتشخيص هنا..."
                                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y">{{ old('result_summary', $request->result_summary) }}</textarea>
                                    @error('result_summary') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="edit_center_notes" class="block text-xs font-bold text-slate-700 mb-1.5">ملاحظات
                                        الفاحص الإضافية (اختياري)</label>
                                    <textarea id="edit_center_notes" name="center_notes" rows="2"
                                        placeholder="أي ملاحظات فنية بخصوص جهاز الفحص، أو ظروف التحضير..."
                                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y">{{ old('center_notes', $request->center_notes) }}</textarea>
                                    @error('center_notes') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="is_abnormal" value="1"
                                            @checked(old('is_abnormal', $request->radiology?->status?->value === 'abnormal'))
                                            class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                        <span class="text-xs font-bold text-red-700 flex items-center gap-1">
                                            <x-icon name="warning" class="w-4 h-4 text-amber-500" />
                                            النتيجة غير طبيعية (Abnormal Result)
                                        </span>
                                    </label>
                                </div>

                                <div>
                                    <label for="edit_files" class="block text-xs font-bold text-slate-700 mb-1.5">إضافة مستندات أو
                                        صور نتائج إضافية (اختياري - PDF, صور)</label>
                                    <input type="file" name="files[]" id="edit_files" multiple accept="image/*,.pdf"
                                        class="w-full text-xs text-slate-500 file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer bg-white p-2 border border-slate-200 rounded-xl">
                                    @error('files') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                    @error('files.*') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>

                                <div class="flex items-center justify-end gap-3 pt-2">
                                    <button type="button" onclick="toggleEditResultsForm()"
                                        class="btn bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold py-2.5 px-4 cursor-pointer">
                                        إلغاء
                                    </button>
                                    <button type="submit"
                                        class="btn btn-primary text-xs font-bold py-2.5 px-6 shadow-sm cursor-pointer">
                                        حفظ التعديلات
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <script>
        function toggleEditResultsForm() {
            const form = document.getElementById('edit-results-form-container');
            if (form.style.display === 'none') {
                form.style.display = 'block';
                form.scrollIntoView({ behavior: 'smooth' });
            } else {
                form.style.display = 'none';
            }
        }

        function toggleRejectionForm() {
            const form = document.getElementById('rejection-form-container');
            if (form.style.display === 'none') {
                form.style.display = 'block';
                form.scrollIntoView({ behavior: 'smooth' });
            } else {
                form.style.display = 'none';
            }
        }

        // Live Thumbnail Preview grid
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
                item.className = 'bg-slate-50 rounded-xl p-2.5 flex items-center gap-2.5 border border-slate-100 overflow-hidden animate-fadeIn';

                const isImage = file.type.startsWith('image/');
                const size = (file.size / 1024 / 1024).toFixed(1);

                if (isImage) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        item.innerHTML = `
                            <div class="w-10 h-10 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                <img src="${e.target.result}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-bold text-slate-700 truncate" title="${file.name}">${file.name}</p>
                                <p class="text-[9px] text-slate-400 font-mono">${size} MB</p>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    item.innerHTML = `
                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-500 border border-red-100 flex items-center justify-center text-lg shrink-0">📄</div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-bold text-slate-700 truncate" title="${file.name}">${file.name}</p>
                            <p class="text-[9px] text-slate-400 font-mono">${size} MB</p>
                        </div>
                    `;
                }

                preview.appendChild(item);
            });
        }
    </script>
</x-service-provider-layout>