<div
    class="space-y-5"
    x-data="{
        detailsOpen: false,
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
            if (this.$refs.aeFile) { this.$refs.aeFile.value = ''; }
        }
    }"
>
    @if(staff_can('oncology.manage'))
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">تسجيل حدث ضائر / أثر جانبي (CTCAE v5.0)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">يمكنك إرفاق صورة للطفح الجلدي أو التورم أو التقرير المرفق مباشرة.</p>
                </div>
                <span class="badge bg-blue-50 text-blue-700 border border-blue-200 tabular-nums">{{ $adverseEvents->count() }} حدث</span>
            </div>

            <form method="POST" action="{{ route('oncology.adverse-events.store', $patient) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="form-label text-xs">الحدث الضائر *</label>
                        <input type="text" name="event_term" class="form-input py-2 text-xs" required placeholder="مثال: طفح جلدي / Neuropathy">
                    </div>
                    <div>
                        <label class="form-label text-xs">درجة الشدة CTCAE (1–5)</label>
                        <select name="ctcae_grade" class="form-input py-2 text-xs">
                            <option value="">غير مصنف</option>
                            <option value="1">Grade 1 — خفيف</option>
                            <option value="2">Grade 2 — متوسط</option>
                            <option value="3">Grade 3 — شديد</option>
                            <option value="4">Grade 4 — مهدد للحياة</option>
                            <option value="5">Grade 5 — وفاة مرتبطة بالحدث</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-xs">تاريخ البدء *</label>
                        <input type="date" name="onset_date" class="form-input py-2 text-xs" required value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div>
                        <label class="form-label text-xs">النتيجة / التطور الحالي *</label>
                        <select name="outcome" class="form-input py-2 text-xs" required>
                            @foreach($aeOutcomes as $outcome)
                                <option value="{{ $outcome->value }}">{{ $outcome->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-xs">الإجراء المتخذ *</label>
                        <select name="action_taken" class="form-input py-2 text-xs" required>
                            @foreach($aeActions as $action)
                                <option value="{{ $action->value }}">{{ $action->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-xs">صورة أو مرفق (اختياري)</label>
                        <input type="file" name="attachment" x-ref="aeFile" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf" @change="handleFile($event.target.files)" class="form-input py-1.5 text-xs">
                    </div>
                </div>

                {{-- Selected Photo Preview --}}
                <div x-show="selectedName" x-cloak class="flex items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/40 p-2.5">
                    <div class="flex items-center gap-3 min-w-0">
                        <img x-show="isImage && preview" :src="preview" class="h-14 w-14 rounded-lg object-cover border border-slate-200 shrink-0" alt="">
                        <div x-show="!isImage" class="h-14 w-14 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-xs font-black shrink-0">PDF</div>
                        <span class="text-xs font-bold text-slate-800 truncate" x-text="selectedName"></span>
                    </div>
                    <button type="button" @click="clear()" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer shrink-0">إزالة</button>
                </div>

                {{-- Accordion for Optional Details --}}
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" @click="detailsOpen = !detailsOpen" :aria-expanded="detailsOpen"
                        class="w-full px-4 py-3 bg-slate-50/70 hover:bg-slate-100/70 flex items-center justify-between gap-2 text-xs font-bold text-slate-700 cursor-pointer transition-colors">
                        <span>تفاصيل إضافية (الفئة / خطة العلاج / السببية / الوصف)</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="detailsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="detailsOpen" x-collapse x-cloak class="p-4 border-t border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-3 bg-white">
                        <div>
                            <label class="form-label text-xs">الفئة</label>
                            <input type="text" name="category" class="form-input py-2 text-xs" placeholder="دموي / هضمي / عصبي / جلدي">
                        </div>
                        <div>
                            <label class="form-label text-xs">خطة العلاج المرتبطة</label>
                            <select name="treatment_plan_id" class="form-input py-2 text-xs">
                                <option value="">— غير محدد —</option>
                                @foreach($treatmentPlans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->plan_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-xs">العلاقة السببية</label>
                            <select name="causality" class="form-input py-2 text-xs">
                                <option value="">غير محدد</option>
                                <option value="unrelated">غير مرتبط</option>
                                <option value="unlikely">غير مرجح</option>
                                <option value="possible">محتمل</option>
                                <option value="probable">مرجح</option>
                                <option value="definite">مؤكد</option>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-rose-700 cursor-pointer">
                                <input type="checkbox" name="is_serious" value="1" class="rounded border-slate-300 text-rose-600">
                                <span>حدث ضائر خطير (SAE)</span>
                            </label>
                        </div>
                        <div class="md:col-span-3">
                            <label class="form-label text-xs">وصف الحدث وملاحظات التدبير</label>
                            <textarea name="description" rows="2" class="form-input text-xs"></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">تسجيل الأثر الجانبي</button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($adverseEvents as $index => $ae)
            <div class="rounded-2xl border {{ $index === 0 ? 'border-blue-200 bg-white' : 'border-slate-200 bg-white' }} p-5 shadow-xs space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-black rounded-lg px-2 py-0.5 {{ $index === 0 ? 'bg-[var(--color-primary)] text-white' : 'bg-slate-100 text-slate-700' }}">
                                {{ $ae->onset_date->format('Y-m-d') }}
                            </span>
                            @if($index === 0)
                                <span class="badge bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">الأحدث</span>
                            @endif
                            <h4 class="font-black text-slate-900">{{ $ae->event_term }}</h4>
                            <span class="badge border {{ $ae->grade_badge_classes }}">{{ $ae->ctcae_grade_label }}</span>
                            <span class="badge bg-slate-100 text-slate-700">{{ $ae->outcome->label() }}</span>
                            @if($ae->is_serious)
                                <span class="badge bg-rose-600 text-white">خطير SAE</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3">
                            @if($ae->resolution_date) <span>الانتهاء: {{ $ae->resolution_date->format('Y-m-d') }}</span> @endif
                            <span>الإجراء: {{ $ae->action_taken->label() }}</span>
                            @if($ae->treatmentPlan) <span>الخطة: {{ $ae->treatmentPlan->plan_name }}</span> @endif
                        </div>
                    </div>
                </div>

                @if($ae->file_path)
                    @php
                        $aeViewUrl = route('oncology.adverse-events.file.view', $ae);
                        $aeDownloadUrl = route('oncology.adverse-events.file.download', $ae);
                    @endphp
                    @if($ae->is_image)
                        <button
                            type="button"
                            @click="$dispatch('open-oncology-lightbox', { src: @js($aeViewUrl), name: @js($ae->original_file_name ?? $ae->event_term), date: @js($ae->onset_date->format('Y-m-d')), download: @js($aeDownloadUrl) })"
                            class="group block max-w-xs overflow-hidden rounded-xl border border-slate-200 bg-slate-100 cursor-zoom-in"
                        >
                            <img src="{{ $aeViewUrl }}" alt="{{ $ae->event_term }}" loading="lazy" class="h-40 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                        </button>
                    @else
                        <a href="{{ $aeViewUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50/70 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100/70">
                            <span>فتح المرفق: {{ $ae->original_file_name ?? $ae->event_term }}</span>
                        </a>
                    @endif
                @endif

                @if(! empty($ae->progression_history))
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-100 space-y-1.5">
                        <div class="text-[11px] font-bold text-slate-500">السجل التاريخي لتطور الحدث:</div>
                        @foreach($ae->progression_history as $h)
                            <div class="text-xs text-slate-700 flex flex-wrap gap-x-2">
                                <span class="font-mono text-slate-500">{{ $h['date'] ?? '' }}</span>
                                @if(! empty($h['grade'])) <span class="font-bold">G{{ $h['grade'] }}</span> @endif
                                <span>{{ $h['note'] ?? '' }}</span>
                                @if(! empty($h['recorded_by'])) <span class="text-slate-400">({{ $h['recorded_by'] }})</span> @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(staff_can('oncology.manage'))
                    <form method="POST" action="{{ route('oncology.adverse-events.progression', $ae) }}" class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
                        @csrf
                        <select name="ctcae_grade" class="form-input py-1.5 text-xs w-28">
                            @for($g = 1; $g <= 5; $g++)
                                <option value="{{ $g }}" @selected($ae->ctcae_grade === $g)>Grade {{ $g }}</option>
                            @endfor
                        </select>
                        <select name="outcome" class="form-input py-1.5 text-xs w-32">
                            @foreach($aeOutcomes as $outcome)
                                <option value="{{ $outcome->value }}" @selected($ae->outcome === $outcome)>{{ $outcome->label() }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="note" required placeholder="ملاحظة تطور الحدث..." class="form-input py-1.5 text-xs flex-1 min-w-48">
                        <button type="submit" class="btn btn-secondary btn-sm">تحديث التطور</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 py-10 text-center text-slate-400 text-sm">
                لا توجد آثار جانبية مسجلة لهذا المريض.
            </div>
        @endforelse
    </div>
</div>
