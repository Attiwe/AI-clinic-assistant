@php
    $unreviewedLabsCount = $labResults->where('requires_doctor_review', true)->count();
    $labDocuments = $labDocuments ?? collect();
    $totalLabFiles = $labDocuments->sum(fn ($doc) => $doc->files->count());
@endphp

<div
    class="space-y-5"
    x-data="{
        manualEntryOpen: false,
        numericRecordsOpen: {{ $unreviewedLabsCount > 0 ? 'true' : 'false' }},
        lightboxOpen: false,
        lightboxSrc: '',
        lightboxName: '',
        lightboxDate: '',
        lightboxDownload: '',
        selectedFiles: [],
        dragging: false,
        openLightbox(src, name, date, downloadUrl) {
            this.lightboxSrc = src;
            this.lightboxName = name;
            this.lightboxDate = date;
            this.lightboxDownload = downloadUrl;
            this.lightboxOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeLightbox() {
            this.lightboxOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
        handleFileSelection(fileList) {
            this.selectedFiles = Array.from(fileList || []).map((file) => ({
                name: file.name,
                size: file.size < 1048576
                    ? (file.size / 1024).toFixed(1) + ' KB'
                    : (file.size / 1048576).toFixed(1) + ' MB',
                isImage: file.type.startsWith('image/'),
                preview: file.type.startsWith('image/') ? URL.createObjectURL(file) : null,
            }));
        },
        clearSelectedFiles() {
            this.selectedFiles.forEach((f) => { if (f.preview) { URL.revokeObjectURL(f.preview); } });
            this.selectedFiles = [];
            if (this.$refs.labFileInput) { this.$refs.labFileInput.value = ''; }
        },
        handleDrop(event) {
            this.dragging = false;
            if (!event.dataTransfer || !event.dataTransfer.files.length) { return; }
            this.$refs.labFileInput.files = event.dataTransfer.files;
            this.handleFileSelection(event.dataTransfer.files);
        }
    }"
    @keydown.escape.window="if (lightboxOpen) closeLightbox()"
>
    {{-- 1. Quick Upload Lab Images / PDFs (Primary Workflow) --}}
    @if(staff_can('oncology.manage'))
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">رفع صور التحاليل</h3>
                    <p class="text-xs text-slate-500 mt-0.5">ارفع صورة أو ملف PDF للتحليل مباشرة — تُعرض مرتبة تلقائياً من الأحدث للأقدم.</p>
                </div>
                <span class="badge bg-blue-50 text-blue-700 border border-blue-200 tabular-nums">
                    {{ $totalLabFiles }} ملف مرفوع
                </span>
            </div>

            <form method="POST" action="{{ route('oncology.labs.images.store', $patient) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- Dropzone --}}
                <div
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="handleDrop($event)"
                    @click="$refs.labFileInput.click()"
                    class="rounded-2xl border-2 border-dashed p-6 text-center cursor-pointer transition-all"
                    :class="dragging ? 'border-blue-500 bg-blue-50/70' : 'border-slate-300 bg-slate-50/60 hover:border-blue-400 hover:bg-blue-50/30'"
                >
                    <input
                        type="file"
                        name="files[]"
                        x-ref="labFileInput"
                        multiple
                        accept=".jpg,.jpeg,.png,.webp,.gif,.pdf"
                        class="hidden"
                        @change="handleFileSelection($event.target.files)"
                    >
                    <div class="mx-auto mb-2.5 flex h-12 w-12 items-center justify-center rounded-2xl bg-white border border-slate-200 text-blue-600 shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">اضغط لاختيار صور التحاليل أو اسحبها هنا</p>
                    <p class="text-[11px] text-slate-400 mt-1">JPG, PNG, WebP, GIF, PDF — حتى 10 ملفات (15 ميجابايت لكل ملف)</p>
                </div>

                @error('files')
                    <p class="form-error">{{ $message }}</p>
                @enderror
                @error('files.*')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                {{-- Selected Files Instant Preview --}}
                <div x-show="selectedFiles.length > 0" x-cloak class="rounded-xl border border-blue-200 bg-blue-50/40 p-3 space-y-2.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-blue-800">الملفات المختارة للرفع (<span x-text="selectedFiles.length"></span>)</span>
                        <button type="button" @click="clearSelectedFiles()" class="text-rose-600 font-bold hover:underline cursor-pointer">مسح الكل</button>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2.5">
                        <template x-for="(file, idx) in selectedFiles" :key="idx">
                            <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                                <template x-if="file.isImage && file.preview">
                                    <img :src="file.preview" :alt="file.name" class="h-20 w-full object-cover">
                                </template>
                                <template x-if="!file.isImage">
                                    <div class="h-20 w-full bg-rose-50 text-rose-600 flex flex-col items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-[10px] font-black mt-0.5">PDF</span>
                                    </div>
                                </template>
                                <div class="p-1.5 text-[10px] text-slate-600 truncate" x-text="file.name"></div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Minimal Optional Metadata --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <label class="form-label text-xs">تاريخ التحليل *</label>
                        <input type="date" name="test_date" value="{{ now()->format('Y-m-d') }}" required class="form-input py-2 text-xs">
                    </div>
                    <div>
                        <label class="form-label text-xs">عنوان مختصر (اختياري)</label>
                        <input type="text" name="title" placeholder="مثال: CBC قبل الدورة الثالثة" class="form-input py-2 text-xs">
                    </div>
                    <div class="flex items-end gap-2">
                        <div class="flex-1">
                            <label class="form-label text-xs">ملاحظة قصيرة (اختياري)</label>
                            <input type="text" name="notes" placeholder="مثال: مختبر البرج" class="form-input py-2 text-xs">
                        </div>
                        <button type="submit" class="btn btn-primary py-2 px-4 shrink-0">رفع وحفظ</button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    {{-- 2. Uploaded Lab Images Gallery (Newest to Oldest) --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="font-black text-slate-900 text-base">صور وملفات التحاليل</h3>
                <p class="text-xs text-slate-500 mt-0.5">مرتبة زمنياً من الأحدث إلى الأقدم — اضغط على أي صورة للتكبير والمعاينة.</p>
            </div>
            @if($labDocuments->isNotEmpty())
                <span class="text-[11px] font-bold text-slate-400 tabular-nums">الأحدث ← الأقدم ({{ $labDocuments->count() }})</span>
            @endif
        </div>

        @forelse($labDocuments as $index => $doc)
            <div class="rounded-2xl border {{ $index === 0 ? 'border-blue-200 bg-blue-50/20' : 'border-slate-200 bg-slate-50/40' }} p-4 space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-black rounded-lg px-2 py-0.5 {{ $index === 0 ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                                {{ $doc->radiology_date->format('Y-m-d') }}
                            </span>
                            @if($index === 0)
                                <span class="badge bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">الأحدث</span>
                            @endif
                            <h4 class="font-black text-sm text-slate-900">{{ $doc->title }}</h4>
                        </div>
                        @if($doc->notes)
                            <p class="text-xs text-slate-600 mt-1">{{ $doc->notes }}</p>
                        @endif
                    </div>

                    @if(staff_can('oncology.manage'))
                        <form method="POST" action="{{ route('oncology.labs.images.destroy', $doc) }}" onsubmit="return confirm('حذف صور هذا التحليل نهائياً؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-800 hover:underline cursor-pointer">حذف</button>
                        </form>
                    @endif
                </div>

                @if($doc->files->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                        @foreach($doc->files as $file)
                            @php
                                $viewUrl = route('oncology.labs.files.view', $file);
                                $downloadUrl = route('oncology.labs.files.download', $file);
                            @endphp
                            <div class="group rounded-xl border border-slate-200 bg-white overflow-hidden shadow-2xs hover:border-blue-300 hover:shadow-sm transition-all">
                                @if($file->is_image)
                                    <button
                                        type="button"
                                        @click="openLightbox(@js($viewUrl), @js($file->original_name), @js($doc->radiology_date->format('Y-m-d')), @js($downloadUrl))"
                                        class="relative block w-full aspect-square overflow-hidden bg-slate-100 cursor-zoom-in"
                                    >
                                        <img src="{{ $viewUrl }}" alt="{{ $file->original_name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/20 transition-colors flex items-center justify-center">
                                            <span class="opacity-0 group-hover:opacity-100 transition-opacity rounded-full bg-white/90 text-slate-800 p-2 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 8v6m-3-3h6m4 0a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                            </span>
                                        </div>
                                    </button>
                                @else
                                    <a href="{{ $viewUrl }}" target="_blank" rel="noopener" class="flex flex-col items-center justify-center aspect-square bg-rose-50/70 text-rose-600 hover:bg-rose-100/70 transition-colors">
                                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-xs font-black mt-1">فتح ملف PDF</span>
                                    </a>
                                @endif
                                <div class="p-2 flex items-center justify-between gap-1.5 border-t border-slate-100">
                                    <span class="text-[11px] font-medium text-slate-600 truncate" title="{{ $file->original_name }}">{{ $file->original_name }}</span>
                                    <a href="{{ $downloadUrl }}" title="تحميل" class="shrink-0 text-slate-400 hover:text-blue-600">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400">لا توجد مرفقات داخل هذا السجل.</p>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 py-10 text-center">
                <p class="text-sm font-bold text-slate-600">لا توجد صور تحاليل مرفوعة بعد</p>
                <p class="text-xs text-slate-400 mt-1">استخدم صندوق الرفع بالأعلى لإضافة صور أو ملفات PDF للتحاليل.</p>
            </div>
        @endforelse
    </div>

    {{-- 3. Accordion: Manual Numeric Entry Form (Collapsed by Default) --}}
    @if(staff_can('oncology.manage'))
        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
            <button
                type="button"
                @click="manualEntryOpen = !manualEntryOpen"
                :aria-expanded="manualEntryOpen"
                class="w-full px-5 py-4 flex items-center justify-between gap-3 text-right hover:bg-slate-50 transition-colors cursor-pointer"
            >
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </span>
                    <div>
                        <div class="font-black text-sm text-slate-800">إدخال نتيجة رقمية يدوياً (اختياري)</div>
                        <div class="text-[11px] text-slate-500">للتقييم التلقائي وتنبيهات العتبات (ANC / HGB / PLT / كبد / كلى / مؤشرات أورام)</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="text-xs font-bold text-blue-600" x-text="manualEntryOpen ? 'إخفاء' : 'فتح النموذج'"></span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="manualEntryOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </button>

            <div x-show="manualEntryOpen" x-collapse x-cloak class="px-5 pb-5 pt-2 border-t border-slate-100">
                <div class="flex justify-end mb-3">
                    <a href="{{ route('oncology.thresholds.index') }}" class="text-xs font-bold text-blue-600 hover:underline">تخصيص عتبات التنبيه المرجعية ⤢</a>
                </div>
                <form method="POST" action="{{ route('oncology.labs.store', $patient) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"
                    x-data="{
                        thresholds: @js($thresholds->map(fn ($t) => ['code' => $t->test_code, 'name' => $t->test_name_ar, 'panel' => $t->panel_category->value, 'unit' => $t->unit])->values()),
                        selectedCode: '',
                        pick(code) {
                            const t = this.thresholds.find(x => x.code === code);
                            if (t) {
                                this.$refs.testCode.value = t.code;
                                this.$refs.testName.value = t.name;
                                this.$refs.panelCategory.value = t.panel;
                                this.$refs.unit.value = t.unit || '';
                            }
                        }
                    }">
                    @csrf
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label class="form-label">اختيار سريع من التحاليل المرجعية المهيأة</label>
                        <select x-model="selectedCode" @change="pick(selectedCode)" class="form-input">
                            <option value="">— اختر تحليلاً لملء الحقول تلقائياً (أو أدخل يدوياً أدناه) —</option>
                            @foreach($thresholds as $t)
                                <option value="{{ $t->test_code }}">{{ $t->panel_category->label() }} — {{ $t->test_name_ar }} ({{ $t->test_code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">المجموعة *</label>
                        <select name="panel_category" x-ref="panelCategory" class="form-input" required>
                            @foreach($labPanels as $panel)
                                <option value="{{ $panel->value }}">{{ $panel->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">كود التحليل *</label>
                        <input type="text" name="test_code" x-ref="testCode" class="form-input font-mono" required placeholder="ANC / HGB / PLT / CEA">
                    </div>
                    <div>
                        <label class="form-label">اسم التحليل *</label>
                        <input type="text" name="test_name" x-ref="testName" class="form-input" required placeholder="عدد الخلايا المتعادلة ANC">
                    </div>
                    <div>
                        <label class="form-label">القيمة الرقمية *</label>
                        <input type="number" step="0.0001" name="value_numeric" class="form-input font-mono" required>
                    </div>

                    <div>
                        <label class="form-label">الوحدة</label>
                        <input type="text" name="unit" x-ref="unit" class="form-input" placeholder="×10³/µL">
                    </div>
                    <div>
                        <label class="form-label">تاريخ التحليل *</label>
                        <input type="date" name="test_date" class="form-input" required value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div>
                        <label class="form-label">المرجع الأدنى من المختبر (اختياري)</label>
                        <input type="number" step="0.0001" name="lab_ref_min" class="form-input font-mono">
                    </div>
                    <div>
                        <label class="form-label">المرجع الأعلى من المختبر (اختياري)</label>
                        <input type="number" step="0.0001" name="lab_ref_max" class="form-input font-mono">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label">اسم المختبر</label>
                        <input type="text" name="lab_name" class="form-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="notes" class="form-input">
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4 flex justify-end">
                        <button type="submit" class="btn btn-primary">حفظ وتقييم النتيجة</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- 4. Accordion: Numeric Lab Records & Trends (Auto-opens only when alerts need review) --}}
    <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
        <button
            type="button"
            @click="numericRecordsOpen = !numericRecordsOpen"
            :aria-expanded="numericRecordsOpen"
            class="w-full px-5 py-4 flex items-center justify-between gap-3 text-right hover:bg-slate-50 transition-colors cursor-pointer"
        >
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $unreviewedLabsCount > 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-black text-sm text-slate-800">النتائج الرقمية المسجلة والاتجاهات</span>
                        <span class="badge bg-slate-100 text-slate-700 tabular-nums text-[10px]">{{ $labResults->count() }}</span>
                        @if($unreviewedLabsCount > 0)
                            <span class="badge bg-rose-600 text-white tabular-nums text-[10px] font-extrabold">{{ $unreviewedLabsCount }} يحتاج مراجعة</span>
                        @endif
                    </div>
                    <div class="text-[11px] text-slate-500">ملخص القيم المسجلة يدوياً مرتبة من الأحدث للأقدم</div>
                </div>
            </div>
            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0" :class="numericRecordsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div x-show="numericRecordsOpen" x-collapse x-cloak class="border-t border-slate-100 p-5 space-y-5">
            @if(! empty($labTrends))
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach($labTrends as $trend)
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-xs text-slate-700 truncate">{{ $trend['test_name'] }}</span>
                                <span class="font-mono text-[10px] text-slate-400">{{ $trend['test_code'] }}</span>
                            </div>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl font-black text-slate-900 font-mono" dir="ltr">{{ $trend['latest_value'] }}</span>
                                <span class="text-xs text-slate-500">{{ $trend['unit'] }}</span>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between text-[11px] text-slate-500">
                                <span>{{ $trend['count'] }} قراءات • {{ $trend['latest_date'] }}</span>
                                @if($trend['direction'] === 'up')
                                    <span class="text-rose-600 font-bold">↑ {{ $trend['change_percent'] !== null ? $trend['change_percent'].'%' : '' }}</span>
                                @elseif($trend['direction'] === 'down')
                                    <span class="text-blue-600 font-bold">↓ {{ $trend['change_percent'] !== null ? $trend['change_percent'].'%' : '' }}</span>
                                @elseif($trend['direction'] === 'stable')
                                    <span class="text-emerald-600 font-bold">→ مستقر</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>التحليل</th>
                            <th>القيمة</th>
                            <th>التقييم</th>
                            <th>التنبيه والمرجع</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($labResults as $lab)
                            <tr>
                                <td class="font-mono text-xs">{{ $lab->test_date->format('Y-m-d') }}</td>
                                <td>
                                    <div class="font-bold text-slate-800">{{ $lab->test_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $lab->panel_category->label() }} • {{ $lab->test_code }}</div>
                                </td>
                                <td class="font-mono font-bold" dir="ltr">{{ (float) $lab->value_numeric }} {{ $lab->unit }}</td>
                                <td>
                                    <span class="badge border {{ $lab->flag->badgeClasses() }}">{{ $lab->flag->label() }}</span>
                                </td>
                                <td class="text-xs max-w-sm">
                                    @if($lab->alert_message)
                                        <div class="font-semibold text-slate-700">{{ $lab->alert_message }}</div>
                                    @endif
                                    @if($lab->threshold_reference)
                                        <div class="text-[10px] text-slate-400 mt-0.5">المرجع: {{ $lab->threshold_reference }}</div>
                                    @endif
                                    @if($lab->reviewed_at)
                                        <div class="text-[10px] text-emerald-700 font-bold mt-0.5">✓ تمت المراجعة بواسطة {{ $lab->reviewed_by_name }} ({{ $lab->reviewed_at->format('Y-m-d') }})</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-1.5">
                                        @if($lab->requires_doctor_review && staff_can('oncology.manage'))
                                            <form method="POST" action="{{ route('oncology.labs.review', $lab) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm py-1 px-2">توثيق المراجعة</button>
                                            </form>
                                        @endif
                                        @if(staff_can('oncology.manage'))
                                            <form method="POST" action="{{ route('oncology.labs.destroy', $lab) }}" onsubmit="return confirm('حذف النتيجة؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm py-1 px-2">حذف</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-slate-400 py-6">لا توجد نتائج رقمية مسجلة يدوياً حتى الآن.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Fullscreen Lightbox Modal for Lab Images --}}
    <div
        x-show="lightboxOpen"
        x-cloak
        @click.self="closeLightbox()"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-950/90 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
    >
        <div class="w-full max-w-5xl flex items-center justify-between gap-3 mb-3 text-white">
            <div class="min-w-0">
                <div class="font-bold text-sm truncate" x-text="lightboxName"></div>
                <div class="text-xs text-slate-300 font-mono" x-text="lightboxDate"></div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a :href="lightboxDownload" class="btn btn-secondary btn-sm">تحميل</a>
                <button type="button" @click="closeLightbox()" class="btn btn-danger btn-sm">إغلاق ✕</button>
            </div>
        </div>
        <div class="max-h-[82vh] max-w-5xl overflow-auto rounded-2xl bg-slate-900 p-2">
            <img :src="lightboxSrc" :alt="lightboxName" class="max-h-[78vh] w-auto rounded-xl object-contain">
        </div>
    </div>
</div>
