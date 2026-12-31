<div class="space-y-6">
    @if(staff_can('oncology.manage'))
        <div class="card">
            <h3 class="font-black text-slate-800 mb-4">تسجيل حدث ضائر / أثر جانبي للعلاج (CTCAE v5.0)</h3>
            <form method="POST" action="{{ route('oncology.adverse-events.store', $patient) }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="form-label">الحدث الضائر *</label>
                    <input type="text" name="event_term" class="form-input" required placeholder="مثال: Neutropenia / Peripheral Neuropathy">
                </div>
                <div>
                    <label class="form-label">الفئة</label>
                    <input type="text" name="category" class="form-input" placeholder="دموي / هضمي / عصبي / جلدي">
                </div>
                <div>
                    <label class="form-label">درجة الشدة CTCAE (1–5)</label>
                    <select name="ctcae_grade" class="form-input">
                        <option value="">غير مصنف</option>
                        <option value="1">Grade 1 — خفيف</option>
                        <option value="2">Grade 2 — متوسط</option>
                        <option value="3">Grade 3 — شديد</option>
                        <option value="4">Grade 4 — مهدد للحياة</option>
                        <option value="5">Grade 5 — وفاة مرتبطة بالحدث</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">تاريخ البدء *</label>
                    <input type="date" name="onset_date" class="form-input" required value="{{ now()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-label">النتيجة / التطور الحالي *</label>
                    <select name="outcome" class="form-input" required>
                        @foreach($aeOutcomes as $outcome)
                            <option value="{{ $outcome->value }}">{{ $outcome->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">الإجراء المتخذ *</label>
                    <select name="action_taken" class="form-input" required>
                        @foreach($aeActions as $action)
                            <option value="{{ $action->value }}">{{ $action->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">خطة العلاج المرتبطة</label>
                    <select name="treatment_plan_id" class="form-input">
                        <option value="">— غير محدد —</option>
                        @foreach($treatmentPlans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->plan_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">العلاقة السببية</label>
                    <select name="causality" class="form-input">
                        <option value="">غير محدد</option>
                        <option value="unrelated">غير مرتبط</option>
                        <option value="unlikely">غير مرجح</option>
                        <option value="possible">محتمل</option>
                        <option value="probable">مرجح</option>
                        <option value="definite">مؤكد</option>
                    </select>
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-bold text-rose-700 cursor-pointer">
                        <input type="checkbox" name="is_serious" value="1" class="rounded border-slate-300 text-rose-600">
                        <span>حدث ضائر خطير (SAE)</span>
                    </label>
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">وصف الحدث وملاحظات التدبير</label>
                    <textarea name="description" rows="2" class="form-input"></textarea>
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="btn btn-primary">تسجيل الأثر الجانبي</button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($adverseEvents as $ae)
            <div class="card space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="font-black text-slate-900">{{ $ae->event_term }}</h4>
                            <span class="badge border {{ $ae->grade_badge_classes }}">{{ $ae->ctcae_grade_label }}</span>
                            <span class="badge bg-slate-100 text-slate-700">{{ $ae->outcome->label() }}</span>
                            @if($ae->is_serious)
                                <span class="badge bg-rose-600 text-white">خطير SAE</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3">
                            <span>البدء: {{ $ae->onset_date->format('Y-m-d') }}</span>
                            @if($ae->resolution_date) <span>الانتهاء: {{ $ae->resolution_date->format('Y-m-d') }}</span> @endif
                            <span>الإجراء: {{ $ae->action_taken->label() }}</span>
                            @if($ae->treatmentPlan) <span>الخطة: {{ $ae->treatmentPlan->plan_name }}</span> @endif
                        </div>
                    </div>
                </div>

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
            <div class="card text-center text-slate-400 py-8">لا توجد آثار جانبية مسجلة لهذا المريض.</div>
        @endforelse
    </div>
</div>
