<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تقرير لجنة الأورام (Tumor Board) — {{ $patient->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --primary-soft: #EFF6FF;
            --primary-border: #BFDBFE;
            --slate-900: #0F172A;
            --slate-700: #334155;
            --slate-500: #64748B;
            --slate-200: #E2E8F0;
            --slate-100: #F1F5F9;
            --slate-50: #F8FAFC;
            --rose-700: #BE123C;
            --rose-soft: #FFF1F2;
            --rose-border: #FECDD3;
            --amber-800: #92400E;
            --amber-soft: #FFFBEB;
            --amber-border: #FDE68A;
            --emerald-700: #047857;
            --emerald-soft: #ECFDF5;
            --emerald-border: #A7F3D0;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Cairo', Tahoma, sans-serif;
            background: #F1F5F9;
            color: var(--slate-900);
            margin: 0;
            padding: 20px 16px 40px;
            font-size: 13px;
            line-height: 1.65;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Floating Action Toolbar (hidden when printing) */
        .toolbar {
            max-width: 210mm;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .toolbar-group { display: flex; align-items: center; gap: 8px; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary { background: #fff; color: var(--slate-700); border-color: var(--slate-200); }
        .btn-secondary:hover { background: var(--slate-50); border-color: #CBD5E1; }

        /* A4 Report Sheet */
        .sheet {
            max-width: 210mm;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        /* Report Header */
        .report-header {
            background: linear-gradient(135deg, #1D4ED8 0%, #2563EB 60%, #3B82F6 100%);
            color: #fff;
            padding: 22px 26px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }
        .header-title { margin: 0; font-size: 20px; font-weight: 900; letter-spacing: -0.2px; }
        .header-subtitle { margin: 3px 0 0; font-size: 12px; opacity: 0.9; font-weight: 600; }
        .header-meta {
            text-align: left;
            font-size: 11px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 10px;
            padding: 8px 12px;
            line-height: 1.6;
            white-space: nowrap;
        }

        .sheet-body { padding: 20px 26px 26px; }

        /* Patient Identity Grid */
        .patient-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 12px;
        }
        .meta-label { font-size: 10px; font-weight: 700; color: var(--slate-500); margin-bottom: 2px; }
        .meta-value { font-size: 13px; font-weight: 800; color: var(--slate-900); word-break: break-word; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; direction: ltr; unicode-bidi: embed; }

        /* Safety Alert Bar (Allergies & Comorbidities) */
        .safety-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 18px;
        }
        .safety-box {
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 12px;
            border: 1px solid var(--slate-200);
            background: #fff;
        }
        .safety-box.allergy {
            background: var(--rose-soft);
            border-color: var(--rose-border);
            color: var(--rose-700);
        }
        .safety-box strong { font-weight: 800; }

        /* Section */
        .section { margin-top: 18px; break-inside: avoid; page-break-inside: avoid; }
        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 13px;
            font-weight: 800;
            color: var(--primary-dark);
            padding-bottom: 6px;
            margin: 0 0 10px;
            border-bottom: 2px solid var(--primary-soft);
        }
        .section-title span.bar {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .section-title span.dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: var(--primary);
            display: inline-block;
        }
        .section-count { font-size: 11px; color: var(--slate-500); font-weight: 700; }

        /* Info Grid inside Staging */
        .staging-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 8px;
        }
        .kv-card {
            border: 1px solid var(--slate-200);
            border-radius: 9px;
            padding: 7px 10px;
            background: #fff;
        }
        .kv-card .meta-value { font-size: 12px; }
        .note-box {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 9px;
            padding: 9px 12px;
            font-size: 12px;
            color: var(--slate-700);
            white-space: pre-line;
        }

        /* Data Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            overflow: hidden;
        }
        thead th {
            background: var(--slate-50);
            color: var(--slate-700);
            font-size: 11px;
            font-weight: 800;
            text-align: right;
            padding: 7px 10px;
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }
        tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid var(--slate-100);
            vertical-align: top;
            color: var(--slate-900);
        }
        tbody tr:last-child td { border-bottom: none; }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .badge-blue { background: var(--primary-soft); color: var(--primary-dark); border-color: var(--primary-border); }
        .badge-green { background: var(--emerald-soft); color: var(--emerald-700); border-color: var(--emerald-border); }
        .badge-amber { background: var(--amber-soft); color: var(--amber-800); border-color: var(--amber-border); }
        .badge-red { background: var(--rose-soft); color: var(--rose-700); border-color: var(--rose-border); }
        .badge-gray { background: var(--slate-100); color: var(--slate-700); border-color: var(--slate-200); }

        .marker-list { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 4px; }
        .marker-chip {
            font-size: 10px;
            font-weight: 700;
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid var(--primary-border);
            border-radius: 6px;
            padding: 1px 6px;
        }

        /* Dose Warning Strip */
        .dose-box {
            margin-top: 8px;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border: 1px solid var(--primary-border);
            background: var(--primary-soft);
            color: var(--primary-dark);
        }
        .dose-box.high {
            background: var(--rose-soft);
            border-color: var(--rose-border);
            color: var(--rose-700);
        }
        .dose-box.warn {
            background: var(--amber-soft);
            border-color: var(--amber-border);
            color: var(--amber-800);
        }

        .empty-note {
            font-size: 12px;
            color: var(--slate-500);
            background: var(--slate-50);
            border: 1px dashed var(--slate-200);
            border-radius: 9px;
            padding: 8px 12px;
            margin: 0;
        }

        /* Writable Tumor Board Boxes */
        .board-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 18px;
            break-inside: avoid;
        }
        .board-box {
            border: 1.5px solid var(--primary-border);
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }
        .board-box-header {
            background: var(--primary-soft);
            color: var(--primary-dark);
            font-size: 12px;
            font-weight: 800;
            padding: 7px 12px;
            border-bottom: 1px solid var(--primary-border);
        }
        .board-box textarea {
            width: 100%;
            border: 0;
            outline: none;
            resize: vertical;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 13px;
            line-height: 1.7;
            color: var(--slate-900);
            background: #fff;
        }

        /* Signatures Footer */
        .signatures {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 22px;
            padding-top: 14px;
            border-top: 1px solid var(--slate-200);
            break-inside: avoid;
        }
        .sig-item { text-align: center; font-size: 11px; color: var(--slate-500); }
        .sig-line {
            margin-top: 28px;
            border-top: 1px dashed #94A3B8;
            padding-top: 4px;
            font-weight: 700;
            color: var(--slate-700);
        }

        .footer-disclaimer {
            margin-top: 16px;
            font-size: 10px;
            color: var(--slate-500);
            text-align: center;
            border-top: 1px solid var(--slate-100);
            padding-top: 8px;
        }

        /* Print Layout */
        @page { size: A4; margin: 12mm; }
        @media print {
            body { background: #fff; padding: 0; font-size: 11.5px; }
            .toolbar { display: none !important; }
            .sheet { max-width: 100%; border: none; border-radius: 0; box-shadow: none; }
            .report-header { padding: 14px 18px; }
            .sheet-body { padding: 14px 18px; }
            .board-box textarea { resize: none; }
            .section { margin-top: 13px; }
        }

        @media (max-width: 680px) {
            .patient-strip, .staging-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .safety-bar, .signatures { grid-template-columns: 1fr; }
            .report-header { flex-direction: column; }
            .header-meta { text-align: right; }
        }
    </style>
</head>
<body>
    @php
        $genderLabel = match ($patient->gender) {
            'male' => 'ذكر',
            'female' => 'أنثى',
            default => '—',
        };
        $stageTnm = $profile ? trim(implode(' ', array_filter([$profile->tnm_t, $profile->tnm_n, $profile->tnm_m]))) : '';
        $planStatusLabels = [
            'planned' => 'مخططة',
            'active' => 'نشطة',
            'on_hold' => 'موقوفة مؤقتاً',
            'completed' => 'مكتملة',
            'discontinued' => 'متوقفة',
        ];
        $flagBadge = fn (string $flag): string => match ($flag) {
            'critical_low', 'critical_high' => 'badge-red',
            'warning_low', 'warning_high', 'not_evaluated' => 'badge-amber',
            'low', 'high' => 'badge-blue',
            default => 'badge-green',
        };
        $gradeBadge = fn (?int $grade): string => match (true) {
            $grade === null => 'badge-gray',
            $grade >= 4 => 'badge-red',
            $grade === 3 => 'badge-amber',
            $grade === 2 => 'badge-blue',
            default => 'badge-green',
        };
    @endphp

    {{-- Screen-only Action Toolbar --}}
    <div class="toolbar">
        <div class="toolbar-group">
            <a href="{{ route('oncology.patients.show', $patient) }}" class="btn btn-secondary">→ العودة لملف الأورام</a>
            <a href="{{ route('oncology.dashboard') }}" class="btn btn-secondary">لوحة الأورام</a>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/>
            </svg>
            <span>طباعة / حفظ PDF</span>
        </button>
    </div>

    <main class="sheet">
        {{-- Header --}}
        <header class="report-header">
            <div>
                <h1 class="header-title">تقرير لجنة الأورام (Tumor Board Report)</h1>
                <p class="header-subtitle">
                    {{ $doctor?->clinic_name ?? 'عيادة طب الأورام' }}
                    @if($branch?->name) — {{ $branch->name }} @endif
                    @if($doctor?->name) · د. {{ $doctor->name }} @endif
                </p>
            </div>
            <div class="header-meta">
                <div>تاريخ الإصدار: <strong class="mono">{{ now()->format('Y-m-d') }}</strong></div>
                <div>رقم الملف: <strong class="mono">#{{ $patient->id }}</strong></div>
            </div>
        </header>

        <div class="sheet-body">
            {{-- Patient Identity Strip --}}
            <section class="patient-strip">
                <div>
                    <div class="meta-label">اسم المريض</div>
                    <div class="meta-value">{{ $patient->name }}</div>
                </div>
                <div>
                    <div class="meta-label">العمر / الجنس</div>
                    <div class="meta-value">{{ $patient->computed_age ?? '—' }} سنة · {{ $genderLabel }}</div>
                </div>
                <div>
                    <div class="meta-label">رقم الهاتف</div>
                    <div class="meta-value mono">{{ $patient->phone ?: '—' }}</div>
                </div>
                <div>
                    <div class="meta-label">حالة الملف</div>
                    <div class="meta-value">
                        @if($profile)
                            <span class="badge badge-blue">{{ $profile->disease_status_label }}</span>
                        @else
                            <span class="badge badge-gray">بدون ملف أورام</span>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Safety Bar: Allergies & Comorbidities --}}
            <section class="safety-bar">
                <div class="safety-box {{ $profile?->allergies ? 'allergy' : '' }}">
                    <strong>الحساسية الدوائية:</strong>
                    {{ $profile?->allergies ?: 'غير مسجلة' }}
                </div>
                <div class="safety-box">
                    <strong>الأمراض المزمنة:</strong>
                    {{ $profile?->comorbidities ?: 'غير مسجلة' }}
                </div>
            </section>

            {{-- 1. Diagnosis & Staging --}}
            <section class="section">
                <h2 class="section-title">
                    <span class="bar"><span class="dot"></span>1. التشخيص وتحديد المرحلة (Staging)</span>
                </h2>
                <div class="staging-grid">
                    <div class="kv-card">
                        <div class="meta-label">نوع السرطان</div>
                        <div class="meta-value">{{ $profile?->cancer_type ?? '—' }}</div>
                    </div>
                    <div class="kv-card">
                        <div class="meta-label">الموقع الأساسي</div>
                        <div class="meta-value">{{ $profile?->primary_site ?? '—' }}</div>
                    </div>
                    <div class="kv-card">
                        <div class="meta-label">النوع النسيجي / الدرجة</div>
                        <div class="meta-value">{{ $profile?->histological_type ?? '—' }} @if($profile?->tumor_grade) · {{ $profile->tumor_grade }} @endif</div>
                    </div>
                    <div class="kv-card">
                        <div class="meta-label">تاريخ التشخيص</div>
                        <div class="meta-value mono">{{ $profile?->diagnosis_date?->format('Y-m-d') ?? '—' }}</div>
                    </div>
                    <div class="kv-card">
                        <div class="meta-label">نظام التصنيف</div>
                        <div class="meta-value">{{ $profile?->staging_system ?? '—' }}</div>
                    </div>
                    <div class="kv-card">
                        <div class="meta-label">TNM</div>
                        <div class="meta-value mono">{{ $stageTnm !== '' ? $stageTnm : '—' }}</div>
                    </div>
                    <div class="kv-card">
                        <div class="meta-label">المرحلة الإجمالية</div>
                        <div class="meta-value">{{ $profile?->overall_stage ?? '—' }}</div>
                    </div>
                    <div class="kv-card">
                        <div class="meta-label">مقياس الأداء ECOG</div>
                        <div class="meta-value">{{ $profile?->ecog_score !== null ? "ECOG {$profile->ecog_score}" : '—' }}</div>
                    </div>
                </div>

                @if($profile?->has_metastasis)
                    <div class="safety-box allergy" style="margin-bottom: 8px;">
                        <strong>نقائل موثقة (Metastasis):</strong>
                        {{ ! empty($profile->metastasis_sites) ? implode('، ', $profile->metastasis_sites) : 'موثقة بالملف' }}
                        @if($profile->metastasis_notes) — {{ $profile->metastasis_notes }} @endif
                    </div>
                @endif

                @if($profile?->clinical_history)
                    <div class="note-box">{{ $profile->clinical_history }}</div>
                @endif
            </section>

            {{-- 2. Pathology, IHC & Molecular --}}
            <section class="section">
                <h2 class="section-title">
                    <span class="bar"><span class="dot"></span>2. الباثولوجي والمؤشرات المناعية والجزيئية</span>
                    <span class="section-count">{{ $pathology->count() }} تقرير</span>
                </h2>
                @if($pathology->isNotEmpty())
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 92px;">التاريخ</th>
                                <th style="width: 140px;">النوع / العنوان</th>
                                <th>النتيجة والمؤشرات (IHC / Molecular)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pathology as $p)
                                <tr>
                                    <td class="mono">{{ $p->report_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td>
                                        <span class="badge badge-blue">{{ $p->report_type->label() }}</span>
                                        <div style="font-weight: 700; margin-top: 3px;">{{ $p->title }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $p->summary ?: ($p->findings ?: ($p->file_path ? 'مرفق صورة/PDF محفوظ بالملف' : '—')) }}</div>
                                        @if(! empty($p->ihc_markers) || ! empty($p->molecular_markers))
                                            <div class="marker-list">
                                                @foreach($p->ihc_markers ?? [] as $m)
                                                    <span class="marker-chip">{{ $m['marker'] ?? '' }}: {{ $m['result'] ?? '' }} {{ $m['percentage'] ?? '' }}</span>
                                                @endforeach
                                                @foreach($p->molecular_markers ?? [] as $m)
                                                    <span class="marker-chip">{{ $m['marker'] ?? '' }}: {{ $m['status'] ?? '' }} {{ $m['variant'] ?? '' }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if($p->doctor_interpretation)
                                            <div style="font-size: 11px; color: var(--emerald-700); margin-top: 3px;"><strong>تفسير الطبيب:</strong> {{ $p->doctor_interpretation }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty-note">لا توجد تقارير باثولوجي أو مؤشرات جزيئية مسجلة.</p>
                @endif
            </section>

            {{-- 3. Imaging Assessments --}}
            <section class="section">
                <h2 class="section-title">
                    <span class="bar"><span class="dot"></span>3. تقييم الأشعة والاستجابة العلاجية</span>
                    <span class="section-count">{{ $imaging->count() }} تقييم</span>
                </h2>
                @if($imaging->isNotEmpty())
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 92px;">التاريخ</th>
                                <th style="width: 150px;">الفحص / المعيار</th>
                                <th>النتيجة والتفسير</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($imaging as $i)
                                <tr>
                                    <td class="mono">{{ $i->assessed_at ? \Illuminate\Support\Carbon::parse($i->assessed_at)->format('Y-m-d') : '—' }}</td>
                                    <td>
                                        <div style="font-weight: 700;">{{ $i->radiology?->title ?? $i->assessment_system?->label() ?? 'تصوير طبي' }}</div>
                                        <div style="margin-top: 3px; display: flex; flex-wrap: wrap; gap: 4px;">
                                            @if($i->recist_category)
                                                <span class="badge badge-blue">RECIST {{ $i->recist_category->value }}</span>
                                            @endif
                                            @if($i->deauville_score !== null)
                                                <span class="badge badge-blue">Deauville {{ $i->deauville_score }}/5</span>
                                            @endif
                                            @if($i->percent_change !== null)
                                                <span class="badge badge-gray mono">{{ $i->percent_change > 0 ? '+' : '' }}{{ $i->percent_change }}%</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        {{ $i->doctor_interpretation ?: ($i->original_report_summary ?: '—') }}
                                        @if($i->comparison_notes)
                                            <div style="font-size: 11px; color: var(--slate-500); margin-top: 2px;"><strong>مقارنة:</strong> {{ $i->comparison_notes }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty-note">لا توجد تقييمات تصوير طبي مسجلة.</p>
                @endif
            </section>

            {{-- 4. Treatment Plans & Cumulative Dose --}}
            <section class="section">
                <h2 class="section-title">
                    <span class="bar"><span class="dot"></span>4. خطوط العلاج والدورات</span>
                    <span class="section-count">{{ $plans->count() }} خطة</span>
                </h2>
                @if($plans->isNotEmpty())
                    <table>
                        <thead>
                            <tr>
                                <th>الخطة / البروتوكول</th>
                                <th style="width: 110px;">النوع / الخط</th>
                                <th style="width: 90px;">الحالة</th>
                                <th style="width: 90px;">الدورات</th>
                                <th>الاستجابة / ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plans as $plan)
                                @php
                                    $done = $plan->cycles->filter(fn ($c) => $c->status->value === 'completed')->count();
                                    $delayed = $plan->cycles->filter(fn ($c) => $c->status->value === 'delayed')->count();
                                @endphp
                                <tr>
                                    <td style="font-weight: 700;">{{ $plan->plan_name }}</td>
                                    <td>
                                        {{ $plan->modality?->label() ?? '—' }}
                                        @if($plan->line_of_therapy)
                                            <div style="font-size: 10px; color: var(--slate-500);">{{ $plan->line_of_therapy }}</div>
                                        @endif
                                    </td>
                                    <td><span class="badge badge-gray">{{ $planStatusLabels[$plan->status] ?? $plan->status }}</span></td>
                                    <td class="mono">
                                        {{ $done }} / {{ $plan->total_cycles ?? '—' }}
                                        @if($delayed > 0)
                                            <div style="font-size: 10px; color: var(--amber-800);">{{ $delayed }} مؤجلة</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($plan->response_status)
                                            <span class="badge badge-blue">{{ $plan->response_status->label() }}</span>
                                        @endif
                                        @if($plan->response_notes)
                                            <div style="margin-top: 2px;">{{ $plan->response_notes }}</div>
                                        @elseif(! $plan->response_status)
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty-note">لا توجد خطط علاجية مسجلة.</p>
                @endif

                @if($dose['relevant'])
                    @php
                        $doseClass = match (true) {
                            $dose['limit'] > 0 && $dose['total'] >= $dose['limit'] => 'high',
                            $dose['uncounted'] > 0 || $dose['prior'] === null => 'warn',
                            default => '',
                        };
                    @endphp
                    <div class="dose-box {{ $doseClass }}">
                        <span>Doxorubicin التراكمي: <strong class="mono">{{ $dose['total'] }} mg/m²</strong></span>
                        <span>
                            @if($dose['limit'] > 0)
                                الحد المرجعي: <span class="mono">{{ $dose['limit'] }} mg/m²</span>
                            @endif
                            @if($dose['uncounted'] || $dose['prior'] === null)
                                · <strong>(غير مكتمل — يُرجى التحقق يدوياً)</strong>
                            @endif
                        </span>
                    </div>
                @endif
            </section>

            {{-- 5. Latest Labs --}}
            <section class="section">
                <h2 class="section-title">
                    <span class="bar"><span class="dot"></span>5. آخر التحاليل المخبرية</span>
                    <span class="section-count">{{ $labs->count() }} تحليل</span>
                </h2>
                @if($labs->isNotEmpty())
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 110px;">التحليل</th>
                                <th>القيمة</th>
                                <th style="width: 100px;">التاريخ</th>
                                <th style="width: 120px;">التقييم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($labs as $lab)
                                <tr>
                                    <td style="font-weight: 700;"><span class="mono">{{ $lab->test_code }}</span></td>
                                    <td class="mono" style="font-weight: 700;">{{ (float) $lab->value_numeric }} {{ $lab->unit }}</td>
                                    <td class="mono">{{ $lab->test_date->format('Y-m-d') }}</td>
                                    <td><span class="badge {{ $flagBadge($lab->flag->value) }}">{{ $lab->flag->label() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty-note">لا توجد تحاليل رقمية مسجلة.</p>
                @endif
            </section>

            {{-- 6. Adverse Events (CTCAE) --}}
            <section class="section">
                <h2 class="section-title">
                    <span class="bar"><span class="dot"></span>6. الأعراض الجانبية (CTCAE)</span>
                    <span class="section-count">{{ $events->count() }} حدث</span>
                </h2>
                @if($events->isNotEmpty())
                    <table>
                        <thead>
                            <tr>
                                <th>الحدث الضائر</th>
                                <th style="width: 130px;">درجة CTCAE</th>
                                <th style="width: 100px;">تاريخ البدء</th>
                                <th style="width: 130px;">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $e)
                                <tr>
                                    <td style="font-weight: 700;">{{ $e->event_term }}</td>
                                    <td><span class="badge {{ $gradeBadge($e->ctcae_grade) }}">{{ $e->ctcae_grade ? "Grade {$e->ctcae_grade}" : 'غير مصنف' }}</span></td>
                                    <td class="mono">{{ $e->onset_date->format('Y-m-d') }}</td>
                                    <td>{{ $e->action_taken?->label() ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty-note">لا توجد أعراض جانبية مسجلة.</p>
                @endif
            </section>

            {{-- 7. Tumor Board Question & Decision --}}
            <section class="board-grid">
                <div class="board-box">
                    <div class="board-box-header">7. السؤال المطروح على لجنة الأورام (Tumor Board Question)</div>
                    <textarea rows="3" placeholder="اكتب السؤال أو القرار السريري المطلوب مناقشته في اللجنة..."></textarea>
                </div>
                <div class="board-box">
                    <div class="board-box-header">8. قرار وتوصيات اللجنة (Board Consensus / Plan)</div>
                    <textarea rows="4" placeholder="اكتب قرار اللجنة والتوصيات والخطوات القادمة..."></textarea>
                </div>
            </section>

            {{-- Signatures --}}
            <footer class="signatures">
                <div class="sig-item">
                    <div>طبيب الأورام المعالج</div>
                    <div class="sig-line">{{ $doctor?->name ? "د. {$doctor->name}" : 'التوقيع' }}</div>
                </div>
                <div class="sig-item">
                    <div>رئيس / مقرر لجنة الأورام</div>
                    <div class="sig-line">الاسم والتوقيع</div>
                </div>
                <div class="sig-item">
                    <div>تاريخ انعقاد اللجنة</div>
                    <div class="sig-line mono">{{ now()->format('Y-m-d') }}</div>
                </div>
            </footer>

            <div class="footer-disclaimer">
                مستند طبي سري أُعدّ لدعم مناقشة الحالة داخل لجنة الأورام — جميع القرارات السريرية تعتمد حصراً على تقييم وتوقيع الأطباء المختصين.
            </div>
        </div>
    </main>
</body>
</html>
