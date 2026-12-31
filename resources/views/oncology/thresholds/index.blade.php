<x-app-layout>
    <x-slot name="title">عتبات التنبيه المخبرية للأورام</x-slot>
    <x-slot name="header">عتبات التنبيه السريرية المخبرية (قابلة للتهيئة)</x-slot>

    <div class="space-y-6 animate-fadeIn">
        <div class="alert alert-warning">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <div>
                يمكن لكل طبيب تخصيص العتبات المرجعية الخاصة بعيادته أو مختبره المعتمد مع إلزامية توثيق المرجع السريري. تُستخدم تخصيصات العيادة أولاً ثم القيم المرجعية الافتراضية (CTCAE v5.0 / Standard Reference).
            </div>
        </div>

        @if(staff_can('oncology.manage'))
            <div class="card">
                <h3 class="font-black text-slate-800 mb-4">إضافة أو تخصيص عتبة مخبرية للعيادة</h3>
                <form method="POST" action="{{ route('oncology.thresholds.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @csrf
                    <div>
                        <label class="form-label">مجموعة التحليل *</label>
                        <select name="panel_category" class="form-input" required>
                            @foreach($panels as $panel)
                                <option value="{{ $panel->value }}">{{ $panel->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">كود التحليل (Test Code) *</label>
                        <input type="text" name="test_code" class="form-input font-mono" required placeholder="مثال: ANC">
                    </div>
                    <div>
                        <label class="form-label">الاسم بالعربية *</label>
                        <input type="text" name="test_name_ar" class="form-input" required placeholder="مثال: الخلايا المتعادلة ANC">
                    </div>
                    <div>
                        <label class="form-label">الوحدة</label>
                        <input type="text" name="unit" class="form-input" placeholder="مثال: ×10³/µL">
                    </div>

                    <div>
                        <label class="form-label">طبيعي (أدنى)</label>
                        <input type="number" step="0.0001" name="normal_min" class="form-input font-mono">
                    </div>
                    <div>
                        <label class="form-label">طبيعي (أعلى)</label>
                        <input type="number" step="0.0001" name="normal_max" class="form-input font-mono">
                    </div>
                    <div>
                        <label class="form-label">تنبيه (أدنى)</label>
                        <input type="number" step="0.0001" name="warning_min" class="form-input font-mono">
                    </div>
                    <div>
                        <label class="form-label">تنبيه (أعلى)</label>
                        <input type="number" step="0.0001" name="warning_max" class="form-input font-mono">
                    </div>

                    <div>
                        <label class="form-label">حرج (أدنى)</label>
                        <input type="number" step="0.0001" name="critical_min" class="form-input font-mono">
                    </div>
                    <div>
                        <label class="form-label">حرج (أعلى)</label>
                        <input type="number" step="0.0001" name="critical_max" class="form-input font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">المرجع السريري المعتمد *</label>
                        <input type="text" name="reference_source" class="form-input" required placeholder="مثال: CTCAE v5.0 / Institutional Lab Ref">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label">رسالة تنبيه الانخفاض</label>
                        <input type="text" name="alert_message_low_ar" class="form-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">رسالة تنبيه الارتفاع</label>
                        <input type="text" name="alert_message_high_ar" class="form-input">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-4 flex justify-end">
                        <button type="submit" class="btn btn-primary">حفظ العتبة</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="card">
            <h3 class="font-black text-slate-800 mb-4">العتبات المفعّلة</h3>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>الكود</th>
                            <th>التحليل</th>
                            <th>المجموعة</th>
                            <th>طبيعي</th>
                            <th>تنبيه</th>
                            <th>حرج</th>
                            <th>المرجع</th>
                            <th>النوع</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($thresholds as $t)
                            <tr>
                                <td class="font-mono font-bold text-slate-800">{{ $t->test_code }}</td>
                                <td>
                                    <div class="font-bold text-sm">{{ $t->test_name_ar }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $t->unit }}</div>
                                </td>
                                <td>{{ $t->panel_category->label() }}</td>
                                <td class="font-mono text-xs" dir="ltr">{{ $t->normal_min ?? '—' }} – {{ $t->normal_max ?? '—' }}</td>
                                <td class="font-mono text-xs text-amber-700" dir="ltr">{{ $t->warning_min ?? '—' }} / {{ $t->warning_max ?? '—' }}</td>
                                <td class="font-mono text-xs text-rose-700" dir="ltr">{{ $t->critical_min ?? '—' }} / {{ $t->critical_max ?? '—' }}</td>
                                <td class="text-xs text-slate-600 max-w-xs">{{ $t->reference_source }}</td>
                                <td>
                                    <span class="badge {{ $t->isGlobalDefault() ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $t->isGlobalDefault() ? 'مرجع افتراضي' : 'تخصيص العيادة' }}
                                    </span>
                                </td>
                                <td>
                                    @if(! $t->isGlobalDefault() && staff_can('oncology.manage'))
                                        <form method="POST" action="{{ route('oncology.thresholds.destroy', $t) }}" onsubmit="return confirm('العودة للعتبة الافتراضية؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">إزالة التخصيص</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
