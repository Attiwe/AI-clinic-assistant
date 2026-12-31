<div class="space-y-6">
    @if(staff_can('oncology.manage'))
        <div class="card">
            <h3 class="font-black text-slate-800 mb-4">إضافة فحص تصوير طبي وتقييم الاستجابة (RECIST 1.1 / Deauville)</h3>
            <form method="POST" action="{{ route('oncology.imaging.store', $patient) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="form-label">نوع التصوير *</label>
                    <select name="type" class="form-input" required>
                        @foreach($radiologyTypes as $type)
                            <option value="{{ $type->value }}" @selected($type->value === 'pet_ct')>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">عنوان التقرير *</label>
                    <input type="text" name="title" class="form-input" required placeholder="مثال: PET-CT لإعادة التقييم بعد الدورة الرابعة">
                </div>
                <div>
                    <label class="form-label">المنطقة التشريحية</label>
                    <input type="text" name="body_part" class="form-input" placeholder="مثال: الصدر والبطن والحوض">
                </div>
                <div>
                    <label class="form-label">تاريخ التصوير *</label>
                    <input type="date" name="radiology_date" class="form-input" required value="{{ now()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-label">حالة التقرير *</label>
                    <select name="status" class="form-input" required>
                        @foreach($radiologyStatuses as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="form-label">نص التقرير الأصلي / ملخص الأشعة</label>
                    <textarea name="result" rows="3" class="form-input" placeholder="تُحفظ نسخة التقرير الأصلي كما هي للمراجعة والمقارنة..."></textarea>
                </div>

                <div>
                    <label class="form-label">نظام تقييم الاستجابة *</label>
                    <select name="assessment_system" class="form-input" required>
                        @foreach($assessmentSystems as $sys)
                            <option value="{{ $sys->value }}">{{ $sys->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">تصنيف RECIST 1.1</label>
                    <select name="recist_category" class="form-input">
                        <option value="">— غير مطبق —</option>
                        @foreach($recistResponses as $resp)
                            <option value="{{ $resp->value }}">{{ $resp->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">درجة دوفيل (Deauville 1–5)</label>
                    <input type="number" name="deauville_score" min="1" max="5" class="form-input" placeholder="1 إلى 5">
                </div>

                <div>
                    <label class="form-label">مقارنة بتقرير سابق</label>
                    <select name="previous_radiology_id" class="form-input">
                        <option value="">— لا يوجد / فحص أساسي (Baseline) —</option>
                        @foreach($radiologies as $prev)
                            <option value="{{ $prev->id }}">[{{ $prev->radiology_date->format('Y-m-d') }}] {{ $prev->type->label() }} — {{ $prev->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">مجموع أقطار الآفات المستهدفة الحالي (mm)</label>
                    <input type="number" step="0.01" name="target_lesions_sum_mm" class="form-input font-mono">
                </div>
                <div>
                    <label class="form-label">مجموع الأساس المرجعي Baseline (mm)</label>
                    <input type="number" step="0.01" name="baseline_sum_mm" class="form-input font-mono">
                </div>

                <div class="md:col-span-3">
                    <label class="inline-flex items-center gap-2 text-sm font-bold text-rose-700 cursor-pointer">
                        <input type="checkbox" name="new_lesions_detected" value="1" class="rounded border-slate-300 text-rose-600">
                        <span>تم رصد آفات جديدة (New Lesions)</span>
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">تفسير طبيب الأورام</label>
                    <textarea name="doctor_interpretation" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label class="form-label">رفع ملفات التقرير (PDF/صور/DCM)</label>
                    <input type="file" name="files[]" multiple class="form-input text-xs" accept=".pdf,.jpg,.jpeg,.png,.webp,.dcm">
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">ملاحظات المقارنة مع الفحص السابق</label>
                    <textarea name="comparison_notes" rows="2" class="form-input"></textarea>
                </div>

                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="btn btn-primary">حفظ التقرير وتقييم الاستجابة</button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($radiologies as $rad)
            @php $assessment = $rad->oncologyAssessment; @endphp
            <div class="card space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge bg-indigo-50 text-indigo-700 border border-indigo-200">{{ $rad->type->label() }}</span>
                            <h4 class="font-black text-slate-900">{{ $rad->title }}</h4>
                            <span class="font-mono text-xs text-slate-500">{{ $rad->radiology_date->format('Y-m-d') }}</span>
                            @if($assessment?->recist_category)
                                <span class="badge bg-{{ $assessment->recist_category->color() }}-100 text-{{ $assessment->recist_category->color() }}-800">
                                    RECIST: {{ $assessment->recist_category->label() }}
                                </span>
                            @endif
                            @if($assessment?->deauville_score !== null)
                                <span class="badge bg-purple-100 text-purple-800">
                                    Deauville {{ $assessment->deauville_score }}/5
                                </span>
                            @endif
                            @if($assessment?->new_lesions_detected)
                                <span class="badge bg-rose-100 text-rose-800">آفات جديدة</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                            @if($rad->body_part) <span>المنطقة: {{ $rad->body_part }}</span> @endif
                            @if($assessment?->percent_change !== null)
                                <span class="font-bold font-mono" dir="ltr">التغير: {{ $assessment->percent_change > 0 ? '+' : '' }}{{ $assessment->percent_change }}%</span>
                            @endif
                            @if($assessment?->previousRadiology)
                                <span>مقارنة بـ: {{ $assessment->previousRadiology->title }} ({{ $assessment->previousRadiology->radiology_date->format('Y-m-d') }})</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('radiologies.show', $rad) }}" class="btn btn-secondary btn-sm">فتح التقرير الأصلي والملفات ({{ $rad->files->count() }})</a>
                    </div>
                </div>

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
                    <div class="text-xs text-indigo-900 bg-indigo-50 rounded-xl p-3 border border-indigo-200">
                        <strong>ملاحظات المقارنة:</strong> {{ $assessment->comparison_notes }}
                    </div>
                @endif
            </div>
        @empty
            <div class="card text-center text-slate-400 py-8">لا توجد تقارير تصوير طبي مرتبطة بالمريض حتى الآن.</div>
        @endforelse
    </div>
</div>
