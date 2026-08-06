<x-app-layout>
    <x-slot name="title">سجل جلسات العلاج الطبيعي العام</x-slot>

    <x-slot name="header">سجل جلسات العلاج الطبيعي العام</x-slot>

    {{-- Page Header --}}
    <div class="mb-6 bg-white rounded-3xl border border-gray-100 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-3">
                    🏋️ جلسات العلاج الطبيعي
                </h2>
                <p class="text-gray-500 mt-1 text-xs sm:text-sm">
                    تصفح وإدارة كافة جلسات العلاج الطبيعي والمتابعات الحركية لجميع المرضى في مكان واحد.
                </p>
            </div>
        </div>
    </div>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-8">
        
        {{-- Stats Cards --}}
        @php
            $totalCount = \App\Models\PhysioSession::where('doctor_id', auth()->id())->where('branch_id', current_branch_id())->count();
            $avgPain = \App\Models\PhysioSession::where('doctor_id', auth()->id())->where('branch_id', current_branch_id())->whereNotNull('pain_scale')->avg('pain_scale');
            $distinctPatients = \App\Models\PhysioSession::where('doctor_id', auth()->id())->where('branch_id', current_branch_id())->distinct('patient_id')->count('patient_id');
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner shrink-0">🏋️</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الجلسات العلاجية</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-inner shrink-0">📈</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">متوسط شدة الألم المسجل</p>
                    <p class="text-2xl font-bold text-rose-605 mt-1">{{ $avgPain !== null ? number_format($avgPain, 1) . ' / 10' : '—' }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner shrink-0">👥</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">المرضى النشطون علاجياً</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $distinctPatients }} مرضى</p>
                </div>
            </div>
        </div>

        {{-- Core Controller Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            
            {{-- Header, Search panel --}}
            <div class="p-6 md:p-8 border-b border-gray-100/60 bg-gray-50/20">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-6">
                    
                    {{-- Search Input --}}
                    <div class="flex flex-col md:flex-row gap-4 items-stretch md:items-center flex-1">
                        <form action="{{ route('physio.sessions.global-index') }}" method="GET" class="w-full md:w-96 relative">
                            <input type="text" name="search" value="{{ $searchTerm }}" 
                                placeholder="ابحث باسم المريض، رقم الهاتف، أو ملاحظات الجلسة..." 
                                class="w-full pl-4 pr-11 py-3.5 text-sm rounded-2xl border border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white" autocomplete="off">
                            <span class="absolute right-4 top-4 text-gray-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                        </form>
                    </div>

                  
                </div>
            </div>

            {{-- Table --}}
            <div class="p-6 md:p-8">
                <div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                                <th class="px-6 py-4 text-center w-12">#</th>
                                <th class="px-6 py-4">المريض</th>
                                <th class="px-6 py-4">رقم الجلسة</th>
                                <th class="px-6 py-4">تاريخ الجلسة</th>
                                <th class="px-6 py-4">تقييم الألم (VAS)</th>
                                <th class="px-6 py-4">التكنيكات المتبعة</th>
                                <th class="px-6 py-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($sessions as $session)
                                @php
                                    $painColors = [
                                        'text' => $session->pain_scale <= 3 ? 'text-emerald-700' : ($session->pain_scale <= 6 ? 'text-amber-700' : 'text-rose-700'),
                                        'bg'   => $session->pain_scale <= 3 ? 'bg-emerald-50 border-emerald-100/70' : ($session->pain_scale <= 6 ? 'bg-amber-50 border-amber-100/70' : 'bg-rose-50 border-rose-100/70'),
                                    ];
                                @endphp
                                <tr class="hover:bg-indigo-50/5 transition-all duration-200 group">
                                    {{-- # --}}
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-gray-400 group-hover:bg-indigo-100 group-hover:text-indigo-600 font-bold text-xs transition-colors duration-200">
                                            {{ $loop->iteration + ($sessions->currentPage() - 1) * $sessions->perPage() }}
                                        </span>
                                    </td>
                                    
                                    {{-- Patient --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm border border-white/50 shadow-inner shrink-0 transition-transform group-hover:scale-105">
                                                {{ mb_substr($session->patient?->name ?? '?', 0, 1) }}
                                            </div>
                                            <div class="flex flex-col">
                                                @if($session->patient)
                                                    <a href="{{ route('patients.show', $session->patient) }}" class="font-bold text-gray-900 hover:text-indigo-600 transition-colors">
                                                        {{ $session->patient->name }}
                                                    </a>
                                                    <span class="text-xs text-gray-400 mt-0.5" dir="ltr">
                                                        {{ $session->patient->phone }}
                                                    </span>
                                                @else
                                                    <span class="font-bold text-gray-400">مريض محذوف</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Session Number --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-bold">
                                        جلسة #{{ $session->session_number }}
                                    </td>

                                    {{-- Session Date --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $session->session_date->format('Y-m-d') }}
                                    </td>

                                    {{-- Pain Scale --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($session->pain_scale !== null)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $painColors['bg'] }} {{ $painColors['text'] }} shadow-2xs">
                                                {{ $session->pain_scale }} / 10
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs italic">غير مسجل</span>
                                        @endif
                                    </td>

                                    {{-- Techniques --}}
                                    <td class="px-6 py-4 max-w-xs truncate">
                                        @if($session->techniques_used && count($session->techniques_used) > 0)
                                            <div class="flex gap-1 overflow-hidden">
                                                @foreach(array_slice($session->techniques_used, 0, 2) as $tech)
                                                    <span class="text-[10px] bg-slate-50 text-slate-600 border border-slate-200 px-2 py-0.5 rounded-full font-semibold">
                                                        {{ $tech }}
                                                    </span>
                                                @endforeach
                                                @if(count($session->techniques_used) > 2)
                                                    <span class="text-[10px] text-gray-400 font-bold self-center">
                                                        +{{ count($session->techniques_used) - 2 }} أخرى
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-xs italic">—</span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- View --}}
                                            <a href="{{ route('physio.sessions.show', [$session->patient, $session]) }}"
                                               class="p-2 rounded-xl bg-blue-50/50 hover:bg-blue-100 border border-blue-100/50 text-blue-600 transition-colors shadow-xs cursor-pointer"
                                               title="عرض تقرير الجلسة">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('physio.sessions.edit', [$session->patient, $session]) }}"
                                               class="p-2 rounded-xl bg-amber-50/50 hover:bg-amber-100 border border-amber-100/50 text-amber-600 transition-colors shadow-xs cursor-pointer"
                                               title="تعديل بيانات الجلسة">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('physio.sessions.destroy', [$session->patient, $session]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        onclick="openDeleteModal(this.closest('form'), 'حذف جلسة العلاج الطبيعي', 'هل أنت متأكد من حذف الجلسة رقم {{ $session->session_number }} للمريض «{{ $session->patient->name }}»؟ سيتم مسح كافة السجلات التابعة لها نهائياً.')"
                                                        class="p-2 rounded-xl bg-rose-50/50 hover:bg-rose-100 border border-rose-100/50 text-rose-600 transition-colors shadow-xs cursor-pointer"
                                                        title="حذف الجلسة">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center text-gray-400 text-sm">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 text-2xl shadow-inner shrink-0">
                                                🏋️
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700 text-base">لا توجد جلسات علاج طبيعي مسجلة بعد</p>
                                                <p class="text-xs text-gray-400 mt-1">ابدأ بتسجيل جلسة جديدة لأحد المرضى لمشاهدتها هنا</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($sessions->hasPages())
                    <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-xs font-semibold text-gray-500">
                            عرض <span class="text-indigo-600">{{ $sessions->firstItem() }}</span> إلى <span class="text-indigo-600">{{ $sessions->lastItem() }}</span> من أصل <span class="text-indigo-600">{{ $sessions->total() }}</span> جلسة
                        </div>
                        <nav class="flex items-center gap-1.5 pagination" role="navigation" aria-label="Pagination Navigation">
                            @if ($sessions->onFirstPage())
                                <span class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </span>
                            @else
                                <a href="{{ $sessions->appends(['search' => $searchTerm])->previousPageUrl() }}" class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-indigo-500 hover:text-indigo-600 flex items-center justify-center transition-all duration-200 text-xs shadow-xs hover:shadow">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            @endif

                            @foreach ($sessions->appends(['search' => $searchTerm])->getUrlRange(1, $sessions->lastPage()) as $page => $url)
                                @if ($page == $sessions->currentPage())
                                    <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-indigo-500/20 border border-indigo-600">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-indigo-500 hover:text-indigo-600 flex items-center justify-center transition-all duration-200 text-xs shadow-xs hover:shadow">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            @if ($sessions->hasMorePages())
                                <a href="{{ $sessions->appends(['search' => $searchTerm])->nextPageUrl() }}" class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-indigo-500 hover:text-indigo-600 flex items-center justify-center transition-all duration-200 text-xs shadow-xs hover:shadow">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                </a>
                            @else
                                <span class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                </span>
                            @endif
                        </nav>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
