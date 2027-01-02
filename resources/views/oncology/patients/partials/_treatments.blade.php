<div class="space-y-6">
    @if(staff_can('oncology.manage'))
        <div class="card">
            <h3 class="font-black text-slate-800 mb-4">إنشاء خطة علاجية جديدة (كيميائي / مناعي / موجه / إشعاعي)</h3>
            <form method="POST" action="{{ route('oncology.treatments.plans.store', $patient) }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="form-label">اسم الخطة *</label>
                    <input type="text" name="plan_name" class="form-input" required placeholder="مثال: بروتوكول AC-T (خط أول)">
                </div>
                <div>
                    <label class="form-label">قالب بروتوكول مرجعي (اختياري)</label>
                    <select name="protocol_id" class="form-input" onchange="fillFromProtocol(this)">
                        <option value="">— بدون قالب —</option>
                        @foreach($protocols as $protocol)
                            @php
                                $fill = [
                                    'plan_name' => $protocol->name,
                                    'modality' => $protocol->modality?->value,
                                    'total_cycles' => $protocol->default_total_cycles,
                                    'cycle_length_days' => $protocol->cycle_length_days,
                                    // name | dose (left empty for the doctor) | unit | route | schedule
                                    'prescribed_drugs_text' => collect($protocol->regimen_drugs)
                                        ->map(fn ($d) => implode(' | ', [$d['name'] ?? '', '', '', $d['route'] ?? '', $d['schedule_days'] ?? '']))
                                        ->implode("\n"),
                                ];
                            @endphp
                            <option value="{{ $protocol->id }}" data-fill="{{ json_encode($fill) }}">{{ $protocol->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">نوع العلاج *</label>
                    <select name="modality" class="form-input" required>
                        @foreach($treatmentModalities as $mod)
                            <option value="{{ $mod->value }}">{{ $mod->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">النية العلاجية</label>
                    <select name="intent" class="form-input">
                        <option value="">غير محدد</option>
                        @foreach($treatmentIntents as $intent)
                            <option value="{{ $intent->value }}">{{ $intent->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">خط العلاج</label>
                    <input type="text" name="line_of_therapy" class="form-input" placeholder="First Line / Second Line">
                </div>
                <div>
                    <label class="form-label">الحالة *</label>
                    <select name="status" class="form-input" required>
                        <option value="active">نشطة</option>
                        <option value="planned">مخططة</option>
                        <option value="on_hold">موقوفة مؤقتاً</option>
                        <option value="completed">مكتملة</option>
                        <option value="discontinued">متوقفة</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">تاريخ البدء</label>
                    <input type="date" name="start_date" class="form-input" value="{{ now()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-label">عدد الدورات المخطط</label>
                    <input type="number" name="total_cycles" min="1" max="200" class="form-input">
                </div>
                <div>
                    <label class="form-label">طول الدورة (أيام)</label>
                    <input type="number" name="cycle_length_days" min="1" max="365" class="form-input" placeholder="21">
                </div>
                <div>
                    <label class="form-label">الوزن المرجعي (كجم)</label>
                    <input type="number" step="0.01" name="reference_weight_kg" class="form-input">
                </div>
                <div>
                    <label class="form-label">مساحة سطح الجسم BSA (م² - يُسجل بواسطة الطبيب)</label>
                    <input type="number" step="0.001" name="reference_bsa_m2" class="form-input">
                </div>
                <div class="flex items-end">
                    <label class="inline-flex items-center gap-2 text-sm font-bold text-slate-700 pb-2 cursor-pointer">
                        <input type="checkbox" name="generate_cycles" value="1" class="rounded border-slate-300 text-blue-600" checked>
                        <span>توليد جدول الدورات تلقائياً</span>
                    </label>
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">الأدوية والجرعات الموصوفة من الطبيب (سطر لكل دواء: الاسم | الجرعة | الوحدة | المسار | الجدول | ملاحظات)</label>
                    <textarea name="prescribed_drugs_text" rows="2" class="form-input" placeholder="Paclitaxel | | mg | IV | Day 1 | الجرعة المعتمدة من الطبيب"></textarea>
                </div>
                <div class="md:col-span-3 p-3 rounded-xl bg-amber-50/50 border border-amber-200/70 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <div class="sm:col-span-2 lg:col-span-5 text-xs font-bold text-amber-800">تفاصيل العلاج الإشعاعي (اختياري — إن كانت الخطة تتضمن علاجاً إشعاعياً)</div>
                    <input type="text" name="radiotherapy_site" class="form-input text-xs" placeholder="الموقع التشريحي">
                    <input type="number" step="0.01" name="radiotherapy_total_dose_gy" class="form-input text-xs" placeholder="الجرعة الكلية (Gy)">
                    <input type="number" name="radiotherapy_fractions" class="form-input text-xs" placeholder="عدد الجلسات">
                    <input type="number" step="0.01" name="radiotherapy_daily_dose_gy" class="form-input text-xs" placeholder="الجرعة اليومية (Gy)">
                    <input type="text" name="radiotherapy_technique" class="form-input text-xs" placeholder="التقنية (IMRT/VMAT)">
                </div>
                <div class="md:col-span-3">
                    <label class="form-label">ملاحظات سريرية</label>
                    <textarea name="clinical_notes" rows="2" class="form-input"></textarea>
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="btn btn-primary">إنشاء خطة العلاج</button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-5">
        @forelse($treatmentPlans as $plan)
            <div class="card space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="font-black text-slate-900">{{ $plan->plan_name }}</h4>
                            <span class="badge bg-{{ $plan->modality->color() }}-100 text-{{ $plan->modality->color() }}-800">{{ $plan->modality->label() }}</span>
                            <span class="badge bg-slate-100 text-slate-700">{{ $plan->status_label }}</span>
                            @if($plan->response_status)
                                <span class="badge bg-{{ $plan->response_status->color() }}-100 text-{{ $plan->response_status->color() }}-800">
                                    استجابة: {{ $plan->response_status->label() }}
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                            @if($plan->start_date) <span>البدء: {{ $plan->start_date->format('Y-m-d') }}</span> @endif
                            @if($plan->total_cycles) <span>الدورات: {{ $plan->cycles->where('status.value', 'completed')->count() }} / {{ $plan->total_cycles }}</span> @endif
                            @if($plan->line_of_therapy) <span>{{ $plan->line_of_therapy }}</span> @endif
                            @if($plan->radiotherapy_total_dose_gy)
                                <span class="text-amber-700 font-bold">إشعاعي: {{ $plan->radiotherapy_site }} ({{ $plan->radiotherapy_total_dose_gy }} Gy / {{ $plan->radiotherapy_fractions }} جلسة)</span>
                            @endif
                        </div>
                    </div>

                    @if(staff_can('oncology.manage'))
                        <form method="POST" action="{{ route('oncology.treatments.plans.status', $plan) }}" class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-input py-1.5 text-xs w-auto">
                                @foreach(['planned' => 'مخططة', 'active' => 'نشطة', 'on_hold' => 'موقوفة مؤقتاً', 'completed' => 'مكتملة', 'discontinued' => 'متوقفة'] as $val => $lbl)
                                    <option value="{{ $val }}" @selected($plan->status === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                            <select name="response_status" class="form-input py-1.5 text-xs w-auto">
                                <option value="">الاستجابة</option>
                                @foreach($recistResponses as $resp)
                                    <option value="{{ $resp->value }}" @selected($plan->response_status?->value === $resp->value)>{{ $resp->label() }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-secondary btn-sm">تحديث</button>
                        </form>
                    @endif
                </div>

                @if(! empty($plan->prescribed_drugs))
                    <div class="flex flex-wrap gap-2">
                        @foreach($plan->prescribed_drugs as $drug)
                            <span class="px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200 text-xs font-bold text-blue-900">
                                {{ $drug['name'] ?? '' }}
                                @if(! empty($drug['dose'])) {{ $drug['dose'] }} {{ $drug['unit'] ?? '' }} @endif
                                @if(! empty($drug['route'])) ({{ $drug['route'] }}) @endif
                                @if(! empty($drug['schedule'])) • {{ $drug['schedule'] }} @endif
                            </span>
                        @endforeach
                    </div>
                @endif

                {{-- Cycles table --}}
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>الدورة / الجلسة</th>
                                <th>الموعد المجدول</th>
                                <th>التاريخ الفعلي</th>
                                <th>الحالة</th>
                                <th>سبب التأجيل / ملاحظات</th>
                                @if(staff_can('oncology.manage')) <th>تحديث</th> @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plan->cycles as $cycle)
                                <tr>
                                    <td class="font-bold"><a class="text-blue-700 underline" href="{{ route('oncology.treatments.cycles.readiness', $cycle) }}">دورة {{ $cycle->cycle_number }}@if($cycle->session_number > 1) / ج{{ $cycle->session_number }}@endif</a></td>
                                    <td class="font-mono text-xs">{{ $cycle->scheduled_date->format('Y-m-d') }}</td>
                                    <td class="font-mono text-xs">{{ $cycle->actual_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $cycle->status->color() }}-100 text-{{ $cycle->status->color() }}-800">
                                            {{ $cycle->status->label() }}
                                        </span>
                                    </td>
                                    <td class="text-xs text-slate-600">
                                        @if($cycle->delay_reason)
                                            <span class="text-amber-700 font-semibold">تأجيل ({{ $cycle->delay_days ?? '?' }} يوم): {{ $cycle->delay_reason }}</span>
                                        @else
                                            {{ $cycle->clinical_notes ?? '—' }}
                                        @endif
                                    </td>
                                    @if(staff_can('oncology.manage'))
                                        <td>
                                            <form method="POST" action="{{ route('oncology.treatments.cycles.update', $cycle) }}" class="flex flex-wrap items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="form-input py-1 text-xs w-28">
                                                    @foreach($cycleStatuses as $st)
                                                        <option value="{{ $st->value }}" @selected($cycle->status === $st)>{{ $st->label() }}</option>
                                                    @endforeach
                                                </select>
                                                <input type="text" name="delay_reason" value="{{ $cycle->delay_reason }}" placeholder="سبب التأجيل" class="form-input py-1 text-xs w-32">
                                                <button type="submit" class="btn btn-primary btn-sm py-1 px-2">حفظ</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-slate-400 py-4">لا توجد دورات مسجلة لهذه الخطة.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(staff_can('oncology.manage'))
                    <form method="POST" action="{{ route('oncology.treatments.cycles.store', $plan) }}" class="flex flex-wrap items-end gap-2 pt-2 border-t border-slate-100">
                        @csrf
                        <input type="number" name="cycle_number" min="1" placeholder="رقم الدورة" value="{{ ($plan->cycles->max('cycle_number') ?? 0) + 1 }}" class="form-input py-1.5 text-xs w-24" required>
                        <input type="date" name="scheduled_date" value="{{ now()->format('Y-m-d') }}" class="form-input py-1.5 text-xs w-36" required>
                        <select name="status" class="form-input py-1.5 text-xs w-32">
                            @foreach($cycleStatuses as $st)
                                <option value="{{ $st->value }}">{{ $st->label() }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="delay_reason" placeholder="سبب التأجيل (إن وجد)" class="form-input py-1.5 text-xs flex-1 min-w-40">
                        <button type="submit" class="btn btn-secondary btn-sm">+ إضافة دورة/جلسة</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="card text-center text-slate-400 py-8">لا توجد خطط علاجية مسجلة لهذا المريض بعد.</div>
        @endforelse
    </div>
</div>

<script>
    function fillFromProtocol(select) {
        const data = select.selectedOptions[0]?.dataset.fill;
        if (!data) return;
        const fields = select.form.elements;
        const drugs = fields.prescribed_drugs_text;
        // Never silently overwrite what the doctor has typed.
        if (drugs.value.trim() && drugs.value !== drugs.dataset.filled && !confirm('استبدال الأدوية المكتوبة بأدوية القالب؟')) return;
        for (const [name, value] of Object.entries(JSON.parse(data))) {
            fields[name].value = value ?? '';
        }
        drugs.dataset.filled = drugs.value;
        drugs.rows = Math.max(3, drugs.value.split('\n').length);
    }
</script>
