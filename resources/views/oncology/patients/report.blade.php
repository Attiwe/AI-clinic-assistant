<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Tumor Board — {{ $patient->name }}</title>
    <style>
        body { font-family: Cairo, Tahoma, sans-serif; color: #111; max-width: 800px; margin: 20px auto; padding: 0 16px; font-size: 14px; line-height: 1.7; }
        h2 { font-size: 16px; border-bottom: 2px solid #333; margin: 18px 0 6px; }
        textarea { width: 100%; font: inherit; }
        @media print { button { display: none; } textarea { border: 0; } }
    </style>
</head>
<body>
    <button onclick="window.print()">طباعة / حفظ PDF</button>
    <h1>تقرير Tumor Board</h1>
    <p><b>{{ $patient->name }}</b> · العمر {{ $patient->computed_age ?? '—' }} · {{ now()->format('Y-m-d') }}</p>
    <p>الحساسية: {{ $profile?->allergies ?: 'غير مسجلة' }}<br>الأمراض المزمنة: {{ $profile?->comorbidities ?: 'غير مسجلة' }}</p>

    <h2>التشخيص والمرحلة</h2>
    <p>{{ $profile?->cancer_type ?? '—' }} · {{ $profile?->primary_site }} · {{ $profile?->histological_type }} · Grade {{ $profile?->tumor_grade ?? '—' }}<br>
       TNM: {{ $profile?->tnm_t ?? '—' }} {{ $profile?->tnm_n }} {{ $profile?->tnm_m }} · Stage {{ $profile?->overall_stage ?? '—' }} · ECOG {{ $profile?->ecog_score ?? '—' }}<br>
       تاريخ التشخيص: {{ $profile?->diagnosis_date?->format('Y-m-d') ?? '—' }}</p>
    <p>{{ $profile?->clinical_history }}</p>

    <h2>الباثولوجي</h2>
    @forelse($pathology as $p)
        <p><b>{{ $p->title }}</b> ({{ $p->report_date?->format('Y-m-d') }}): {{ $p->summary ?: $p->findings }}</p>
    @empty <p>لا يوجد مسجل.</p> @endforelse

    <h2>تقييم الأشعة</h2>
    @forelse($imaging as $i)
        <p>{{ $i->assessed_at ? \Illuminate\Support\Carbon::parse($i->assessed_at)->format('Y-m-d') : '—' }}: {{ $i->doctor_interpretation ?: $i->original_report_summary }}</p>
    @empty <p>لا يوجد مسجل.</p> @endforelse

    <h2>خطوط العلاج</h2>
    @forelse($plans as $plan)
        <p><b>{{ $plan->plan_name }}</b> · {{ $plan->line_of_therapy }} · {{ $plan->status }} · دورات مكتملة {{ $plan->cycles->filter(fn ($c) => $c->status->value === 'completed')->count() }} / {{ $plan->total_cycles ?? '—' }}<br>{{ $plan->response_notes }}</p>
    @empty <p>لا يوجد مسجل.</p> @endforelse
    @if($dose['relevant'])
        <p>Doxorubicin التراكمي: {{ $dose['total'] }} mg/m²{{ $dose['uncounted'] || $dose['prior'] === null ? ' (غير مكتمل)' : '' }}</p>
    @endif

    <h2>آخر التحاليل</h2>
    @forelse($labs as $lab)
        <p dir="ltr">{{ $lab->test_code }}: {{ (float) $lab->value_numeric }} {{ $lab->unit }} ({{ $lab->test_date->format('Y-m-d') }}) — {{ $lab->flag->label() }}</p>
    @empty <p>لا يوجد مسجل.</p> @endforelse

    <h2>الأعراض الجانبية</h2>
    @forelse($events as $e)
        <p>{{ $e->event_term }} · درجة {{ $e->ctcae_grade ?? '—' }} · {{ $e->onset_date->format('Y-m-d') }}</p>
    @empty <p>لا يوجد مسجل.</p> @endforelse

    <h2>السؤال المطروح على اللجنة</h2>
    <textarea rows="4"></textarea>
    <h2>قرار اللجنة</h2>
    <textarea rows="5"></textarea>
</body>
</html>
