<x-app-layout>
    <x-slot name="title">لوحة التحكم</x-slot>
    <x-slot name="header">
        لوحة التحكم
        @if(current_branch())
            <span class="text-sm font-normal text-gray-500 mr-2">— {{ current_branch()->name }}</span>
        @endif
    </x-slot>

    {{-- ── Specialty Welcome Banner ── --}}
    @php
        $doctorSpecialty = auth()->user()->specialtyType();
    @endphp
    @if($doctorSpecialty && $doctorSpecialty->hasSpecialtyTools())
        <div
            class="mb-6 relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-l from-blue-50 via-indigo-50 to-white p-5 shadow-sm">
            {{-- Background decoration --}}
            <div class="absolute -left-6 -top-6 w-28 h-28 bg-blue-100/40 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-indigo-100/30 rounded-full blur-xl pointer-events-none">
            </div>

            <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                {{-- Left: specialty info --}}
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white border border-blue-100 shadow-sm flex items-center justify-center text-3xl shrink-0">
                        {{ $doctorSpecialty->icon() }}
                    </div>
                    <div>
                        <p class="text-xs font-bold text-blue-500 uppercase tracking-wider mb-0.5">تخصصك الطبي</p>
                        <h2 class="text-lg font-extrabold text-gray-900">{{ $doctorSpecialty->label() }}</h2>
                        <p class="text-sm text-gray-500 mt-0.5">الأدوات المتخصصة متاحة في القائمة الجانبية</p>
                    </div>
                </div>

            </div>
        </div>
    @endif

    @if(!auth()->user()->pharmacy_enabled)
        <div class="mb-6 relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-l from-emerald-50 via-teal-50/20 to-white p-5 shadow-sm">
            <div class="absolute -left-6 -top-6 w-28 h-28 bg-emerald-100/40 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white border border-emerald-100 shadow-sm flex items-center justify-center text-3xl shrink-0">
                        🏥
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-gray-900">ميزة صيدلية العيادة والمبيعات</h2>
                        <p class="text-xs text-gray-500 mt-1">تتيح لك إدارة مخزون الأدوية بالعيادة، تسجيل المبيعات للمرضى، والربط بالصيدليات الخارجية.</p>
                    </div>
                </div>

                @if(auth()->user()->pharmacy_requested)
                    <div class="px-4 py-2 bg-amber-50 border border-amber-200 rounded-xl text-xs font-bold text-amber-700 flex items-center gap-2">
                        <span>⏳ جاري مراجعة طلب التفعيل من قبل الإدارة</span>
                    </div>
                @else
                    <form action="{{ route('dashboard.request-pharmacy') }}" method="POST" class="shrink-0 w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all hover:-translate-y-0.5 cursor-pointer">
                            طلب تفعيل الميزة الآن 🚀
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-stat-card title="مواعيد اليوم" :value="$stats['today_count']" icon="📅" color="blue" />
        <x-stat-card title="المرضى المسجلين" :value="$stats['total_patients']" icon="👥" color="green" />
        <x-stat-card title="متابعات قيد الانتظار" :value="$stats['followup_count']" icon="💬" color="yellow" />
        <x-stat-card title="متابعات تحتاج مراجعة" :value="$stats['review_count']" icon="⚠️" color="red"
            trend="{{ $stats['review_count'] > 0 ? 'عاجل' : '' }}" />
    </div>

    <!-- Stats Row 2 -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <x-stat-card title="مواعيد القادمة" :value="$stats['upcoming_count']" icon="⏳" color="blue" />
        <x-stat-card title="مواعيد مستوفاة" :value="$stats['completed_this_month']" icon="✅" color="green" />
        <x-stat-card title="حالات حرجة" :value="$stats['flagged_count']" icon="🚩" color="red" />
        <x-stat-card title="نسبة الاستجابة" :value="$stats['follow_up_response_rate'] . '%'" icon="📊" color="blue" />
    </div>

    <!-- Stats Row 3 — Business Insights -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <x-stat-card title="معدل الإلغاء" :value="$stats['cancellation_rate'] . '%'" icon="❌" color="red"
            :trend="$stats['cancellation_rate'] > 20 ? 'مرتفع' : ''" />
        <x-stat-card title="مرضى جدد هذا الشهر" :value="$stats['new_patients_this_month']" icon="🆕" color="green" />
        <x-stat-card title="رسائل AI هذا الشهر" :value="$stats['ai_messages_this_month']" icon="🤖" color="blue" />
        <x-stat-card title="المواعيد الفائتة" :value="$stats['missed_count']" icon="⚠️" color="yellow"
            :trend="$stats['missed_count'] > 5 ? 'يحتاج متابعة' : ''" />
    </div>

    @if($pharmacyStats)
        <!-- Stats Row 4 — Pharmacy & Sales Insights -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <x-stat-card title="مبيعات اليوم" :value="number_format($pharmacyStats['sales_today'], 2) . ' ج.م'" icon="💰" color="green" />
            <x-stat-card title="مبيعات هذا الشهر" :value="number_format($pharmacyStats['sales_this_month'], 2) . ' ج.م'" icon="📈" color="blue" />
            <x-stat-card title="أدوية منخفضة المخزون" :value="$pharmacyStats['low_stock_count']" icon="📦" color="yellow"
                :trend="$pharmacyStats['low_stock_count'] > 0 ? 'تحتاج مراجعة' : ''" />
            <x-stat-card title="أدوية نفذت من المخزون" :value="$pharmacyStats['out_of_stock_count']" icon="🚫" color="red"
                :trend="$pharmacyStats['out_of_stock_count'] > 0 ? 'عاجل' : ''" />
        </div>
    @endif

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Visits Trend Line Chart (Span 2) -->
        <div class="lg:col-span-2 card p-6 flex flex-col justify-between">
            <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 12l3-3 3 3 4-4M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                معدل حركة الزيارات الأسبوعية
            </h3>
            <div class="h-64 relative">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Appointments Status Donut Chart (Span 1) -->
        <div class="card p-6 flex flex-col justify-between">
            <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
                إحصائيات المواعيد الشهرية
            </h3>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Today's Schedule -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-0 overflow-hidden" x-data="{
                activeFilter: 'all',
                searchQuery: '',
                appointments: [
                    @foreach($todayAppointments as $apt)
                        {
                            id: '{{ $apt->id }}',
                            patient_name: '{{ addslashes($apt->patient->name) }}',
                            patient_url: '{{ route('patients.show', $apt->patient) }}',
                            time: '{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i') }}',
                            period: '{{ \Carbon\Carbon::parse($apt->appointment_time)->format('A') === 'AM' ? 'ص' : 'م' }}',
                            type_label: '{{ $apt->type_label }}',
                            status: '{{ $apt->status }}',
                            status_label: '{{ $apt->status_label }}',
                            show_url: '{{ route('appointments.show', $apt) }}'
                        },
                    @endforeach
                ],
                getStatusBadgeClass(status) {
                    const colors = {
                        'scheduled': 'bg-blue-50 text-blue-700 border-blue-100',
                        'confirmed': 'bg-green-50 text-green-700 border-green-100',
                        'completed': 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'cancelled': 'bg-rose-50 text-rose-700 border-rose-100',
                        'missed': 'bg-amber-50 text-amber-700 border-amber-100',
                        'rescheduled': 'bg-purple-50 text-purple-700 border-purple-100',
                    };
                    return 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border ' + (colors[status] || 'bg-gray-50 text-gray-700 border-gray-100');
                },
                get filteredAppointments() {
                    return this.appointments.filter(apt => {
                        const matchesFilter = this.activeFilter === 'all' || 
                                              (this.activeFilter === 'scheduled' && (apt.status === 'scheduled' || apt.status === 'confirmed')) ||
                                              apt.status === this.activeFilter;
                        const matchesSearch = apt.patient_name.toLowerCase().includes(this.searchQuery.toLowerCase());
                        return matchesFilter && matchesSearch;
                    });
                }
            }">
                <div
                    class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gray-50/50">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        جدول اليوم
                    </h3>
                    <button type="button" @click="$dispatch('open-booking-modal')"
                        class="btn btn-primary btn-sm cursor-pointer shrink-0">حجز موعد</button>
                </div>

                @if($todayAppointments->isEmpty())
                    <div class="p-8 text-center text-gray-500">
                        <div class="text-4xl mb-3">📭</div>
                        <p>لا توجد مواعيد مجدولة لهذا اليوم.</p>
                    </div>
                @else
                    {{-- Interactive Filters & Search --}}
                    <div
                        class="px-6 py-3 border-b border-gray-100 bg-gray-50/10 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
                        {{-- Tabs Filter --}}
                        <div
                            class="flex items-center gap-1 bg-gray-100 p-1 rounded-xl border border-gray-200/50 shadow-inner overflow-x-auto self-start sm:self-auto max-w-full">
                            <button type="button" @click="activeFilter = 'all'"
                                :class="activeFilter === 'all' ? 'bg-white text-blue-600 shadow-sm border border-gray-200/20' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer">الكل</button>
                            <button type="button" @click="activeFilter = 'scheduled'"
                                :class="activeFilter === 'scheduled' ? 'bg-white text-blue-600 shadow-sm border border-gray-200/20' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer">مجدول
                                ⏳</button>
                            <button type="button" @click="activeFilter = 'completed'"
                                :class="activeFilter === 'completed' ? 'bg-white text-blue-600 shadow-sm border border-gray-200/20' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer">مكتمل
                                ✅</button>
                            <button type="button" @click="activeFilter = 'cancelled'"
                                :class="activeFilter === 'cancelled' ? 'bg-white text-blue-600 shadow-sm border border-gray-200/20' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer">ملغي
                                ❌</button>
                            <button type="button" @click="activeFilter = 'missed'"
                                :class="activeFilter === 'missed' ? 'bg-white text-blue-600 shadow-sm border border-gray-200/20' : 'text-gray-500 hover:text-gray-900'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 whitespace-nowrap cursor-pointer">فائت
                                ⚠️</button>
                        </div>

                        {{-- Patient Name Search --}}
                        <div class="relative flex items-center w-full sm:w-64 max-w-full">
                            <input type="text" x-model="searchQuery" placeholder="البحث باسم المريض..."
                                class="w-full rounded-xl border border-gray-200/80 pl-8 pr-4 py-1.5 text-xs focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white placeholder-gray-400/80 text-right font-semibold">
                            <span class="absolute left-2.5 text-gray-400 pointer-events-none text-xs">🔍</span>
                        </div>
                    </div>

                    {{-- Appointments List wrapper --}}
                    <div class="divide-y divide-gray-100">
                        <template x-for="apt in filteredAppointments" :key="apt.id">
                            <div class="p-4 hover:bg-blue-50/20 transition-colors flex items-center justify-between group">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 text-center shrink-0">
                                        <div class="text-lg font-bold text-blue-600" x-text="apt.time"></div>
                                        <div class="text-xs text-gray-500" x-text="apt.period"></div>
                                    </div>
                                    <div class="w-px h-10 bg-gray-200 shrink-0"></div>
                                    <div>
                                        <a :href="apt.patient_url"
                                            class="font-bold text-gray-900 hover:text-blue-600 transition-colors"
                                            x-text="apt.patient_name"></a>
                                        <div class="flex items-center gap-3 mt-1 text-sm">
                                            <span class="text-gray-500 text-xs font-semibold"
                                                x-text="apt.type_label"></span>
                                            <span :class="getStatusBadgeClass(apt.status)" x-text="apt.status_label"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="opacity-0 group-hover:opacity-100 transition-opacity flex gap-2 shrink-0">
                                    <a :href="apt.show_url"
                                        class="btn btn-secondary btn-sm px-3.5 py-1.5 text-xs font-bold rounded-xl shadow-sm hover:shadow transition-all cursor-pointer">تفاصيل</a>
                                </div>
                            </div>
                        </template>

                        {{-- Empty result message during filter --}}
                        <div x-show="filteredAppointments.length === 0" class="p-8 text-center text-gray-500 animate-fadeIn"
                            style="display: none;">
                            <div class="text-4xl mb-3">📭</div>
                            <p class="text-sm font-semibold">لا توجد مواعيد مطابقة للتصفية الحالية.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Needs Review -->
        <div class="space-y-6">
            <div class="card p-0 border-red-100 shadow-sm shadow-red-100/50 overflow-hidden">
                <div class="px-6 py-4 border-b border-red-100 flex justify-between items-center bg-red-50/50">
                    <h3 class="font-bold text-red-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        تحتاج مراجعتك
                    </h3>
                    @if($needsReviewFollowUps->count() > 0)
                        <span
                            class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded-full">{{ $needsReviewFollowUps->count() }}</span>
                    @endif
                </div>

                @if($needsReviewFollowUps->isEmpty())
                    <div class="p-8 text-center text-gray-500">
                        <div class="text-4xl mb-3">✅</div>
                        <p>لا توجد متابعات تحتاج لمراجعة.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($needsReviewFollowUps->take(5) as $followup)
                            <div class="p-4 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-start mb-2">
                                    <a href="{{ route('patients.show', $followup->patient) }}"
                                        class="font-semibold text-gray-900 hover:text-blue-600">{{ $followup->patient->name }}</a>
                                    <span
                                        class="text-xs text-gray-400">{{ $followup->reply_received_at?->diffForHumans() }}</span>
                                </div>
                                <p
                                    class="text-sm text-gray-600 line-clamp-2 mb-3 bg-white p-2 rounded border border-gray-100 italic">
                                    "{{ $followup->patient_reply }}"</p>
                                <a href="{{ route('follow-ups.index') }}"
                                    class="text-sm text-blue-600 font-medium hover:underline flex items-center gap-1">
                                    مراجعة الرد
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @if($needsReviewFollowUps->count() > 5)
                        <div class="p-3 bg-gray-50 text-center border-t border-gray-100">
                            <a href="{{ route('follow-ups.index') }}"
                                class="text-sm font-medium text-blue-600 hover:underline">عرض الكل</a>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="card p-4">
                <h3 class="font-bold text-gray-900 text-sm mb-3">إجراءات سريعة</h3>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('patients.create') }}" class="btn btn-secondary btn-sm text-center">+ إضافة
                        مريض</a>
                    <button type="button" @click="$dispatch('open-booking-modal')"
                        class="btn btn-secondary btn-sm text-center cursor-pointer">+ حجز موعد</button>
                    <a href="{{ route('subscription.index') }}"
                        class="btn btn-secondary btn-sm text-center">الاشتراك</a>
                    <a href="{{ route('settings.edit') }}" class="btn btn-secondary btn-sm text-center">الإعدادات</a>
                    @if($pharmacyStats)
                        <a href="{{ route('clinic-sales.create') }}" class="btn btn-secondary btn-sm text-center bg-emerald-50 text-emerald-700 border border-emerald-100 hover:bg-emerald-100">+ تسجيل بيع</a>
                        <a href="{{ route('clinic-medicines.create') }}" class="btn btn-secondary btn-sm text-center bg-blue-50 text-blue-700 border border-blue-100 hover:bg-blue-100">+ إضافة دواء</a>
                    @endif
                </div>
            </div>

            <!-- WhatsApp Quota -->
            <div
                class="card p-4 {{ $whatsappQuota['is_exhausted'] ? 'border-red-200 bg-red-50/30' : ($whatsappQuota['is_near_limit'] ? 'border-yellow-200 bg-yellow-50/30' : '') }}">
                <h3 class="font-bold text-gray-900 text-sm mb-3 flex items-center gap-2">
                    <span class="text-lg">💬</span>
                    رصيد رسائل واتساب
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">المرسلة</span>
                        <span
                            class="font-bold {{ $whatsappQuota['is_exhausted'] ? 'text-red-600' : ($whatsappQuota['is_near_limit'] ? 'text-yellow-600' : 'text-gray-900') }}">{{ $whatsappQuota['messages_sent'] }}
                            / {{ $whatsappQuota['monthly_limit'] }}</span>
                    </div>
                    <!-- Progress bar -->
                    <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                        <div class="h-2.5 rounded-full transition-all duration-500 {{ $whatsappQuota['is_exhausted'] ? 'bg-red-500' : ($whatsappQuota['is_near_limit'] ? 'bg-yellow-500' : 'bg-green-500') }}"
                            style="width: {{ min($whatsappQuota['usage_percentage'], 100) }}%"></div>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-500">المتبقي: <span
                                class="font-bold {{ $whatsappQuota['is_exhausted'] ? 'text-red-600' : 'text-green-600' }}">{{ $whatsappQuota['remaining'] }}</span>
                            رسالة</span>
                        <span class="text-gray-400">{{ number_format($whatsappQuota['usage_percentage'], 0) }}%</span>
                    </div>
                    @if($whatsappQuota['is_exhausted'])
                        <div class="text-xs text-red-600 font-bold bg-red-100 p-2 rounded-lg text-center">
                            🔴 نفدت الحصة المجانية — تم إيقاف الإرسال التلقائي
                        </div>
                    @elseif($whatsappQuota['is_near_limit'])
                        <div class="text-xs text-yellow-700 font-bold bg-yellow-100 p-2 rounded-lg text-center">
                            ⚠️ الحصة المجانية على وشك النفاد
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ChartJS Configurations -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Weekly Visits Line Chart
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            const trendDays = {!! json_encode($trendData->pluck('day')) !!};
            const trendCounts = {!! json_encode($trendData->pluck('count')) !!};

            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: trendDays,
                    datasets: [{
                        label: 'عدد الزيارات',
                        data: trendCounts,
                        borderColor: '#2563EB',
                        backgroundColor: 'rgba(37, 99, 235, 0.04)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#2563EB',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            rtl: true,
                            titleFont: { family: 'Cairo', size: 12 },
                            bodyFont: { family: 'Cairo', size: 12 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                font: { family: 'Cairo', size: 11 }
                            },
                            grid: { color: '#F1F5F9' }
                        },
                        x: {
                            ticks: {
                                font: { family: 'Cairo', size: 11 }
                            },
                            grid: { display: false }
                        }
                    }
                }
            });

            // 2. Status Distribution Donut Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            const distribution = {!! json_encode($distributionData) !!};

            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['مكتملة', 'ملغاة', 'فائتة', 'مجدولة'],
                    datasets: [{
                        data: [
                            distribution.completed,
                            distribution.cancelled,
                            distribution.missed,
                            distribution.scheduled
                        ],
                        backgroundColor: ['#10B981', '#EF4444', '#F59E0B', '#3B82F6'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { family: 'Cairo', size: 11 },
                                padding: 15,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            rtl: true,
                            titleFont: { family: 'Cairo', size: 12 },
                            bodyFont: { family: 'Cairo', size: 12 }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>