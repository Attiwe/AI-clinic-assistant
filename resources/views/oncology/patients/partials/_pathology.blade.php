<div
    class="space-y-5"
    x-data="{
        detailsOpen: false,
        dragging: false,
        preview: null,
        selectedName: '',
        isImage: false,
        handleFile(fileList) {
            const file = fileList && fileList[0];
            if (!file) { this.clear(); return; }
            this.selectedName = file.name;
            this.isImage = file.type.startsWith('image/');
            if (this.preview) { URL.revokeObjectURL(this.preview); }
            this.preview = this.isImage ? URL.createObjectURL(file) : null;
        },
        clear() {
            if (this.preview) { URL.revokeObjectURL(this.preview); }
            this.preview = null;
            this.selectedName = '';
            this.isImage = false;
            if (this.$refs.pathFile) { this.$refs.pathFile.value = ''; }
        },
        handleDrop(e) {
            this.dragging = false;
            if (!e.dataTransfer || !e.dataTransfer.files.length) { return; }
            this.$refs.pathFile.files = e.dataTransfer.files;
            this.handleFile(e.dataTransfer.files);
        }
    }"
>
    @if(staff_can('oncology.manage'))
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">رفع تقارير الخزعة والباثولوجي وIHC والجزيئي</h3>
                    <p class="text-xs text-slate-500 mt-0.5">ارفع صورة أو PDF للتقرير مباشرة بدون الحاجة لإعادة كتابة النص — تُعرض من الأحدث للأقدم.</p>
                </div>
                <span class="badge bg-blue-50 text-blue-700 border border-blue-200 tabular-nums">{{ $pathologyReports->count() }} تقرير</span>
            </div>

            <form method="POST" action="{{ route('oncology.pathology.store', $patient) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- Dropzone --}}
                <div
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="handleDrop($event)"
                    @click="$refs.pathFile.click()"
                    class="rounded-2xl border-2 border-dashed p-5 text-center cursor-pointer transition-all"
                    :class="dragging ? 'border-[var(--color-primary)] bg-blue-50/70' : 'border-slate-300 bg-slate-50/60 hover:border-blue-400 hover:bg-blue-50/30'"
                >
                    <input type="file" name="report_file" x-ref="pathFile" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif" @change="handleFile($event.target.files)">
                    <div class="mx-auto mb-2 flex h-11 w-11 items-center justify-center rounded-2xl bg-white border border-slate-200 text-[var(--color-primary)] shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">اضغط لاختيار صورة أو PDF لتقرير الباثولوجي أو اسحبه هنا</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">JPG, PNG, WebP, GIF, PDF — يُحفظ بشكل خاص ومحمي</p>
                </div>

                {{-- Selected Preview --}}
                <div x-show="selectedName" x-cloak class="flex items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/40 p-2.5">
                    <div class="flex items-center gap-3 min-w-0">
                        <img x-show="isImage && preview" :src="preview" class="h-14 w-14 rounded-lg object-cover border border-slate-200 shrink-0" alt="">
                        <div x-show="!isImage" class="h-14 w-14 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-xs font-black shrink-0">PDF</div>
                        <span class="text-xs font-bold text-slate-800 truncate" x-text="selectedName"></span>
                    </div>
                    <button type="button" @click="clear()" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer shrink-0">إزالة</button>
                </div>

                {{-- Minimal Essential Fields --}}
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="form-label text-xs">نوع التقرير *</label>
                        <select name="report_type" class="form-input py-2 text-xs" required>
                            @foreach($pathologyTypes as $type)
                                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-xs">تاريخ التقرير *</label>
                        <input type="date" name="report_date" class="form-input py-2 text-xs" required value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div>
                        <label class="form-label text-xs">عنوان التقرير (اختياري مع الملف)</label>
                        <input type="text" name="title" class="form-input py-2 text-xs" placeholder="مثال: خزعة الثدي + IHC">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="btn btn-primary py-2 w-full sm:w-auto">حفظ التقرير</button>
                    </div>
                </div>

                {{-- Accordion for Optional Detailed Text Entry --}}
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" @click="detailsOpen = !detailsOpen" :aria-expanded="detailsOpen"
                        class="w-full px-4 py-3 bg-slate-50/70 hover:bg-slate-100/70 flex items-center justify-between gap-2 text-xs font-bold text-slate-700 cursor-pointer transition-colors">
                        <span>إضافة تفاصيل مكتوبة ومؤشرات IHC / جزيئية (اختياري)</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="detailsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="detailsOpen" x-collapse x-cloak class="p-4 border-t border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-3 bg-white">
                        <div>
                            <label class="form-label text-xs">موقع العينة</label>
                            <input type="text" name="specimen_site" class="form-input py-2 text-xs">
                        </div>
                        <div>
                            <label class="form-label text-xs">اسم المختبر</label>
                            <input type="text" name="lab_name" class="form-input py-2 text-xs">
                        </div>
                        <div>
                            <label class="form-label text-xs">اسم طبيب الباثولوجي</label>
                            <input type="text" name="pathologist_name" class="form-input py-2 text-xs">
                        </div>
                        <div>
                            <label class="form-label text-xs">رقم العينة (Accession #)</label>
                            <input type="text" name="accession_number" class="form-input py-2 text-xs font-mono">
                        </div>
                        <div>
                            <label class="form-label text-xs">تاريخ أخذ العينة</label>
                            <input type="date" name="specimen_date" class="form-input py-2 text-xs">
                        </div>
                        <div class="md:col-span-3">
                            <label class="form-label text-xs">ملخص النتيجة</label>
                            <textarea name="summary" rows="2" class="form-input text-xs"></textarea>
                        </div>
                        <div class="md:col-span-3">
                            <label class="form-label text-xs">النص الكامل للنتائج النسيجية</label>
                            <textarea name="findings" rows="2" class="form-input text-xs"></textarea>
                        </div>
                        <div class="md:col-span-3">
                            <label class="form-label text-xs">المؤشرات المناعية النسيجية IHC (المؤشر | النتيجة | النسبة | ملاحظات)</label>
                            <textarea name="ihc_markers_text" rows="2" class="form-input text-xs" placeholder="ER | Positive | 90% | Strong&#10;HER2 | Negative | 1+ |"></textarea>
                        </div>
                        <div class="md:col-span-3">
                            <label class="form-label text-xs">المؤشرات الجزيئية والجينية (المؤشر | الحالة | الطفرة | ملاحظات)</label>
                            <textarea name="molecular_markers_text" rows="2" class="form-input text-xs" placeholder="EGFR | Mutated | Exon 19 del |"></textarea>
                        </div>
                        <div class="md:col-span-3">
                            <label class="form-label text-xs">تفسير الطبيب المعالج</label>
                            <textarea name="doctor_interpretation" rows="2" class="form-input text-xs"></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @endif

    {{-- Pathology Reports List (Newest to Oldest) --}}
    <div class="space-y-4">
        @forelse($pathologyReports as $index => $report)
            <div class="rounded-2xl border {{ $index === 0 ? 'border-blue-200 bg-white' : 'border-slate-200 bg-white' }} p-5 shadow-xs space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-black rounded-lg px-2 py-0.5 {{ $index === 0 ? 'bg-[var(--color-primary)] text-white' : 'bg-slate-100 text-slate-700' }}">
                                {{ $report->report_date->format('Y-m-d') }}
                            </span>
                            @if($index === 0)
                                <span class="badge bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">الأحدث</span>
                            @endif
                            <span class="badge bg-blue-50 text-blue-700 border border-blue-200">{{ $report->report_type->label() }}</span>
                            <h4 class="font-black text-slate-900">{{ $report->title }}</h4>
                        </div>
                        @if($report->specimen_site || $report->lab_name || $report->pathologist_name || $report->accession_number)
                            <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                                @if($report->specimen_site) <span>الموقع: {{ $report->specimen_site }}</span> @endif
                                @if($report->lab_name) <span>المختبر: {{ $report->lab_name }}</span> @endif
                                @if($report->pathologist_name) <span>الباثولوجي: {{ $report->pathologist_name }}</span> @endif
                                @if($report->accession_number) <span class="font-mono">#{{ $report->accession_number }}</span> @endif
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @if($report->file_path)
                            <a href="{{ route('oncology.pathology.download', $report) }}" class="btn btn-secondary btn-sm">تحميل ({{ $report->formatted_file_size }})</a>
                        @endif
                        @if(staff_can('oncology.manage'))
                            <form method="POST" action="{{ route('oncology.pathology.destroy', $report) }}" onsubmit="return confirm('حذف هذا التقرير؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">حذف</button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Inline Attachment Preview --}}
                @if($report->file_path)
                    @php
                        $pathViewUrl = route('oncology.pathology.view', $report);
                        $pathDownloadUrl = route('oncology.pathology.download', $report);
                    @endphp
                    @if($report->is_image)
                        <button
                            type="button"
                            @click="$dispatch('open-oncology-lightbox', { src: @js($pathViewUrl), name: @js($report->original_file_name ?? $report->title), date: @js($report->report_date->format('Y-m-d')), download: @js($pathDownloadUrl) })"
                            class="group relative block max-w-xs overflow-hidden rounded-xl border border-slate-200 bg-slate-100 cursor-zoom-in"
                        >
                            <img src="{{ $pathViewUrl }}" alt="{{ $report->title }}" loading="lazy" class="h-44 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                        </button>
                    @else
                        <a href="{{ $pathViewUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50/70 px-3.5 py-2.5 text-xs font-bold text-rose-700 hover:bg-rose-100/70 transition-colors">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span>فتح تقرير PDF: {{ $report->original_file_name ?? $report->title }}</span>
                        </a>
                    @endif
                @endif

                @if($report->summary)
                    <p class="text-sm text-slate-700 bg-slate-50 rounded-xl p-3 border border-slate-100">{{ $report->summary }}</p>
                @endif

                @if(! empty($report->ihc_markers))
                    <div>
                        <div class="text-xs font-bold text-slate-500 mb-1.5">مؤشرات IHC:</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($report->ihc_markers as $m)
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200 text-xs font-bold text-blue-800">
                                    {{ $m['marker'] ?? '' }}: {{ $m['result'] ?? '' }} {{ $m['percentage'] ?? '' }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(! empty($report->molecular_markers))
                    <div>
                        <div class="text-xs font-bold text-slate-500 mb-1.5">المؤشرات الجزيئية والجينية:</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($report->molecular_markers as $m)
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-xs font-bold text-slate-800">
                                    {{ $m['marker'] ?? '' }}: {{ $m['status'] ?? '' }} {{ $m['variant'] ?? '' }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($report->doctor_interpretation)
                    <div class="text-xs text-emerald-900 bg-emerald-50 rounded-xl p-3 border border-emerald-200">
                        <strong>تفسير الطبيب:</strong> {{ $report->doctor_interpretation }}
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 py-10 text-center">
                <p class="text-sm font-bold text-slate-600">لا توجد تقارير خزعة أو باثولوجي مرفوعة بعد</p>
                <p class="text-xs text-slate-400 mt-1">استخدم صندوق الرفع بالأعلى لإضافة صورة أو PDF للتقرير.</p>
            </div>
        @endforelse
    </div>
</div>
