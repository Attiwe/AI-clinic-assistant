<div class="space-y-6">
    @if(staff_can('oncology.manage'))
        <div class="card">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h3 class="font-black text-slate-800">تسجيل نتيجة مخبرية (CBC / كبد / كلى / كهارل / مؤشرات أورام)</h3>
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
    @endif

    {{-- Longitudinal Trends Summary Cards --}}
    @if(! empty($labTrends))
        <div class="card">
            <h3 class="font-black text-slate-800 mb-4">ملخص الاتجاهات المخبرية عبر الزمن</h3>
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
        </div>
    @endif

    {{-- Results Table --}}
    <div class="card">
        <h3 class="font-black text-slate-800 mb-4">سجل النتائج المخبرية والتنبيهات</h3>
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
                            <td class="font-mono font-bold" dir="ltr">{{ $lab->value_numeric }} {{ $lab->unit }}</td>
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
                            <td colspan="6" class="text-center text-slate-400 py-8">لا توجد نتائج مخبرية مسجلة في وحدة الأورام بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
