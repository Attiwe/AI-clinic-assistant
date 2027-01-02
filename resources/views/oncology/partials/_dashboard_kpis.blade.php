<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <a href="{{ route('oncology.dashboard', ['status' => 'with_profile']) }}"
        data-onc-nav
        class="bg-white rounded-3xl p-5 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-inner shrink-0">
            {!! \App\Enums\SpecialtyType::Oncology->icon('w-6 h-6') !!}
        </div>
        <div class="min-w-0">
            <p class="text-xs font-semibold text-gray-400">ملفات الأورام</p>
            <p class="text-2xl font-bold text-gray-800 mt-0.5 tabular-nums">{{ $stats['oncology_patients_count'] }}</p>
        </div>
    </a>

    <a href="{{ route('oncology.dashboard', ['status' => 'needs_attention']) }}"
        data-onc-nav
        class="bg-white rounded-3xl p-5 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shadow-inner shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-semibold text-gray-400">يحتاجون مراجعة</p>
            <p class="text-2xl font-bold text-gray-800 mt-0.5 tabular-nums flex items-baseline gap-1.5">
                <span>{{ $directoryCounts['needs_attention'] ?? 0 }}</span>
                @if($stats['urgent_symptom_reports_count'] > 0)
                    <span class="text-xs font-bold text-rose-600">({{ $stats['urgent_symptom_reports_count'] }} طارئ)</span>
                @endif
            </p>
        </div>
    </a>

    <a href="{{ route('oncology.dashboard', ['status' => 'active']) }}"
        data-onc-nav
        class="bg-white rounded-3xl p-5 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-inner shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-semibold text-gray-400">خطط علاجية نشطة</p>
            <p class="text-2xl font-bold text-gray-800 mt-0.5 tabular-nums">{{ $stats['active_treatment_plans'] }}</p>
        </div>
    </a>

    <div class="bg-white rounded-3xl p-5 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-inner shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-semibold text-gray-400">دورات مؤجلة</p>
            <p class="text-2xl font-bold text-gray-800 mt-0.5 tabular-nums">{{ $stats['delayed_cycles_count'] }}</p>
        </div>
    </div>
</div>
