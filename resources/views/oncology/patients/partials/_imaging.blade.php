@php
    $imagingList = $imagingRadiologies ?? $radiologies->where('type', '!=', \App\Enums\RadiologyType::LabTest)->values();
@endphp

<div
    class="space-y-5"
    x-data="{
        detailsOpen: false,
        dragging: false,
        selectedFiles: [],
        handleFiles(fileList) {
            this.selectedFiles = Array.from(fileList || []).map((file) => ({
                name: file.name,
                isImage: file.type.startsWith('image/'),
                preview: file.type.startsWith('image/') ? URL.createObjectURL(file) : null,
            }));
        },
        clearFiles() {
            this.selectedFiles.forEach((f) => { if (f.preview) { URL.revokeObjectURL(f.preview); } });
            this.selectedFiles = [];
            if (this.$refs.imgInput) { this.$refs.imgInput.value = ''; }
        },
        handleDrop(e) {
            this.dragging = false;
            if (!e.dataTransfer || !e.dataTransfer.files.length) { return; }
            this.$refs.imgInput.files = e.dataTransfer.files;
            this.handleFiles(e.dataTransfer.files);
        }
    }"
>
    @if(staff_can('oncology.manage'))
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">رفع صور وتقارير الأشعة (PET-CT / CT / MRI)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">ارفع صور الفحص أو تقرير PDF مباشرة بدون الحاجة لملء التفاصيل — مرتبة من الأحدث للأقدم.</p>
                </div>
                <span class="badge bg-blue-50 text-blue-700 border border-blue-200 tabular-nums">{{ $imagingList->count() }} فحص</span>
            </div>

            <form method="POST" action="{{ route('oncology.imaging.store', $patient) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- Dropzone --}}
                <div
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="handleDrop($event)"
                    @click="$refs.imgInput.click()"
                    class="rounded-2xl border-2 border-dashed p-5 text-center cursor-pointer transition-all"
                    :class="dragging ? 'border-[var(--color-primary)] bg-blue-50/70' : 'border-slate-300 bg-slate-50/60 hover:border-blue-400 hover:bg-blue-50/30'"
                >
                    <input type="file" name="files[]" x-ref="imgInput" multiple class="hidden" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif,.dcm" @change="handleFiles($event.target.files)">
                    <div class="mx-auto mb-2 flex h-11 w-11 items-center justify-center rounded-2xl bg-white border border-slate-200 text-[var(--color-primary)] shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">اضغط لاختيار صور الأشعة أو تقرير PDF أو اسحبها هنا</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">JPG, PNG, WebP, GIF, PDF, DCM — حتى 10 ملفات</p>
                </div>

                {{-- Selected Files Preview --}}
                <div x-show="selectedFiles.length > 0" x-cloak class="rounded-xl border border-blue-200 bg-blue-50/40 p-3 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-blue-800">الملفات المختارة (<span x-text="selectedFiles.length"></span>)</span>
                        <button type="button" @click="clearFiles()" class="text-rose-600 font-bold hover:underline cursor-pointer">مسح الكل</button>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2">
                        <template x-for="(file, idx) in selectedFiles" :key="idx">
                            <div class="rounded-lg border border-slate-200 bg-white overflow-hidden">
                                <img x-show="file.isImage && file.preview" :src="file.preview" class="h-18 w-full object-cover" alt="">
                                <div x-show="!file.isImage" class="h-18 w-full bg-rose-50 text-rose-600 flex items-center justify-center text-[11px] font-black">ملف</div>
                                <div class="p-1 text-[10px] text-slate-600 truncate" x-text="file.name"></div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Minimal Essential Fields --}}
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="form-label text-xs">نوع التصوير *</label>
                        <select name="type" class="form-input py-2 text-xs" required>
                            @foreach($radiologyTypes as $type)
                                @if($type !== \App\Enums\RadiologyType::LabTest)
                                    <option value="{{ $type->value }}" @selected($type->value === 'pet_ct')>{{ $type->label() }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-xs">تاريخ التصوير *</label>
                        <input type="date" name="radiology_date" class="form-input py-2 text-xs" required value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div>
                        <label class="form-label text-xs">عنوان التقرير (اختياري مع الملفات)</label>
                        <input type="text" name="title" class="form-input py-2 text-xs" placeholder="مثال: PET-CT بعد الدورة 4">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="btn btn-primary py-2 w-full sm:w-auto">حفظ الفحص</button>
                    </div>
                </div>

                {{-- Accordion for Full RECIST 1.1 / Deauville & Text Report --}}
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" @click="detailsOpen = !detailsOpen" :aria-expanded="detailsOpen"
                        class="w-full px-4 py-3 bg-slate-50/70 hover:bg-slate-100/70 flex items-center justify-between gap-2 text-xs font-bold text-slate-700 cursor-pointer transition-colors">
                        <span>إضافة نص التقرير وتقييم الاستجابة (RECIST 1.1 / Deauville) (اختياري)</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="detailsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="detailsOpen" x-collapse x-cloak class="p-4 border-t border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-3 bg-white">
                        <div>
                            <label class="form-label text-xs">المنطقة التشريحية</label>
                            <input type="text" name="body_part" class="form-input py-2 text-xs" placeholder="الصدر والبطن والحوض">
                        </div>
                        <div>
                            <label class="form-label text-xs">حالة التقرير</label>
                            <select name="status" class="form-input py-2 text-xs">
                                @foreach($radiologyStatuses as $status)
                                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-xs">نظام تقييم الاستجابة</label>
                            <select name="assessment_system" class="form-input py-2 text-xs">
                                @foreach($assessmentSystems as $sys)
                                    <option value="{{ $sys->value }}">{{ $sys->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-xs">تصنيف RECIST 1.1</label>
                            <select name="recist_category" class="form-input py-2 text-xs">
                                <option value="">— غير مطبق —</option>
                                @foreach($recistResponses as $resp)
                                    <option value="{{ $resp->value }}">{{ $resp->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-xs">درجة دوفيل (Deauville 1–5)</label>
                            <input type="number" name="deauville_score" min="1" max="5" class="form-input py-2 text-xs">
                        </div>
                        <div>
                            <label class="form-label text-xs">مقارنة بتقرير سابق</label>
                            <select name="previous_radiology_id" class="form-input py-2 text-xs">
                                <option value="">— Baseline —</option>
                                @foreach($imagingList as $prev)
                                    <option value="{{ $prev->id }}">[{{ $prev->radiology_date->format('Y-m-d') }}] {{ $prev->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-xs">مجموع الأقطار الحالي (mm)</label>
                            <input type="number" step="0.01" name="target_lesions_sum_mm" class="form-input py-2 text-xs font-mono">
                        </div>
                        <div>
                            <label class="form-label text-xs">مجموع الأساس Baseline (mm)</label>
                            <input type="number" step="0.01" name="baseline_sum_mm" class="form-input py-2 text-xs font-mono">
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-rose-700 cursor-pointer">
                                <input type="checkbox" name="new_lesions_detected" value="1" class="rounded border-slate-300 text-rose-600">
                                <span>آفات جديدة (New Lesions)</span>
                            </label>
                        </div>
                        <div class="md:col-span-3">
                            <label class="form-label text-xs">نص التقرير الأصلي / ملخص الأشعة</label>
                            <textarea name="result" rows="2" class="form-input text-xs"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label text-xs">تفسير طبيب الأورام</label>
                            <textarea name="doctor_interpretation" rows="2" class="form-input text-xs"></textarea>
                        </div>
                        <div>
                            <label class="form-label text-xs">ملاحظات المقارنة</label>
                            <textarea name="comparison_notes" rows="2" class="form-input text-xs"></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @endif

    {{-- Imaging Studies Gallery (Newest to Oldest, excludes LabTest) --}}
    <div class="space-y-4">
        @forelse($imagingList as $index => $rad)
            @php $assessment = $rad->oncologyAssessment; @endphp
            <div class="rounded-2xl border {{ $index === 0 ? 'border-blue-200 bg-white' : 'border-slate-200 bg-white' }} p-5 shadow-xs space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-black rounded-lg px-2 py-0.5 {{ $index === 0 ? 'bg-[var(--color-primary)] text-white' : 'bg-slate-100 text-slate-700' }}">
                                {{ $rad->radiology_date->format('Y-m-d') }}
                            </span>
                            @if($index === 0)
                                <span class="badge bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">الأحدث</span>
                            @endif
                            <span class="badge bg-blue-50 text-blue-700 border border-blue-200">{{ $rad->type->label() }}</span>
                            <h4 class="font-black text-slate-900">{{ $rad->title }}</h4>
                            @if($assessment?->recist_category)
                                <span class="badge border {{ $assessment->recist_category->badgeClasses() }}">
                                    RECIST: {{ $assessment->recist_category->label() }}
                                </span>
                            @endif
                            @if($assessment?->deauville_score !== null)
                                <span class="badge bg-blue-50 text-blue-700 border border-blue-200">
                                    Deauville {{ $assessment->deauville_score }}/5
                                </span>
                            @endif
                            @if($assessment?->new_lesions_detected)
                                <span class="badge bg-rose-50 text-rose-700 border border-rose-200">آفات جديدة</span>
                            @endif
                        </div>
                        @if($rad->body_part || $assessment?->percent_change !== null || $assessment?->previousRadiology)
                            <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                                @if($rad->body_part) <span>المنطقة: {{ $rad->body_part }}</span> @endif
                                @if($assessment?->percent_change !== null)
                                    <span class="font-bold font-mono" dir="ltr">التغير: {{ $assessment->percent_change > 0 ? '+' : '' }}{{ $assessment->percent_change }}%</span>
                                @endif
                                @if($assessment?->previousRadiology)
                                    <span>مقارنة بـ: {{ $assessment->previousRadiology->title }} ({{ $assessment->previousRadiology->radiology_date->format('Y-m-d') }})</span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @if(staff_can('radiologies.view'))
                            <a href="{{ route('radiologies.show', $rad) }}" class="btn btn-secondary btn-sm">التفاصيل ({{ $rad->files->count() }})</a>
                        @endif
                        @if(staff_can('oncology.manage'))
                            <form method="POST" action="{{ route('oncology.imaging.destroy', $rad) }}" onsubmit="return confirm('حذف هذا الفحص وملفاته نهائياً؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">حذف</button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Inline Scan/Report Thumbnails --}}
                @if($rad->files->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                        @foreach($rad->files as $file)
                            @php
                                $viewUrl = route('oncology.imaging.files.view', $file);
                                $downloadUrl = route('oncology.imaging.files.download', $file);
                            @endphp
                            <div class="group rounded-xl border border-slate-200 bg-white overflow-hidden hover:border-blue-300 transition-all">
                                @if($file->is_image)
                                    <button
                                        type="button"
                                        @click="$dispatch('open-oncology-lightbox', { src: @js($viewUrl), name: @js($file->original_name), date: @js($rad->radiology_date->format('Y-m-d')), download: @js($downloadUrl) })"
                                        class="block w-full aspect-square overflow-hidden bg-slate-100 cursor-zoom-in"
                                    >
                                        <img src="{{ $viewUrl }}" alt="{{ $file->original_name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    </button>
                                @else
                                    <a href="{{ $viewUrl }}" target="_blank" rel="noopener" class="flex flex-col items-center justify-center aspect-square bg-rose-50/70 text-rose-600 hover:bg-rose-100/70 transition-colors">
                                        <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-[11px] font-black mt-1">{{ $file->is_pdf ? 'فتح PDF' : 'فتح الملف' }}</span>
                                    </a>
                                @endif
                                <div class="p-2 flex items-center justify-between gap-1.5 border-t border-slate-100">
                                    <span class="text-[11px] text-slate-600 truncate">{{ $file->original_name }}</span>
                                    <a href="{{ $downloadUrl }}" title="تحميل" class="shrink-0 text-slate-400 hover:text-[var(--color-primary)]">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($rad->result)
                    <div class="text-sm text-slate-700 bg-slate-50 rounded-xl p-3 border border-slate-100">
                        <div class="text-[11px] font-bold text-slate-400 mb-1">التقرير الأصلي:</div>
                        {{ $rad->result }}
                    </div>
                @endif

                @if($assessment?->doctor_interpretation)
                    <div class="text-xs text-emerald-900 bg-emerald-50 rounded-xl p-3 border border-emerald-200">
                        <strong>تفسير الطبيب:</strong> {{ $assessment->doctor_interpretation }}
                    </div>
                @endif

                @if($assessment?->comparison_notes)
                    <div class="text-xs text-blue-900 bg-blue-50 rounded-xl p-3 border border-blue-200">
                        <strong>ملاحظات المقارنة:</strong> {{ $assessment->comparison_notes }}
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 py-10 text-center">
                <p class="text-sm font-bold text-slate-600">لا توجد صور أو تقارير تصوير طبي بعد</p>
                <p class="text-xs text-slate-400 mt-1">استخدم صندوق الرفع بالأعلى لإضافة صور PET-CT أو CT أو MRI.</p>
            </div>
        @endforelse
    </div>
</div>
