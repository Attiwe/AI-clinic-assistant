<x-app-layout>
    <x-slot name="title">لوحة التحكم</x-slot>
    <x-slot name="header">لوحة التحكم</x-slot>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-stat-card title="مواعيد اليوم" :value="$stats['today_count']" icon="📅" color="blue" />
        <x-stat-card title="المرضى المسجلين" :value="$stats['total_patients']" icon="👥" color="green" />
        <x-stat-card title="متابعات قيد الانتظار" :value="$stats['followup_count']" icon="💬" color="yellow" />
        <x-stat-card title="متابعات تحتاج مراجعة" :value="$stats['review_count']" icon="⚠️" color="red" trend="{{ $stats['review_count'] > 0 ? 'عاجل' : '' }}" />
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
        <x-stat-card title="معدل الإلغاء" :value="$stats['cancellation_rate'] . '%'" icon="❌" color="red" :trend="$stats['cancellation_rate'] > 20 ? 'مرتفع' : ''" />
        <x-stat-card title="مرضى جدد هذا الشهر" :value="$stats['new_patients_this_month']" icon="🆕" color="green" />
        <x-stat-card title="رسائل AI هذا الشهر" :value="$stats['ai_messages_this_month']" icon="🤖" color="blue" />
        <x-stat-card title="المواعيد الفائتة" :value="$stats['missed_count']" icon="⚠️" color="yellow" :trend="$stats['missed_count'] > 5 ? 'يحتاج متابعة' : ''" />
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Visits Trend Line Chart (Span 2) -->
        <div class="lg:col-span-2 card p-6 flex flex-col justify-between">
            <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                معدل حركة الزيارات الأسبوعية
            </h3>
            <div class="h-64 relative">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
        
        <!-- Appointments Status Donut Chart (Span 1) -->
        <div class="card p-6 flex flex-col justify-between">
            <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg>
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
            <div class="card p-0 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        جدول اليوم
                    </h3>
                    <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">حجز موعد</a>
                </div>

                @if($todayAppointments->isEmpty())
                    <div class="p-8 text-center text-gray-500">
                        <div class="text-4xl mb-3">📭</div>
                        <p>لا توجد مواعيد مجدولة لهذا اليوم.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($todayAppointments as $apt)
                            <div class="p-4 hover:bg-blue-50/50 transition-colors flex items-center justify-between group">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 text-center">
                                        <div class="text-lg font-bold text-blue-600">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i') }}</div>
                                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('A') === 'AM' ? 'ص' : 'م' }}</div>
                                    </div>
                                    <div class="w-px h-10 bg-gray-200"></div>
                                    <div>
                                        <a href="{{ route('patients.show', $apt->patient) }}" class="font-semibold text-gray-900 hover:text-blue-600">{{ $apt->patient->name }}</a>
                                        <div class="flex items-center gap-3 mt-1 text-sm">
                                            <span class="text-gray-500">{{ $apt->type_label }}</span>
                                            <x-status-badge :status="$apt->status" :label="$apt->status_label" />
                                        </div>
                                    </div>
                                </div>

                                <div class="opacity-0 group-hover:opacity-100 transition-opacity flex gap-2">
                                    <a href="{{ route('appointments.show', $apt) }}" class="btn btn-secondary btn-sm">تفاصيل</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Needs Review -->
        <div class="space-y-6">
            <div class="card p-0 border-red-100 shadow-sm shadow-red-100/50 overflow-hidden">
                <div class="px-6 py-4 border-b border-red-100 flex justify-between items-center bg-red-50/50">
                    <h3 class="font-bold text-red-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        تحتاج مراجعتك
                    </h3>
                    @if($needsReviewFollowUps->count() > 0)
                        <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded-full">{{ $needsReviewFollowUps->count() }}</span>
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
                                    <a href="{{ route('patients.show', $followup->patient) }}" class="font-semibold text-gray-900 hover:text-blue-600">{{ $followup->patient->name }}</a>
                                    <span class="text-xs text-gray-400">{{ $followup->reply_received_at?->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-gray-600 line-clamp-2 mb-3 bg-white p-2 rounded border border-gray-100 italic">"{{ $followup->patient_reply }}"</p>
                                <a href="{{ route('follow-ups.index') }}" class="text-sm text-blue-600 font-medium hover:underline flex items-center gap-1">
                                    مراجعة الرد
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @if($needsReviewFollowUps->count() > 5)
                        <div class="p-3 bg-gray-50 text-center border-t border-gray-100">
                            <a href="{{ route('follow-ups.index') }}" class="text-sm font-medium text-blue-600 hover:underline">عرض الكل</a>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="card p-4">
                <h3 class="font-bold text-gray-900 text-sm mb-3">إجراءات سريعة</h3>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('patients.create') }}" class="btn btn-secondary btn-sm text-center">+ إضافة مريض</a>
                    <a href="{{ route('appointments.create') }}" class="btn btn-secondary btn-sm text-center">+ حجز موعد</a>
                    <a href="{{ route('subscription.index') }}" class="btn btn-secondary btn-sm text-center">الاشتراك</a>
                    <a href="{{ route('settings.edit') }}" class="btn btn-secondary btn-sm text-center">الإعدادات</a>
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

