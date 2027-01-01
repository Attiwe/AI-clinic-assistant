<div class="space-y-6">
    <div class="alert alert-warning">
        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <div>
            <strong>ضوابط السلامة السريرية للذكاء الاصطناعي:</strong> المساعد الذكي مخصص للتلخيص والتحليل القائم على الأدلة مع تتبع المصادر واكتشاف المعلومات الناقصة فقط. يُمنع منعاً باتاً استخدامه لتشخيص السرطان أو وصف العلاج الكيميائي أو حساب/اعتماد الجرعات أو تعديل البروتوكولات العلاجية.
        </div>
    </div>

    <div class="card">
        <h3 class="font-black text-slate-800 mb-4">توليد ملخص تحليلي مدعوم بالأدلة والمصادر</h3>
        <form method="POST" action="{{ route('oncology.ai.generate', $patient) }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">نوع التحليل *</label>
                    <select name="insight_type" class="form-input" required>
                        <option value="full_review">مراجعة شاملة للملف</option>
                        <option value="history_summary">تلخيص التاريخ الطبي للأورام</option>
                        <option value="lab_trends">تحليل اتجاهات النتائج المخبرية</option>
                        <option value="treatment_timeline">ملخص الجدول الزمني للعلاج</option>
                        <option value="imaging_comparison">ملخص ومقارنة التصوير الطبي</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">تركيز أو سؤال للتلخيص (اختياري)</label>
                    <input type="text" name="doctor_question" class="form-input" placeholder="مثال: لخّص تغيرات ANC والصفائح مقارنة بالدورات الأخيرة">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">توليد الملخص مع توثيق المصادر</button>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($aiInsights as $insight)
            <div class="card space-y-4 {{ $insight->safety_passed ? '' : 'border-rose-300 bg-rose-50/30' }}">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="font-black text-slate-900">{{ $insight->insight_type_label }}</h4>
                            <span class="badge {{ $insight->safety_passed ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-100 text-rose-800' }}">
                                {{ $insight->safety_passed ? 'متوافق مع ضوابط السلامة' : 'تم تفعيل حارس السلامة' }}
                            </span>
                            <span class="badge bg-slate-100 text-slate-600 text-[10px]">
                                {{ $insight->generation_mode === 'llm_assisted' ? 'معزز بالذكاء الاصطناعي' : ($insight->generation_mode === 'safety_guardrail' ? 'حجب وقائي' : 'ملخص حتمي موثق') }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-400 mt-1">
                            {{ $insight->created_at->format('Y-m-d H:i') }}
                            @if($insight->reviewed_at)
                                • <span class="text-emerald-700 font-bold">✓ تمت مراجعة د. {{ $insight->reviewed_by_name }} ({{ $insight->reviewed_at->format('Y-m-d') }})</span>
                            @endif
                        </div>
                    </div>
                    @if(! $insight->reviewed_at && staff_can('oncology.manage'))
                        <form method="POST" action="{{ route('oncology.ai.review', $insight) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">توثيق مراجعة الطبيب</button>
                        </form>
                    @endif
                </div>

                <div class="text-sm text-slate-800 whitespace-pre-line leading-relaxed bg-slate-50 rounded-xl p-4 border border-slate-100">{{ $insight->content }}</div>

                @if(! empty($insight->clinical_alerts))
                    <div class="space-y-2">
                        <div class="text-xs font-bold text-rose-700">تنبيهات سريرية مرصودة من السجلات:</div>
                        @foreach($insight->clinical_alerts as $alert)
                            <div class="p-2.5 rounded-lg border text-xs {{ ($alert['severity'] ?? '') === 'critical' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
                                {{ $alert['message'] ?? '' }}
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(! empty($insight->missing_information))
                    <div class="space-y-1.5">
                        <div class="text-xs font-bold text-indigo-700">معلومات مفقودة مقترح استكمالها:</div>
                        <ul class="list-disc list-inside text-xs text-slate-600 space-y-1">
                            @foreach($insight->missing_information as $item)
                                <li>{{ $item['message'] ?? '' }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(! empty($insight->sources))
                    <div>
                        <div class="text-xs font-bold text-slate-500 mb-1.5">المصادر القابلة للتتبع ({{ count($insight->sources) }}):</div>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($insight->sources as $source)
                                <span class="px-2 py-1 rounded-md bg-white border border-slate-200 text-[11px] text-slate-600">
                                    [{{ $source['date'] ?? '—' }}] {{ $source['label'] ?? '' }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="card text-center text-slate-400 py-8">لم يتم توليد ملخصات مساعدة ذكية لهذا المريض بعد.</div>
        @endforelse
    </div>
</div>
