@php
    $statusBadgeClass = fn (?string $status): string => match ($status) {
        'active' => 'bg-blue-50 text-blue-700 border-blue-100',
        'remission' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'progression' => 'bg-rose-50 text-rose-700 border-rose-100',
        'recurrence' => 'bg-orange-50 text-orange-700 border-orange-100',
        'surveillance' => 'bg-cyan-50 text-cyan-700 border-cyan-100',
        'palliative' => 'bg-slate-50 text-slate-600 border-slate-100',
        default => 'bg-slate-50 text-slate-500 border-slate-100',
    };
@endphp

<div class="overflow-x-auto relative min-h-[360px]">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                <th class="px-5 py-4 text-center w-12">#</th>
                <th class="px-5 py-4">المريض</th>
                <th class="px-5 py-4">التشخيص والمرحلة</th>
                <th class="px-5 py-4">حالة الملف</th>
                <th class="px-5 py-4">الخطة والدورات</th>
                <th class="px-5 py-4">التنبيهات والمتابعة</th>
                <th class="px-5 py-4">آخر تقييم تصوير</th>
                <th class="px-5 py-4 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($patients as $patient)
                @php
                    $profile = $patient->oncologyProfile;
                    $activePlan = $patient->oncologyTreatmentPlans->firstWhere('status', 'active')
                        ?? $patient->oncologyTreatmentPlans->first();
                    $cycles = $activePlan?->cycles ?? collect();
                    $completedCycles = $cycles->where('status', \App\Enums\Oncology\CycleStatus::Completed)->count();
                    $totalCycles = $activePlan?->total_cycles ?: $cycles->count();
                    $progressPct = $totalCycles > 0 ? min(100, (int) round(($completedCycles / $totalCycles) * 100)) : 0;

                    $delayedCycle = $cycles->firstWhere('status', \App\Enums\Oncology\CycleStatus::Delayed);
                    $nextCycle = $delayedCycle
                        ?? $cycles->first(fn ($c) => in_array($c->status, [\App\Enums\Oncology\CycleStatus::InProgress, \App\Enums\Oncology\CycleStatus::Scheduled], true));

                    $patientLabs = $patient->oncologyLabResults;
                    $topLab = $patientLabs->first();
                    $patientSymptoms = $symptomsByPatient->get($patient->id, collect());
                    $topSymptom = $patientSymptoms->first();
                    $hasUrgentSymptom = $patientSymptoms->contains('is_urgent', true);

                    $patientEvents = $patient->oncologyAdverseEvents;
                    $topEvent = $patientEvents->first();
                    $hasSevereEvent = $patientEvents->contains(fn ($ae) => ($ae->ctcae_grade ?? 0) >= 3);

                    $latestImaging = $patient->oncologyImagingAssessments->first();

                    $hasAttention = $hasUrgentSymptom
                        || $patientLabs->isNotEmpty()
                        || $delayedCycle !== null
                        || $hasSevereEvent
                        || $patientSymptoms->isNotEmpty();

                    $rowClasses = match (true) {
                        $hasUrgentSymptom || ($topLab && $topLab->flag->isCritical()) => 'bg-rose-50/25 hover:bg-rose-50/40 border-r-4 border-r-rose-500',
                        $hasAttention => 'bg-amber-50/15 hover:bg-amber-50/30 border-r-4 border-r-amber-400',
                        default => 'hover:bg-blue-50/15 border-r-4 border-r-transparent',
                    };

                    $avatarBg = match (strlen($patient->name) % 4) {
                        0 => 'bg-blue-50 text-blue-600',
                        1 => 'bg-emerald-50 text-emerald-600',
                        2 => 'bg-indigo-50 text-indigo-600',
                        default => 'bg-slate-100 text-slate-600',
                    };

                    $stageLabel = $profile ? trim(($profile->overall_stage ?? '').' '.($profile->tnm_summary ?? '')) : '';
                    $rowNumber = ($patients->firstItem() ?? 1) + $loop->index;
                @endphp

                <tr class="transition-all duration-200 group {{ $rowClasses }}">
                    {{-- Row Number --}}
                    <td class="px-5 py-4 text-center whitespace-nowrap">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-100 text-gray-500 group-hover:bg-blue-100 group-hover:text-blue-600 font-bold text-xs tabular-nums transition-colors duration-200">
                            {{ $rowNumber }}
                        </span>
                    </td>

                    {{-- Patient & Contact --}}
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full {{ $avatarBg }} flex items-center justify-center font-bold text-sm border border-white/50 shadow-inner shrink-0 transition-transform group-hover:scale-105">
                                {{ mb_substr($patient->name, 0, 1) }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('oncology.patients.show', $patient) }}"
                                        class="font-bold text-gray-900 hover:text-blue-600 transition-colors truncate max-w-[200px]">
                                        {{ $patient->name }}
                                    </a>
                                    @if($hasUrgentSymptom)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200">طارئ</span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5 flex items-center gap-1.5">
                                    <span class="font-mono" dir="ltr">{{ $patient->phone }}</span>
                                    @if($patient->computed_age)
                                        <span>• {{ $patient->computed_age }} سنة</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Diagnosis & Stage --}}
                    <td class="px-5 py-4 whitespace-nowrap text-sm">
                        @if($profile)
                            <div class="flex flex-col gap-1">
                                <span class="font-bold text-gray-800 truncate max-w-[200px]" title="{{ $profile->cancer_type }}">{{ $profile->cancer_type }}</span>
                                <div class="flex items-center gap-1.5">
                                    @if($stageLabel !== '')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold font-mono bg-blue-50 text-blue-700 border border-blue-100 truncate max-w-[150px]" title="{{ $stageLabel }}">
                                            {{ $stageLabel }}
                                        </span>
                                    @endif
                                    @if($profile->has_metastasis)
                                        <span class="text-[10px] font-bold text-rose-600">نقائل</span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-xs text-gray-400 italic">لم يُسجّل ملف أورام</span>
                        @endif
                    </td>

                    {{-- File Status Badge --}}
                    <td class="px-5 py-4 whitespace-nowrap">
                        @if($profile)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusBadgeClass($profile->disease_status) }} shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                                {{ $profile->disease_status_label }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border border-gray-200 bg-gray-50 text-gray-500">
                                بدون ملف
                            </span>
                        @endif
                    </td>

                    {{-- Treatment Plan & Cycles --}}
                    <td class="px-5 py-4 whitespace-nowrap">
                        @if($activePlan)
                            <div class="flex flex-col gap-1 min-w-[170px]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-gray-800 truncate max-w-[150px]" title="{{ $activePlan->plan_name }}">{{ $activePlan->plan_name }}</span>
                                    @if($totalCycles > 0)
                                        <span class="font-mono text-[11px] font-bold text-gray-600 tabular-nums">{{ $completedCycles }}/{{ $totalCycles }}</span>
                                    @endif
                                </div>
                                @if($totalCycles > 0)
                                    <div class="h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-blue-600" style="width: {{ $progressPct }}%"></div>
                                    </div>
                                @endif
                                @if($nextCycle)
                                    <div class="flex items-center gap-1.5 text-[11px]">
                                        <span class="badge border text-[10px] py-0 px-1.5 {{ $nextCycle->status->badgeClasses() }}">{{ $nextCycle->status->label() }}</span>
                                        <span class="font-mono text-gray-400">{{ $nextCycle->scheduled_date->format('Y-m-d') }}</span>
                                        <a href="{{ route('oncology.treatments.cycles.readiness', $nextCycle) }}" class="font-bold text-blue-600 hover:underline">جاهزية</a>
                                    </div>
                                    @if($nextCycle->delay_reason)
                                        <span class="text-[10px] font-semibold text-amber-700 truncate max-w-[190px]" title="{{ $nextCycle->delay_reason }}">{{ $nextCycle->delay_reason }}</span>
                                    @endif
                                @endif
                            </div>
                        @else
                            <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>

                    {{-- Clinical Alerts (Labs, Symptoms, CTCAE) --}}
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex flex-col gap-1 items-start">
                            @if($topLab)
                                <a href="{{ route('oncology.patients.show', ['patient' => $patient, 'tab' => 'labs']) }}"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-xl text-[11px] font-bold border {{ $topLab->flag->badgeClasses() }}">
                                    <span>{{ $topLab->test_name }}:</span>
                                    <span class="font-mono" dir="ltr">{{ (float) $topLab->value_numeric }}</span>
                                    @if($patientLabs->count() > 1)
                                        <span class="opacity-75">+{{ $patientLabs->count() - 1 }}</span>
                                    @endif
                                </a>
                            @endif

                            @if($topSymptom)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-xl text-[11px] font-bold border {{ $topSymptom->is_urgent ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-blue-50 text-blue-700 border-blue-200' }} max-w-[200px] truncate"
                                    title="{{ $topSymptom->summary() }}">
                                    {{ $topSymptom->is_urgent ? 'أعراض طارئة:' : 'أعراض:' }} {{ $topSymptom->summary() }}
                                </span>
                            @endif

                            @if($topEvent)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-xl text-[10px] font-bold border {{ $topEvent->grade_badge_classes }}">
                                    <span>{{ $topEvent->event_term }}</span>
                                    @if($topEvent->ctcae_grade)
                                        <span class="font-mono">G{{ $topEvent->ctcae_grade }}</span>
                                    @endif
                                </span>
                            @endif

                            @if(! $topLab && ! $topSymptom && ! $topEvent)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10px] font-bold border border-gray-100 bg-gray-50/70 text-gray-400">
                                    لا توجد تنبيهات
                                </span>
                            @endif
                        </div>
                    </td>

                    {{-- Latest Imaging Assessment --}}
                    <td class="px-5 py-4 whitespace-nowrap">
                        @if($latestImaging)
                            <div class="flex flex-col gap-1 items-start">
                                <div class="flex items-center gap-1">
                                    @if($latestImaging->recist_category)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $latestImaging->recist_category->badgeClasses() }}">
                                            RECIST {{ $latestImaging->recist_category->value }}
                                        </span>
                                    @endif
                                    @if($latestImaging->deauville_score !== null)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                            Deauville {{ $latestImaging->deauville_score }}/5
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[10px] font-mono text-gray-400">{{ $latestImaging->assessed_at->format('Y-m-d') }}</span>
                            </div>
                        @else
                            <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>

                    {{-- Native Dropdown Actions Menu --}}
                    <td class="px-5 py-4 whitespace-nowrap text-sm text-center" x-data="{ open: false }" :class="open ? 'relative z-30' : 'relative'">
                        <div class="relative inline-block text-right">
                            <button type="button"
                                @click="open = !open"
                                @click.away="open = false"
                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200/90 text-xs font-bold text-gray-700 shadow-sm hover:shadow transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500/20 active:scale-95"
                                :class="open ? 'bg-gray-50 ring-2 ring-blue-500/20 border-blue-200' : ''">
                                <span>الإجراءات</span>
                                <svg class="w-3.5 h-3.5 text-gray-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open"
                                x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute left-0 {{ $loop->remaining < 2 && $patients->count() > 2 ? 'bottom-full mb-1.5' : 'top-full mt-1.5' }} w-52 bg-white rounded-2xl shadow-xl border border-gray-100 p-1.5 z-50 text-right space-y-0.5 divide-y divide-gray-50"
                                style="display: none;">
                                <div class="space-y-0.5">
                                    <a href="{{ route('oncology.patients.show', $patient) }}"
                                        class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-blue-600 hover:bg-blue-50/70 rounded-xl transition-colors">
                                        <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </span>
                                        <span>{{ $profile ? 'فتح ملف الأورام' : 'إنشاء ملف أورام' }}</span>
                                    </a>

                                    @if($profile)
                                        <a href="{{ route('oncology.patients.show', ['patient' => $patient, 'tab' => 'labs']) }}"
                                            class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-blue-600 hover:bg-blue-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                                </svg>
                                            </span>
                                            <span>التحاليل المخبرية</span>
                                        </a>

                                        <a href="{{ route('oncology.patients.show', ['patient' => $patient, 'tab' => 'treatments']) }}"
                                            class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-blue-600 hover:bg-blue-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </span>
                                            <span>الخطط والدورات</span>
                                        </a>

                                        <a href="{{ route('oncology.patients.report', $patient) }}"
                                            class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-blue-600 hover:bg-blue-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </span>
                                            <span>تقرير لجنة الأورام</span>
                                        </a>
                                    @endif
                                </div>

                                @if(($topLab || $topSymptom) && staff_can('oncology.manage'))
                                    <div class="pt-1 mt-1 space-y-0.5">
                                        @if($topLab)
                                            <form method="POST" action="{{ route('oncology.labs.review', $topLab) }}" data-onc-action>
                                                @csrf
                                                <button type="submit" @click="open = false" class="flex items-center gap-2 w-full px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50 rounded-xl transition-colors cursor-pointer text-right">
                                                    <span>✓ تمت مراجعة التحليل</span>
                                                </button>
                                            </form>
                                        @endif
                                        @if($topSymptom)
                                            <form method="POST" action="{{ route('oncology.symptoms.review', $topSymptom) }}" data-onc-action>
                                                @csrf
                                                <button type="submit" @click="open = false" class="flex items-center gap-2 w-full px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50 rounded-xl transition-colors cursor-pointer text-right">
                                                    <span>✓ تمت مراجعة الأعراض</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-400 text-sm">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner text-blue-500">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد نتائج مطابقة</p>
                                <p class="text-xs text-gray-400 mt-1">يرجى تغيير فلاتر البحث للحصول على نتائج أفضل</p>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Native System Pagination --}}
@if($patients->hasPages())
    <div class="p-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs font-semibold text-gray-500">
            عرض <span class="text-blue-600">{{ $patients->firstItem() }}</span> إلى <span class="text-blue-600">{{ $patients->lastItem() }}</span> من أصل <span class="text-blue-600">{{ $patients->total() }}</span> مريض
        </div>

        <nav class="flex items-center gap-1.5 pagination" role="navigation" aria-label="Pagination Navigation">
            @if ($patients->onFirstPage())
                <span class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            @else
                <a href="{{ $patients->previousPageUrl() }}" data-onc-nav
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @endif

            @foreach ($patients->getUrlRange(1, $patients->lastPage()) as $page => $url)
                @if ($page == $patients->currentPage())
                    <span class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-blue-500/20 border border-blue-600">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" data-onc-nav
                        class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($patients->hasMorePages())
                <a href="{{ $patients->nextPageUrl() }}" data-onc-nav
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @else
                <span class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            @endif
        </nav>
    </div>
@endif
