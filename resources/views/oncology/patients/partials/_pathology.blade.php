<div class="space-y-6">
    @if(staff_can('oncology.manage'))
        <div class="card">
            <h3 class="font-black text-slate-800 mb-4">إضافة تقرير خزعة / باثولوجي / IHC / جزيئي أو جيني</h3>
            <form method="POST" action="{{ route('oncology.pathology.store', $patient) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="form-label">نوع التقرير *</label>
                    <select name="report_type" class="form-input" required>
                        @foreach($pathologyTypes as $type)
                            <option value="{{ $type->value }}">{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">عنوان التقرير *</label>
                    <input type="text" name="title" class="form-input" required placeholder="مثال: خزعة الثدي الأيمن + لوحة IHC">
                </div>
                <div>
                    <label class="form-label">موقع العينة</label>
                    <input type="text" name="specimen_site" class="form-input">
                </div>
                <div>
                    <label class="form-label">اسم المختبر</label>
                    <input type="text" name="lab_name" class="form-input">
                </div>
                <div>
                    <label class="form-label">تاريخ التقرير *</label>
                    <input type="date" name="report_date" class="form-input" required value="{{ now()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-label">اسم طبيب الباثولوجي</label>
                    <input type="text" name="pathologist_name" class="form-input">
                </div>
                <div>
                    <label class="form-label">رقم العينة (Accession #)</label>
                    <input type="text" name="accession_number" class="form-input font-mono">
                </div>
                <div>
                    <label class="form-label">تاريخ أخذ العينة</label>
                    <input type="date" name="specimen_date" class="form-input">
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">ملخص النتيجة</label>
                    <textarea name="summary" rows="2" class="form-input"></textarea>
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">النص الكامل للنتائج النسيجية</label>
                    <textarea name="findings" rows="3" class="form-input"></textarea>
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">المؤشرات المناعية النسيجية IHC (سطر لكل مؤشر: المؤشر | النتيجة | النسبة | ملاحظات)</label>
                    <textarea name="ihc_markers_text" rows="2" class="form-input" placeholder="ER | Positive | 90% | Strong&#10;PR | Positive | 70% |&#10;HER2 | Negative (1+) | |&#10;Ki-67 | | 25% |"></textarea>
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">المؤشرات الجزيئية والجينية (سطر لكل مؤشر: المؤشر | الحالة | الطفرة/المتغير | ملاحظات)</label>
                    <textarea name="molecular_markers_text" rows="2" class="form-input" placeholder="EGFR | Mutated | Exon 19 del |&#10;BRCA1 | Negative | |&#10;MSI | MSS | |"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">تفسير الطبيب المعالج</label>
                    <textarea name="doctor_interpretation" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label class="form-label">رفع ملف التقرير (PDF/صورة — يُحفظ مشفّراً بشكل خاص)</label>
                    <input type="file" name="report_file" class="form-input text-xs" accept=".pdf,.jpg,.jpeg,.png,.webp">
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="btn btn-primary">حفظ التقرير</button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($pathologyReports as $report)
            <div class="card space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge bg-amber-50 text-amber-800 border border-amber-200">{{ $report->report_type->label() }}</span>
                            <h4 class="font-black text-slate-900">{{ $report->title }}</h4>
                            <span class="text-xs font-mono text-slate-500">{{ $report->report_date->format('Y-m-d') }}</span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                            @if($report->specimen_site) <span>الموقع: {{ $report->specimen_site }}</span> @endif
                            @if($report->lab_name) <span>المختبر: {{ $report->lab_name }}</span> @endif
                            @if($report->pathologist_name) <span>الباثولوجي: {{ $report->pathologist_name }}</span> @endif
                            @if($report->accession_number) <span class="font-mono">#{{ $report->accession_number }}</span> @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($report->file_path)
                            <a href="{{ route('oncology.pathology.download', $report) }}" class="btn btn-secondary btn-sm">تحميل الملف ({{ $report->formatted_file_size }})</a>
                        @endif
                        @if(staff_can('oncology.manage'))
                            <form method="POST" action="{{ route('oncology.pathology.destroy', $report) }}" onsubmit="return confirm('حذف هذا التقرير؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        @endif
                    </div>
                </div>

                @if($report->summary)
                    <p class="text-sm text-slate-700 bg-slate-50 rounded-xl p-3 border border-slate-100">{{ $report->summary }}</p>
                @endif

                @if(! empty($report->ihc_markers))
                    <div>
                        <div class="text-xs font-bold text-slate-500 mb-1.5">مؤشرات IHC:</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($report->ihc_markers as $m)
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-xs font-bold text-indigo-800">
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
                                <span class="px-2.5 py-1 rounded-lg bg-purple-50 border border-purple-200 text-xs font-bold text-purple-800">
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
            <div class="card text-center text-slate-400 py-8">لا توجد تقارير خزعة أو باثولوجي أو فحوصات جزيئية مسجلة بعد.</div>
        @endforelse
    </div>
</div>
