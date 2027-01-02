<x-app-layout>
    <x-slot name="title">لوحة تحكم طب الأورام</x-slot>
    <x-slot name="header">
        <span class="inline-flex items-center gap-2">
            {!! \App\Enums\SpecialtyType::Oncology->icon('w-5 h-5 text-rose-600') !!}
            <span>لوحة تحكم طب الأورام</span>
        </span>
    </x-slot>

    <div class="space-y-6 animate-fadeIn">
        {{-- Top Quick Navigation --}}
        <div class="flex flex-wrap items-center justify-between gap-3 bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
            <div>
                <h2 class="text-base font-black text-slate-800">مركز متابعة مرضى الأورام</h2>
                <p class="text-xs text-slate-500 mt-0.5">متابعة الخطط العلاجية، الدورات المؤجلة، التنبيهات المخبرية، والآثار الجانبية (CTCAE) بشكل معزول وآمن للفرع الحالي.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('oncology.protocols.index') }}" class="btn btn-secondary text-xs font-bold">
                    بروتوكولات العلاج
                </a>
                <a href="{{ route('oncology.thresholds.index') }}" class="btn btn-secondary text-xs font-bold">
                    عتبات التنبيه المخبرية
                </a>
                <a href="{{ route('patients.index') }}" class="btn btn-primary text-xs font-bold">
                    قائمة المرضى
                </a>
            </div>
        </div>

        @if($symptomReports->isNotEmpty())
            <div class="card border-rose-300">
                <h3 class="text-lg font-extrabold text-rose-700 mb-2">بلاغات أعراض المرضى ({{ $symptomReports->count() }})</h3>
                @foreach($symptomReports as $report)
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 py-2 text-sm">
                        <div>
                            @if($report->is_urgent)<span class="badge bg-rose-100 text-rose-800">طارئ</span>@endif
                            <a class="font-bold underline" href="{{ route('oncology.patients.show', $report->patient_id) }}">{{ $report->patient?->name }}</a>
                            <span dir="ltr">{{ $report->patient?->phone }}</span> · {{ $report->summary() }} · {{ $report->created_at->diffForHumans() }}
                        </div>
                        @if(staff_can('oncology.manage'))
                            <form method="POST" action="{{ route('oncology.symptoms.review', $report) }}">
                                @csrf
                                <button class="btn btn-secondary btn-sm">تمت المراجعة</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="stat-card-blue">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    {!! \App\Enums\SpecialtyType::Oncology->icon('w-6 h-6') !!}
                </div>
                <div>
                    <div class="text-2xl font-black text-slate-900">{{ $stats['oncology_patients_count'] }}</div>
                    <div class="text-xs font-bold text-slate-500">ملفات الأورام</div>
                </div>
            </div>

            <div class="stat-card-green">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-black text-slate-900">{{ $stats['active_treatment_plans'] }}</div>
                    <div class="text-xs font-bold text-slate-500">خطط علاجية نشطة</div>
                </div>
            </div>

            <div class="stat-card-yellow">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-black text-amber-700">{{ $stats['delayed_cycles_count'] }}</div>
                    <div class="text-xs font-bold text-slate-500">دورات مؤجلة</div>
                </div>
            </div>

            <div class="stat-card-red">
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-black text-rose-700">{{ $stats['pending_lab_alerts_count'] }}</div>
                    <div class="text-xs font-bold text-slate-500">تنبيهات مخبرية</div>
                </div>
            </div>

            <div class="stat-card-red">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-black text-orange-700">{{ $stats['severe_adverse_events_count'] }}</div>
                    <div class="text-xs font-bold text-slate-500">آثار جانبية (≥ G3)</div>
                </div>
            </div>
        </div>

        {{-- Search Patient to Open Oncology Chart --}}
        <div class="card">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <h3 class="font-black text-slate-800">فتح أو إنشاء ملف أورام لمريض</h3>
                <form method="GET" action="{{ route('oncology.dashboard') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ $search }}" placeholder="ابحث باسم المريض أو الهاتف..." class="form-input py-2 text-xs sm:w-64">
                    <button type="submit" class="btn btn-primary btn-sm">بحث</button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>المريض</th>
                            <th>الهاتف</th>
                            <th>نوع السرطان</th>
                            <th>المرحلة</th>
                            <th>الحالة</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patients as $patient)
                            <tr>
                                <td class="font-bold text-slate-800">{{ $patient->name }}</td>
                                <td class="font-mono text-xs text-slate-600" dir="ltr">{{ $patient->phone }}</td>
                                <td>{{ $patient->oncologyProfile?->cancer_type ?? 'غير مسجل بعد' }}</td>
                                <td>
                                    @if($patient->oncologyProfile?->overall_stage || $patient->oncologyProfile?->tnm_summary)
                                        <span class="badge bg-purple-50 text-purple-700 border border-purple-200">
                                            {{ trim(($patient->oncologyProfile->overall_stage ?? '').' '.($patient->oncologyProfile->tnm_summary ?? '')) }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($patient->oncologyProfile)
                                        <span class="badge bg-blue-50 text-blue-700">{{ $patient->oncologyProfile->disease_status_label }}</span>
                                    @else
                                        <span class="badge bg-slate-100 text-slate-500">بدون ملف أورام</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('oncology.patients.show', $patient) }}" class="btn btn-primary btn-sm">
                                        {{ $patient->oncologyProfile ? 'فتح ملف الأورام' : 'إنشاء ملف أورام' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-slate-400 py-8">لا يوجد مرضى مطابقين للبحث.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Operational Queues --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Pending Lab Alerts --}}
            <div class="card">
                <h3 class="font-black text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span>تنبيهات مخبرية تنتظر مراجعة الطبيب</span>
                </h3>
                <div class="space-y-3">
                    @forelse($pendingLabAlerts as $alert)
                        <div class="p-3 rounded-xl border {{ $alert->flag->badgeClasses() }} flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold text-sm">
                                    {{ $alert->patient?->name }} — {{ $alert->test_name }}:
                                    <span dir="ltr" class="font-mono">{{ $alert->value_numeric }} {{ $alert->unit }}</span>
                                </div>
                                <div class="text-xs mt-1 opacity-90">{{ $alert->alert_message ?? $alert->flag->label() }}</div>
                                <div class="text-[11px] mt-1 opacity-75">التاريخ: {{ $alert->test_date->format('Y-m-d') }}</div>
                            </div>
                            <a href="{{ route('oncology.patients.show', ['patient' => $alert->patient_id, 'tab' => 'labs']) }}"
                                class="btn btn-secondary btn-sm shrink-0">مراجعة</a>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">لا توجد تنبيهات مخبرية غير مراجعة حالياً.</p>
                    @endforelse
                </div>
            </div>

            {{-- Upcoming & Delayed Cycles --}}
            <div class="card">
                <h3 class="font-black text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>الدورات العلاجية القادمة والمؤجلة</span>
                </h3>
                <div class="space-y-3">
                    @forelse($upcomingOrDelayedCycles as $cycle)
                        <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/60 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold text-sm text-slate-800 truncate">
                                    {{ $cycle->patient?->name }} — {{ $cycle->treatmentPlan?->plan_name }}
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    دورة {{ $cycle->cycle_number }} • موعد: {{ $cycle->scheduled_date->format('Y-m-d') }}
                                    @if($cycle->delay_reason)
                                        <span class="text-amber-700 font-semibold"> • سبب التأجيل: {{ $cycle->delay_reason }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="badge bg-{{ $cycle->status->color() }}-100 text-{{ $cycle->status->color() }}-800">
                                    {{ $cycle->status->label() }}
                                </span>
                                <a href="{{ route('oncology.treatments.cycles.readiness', $cycle) }}"
                                    class="btn btn-primary btn-sm">جاهزية الدورة</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">لا توجد دورات قادمة أو مؤجلة حالياً.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Active Adverse Events --}}
        <div class="card">
            <h3 class="font-black text-slate-800 mb-4 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                <span>أحداث ضائرة نشطة (CTCAE)</span>
            </h3>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>المريض</th>
                            <th>الحدث الضائر</th>
                            <th>تصنيف CTCAE</th>
                            <th>تاريخ البدء</th>
                            <th>الإجراء</th>
                            <th>عرض</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeSevereEvents as $ae)
                            <tr>
                                <td class="font-bold">{{ $ae->patient?->name }}</td>
                                <td>{{ $ae->event_term }}</td>
                                <td>
                                    <span class="badge border {{ $ae->grade_badge_classes }}">{{ $ae->ctcae_grade_label }}</span>
                                </td>
                                <td class="font-mono text-xs">{{ $ae->onset_date->format('Y-m-d') }}</td>
                                <td>{{ $ae->action_taken->label() }}</td>
                                <td>
                                    <a href="{{ route('oncology.patients.show', ['patient' => $ae->patient_id, 'tab' => 'adverse-events']) }}"
                                        class="btn btn-secondary btn-sm">تفاصيل</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-slate-400 py-6">لا توجد أحداث ضائرة نشطة مسجلة.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
