<x-app-layout>
    <x-slot name="title">المتابعات</x-slot>
    <x-slot name="header">المتابعات عبر واتساب</x-slot>

    <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8 animate-fadeIn">

        {{-- Premium Welcome Banner --}}
        <div
            class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl sm:rounded-[2rem] p-5 sm:p-7 md:p-8 shadow-md relative overflow-hidden">
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_30%_50%,rgba(255,255,255,0.08),transparent)] pointer-events-none">
            </div>
            <div
                class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 sm:gap-6">
                <div class="space-y-1.5 sm:space-y-2">
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight">سجل المتابعات 💬</h2>
                    <p class="text-blue-100 text-xs sm:text-sm max-w-xl leading-relaxed">متابعة التوصيات الطبية لمرضاك
                        بشكل تلقائي وتفاعلي عبر الذكاء الاصطناعي لضمان تحسنهم المستمر دون عناء.</p>
                </div>
                <div class="flex gap-3 shrink-0 w-full sm:w-auto">
                    <span
                        class="w-full sm:w-auto justify-center sm:justify-start inline-flex items-center px-3.5 sm:px-4 py-2 rounded-xl sm:rounded-2xl bg-white/10 backdrop-blur-md text-white border border-white/20 text-xs font-bold gap-2 shadow-inner">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                        <span>مستشار الذكاء الاصطناعي نشط</span>
                    </span>
                </div>
            </div>
        </div>

        {{-- Notification sound (hidden, played by JS) --}}
        <audio id="reviewAlertAudio" preload="auto"
            src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACAgICAgICAgICAgICAf3+AgYGBgYGBgYGBgYGAfn19fX5/gIGCg4SEhISEg4KBf359fHt7fH1+gIGDhIWGh4eHhoWEgoB+fHt6ent8foGDhYeIiYmJiIeFg4F+fHp5eXp7fX+Ch4uOkJKSkpKQjoqGgn56d3Z3eHt/g4iNk5eam5uamJWRjIaAe3d1dHV4fIGIjpWboaSlpaShnpiRiYJ7dnFvcHR6gYmSm6SrsLKysa6ooZiOhXtza2lqbnZ/iZSfqrO6vr6+u7WtpJmNgndtZWNlanuFkZ6qtr/Gy8vKxb2zqJyPgnZrYV5fZG96hp2wvsjR19jX0sq+sqSVhndtYVtZXmp4hpaltb/K1tzc2dPLwLKkk4F0Z1xTUVVfb4GTqLrI09zi4t7Wy7ytoZCAdWlcUk5SXG5/k6e7yNTe5eXh2tHDs6OTgndqX1NPUV1vgJWrvMrV3+bm4tvUxrWlk4N3al1TT1FdcICVq7zK1d/m5+Lb08W0pJKBd2peU09SXXCAlavAzNjg5ubi29PDtaSRgHVqXlNPUl1wgpesv8zX4OXl4drSxLOkkYF1al5UT1JdcIGVq7/M2ODl5eHa0sS0pJKCd2pfVE9SXXCAlavAzNjg5eXh2tLEtKSSgndrX1RPUl1wgJWrwMzY4OXl4drSxLSkkYF1al5UT1JdcIGVq7/M2ODl5eHa0sS0pJKCd2peVE9SXXCAlau/zNjg5eXh2tLEtKSSgndqXlRPUl1w"
            style="display:none;"></audio>

        {{-- Accordion Control Toolbar --}}
        <div
            class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 bg-white/80 backdrop-blur-sm px-4 sm:px-6 py-3.5 sm:py-4 rounded-2xl border border-gray-100 shadow-3xs">
            <div class="flex items-center gap-2 text-xs font-bold text-gray-700 flex-wrap">
                <span class="text-base">📑</span>
                <span>أقسام وجداول المتابعات</span>
                <span class="text-gray-400 font-normal text-[11px]">(جميع الجداول مطوية افتراضياً لتسهيل التصفح)</span>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('toggle-all-followup-accordions', { detail: { open: true } }))"
                    class="flex-1 sm:flex-initial text-center justify-center px-3.5 sm:px-4 py-2 rounded-xl bg-gray-50 hover:bg-blue-50 text-gray-700 hover:text-blue-700 text-xs font-extrabold border border-gray-200/80 transition-all cursor-pointer shadow-3xs">
                    📂 فتح جميع الجداول
                </button>
                <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('toggle-all-followup-accordions', { detail: { open: false } }))"
                    class="flex-1 sm:flex-initial text-center justify-center px-3.5 sm:px-4 py-2 rounded-xl bg-gray-50 hover:bg-gray-150 text-gray-700 text-xs font-extrabold border border-gray-200/80 transition-all cursor-pointer shadow-3xs">
                    📁 طي جميع الجداول
                </button>
            </div>
        </div>

        <!-- Needs Review Section -->
        <div id="needsReviewSection"
            class="bg-white rounded-2xl sm:rounded-[2rem] border border-rose-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 animate-fadeIn"
            x-data="{ isOpen: {{ !empty($needsReviewSearch) ? 'true' : 'false' }} }"
            @toggle-all-followup-accordions.window="isOpen = $event.detail.open">
            <div class="p-4 sm:p-6 bg-gradient-to-r from-rose-500/10 to-orange-500/5 border-b border-rose-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 cursor-pointer select-none hover:bg-rose-50/20 transition-colors"
                @click="isOpen = !isOpen">
                <div class="flex items-center justify-between sm:justify-start gap-3 w-full sm:w-auto">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <span
                            class="flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-rose-500 text-white text-sm sm:text-base shadow-md shrink-0">🔔</span>
                        <h3 class="font-extrabold text-rose-950 flex items-center gap-2 text-xs sm:text-sm truncate">
                            <span id="needsReviewTitle">ردود عاجلة تحتاج مراجعتك</span>
                        </h3>
                        <span
                            class="bg-rose-100 text-rose-700 px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-bold border border-rose-200 shadow-3xs shrink-0">
                            {{ $unreadCount }}
                        </span>
                    </div>
                    <!-- Mobile Toggle Indicator -->
                    <div class="flex sm:hidden items-center gap-1.5 shrink-0 text-xs text-rose-600 font-bold">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-4 h-4 text-rose-500 transform transition-transform duration-200"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <div class="relative w-full sm:w-64" @click.stop>
                        <input type="text" name="needs_review_search" value="{{ $needsReviewSearch ?? '' }}"
                            placeholder="بحث بالاسم أو الهاتف..." data-section="needsReviewSection"
                            class="section-search-input w-full pr-9 pl-3 py-2 rounded-xl border border-rose-200/80 bg-white text-xs focus:ring-2 focus:ring-rose-400 outline-none transition-all">
                        <span
                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-rose-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                    <!-- Desktop Toggle Indicator -->
                    <div class="hidden sm:flex items-center gap-1.5 shrink-0 text-xs text-rose-600 font-bold">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-5 h-5 text-rose-500 transform transition-transform duration-200 shrink-0"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>
            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-1"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-1">
                <div id="needsReviewBody" class="divide-y divide-rose-50/60">
                    @forelse($needsReview as $followup)
                        <div
                            class="p-4 sm:p-6 transition-colors duration-200 flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6 {{ $followup->doctor_reviewed_at ? 'bg-slate-50/50 opacity-75 hover:bg-slate-50' : 'hover:bg-rose-50/10' }}">
                            <div class="space-y-2.5 flex-1 min-w-0">
                                <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                                    @if($followup->patient)
                                        <a href="{{ route('patients.show', $followup->patient) }}"
                                            class="font-extrabold text-gray-900 hover:text-blue-600 transition-colors text-xs sm:text-sm">
                                            {{ $followup->patient->name }}
                                        </a>
                                    @else
                                        <span class="font-extrabold text-gray-400 text-xs sm:text-sm">مريض محذوف</span>
                                    @endif
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-2xs font-semibold bg-rose-150 text-rose-700 border border-rose-200/30">
                                        {{ $followup->reply_received_at?->diffForHumans() }}
                                    </span>
                                    @if($followup->aiConversations->where('escalated_to_human', true)->isNotEmpty())
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] sm:text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 shadow-3xs">
                                            ⚠️ تم تحويل استفسارك للدكتور — سيتواصل معاك قريب
                                        </span>
                                    @endif
                                </div>
                                <p
                                    class="text-xs text-rose-900 bg-rose-50/40 p-3 sm:p-4 rounded-2xl border border-rose-100/40 leading-relaxed font-medium break-words">
                                    "{{ $followup->patient_reply }}"</p>
                            </div>
                            <div
                                class="flex items-center gap-2 shrink-0 flex-wrap sm:flex-nowrap w-full md:w-auto justify-end">
                                <a href="{{ route('follow-ups.show', $followup) }}"
                                    class="flex-1 sm:flex-initial text-center inline-flex items-center justify-center px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer">
                                    مراجعة والرد 💬
                                </a>
                                @if(!$followup->doctor_reviewed_at)
                                    <form action="{{ route('follow-ups.review', $followup) }}" method="POST"
                                        class="flex-1 sm:flex-initial inline-flex">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-center px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl bg-gray-50 hover:bg-gray-150 text-gray-700 border border-gray-200/85 font-extrabold text-xs shadow-sm hover:shadow transition-all duration-200 cursor-pointer">
                                            تعليم كمقروء
                                        </button>
                                    </form>
                                @else
                                    <span
                                        class="flex-1 sm:flex-initial text-center inline-flex items-center justify-center gap-1.5 px-4 py-2 sm:py-2.5 rounded-xl text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-3xs">
                                        ✅ تمت المراجعة
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-6 sm:p-8 text-center text-gray-400 text-sm bg-rose-50/5">
                            <div class="flex flex-col items-center justify-center gap-3 animate-fadeIn">
                                <div
                                    class="w-14 h-14 sm:w-16 sm:h-16 rounded-3xl bg-rose-500/10 flex items-center justify-center border border-rose-200/20 text-rose-500 shadow-inner text-lg sm:text-xl">
                                    🔔
                                </div>
                                <div>
                                    <p class="font-bold text-gray-700 text-sm sm:text-base">لا توجد ردود تحتاج مراجعتك</p>
                                    <p class="text-xs text-gray-400 mt-1">عندما يقوم المريض بالرد أو تصعيد استفساره، ستظهر
                                        الحالات هنا فوراً.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
                <x-pagination :paginator="$needsReview" label="رد يحتاج مراجعة" />
            </div>
        </div>

        <!-- Pending Follow-ups -->
        <div id="pendingSection"
            class="bg-white rounded-2xl sm:rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden"
            x-data="{ isOpen: {{ !empty($pendingSearch) ? 'true' : 'false' }} }"
            @toggle-all-followup-accordions.window="isOpen = $event.detail.open">
            <div class="p-4 sm:p-6 border-b border-gray-100/60 bg-gray-50/30 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 cursor-pointer select-none hover:bg-gray-50/60 transition-colors"
                @click="isOpen = !isOpen">
                <div class="flex items-center justify-between sm:justify-start gap-3 w-full sm:w-auto">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <span
                            class="flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-amber-500 text-white text-sm sm:text-base shadow-md shrink-0">📅</span>
                        <h3 class="font-extrabold text-gray-900 text-xs sm:text-sm truncate">متابعات مجدولة (قيد
                            الانتظار)</h3>
                        <span
                            class="bg-amber-100 text-amber-800 px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-bold border border-amber-200 shadow-3xs shrink-0">
                            {{ $pending->total() }}
                        </span>
                    </div>
                    <!-- Mobile Toggle Indicator -->
                    <div class="flex sm:hidden items-center gap-1.5 shrink-0 text-xs font-bold text-gray-500">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-200"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <div class="relative w-full sm:w-64 shrink-0" @click.stop>
                        <input type="text" name="pending_search" value="{{ $pendingSearch ?? '' }}"
                            placeholder="بحث بالاسم أو الهاتف..." data-section="pendingSection"
                            class="section-search-input w-full pr-9 pl-3 py-2 rounded-xl border border-gray-200 bg-white text-xs focus:ring-2 focus:ring-blue-400 outline-none transition-all">
                        <span
                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                    <!-- Desktop Toggle Indicator -->
                    <div class="hidden sm:flex items-center gap-1.5 shrink-0 text-xs font-bold text-gray-500">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200 shrink-0"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-1"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-1">
                <div class="overflow-x-auto scrollbar-thin">
                    <table class="w-full text-right border-collapse min-w-[640px]">
                        <thead>
                            <tr
                                class="bg-gray-50/50 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">المريض</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">موعد الإرسال المجدول</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">تاريخ الزيارة الأصلية</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">حالة المتابعة</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($pending as $followup)
                                <tr class="hover:bg-blue-50/5 transition-colors duration-155">
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            @if($followup->patient)
                                                <a href="{{ route('patients.show', $followup->patient) }}"
                                                    class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-xs sm:text-sm">
                                                    {{ $followup->patient->name }}
                                                </a>
                                                <span class="text-2xs sm:text-xs text-gray-400 mt-0.5"
                                                    dir="ltr">{{ $followup->patient->phone }}</span>
                                            @else
                                                <span class="font-bold text-gray-400 text-xs sm:text-sm">مريض محذوف</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        <form action="{{ route('follow-ups.reschedule', $followup) }}" method="POST"
                                            class="flex items-center gap-1.5 flex-wrap max-w-xs sm:max-w-sm">
                                            @csrf
                                            <input type="datetime-local" name="scheduled_at"
                                                value="{{ $followup->scheduled_at->format('Y-m-d\TH:i') }}"
                                                class="rounded-xl border border-gray-200/80 px-2.5 sm:px-3 py-1 sm:py-1.5 text-[11px] sm:text-xs focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white font-medium text-gray-700"
                                                dir="ltr">
                                            <button type="submit"
                                                class="px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-[11px] sm:text-xs font-bold transition-all shrink-0 cursor-pointer">تحديث</button>
                                        </form>
                                    </td>
                                    <td
                                        class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                                        {{ $followup->appointment?->appointment_date?->format('Y-m-d') ?? '-' }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        @php
                                            $statusClass = match ($followup->status) {
                                                'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                                'sent' => 'bg-blue-50 text-blue-700 border-blue-100',
                                                'replied' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                                default => 'bg-gray-50 text-gray-600 border-gray-100'
                                            };
                                            $statusLabel = match ($followup->status) {
                                                'pending' => 'مجدولة',
                                                'sent' => 'تم الإرسال',
                                                'replied' => 'تم الرد',
                                                default => $followup->status
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                                            <span class="w-1.5 h-1.5 rounded-full shrink-0"
                                                style="background-color: currentColor;"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-center">
                                        <div class="flex items-center justify-center gap-1.5 sm:gap-2 flex-wrap">
                                            <button type="button"
                                                onclick="openExtendModal('{{ route('follow-ups.extend', $followup) }}', '{{ $followup->patient?->name ?? 'مريض محذوف' }}', '{{ $followup->computed_expires_at ? ($followup->isExpired() ? 'منتهية' : 'سارية حتى ' . $followup->computed_expires_at->format('Y-m-d')) : 'سارية' }}')"
                                                class="inline-flex items-center gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-extrabold text-[11px] sm:text-xs border border-emerald-200/80 transition-all duration-200 cursor-pointer shadow-2xs">
                                                <x-icon name="clock" class="w-3.5 h-3.5" /> تمديد المدة
                                            </button>
                                            <form action="{{ route('follow-ups.destroy', $followup) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'إلغاء المتابعة المجدولة', 'هل أنت متأكد من إلغاء هذه المتابعة المجدولة للمريض «{{ $followup->patient?->name ?? 'مريض محذوف' }}»؟')"
                                                    class="px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-extrabold text-[11px] sm:text-xs border border-rose-100 transition-all duration-200 cursor-pointer shadow-2xs">
                                                    إلغاء المتابعة
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 sm:px-6 py-10 sm:py-12 text-center text-gray-400 text-sm">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div
                                                class="w-14 h-14 sm:w-16 sm:h-16 rounded-3xl bg-blue-50/30 flex items-center justify-center border border-blue-100/20 shadow-inner text-lg sm:text-xl">
                                                📅
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700 text-sm sm:text-base">لا توجد رسائل متابعة
                                                    مجدولة</p>
                                                <p class="text-xs text-gray-400 mt-1">سيتم جدولة رسائل المتابعة تلقائياً عند
                                                    إتمام المواعيد</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$pending" label="متابعة مجدولة" />
            </div>
        </div>

        <!-- Sent / Active Follow-ups -->
        <div id="sentSection"
            class="bg-white rounded-2xl sm:rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden"
            x-data="{ isOpen: {{ !empty($sentSearch) ? 'true' : 'false' }} }"
            @toggle-all-followup-accordions.window="isOpen = $event.detail.open">
            <div class="p-4 sm:p-6 border-b border-gray-100/60 bg-gray-50/30 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 cursor-pointer select-none hover:bg-gray-50/60 transition-colors"
                @click="isOpen = !isOpen">
                <div class="flex items-center justify-between sm:justify-start gap-3 w-full sm:w-auto">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <span
                            class="flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-blue-500 text-white text-sm sm:text-base shadow-md shrink-0">💬</span>
                        <h3 class="font-extrabold text-gray-900 text-xs sm:text-sm truncate">متابعات نشطة (تم الإرسال
                            وانتظار الرد)</h3>
                        <span
                            class="bg-blue-100 text-blue-800 px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-bold border border-blue-200 shadow-3xs shrink-0">
                            {{ $sent->total() }}
                        </span>
                    </div>
                    <!-- Mobile Toggle Indicator -->
                    <div class="flex sm:hidden items-center gap-1.5 shrink-0 text-xs font-bold text-gray-500">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-200"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <div class="relative w-full sm:w-64 shrink-0" @click.stop>
                        <input type="text" name="sent_search" value="{{ $sentSearch ?? '' }}"
                            placeholder="بحث بالاسم أو الهاتف..." data-section="sentSection"
                            class="section-search-input w-full pr-9 pl-3 py-2 rounded-xl border border-gray-200 bg-white text-xs focus:ring-2 focus:ring-blue-400 outline-none transition-all">
                        <span
                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                    <!-- Desktop Toggle Indicator -->
                    <div class="hidden sm:flex items-center gap-1.5 shrink-0 text-xs font-bold text-gray-500">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-1"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-1">
                <div class="overflow-x-auto scrollbar-thin">
                    <table class="w-full text-right border-collapse min-w-[640px]">
                        <thead>
                            <tr
                                class="bg-gray-50/50 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">المريض</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">تاريخ الإرسال</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">تاريخ الزيارة الأصلية</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">حالة المتابعة</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($sent as $followup)
                                <tr class="hover:bg-blue-50/5 transition-colors duration-155">
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            @if($followup->patient)
                                                <a href="{{ route('patients.show', $followup->patient) }}"
                                                    class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-xs sm:text-sm">
                                                    {{ $followup->patient->name }}
                                                </a>
                                                <span class="text-2xs sm:text-xs text-gray-400 mt-0.5"
                                                    dir="ltr">{{ $followup->patient->phone }}</span>
                                            @else
                                                <span class="font-bold text-gray-400 text-xs sm:text-sm">مريض محذوف</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td
                                        class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-gray-700 font-medium">
                                        {{ $followup->sent_at?->format('Y-m-d h:i A') }}
                                    </td>
                                    <td
                                        class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                                        {{ $followup->appointment?->appointment_date?->format('Y-m-d') ?? '-' }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        <div class="flex flex-col gap-1.5">
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold border bg-blue-50 text-blue-700 border-blue-100 shadow-3xs w-fit">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full shrink-0 bg-blue-500 animate-ping"></span>
                                                تم الإرسال (انتظار الرد)
                                            </span>
                                            @if($followup->computed_expires_at)
                                                <span
                                                    class="text-[11px] {{ $followup->isExpired() ? 'text-rose-600 font-bold' : 'text-emerald-700 font-semibold' }} flex items-center gap-1">
                                                    @if($followup->isExpired())
                                                        <span>⏰ منتهية</span>
                                                    @else
                                                        <span>⏳ متبقي {{ $followup->remaining_days }} يوم</span>
                                                        <span
                                                            class="text-gray-400 font-normal">({{ $followup->computed_expires_at->format('Y-m-d') }})</span>
                                                    @endif
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-center">
                                        <div class="flex items-center justify-center gap-1.5 sm:gap-2 flex-wrap">
                                            <a href="{{ route('follow-ups.show', $followup) }}"
                                                class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-650 hover:text-white font-extrabold text-[11px] sm:text-xs border border-blue-100 transition-all duration-200 cursor-pointer shadow-3xs">
                                                <x-icon name="chat" class="w-3.5 h-3.5" /> عرض المحادثة
                                            </a>
                                            <button type="button"
                                                onclick="openExtendModal('{{ route('follow-ups.extend', $followup) }}', '{{ $followup->patient?->name ?? 'مريض محذوف' }}', '{{ $followup->computed_expires_at ? ($followup->isExpired() ? 'منتهية' : 'سارية حتى ' . $followup->computed_expires_at->format('Y-m-d')) : 'سارية' }}')"
                                                class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-extrabold text-[11px] sm:text-xs border border-emerald-200/80 transition-all duration-200 cursor-pointer shadow-3xs">
                                                <x-icon name="clock" class="w-3.5 h-3.5" /> تمديد المدة
                                            </button>
                                            <form action="{{ route('follow-ups.destroy', $followup) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'إلغاء المتابعة', 'هل أنت متأكد من إلغاء هذه المتابعة للمريض «{{ $followup->patient?->name ?? 'مريض محذوف' }}»؟')"
                                                    class="px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-extrabold text-[11px] sm:text-xs border border-rose-100 transition-all duration-200 cursor-pointer shadow-3xs">
                                                    إلغاء المتابعة
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 sm:px-6 py-10 sm:py-12 text-center text-gray-400 text-sm">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div
                                                class="w-14 h-14 sm:w-16 sm:h-16 rounded-3xl bg-blue-50/30 flex items-center justify-center border border-blue-100/20 shadow-inner text-lg sm:text-xl">
                                                💬
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700 text-sm sm:text-base">لا توجد متابعات نشطة
                                                    مرسلة</p>
                                                <p class="text-xs text-gray-400 mt-1">المتابعات التي يتم إرسالها وتنتظر رد
                                                    المريض ستظهر هنا</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$sent" label="متابعة نشطة" />
            </div>
        </div>

        <!-- Replied Follow-ups / Chat History -->
        <div id="repliedSection"
            class="bg-white rounded-2xl sm:rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden"
            x-data="{ isOpen: {{ !empty($repliedSearch) ? 'true' : 'false' }} }"
            @toggle-all-followup-accordions.window="isOpen = $event.detail.open">
            <div class="p-4 sm:p-6 border-b border-gray-100/60 bg-gray-50/30 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 cursor-pointer select-none hover:bg-gray-50/60 transition-colors"
                @click="isOpen = !isOpen">
                <div class="flex items-center justify-between sm:justify-start gap-3 w-full sm:w-auto">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <span
                            class="flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-500 text-white text-sm sm:text-base shadow-md shrink-0">💬</span>
                        <h3 class="font-extrabold text-gray-900 text-xs sm:text-sm truncate">سجل الردود والمحادثات
                            المستلمة</h3>
                        <span
                            class="bg-emerald-100 text-emerald-800 px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-bold border border-emerald-200 shadow-3xs shrink-0">
                            {{ $replied->total() }}
                        </span>
                    </div>
                    <!-- Mobile Toggle Indicator -->
                    <div class="flex sm:hidden items-center gap-1.5 shrink-0 text-xs font-bold text-gray-500">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-200"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <div class="relative w-full sm:w-64 shrink-0" @click.stop>
                        <input type="text" name="replied_search" value="{{ $repliedSearch ?? '' }}"
                            placeholder="بحث بالاسم أو الهاتف..." data-section="repliedSection"
                            class="section-search-input w-full pr-9 pl-3 py-2 rounded-xl border border-gray-200 bg-white text-xs focus:ring-2 focus:ring-blue-400 outline-none transition-all">
                        <span
                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                    <!-- Desktop Toggle Indicator -->
                    <div class="hidden sm:flex items-center gap-1.5 shrink-0 text-xs font-bold text-gray-500">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-1"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-1">
                <div class="overflow-x-auto scrollbar-thin">
                    <table class="w-full text-right border-collapse min-w-[680px]">
                        <thead>
                            <tr
                                class="bg-gray-50/50 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">المريض</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">آخر رد من المريض</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">تاريخ استلام الرد</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">حالة المراجعة</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($replied as $followup)
                                <tr class="hover:bg-blue-50/5 transition-colors duration-155">
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            @if($followup->patient)
                                                <a href="{{ route('patients.show', $followup->patient) }}"
                                                    class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-xs sm:text-sm">
                                                    {{ $followup->patient->name }}
                                                </a>
                                                <span class="text-2xs sm:text-xs text-gray-400 mt-0.5"
                                                    dir="ltr">{{ $followup->patient->phone }}</span>
                                            @else
                                                <span class="font-bold text-gray-400 text-xs sm:text-sm">مريض محذوف</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4">
                                        <p class="text-xs text-gray-700 font-medium truncate max-w-[150px] sm:max-w-xs"
                                            title="{{ $followup->patient_reply }}">"{{ $followup->patient_reply }}"</p>
                                    </td>
                                    <td
                                        class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-gray-750 font-medium">
                                        {{ $followup->reply_received_at?->format('Y-m-d h:i A') }}
                                        <span
                                            class="text-[10px] text-gray-400 block mt-0.5">{{ $followup->reply_received_at?->diffForHumans() }}</span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        <div class="flex flex-col gap-1">
                                            @if($followup->doctor_reviewed_at)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 w-fit">
                                                    ✅ تمت المراجعة
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold border bg-rose-50 text-rose-700 border-rose-100 shadow-3xs animate-pulse w-fit">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    غير مقروء
                                                </span>
                                            @endif
                                            @if($followup->computed_expires_at)
                                                <span
                                                    class="text-[10px] {{ $followup->isExpired() ? 'text-rose-600 font-bold' : 'text-emerald-700 font-semibold' }}">
                                                    {{ $followup->isExpired() ? '⏰ منتهية' : '⏳ متبقي ' . $followup->remaining_days . ' يوم' }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-center">
                                        <div class="flex items-center justify-center gap-1.5 sm:gap-2 flex-wrap">
                                            <a href="{{ route('follow-ups.show', $followup) }}"
                                                class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-650 hover:text-white font-extrabold text-[11px] sm:text-xs border border-blue-100 transition-all duration-200 cursor-pointer shadow-3xs">
                                                <x-icon name="chat" class="w-3.5 h-3.5" /> عرض المحادثة والرد
                                            </a>
                                            <button type="button"
                                                onclick="openExtendModal('{{ route('follow-ups.extend', $followup) }}', '{{ $followup->patient?->name ?? 'مريض محذوف' }}', '{{ $followup->computed_expires_at ? ($followup->isExpired() ? 'منتهية' : 'سارية حتى ' . $followup->computed_expires_at->format('Y-m-d')) : 'سارية' }}')"
                                                class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-extrabold text-[11px] sm:text-xs border border-emerald-200/80 transition-all duration-200 cursor-pointer shadow-3xs">
                                                <x-icon name="clock" class="w-3.5 h-3.5" /> تمديد المدة
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 sm:px-6 py-10 sm:py-12 text-center text-gray-400 text-sm">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div
                                                class="w-14 h-14 sm:w-16 sm:h-16 rounded-3xl bg-blue-50/30 flex items-center justify-center border border-blue-100/20 shadow-inner text-blue-500">
                                                <x-icon name="chat" class="w-7 h-7 text-blue-500" />
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700 text-sm sm:text-base">لا توجد ردود مستلمة
                                                    بعد</p>
                                                <p class="text-xs text-gray-400 mt-1">المحادثات والردود المستلمة من المرضى
                                                    ستظهر هنا لتتمكن من مراجعتها في أي وقت</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$replied" label="رد ومحادثة" />
            </div>
        </div>

        <!-- Cancelled Follow-ups -->
        <div id="cancelledSection"
            class="bg-white rounded-2xl sm:rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden"
            x-data="{ isOpen: {{ !empty($cancelledSearch) ? 'true' : 'false' }} }"
            @toggle-all-followup-accordions.window="isOpen = $event.detail.open">
            <div class="p-4 sm:p-6 border-b border-gray-100/60 bg-gray-50/20 flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3 sm:gap-4 cursor-pointer select-none"
                @click="isOpen = !isOpen">
                <div class="flex items-center justify-between sm:justify-start gap-3 w-full sm:w-auto">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <span
                            class="flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gray-450 text-white text-sm sm:text-base shadow-sm shrink-0">🗑️</span>
                        <h3 class="font-bold text-gray-900 text-xs sm:text-sm truncate">متابعات ملغاة (أرشيف المتابعات)
                        </h3>
                        <span
                            class="bg-gray-100 text-gray-600 px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0">
                            {{ $cancelled->total() }}
                        </span>
                    </div>
                    <!-- Mobile Toggle Indicator -->
                    <div class="flex sm:hidden items-center gap-1.5 shrink-0 text-xs font-medium text-gray-400">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-200"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <div class="relative w-full sm:w-64 shrink-0" @click.stop>
                        <input type="text" name="cancelled_search" value="{{ $cancelledSearch ?? '' }}"
                            placeholder="بحث بالاسم أو الهاتف..." data-section="cancelledSection"
                            class="section-search-input w-full pr-9 pl-3 py-2 rounded-xl border border-gray-200 bg-white text-xs focus:ring-2 focus:ring-blue-400 outline-none transition-all">
                        <span
                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                    <!-- Desktop Toggle Indicator -->
                    <div class="hidden sm:flex items-center gap-1.5 shrink-0 text-xs font-medium text-gray-400">
                        <span x-text="isOpen ? 'إخفاء' : 'عرض'">عرض</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200 shrink-0"
                            :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-1"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-1">
                <div class="overflow-x-auto scrollbar-thin">
                    <table class="w-full text-right border-collapse min-w-[580px]">
                        <thead>
                            <tr
                                class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">المريض</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">تاريخ الإلغاء</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4">الحالة قبل الإلغاء</th>
                                <th class="px-4 sm:px-6 py-3.5 sm:py-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($cancelled as $followup)
                                <tr class="hover:bg-blue-50/10 transition-colors group">
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            @if($followup->patient)
                                                <a href="{{ route('patients.show', $followup->patient) }}"
                                                    class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-xs sm:text-sm">
                                                    {{ $followup->patient->name }}
                                                </a>
                                                <span class="text-2xs sm:text-xs text-gray-400 mt-0.5"
                                                    dir="ltr">{{ $followup->patient->phone }}</span>
                                            @else
                                                <span class="font-bold text-gray-400 text-xs sm:text-sm">مريض محذوف</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td
                                        class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-gray-700 font-medium">
                                        {{ $followup->deleted_at?->format('Y-m-d h:i A') }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                        @php
                                            $statusClass = match ($followup->status) {
                                                'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                                'sent' => 'bg-blue-50 text-blue-700 border-blue-100',
                                                'replied' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                                default => 'bg-gray-50 text-gray-600 border-gray-100'
                                            };
                                            $statusLabel = match ($followup->status) {
                                                'pending' => 'مجدولة (قبل الإلغاء)',
                                                'sent' => 'مرسلة (قبل الإلغاء)',
                                                'replied' => 'تم الرد (قبل الإلغاء)',
                                                default => $followup->status
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                                            <span class="w-1.5 h-1.5 rounded-full shrink-0"
                                                style="background-color: currentColor;"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-xs text-center">
                                        <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                                            <form action="{{ route('follow-ups.restore', $followup->id) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white font-extrabold text-[11px] sm:text-xs shadow-sm transition-all cursor-pointer">
                                                    استعادة المتابعة والدردشة 🔄
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 sm:px-6 py-10 sm:py-12 text-center text-gray-400 text-sm">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div
                                                class="w-14 h-14 sm:w-16 sm:h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner">
                                                🗑️
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700 text-sm sm:text-base">لا توجد متابعات
                                                    ملغاة</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$cancelled" label="متابعة ملغاة" />
            </div>
        </div>
    </div>


    {{-- Auto-refresh polling for needs-review section --}}
    <script>
        (function () {
            const POLL_INTERVAL = 15000; // 15 seconds
            const POLL_URL = @json(route('follow-ups.needs-review-json'));
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content;

            let lastKnownCount = {{ $unreadCount }};
            let lastKnownIds = @json($needsReview->pluck('id')->toArray());

            function playAlertSound() {
                try {
                    const audio = document.getElementById('reviewAlertAudio');
                    if (audio) {
                        audio.currentTime = 0;
                        audio.play().catch(() => { });
                    }
                } catch (e) { }
            }

            function buildItemHtml(item) {
                let escalatedBadge = '';
                if (item.escalated) {
                    escalatedBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] sm:text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 shadow-3xs">⚠️ تم تحويل استفسارك للدكتور — سيتواصل معاك قريب</span>`;
                }

                let reviewAction = '';
                let rowClass = 'hover:bg-rose-50/10';
                if (item.is_reviewed) {
                    rowClass = 'bg-slate-50/50 opacity-75 hover:bg-slate-50';
                    reviewAction = `<span class="flex-1 sm:flex-initial text-center inline-flex items-center justify-center gap-1.5 px-4 py-2 sm:py-2.5 rounded-xl text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-3xs">✅ تمت المراجعة</span>`;
                } else {
                    reviewAction = `
                <form action="${item.review_url}" method="POST" class="flex-1 sm:flex-initial inline-flex">
                    <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                    <button type="submit" class="w-full text-center px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl bg-gray-50 hover:bg-gray-150 text-gray-700 border border-gray-200/85 font-extrabold text-xs shadow-sm hover:shadow transition-all duration-200 cursor-pointer">تعليم كمقروء</button>
                </form>`;
                }

                return `
            <div class="p-4 sm:p-6 transition-colors duration-200 flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6 animate-fadeIn ${rowClass}">
                <div class="space-y-2.5 flex-1 min-w-0">
                    <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                        <a href="${item.patient_url}" class="font-extrabold text-gray-900 hover:text-blue-600 transition-colors text-xs sm:text-sm">${item.patient_name}</a>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-2xs font-semibold bg-rose-150 text-rose-700 border border-rose-200/30">${item.reply_received_at || ''}</span>
                        ${escalatedBadge}
                    </div>
                    <p class="text-xs text-rose-900 bg-rose-50/40 p-3 sm:p-4 rounded-2xl border border-rose-100/40 leading-relaxed font-medium break-words">"${item.patient_reply || ''}"</p>
                </div>
                <div class="flex items-center gap-2 shrink-0 flex-wrap sm:flex-nowrap w-full md:w-auto justify-end">
                    <a href="${item.show_url}" class="flex-1 sm:flex-initial text-center inline-flex items-center justify-center px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer">مراجعة والرد 💬</a>
                    ${reviewAction}
                </div>
            </div>`;
            }

            function buildEmptyHtml() {
                return `
            <div class="p-6 sm:p-8 text-center text-gray-400 text-sm bg-rose-50/5">
                <div class="flex flex-col items-center justify-center gap-3 animate-fadeIn">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-3xl bg-rose-500/10 flex items-center justify-center border border-rose-200/20 text-rose-500 shadow-inner text-lg sm:text-xl">🔔</div>
                    <div>
                        <p class="font-bold text-gray-700 text-sm sm:text-base">لا توجد ردود تحتاج مراجعتك</p>
                        <p class="text-xs text-gray-400 mt-1">عندما يقوم المريض بالرد أو تصعيد استفساره، ستظهر الحالات هنا فوراً.</p>
                    </div>
                </div>
            </div>`;
            }

            function pollNeedsReview() {
                let pollUrl = POLL_URL;
                const searchVal = new URLSearchParams(window.location.search).get('needs_review_search') || new URLSearchParams(window.location.search).get('search');
                if (searchVal) {
                    pollUrl += (pollUrl.includes('?') ? '&' : '?') + 'needs_review_search=' + encodeURIComponent(searchVal);
                }

                fetch(pollUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(r => r.json())
                    .then(data => {
                        const newIds = data.items.map(i => i.id);
                        const hasNewItems = newIds.some(id => !lastKnownIds.includes(id));

                        // Only update DOM if something changed
                        if (data.count !== lastKnownCount || hasNewItems) {
                            // Update title count
                            const titleEl = document.getElementById('needsReviewTitle');
                            if (titleEl) titleEl.textContent = `ردود عاجلة تحتاج مراجعتك (${data.count})`;

                            // Rebuild body
                            const bodyEl = document.getElementById('needsReviewBody');
                            if (bodyEl) {
                                if (data.count === 0) {
                                    bodyEl.innerHTML = buildEmptyHtml();
                                } else {
                                    bodyEl.innerHTML = data.items.map(buildItemHtml).join('');
                                }
                            }

                            // Play sound only for genuinely new items
                            if (hasNewItems && data.count > 0) {
                                playAlertSound();
                            }

                            lastKnownCount = data.count;
                            lastKnownIds = newIds;
                        }
                    })
                    .catch(() => { }); // Silently ignore network errors
            }

            // Start polling
            setInterval(pollNeedsReview, POLL_INTERVAL);
        })();

        // Seamless per-section Live AJAX Search & Pagination without full page refresh
        (function () {
            let searchTimer = null;

            function fetchSectionUpdate(sectionId, targetUrl) {
                const section = document.getElementById(sectionId);
                if (!section) return;

                const activeInput = document.activeElement;
                const isFocusedInSection = activeInput && section.contains(activeInput) && activeInput.classList.contains('section-search-input');
                const inputName = isFocusedInSection ? activeInput.name : null;
                const selectionStart = isFocusedInSection ? activeInput.selectionStart : null;
                const selectionEnd = isFocusedInSection ? activeInput.selectionEnd : null;

                section.classList.add('opacity-50', 'pointer-events-none', 'transition-opacity');

                fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(res => {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.text();
                    })
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newSection = doc.getElementById(sectionId);
                        if (newSection) {
                            section.innerHTML = newSection.innerHTML;
                        }
                        window.history.replaceState(null, '', targetUrl);

                        if (inputName) {
                            const newFileInput = section.querySelector(`input[name="${inputName}"]`);
                            if (newFileInput) {
                                newFileInput.focus();
                                if (selectionStart !== null && selectionEnd !== null) {
                                    newFileInput.setSelectionRange(selectionStart, selectionEnd);
                                }
                            }
                        }
                    })
                    .catch(() => {
                        window.location.href = targetUrl;
                    })
                    .finally(() => {
                        section.classList.remove('opacity-50', 'pointer-events-none');
                    });
            }

            // Handle input event with debounce for search boxes
            document.addEventListener('input', function (e) {
                if (!e.target.classList.contains('section-search-input')) return;

                const input = e.target;
                const sectionId = input.getAttribute('data-section');
                const paramName = input.name;
                const paramVal = input.value;

                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    const currentUrl = new URL(window.location.href);
                    if (paramVal && paramVal.trim() !== '') {
                        currentUrl.searchParams.set(paramName, paramVal.trim());
                    } else {
                        currentUrl.searchParams.delete(paramName);
                    }

                    // Reset page for this section to 1 on new search query
                    const pageParamMap = {
                        'needs_review_search': 'needs_review_page',
                        'pending_search': 'pending_page',
                        'sent_search': 'sent_page',
                        'replied_search': 'replied_page',
                        'cancelled_search': 'cancelled_page'
                    };
                    if (pageParamMap[paramName]) {
                        currentUrl.searchParams.delete(pageParamMap[paramName]);
                    }

                    fetchSectionUpdate(sectionId, currentUrl.toString());
                }, 300);
            });

            // Handle click on pagination links within sections
            document.addEventListener('click', function (e) {
                const link = e.target.closest('.pagination a');
                if (!link) return;

                const section = link.closest('#needsReviewSection, #pendingSection, #sentSection, #repliedSection, #cancelledSection');
                if (!section) return;

                e.preventDefault();
                const url = link.getAttribute('href');
                if (!url) return;

                fetchSectionUpdate(section.id, url);
            });
        })();
    </script>

</x-app-layout>