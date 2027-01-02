<div class="space-y-6">
    <div class="card">
        <h3 class="font-black text-slate-800 mb-4">الملف السريري وتصنيف مرحلة السرطان</h3>

        <form method="POST" action="{{ route('oncology.patients.profile.upsert', $patient) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">نوع السرطان *</label>
                    <input type="text" name="cancer_type" class="form-input" required value="{{ old('cancer_type', $profile?->cancer_type) }}" placeholder="مثال: سرطان الثدي الغازي">
                </div>
                <div>
                    <label class="form-label">موقع الورم الأساسي *</label>
                    <input type="text" name="primary_site" class="form-input" required value="{{ old('primary_site', $profile?->primary_site) }}" placeholder="مثال: الثدي الأيمن">
                </div>
                <div>
                    <label class="form-label">رمز ICD-O (اختياري)</label>
                    <input type="text" name="icd_o_code" class="form-input font-mono" value="{{ old('icd_o_code', $profile?->icd_o_code) }}" placeholder="C50.9">
                </div>

                <div>
                    <label class="form-label">النوع النسيجي (Histological Type)</label>
                    <input type="text" name="histological_type" class="form-input" value="{{ old('histological_type', $profile?->histological_type) }}" placeholder="Invasive Ductal Carcinoma">
                </div>
                <div>
                    <label class="form-label">درجة الورم (Tumor Grade)</label>
                    <input type="text" name="tumor_grade" class="form-input" value="{{ old('tumor_grade', $profile?->tumor_grade) }}" placeholder="Grade 1 / 2 / 3">
                </div>
                <div>
                    <label class="form-label">الجانب (Laterality)</label>
                    <select name="laterality" class="form-input">
                        <option value="">غير محدد</option>
                        @foreach(['right' => 'أيمن', 'left' => 'أيسر', 'bilateral' => 'ثنائي الجانب', 'midline' => 'خط الوسط', 'na' => 'لا ينطبق'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('laterality', $profile?->laterality) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">نظام التصنيف *</label>
                    <input type="text" name="staging_system" class="form-input" required value="{{ old('staging_system', $profile?->staging_system ?? 'TNM') }}" placeholder="TNM / FIGO / Ann Arbor / Binet">
                </div>
                <div>
                    <label class="form-label">نوع التصنيف</label>
                    <select name="stage_type" class="form-input">
                        <option value="">غير محدد</option>
                        <option value="clinical" @selected(old('stage_type', $profile?->stage_type) === 'clinical')>سريري (cTNM)</option>
                        <option value="pathologic" @selected(old('stage_type', $profile?->stage_type) === 'pathologic')>نسيجي (pTNM)</option>
                        <option value="post_neoadjuvant" @selected(old('stage_type', $profile?->stage_type) === 'post_neoadjuvant')>بعد العلاج التحضيري (yTNM)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">المرجع (مثال: AJCC 8th)</label>
                    <input type="text" name="staging_reference" class="form-input" value="{{ old('staging_reference', $profile?->staging_reference) }}">
                </div>

                <div>
                    <label class="form-label">T (الورم الأولي)</label>
                    <input type="text" name="tnm_t" class="form-input font-mono" value="{{ old('tnm_t', $profile?->tnm_t) }}" placeholder="T2">
                </div>
                <div>
                    <label class="form-label">N (العقد اللمفاوية)</label>
                    <input type="text" name="tnm_n" class="form-input font-mono" value="{{ old('tnm_n', $profile?->tnm_n) }}" placeholder="N1">
                </div>
                <div>
                    <label class="form-label">M (النقائل البعيدة)</label>
                    <input type="text" name="tnm_m" class="form-input font-mono" value="{{ old('tnm_m', $profile?->tnm_m) }}" placeholder="M0">
                </div>

                <div>
                    <label class="form-label">المرحلة الإجمالية (Overall Stage)</label>
                    <input type="text" name="overall_stage" class="form-input font-mono" value="{{ old('overall_stage', $profile?->overall_stage) }}" placeholder="Stage IIB">
                </div>
                <div>
                    <label class="form-label">تاريخ التشخيص</label>
                    <input type="date" name="diagnosis_date" class="form-input" value="{{ old('diagnosis_date', $profile?->diagnosis_date?->format('Y-m-d')) }}">
                </div>
                <div>
                    <label class="form-label">تاريخ تحديد المرحلة</label>
                    <input type="date" name="staging_date" class="form-input" value="{{ old('staging_date', $profile?->staging_date?->format('Y-m-d')) }}">
                </div>

                <div>
                    <label class="form-label">حالة المرض *</label>
                    <select name="disease_status" class="form-input" required>
                        @foreach(['active' => 'نشط تحت العلاج', 'remission' => 'هدأة / تحسن كامل', 'progression' => 'تقدم المرض', 'recurrence' => 'انتكاسة', 'surveillance' => 'مراقبة ومتابعة', 'palliative' => 'رعاية تلطيفية'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('disease_status', $profile?->disease_status ?? 'active') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">النية العلاجية</label>
                    <select name="treatment_intent" class="form-input">
                        <option value="">غير محدد</option>
                        @foreach($treatmentIntents as $intent)
                            <option value="{{ $intent->value }}" @selected(old('treatment_intent', $profile?->treatment_intent?->value) === $intent->value)>{{ $intent->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">مقياس الأداء (ECOG 0–5)</label>
                    <input type="number" name="ecog_score" min="0" max="5" class="form-input" value="{{ old('ecog_score', $profile?->ecog_score) }}">
                </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <label class="inline-flex items-center gap-2 font-bold text-sm text-slate-800 cursor-pointer">
                    <input type="checkbox" name="has_metastasis" value="1" class="rounded border-slate-300 text-rose-600" @checked(old('has_metastasis', $profile?->has_metastasis))>
                    <span>توجد نقائل (Metastasis)</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">مواقع النقائل (مفصولة بفاصلة)</label>
                        <input type="text" name="metastasis_sites_text" class="form-input" value="{{ old('metastasis_sites_text', implode('، ', $profile?->metastasis_sites ?? [])) }}" placeholder="مثال: الكبد، العظام، الرئة">
                    </div>
                    <div>
                        <label class="form-label">ملاحظات النقائل</label>
                        <input type="text" name="metastasis_notes" class="form-input" value="{{ old('metastasis_notes', $profile?->metastasis_notes) }}">
                    </div>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <label class="form-label">الحساسية
                    <textarea name="allergies" rows="2" class="form-input">{{ old('allergies', $profile?->allergies) }}</textarea>
                </label>
                <label class="form-label">الأمراض المزمنة
                    <textarea name="comorbidities" rows="2" class="form-input">{{ old('comorbidities', $profile?->comorbidities) }}</textarea>
                </label>
            </div>

            <label class="form-label">تعرض سابق لـ Doxorubicin خارج هذا النظام (mg/m²، اكتب 0 لو لا يوجد)
                <input type="number" step="0.01" min="0" name="prior_doxorubicin_mg_m2" value="{{ old('prior_doxorubicin_mg_m2', $profile?->prior_doxorubicin_mg_m2) }}" class="form-input">
            </label>

            <div>
                <label class="form-label">التاريخ السريري وتفاصيل الحالة</label>
                <textarea name="clinical_history" rows="4" class="form-input" placeholder="الأعراض عند التشخيص، الجراحات السابقة، الاستجابة للعلاجات السابقة...">{{ old('clinical_history', $profile?->clinical_history) }}</textarea>
            </div>

            @if(staff_can('oncology.manage'))
                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">حفظ الملف الطبي للأورام</button>
                </div>
            @endif
        </form>
    </div>

    @if(! empty($profile?->staging_history))
        <div class="card">
            <h3 class="font-black text-slate-800 mb-3">السجل التاريخي لتغير مرحلة المرض</h3>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النظام</th>
                            <th>TNM</th>
                            <th>المرحلة</th>
                            <th>بواسطة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_reverse($profile->staging_history) as $entry)
                            <tr>
                                <td class="font-mono text-xs">{{ $entry['date'] ?? '—' }}</td>
                                <td>{{ $entry['staging_system'] ?? '—' }}</td>
                                <td class="font-mono">{{ $entry['tnm'] ?? '—' }}</td>
                                <td>{{ $entry['overall_stage'] ?? '—' }}</td>
                                <td>{{ $entry['recorded_by'] ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
