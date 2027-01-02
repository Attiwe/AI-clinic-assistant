<x-app-layout>
    <x-slot name="title">جاهزية الدورة — {{ $cycle->patient->name }}</x-slot>
    @php $profile = $cycle->patient->oncologyProfile; $plan = $cycle->treatmentPlan; @endphp
    <div class="space-y-5">
        <div class="card">
            <h2 class="text-2xl font-extrabold text-slate-900">{{ $cycle->patient->name }}</h2>
            <p class="text-base text-slate-600">{{ $plan->plan_name }} · دورة {{ $cycle->cycle_number }} · {{ $cycle->scheduled_date->format('Y-m-d') }}</p>
            <p class="text-sm text-slate-600 mt-1">ECOG: {{ $profile?->ecog_score ?? '—' }} · الوزن المرجعي: {{ $plan->reference_weight_kg ?? '—' }} كجم · BSA: {{ $plan->reference_bsa_m2 ?? '—' }} م²</p>
            <p class="mt-2 text-sm font-bold text-rose-700">الحساسية: {{ $profile?->allergies ?: 'غير مسجلة' }}</p>
            <p class="text-sm text-slate-700">الأمراض المزمنة: {{ $profile?->comorbidities ?: 'غير مسجلة' }}</p>
            @php $dose = app(\App\Services\Oncology\OncologyCumulativeDoseService::class)->doxorubicin($cycle->patient); @endphp
            @if($dose['relevant'])
                <p class="text-sm font-bold">Doxorubicin التراكمي: {{ $dose['total'] }} / {{ $dose['limit'] }} mg/m²{{ $dose['uncounted'] || $dose['prior'] === null ? ' (غير مكتمل)' : '' }}</p>
            @endif
            <a class="btn btn-secondary btn-sm mt-3" href="{{ route('oncology.patients.show', ['patient' => $cycle->patient, 'tab' => 'treatments']) }}">ملف المريض</a>
        </div>

        @if($errors->any())
            <div role="alert" class="card border-rose-300 text-rose-700 font-bold">{{ $errors->first() }}</div>
        @endif

        <div class="card {{ $concerns ? 'border-amber-300 bg-amber-50' : '' }}">
            <h3 class="text-lg font-extrabold mb-2">نقاط تحتاج قرارك ({{ count($concerns) }})</h3>
            @forelse($concerns as $concern)
                <p class="text-base">• {{ $concern }}</p>
            @empty
                <p class="text-sm text-slate-600">لم ترصد القواعد المسجلة ملاحظات. هذا لا يغني عن التقييم السريري.</p>
            @endforelse
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="card">
                <h3 class="text-lg font-extrabold mb-2">آخر التحاليل</h3>
                @forelse($labs as $lab)
                    <div class="flex justify-between gap-2 border-t border-slate-100 py-2 text-sm">
                        <span>{{ $lab->test_code }} · <span dir="ltr">{{ (float) $lab->value_numeric }} {{ $lab->unit }}</span></span>
                        <span class="badge {{ $lab->flag->badgeClasses() }}">{{ $lab->flag->label() }} · {{ $lab->test_date->format('Y-m-d') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">لا توجد تحاليل.</p>
                @endforelse
                <h3 class="text-lg font-extrabold mt-4 mb-2">أعراض جانبية نشطة</h3>
                @forelse($events as $event)
                    <p class="text-sm">• {{ $event->event_term }} (درجة {{ $event->ctcae_grade ?? '—' }})</p>
                @empty
                    <p class="text-sm text-slate-500">لا توجد.</p>
                @endforelse
            </div>

            @if(staff_can('oncology.manage'))
                <form method="POST" action="{{ route('oncology.treatments.cycles.update', $cycle) }}" class="card space-y-3" x-data="{ status: @js(old('status', $cycle->status->value)) }">
                    @csrf @method('PATCH')
                    <h3 class="text-lg font-extrabold">القرار وسجل الإعطاء</h3>
                    <label class="form-label">الحالة
                        <select name="status" x-model="status" class="form-input">
                            @foreach($statuses as $st)
                                <option value="{{ $st->value }}">{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div x-show="status === 'delayed'" class="space-y-2">
                        <label class="form-label">أيام التأجيل (تتحرك الدورات التالية معها)
                            <input type="number" min="0" max="365" name="delay_days" value="{{ old('delay_days', $cycle->delay_days) }}" class="form-input">
                        </label>
                        <label class="form-label">سبب التأجيل
                            <input name="delay_reason" value="{{ old('delay_reason', $cycle->delay_reason) }}" class="form-input">
                        </label>
                    </div>
                    <label class="form-label">ما تم إعطاؤه (سطر لكل دواء: الاسم | الجرعة الفعلية | الوحدة | نسبة التخفيض | السبب)
                        <textarea name="administered_text" rows="4" class="form-input" dir="ltr">{{ old('administered_text', collect($cycle->administered_drugs)->map(fn ($d) => implode(' | ', $d))->implode("\n")) }}</textarea>
                    </label>
                    @if($concerns)
                        <label class="form-label text-rose-700">سبب المتابعة رغم الملاحظات (مطلوب لتسجيلها مكتملة)
                            <input name="override_reason" value="{{ old('override_reason') }}" class="form-input">
                        </label>
                    @endif
                    @unless($cycle->appointment_id)
                        <label class="form-label">حجز موعد لهذه الدورة (الساعة، اختياري)
                            <input type="time" name="appointment_time" class="form-input" dir="ltr">
                        </label>
                    @endunless
                    <label class="form-label">ملاحظات
                        <textarea name="clinical_notes" rows="2" class="form-input">{{ old('clinical_notes', $cycle->clinical_notes) }}</textarea>
                    </label>
                    <button type="submit" class="btn btn-primary w-full justify-center">حفظ القرار</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
