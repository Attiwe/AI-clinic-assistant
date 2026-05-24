<x-admin-layout>
    <x-slot name="title">نظرة عامة على المنصة</x-slot>

    <!-- Main Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">إجمالي الأطباء</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_doctors'] }}</div>
            <div class="text-xs text-gray-400 mt-1">{{ $stats['new_doctors_this_month'] }} جديد هذا الشهر</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">دخل شهري تقديري</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['estimated_monthly_revenue']) }} ج.م</div>
            <div class="text-xs text-gray-400 mt-1">بناءً على الاشتراكات الفعلية</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">إجمالي المرضى</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_patients']) }}</div>
            <div class="text-xs text-gray-400 mt-1">عبر جميع العيادات</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">إجمالي المواعيد</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_appointments']) }}</div>
            <div class="text-xs text-gray-400 mt-1">عبر المنصة</div>
        </div>
    </div>

    <!-- Subscription Breakdown -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-yellow-50 border border-yellow-100 p-4 rounded-xl text-center">
            <div class="text-2xl font-bold text-yellow-700">{{ $stats['trial_doctors'] }}</div>
            <div class="text-xs text-yellow-600 font-medium mt-1">تجريبي</div>
        </div>
        <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl text-center">
            <div class="text-2xl font-bold text-blue-700">{{ $stats['basic_doctors'] }}</div>
            <div class="text-xs text-blue-600 font-medium mt-1">أساسي — 299 ج.م</div>
        </div>
        <div class="bg-green-50 border border-green-100 p-4 rounded-xl text-center">
            <div class="text-2xl font-bold text-green-700">{{ $stats['pro_doctors'] }}</div>
            <div class="text-xs text-green-600 font-medium mt-1">احترافي — 599 ج.م</div>
        </div>
        <div class="bg-purple-50 border border-purple-100 p-4 rounded-xl text-center">
            <div class="text-2xl font-bold text-purple-700">{{ $stats['clinic_doctors'] }}</div>
            <div class="text-xs text-purple-600 font-medium mt-1">عيادة متكاملة — 1,499 ج.م</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Growth Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-4">نمو التسجيلات — آخر 6 أشهر</h3>
            <div class="relative h-[320px]">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <!-- System Alerts -->
        <div class="bg-slate-900 rounded-2xl shadow-sm p-6 text-white">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                تنبيهات النظام
            </h3>
            <div class="space-y-3">
                @forelse($systemAlerts as $alert)
                    <div class="flex items-center gap-3 p-3 rounded-xl
                        {{ $alert['type'] === 'danger' ? 'bg-red-500/20 border border-red-500/30' : '' }}
                        {{ $alert['type'] === 'warning' ? 'bg-yellow-500/20 border border-yellow-500/30' : '' }}
                        {{ $alert['type'] === 'info' ? 'bg-slate-700/50 border border-slate-600/30' : '' }}
                    ">
                        <span class="text-xl">{{ $alert['icon'] }}</span>
                        <span class="text-sm font-medium text-slate-200">{{ $alert['message'] }}</span>
                    </div>
                @empty
                    <div class="p-4 text-center">
                        <div class="text-3xl mb-2">✅</div>
                        <p class="text-sm text-slate-400">لا توجد تنبيهات — النظام يعمل بشكل طبيعي</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6 pt-4 border-t border-slate-700 space-y-3">
                <div class="flex justify-between items-center p-3 bg-slate-800 rounded-xl">
                    <span class="text-slate-400 text-sm">اشتراكات منتهية</span>
                    <span class="text-lg font-bold text-orange-400">{{ $stats['expired_doctors'] }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-800 rounded-xl">
                    <span class="text-slate-400 text-sm">جديد هذا الأسبوع</span>
                    <span class="text-lg font-bold text-green-400">{{ $stats['new_doctors_this_week'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Doctors -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-900">آخر الأطباء المنضمين</h3>
                <a href="{{ route('admin.doctors.index') }}" class="text-blue-600 text-sm font-medium hover:underline">عرض الكل</a>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($recentDoctors as $doc)
                    <div class="p-4 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold">
                                {{ mb_substr($doc->name, 0, 1) }}
                            </div>
                            <div>
                                <a href="{{ route('admin.doctors.show', $doc) }}" class="font-bold text-gray-900 text-sm hover:text-blue-600 transition-colors">{{ $doc->name }}</a>
                                <div class="text-xs text-gray-500">{{ $doc->specialty }} - {{ $doc->clinic_name }}</div>
                            </div>
                        </div>
                        <div class="text-left">
                            @php
                                $planColors = [
                                    'trial' => 'bg-yellow-100 text-yellow-700',
                                    'basic' => 'bg-blue-100 text-blue-700',
                                    'pro' => 'bg-green-100 text-green-700',
                                    'clinic' => 'bg-purple-100 text-purple-700',
                                ];
                                $planLabels = ['trial' => 'تجريبي', 'basic' => 'أساسي', 'pro' => 'احترافي', 'clinic' => 'عيادة'];
                            @endphp
                            <span class="inline-block px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider {{ $planColors[$doc->subscription_plan] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $planLabels[$doc->subscription_plan] ?? $doc->subscription_plan }}
                            </span>
                            <div class="text-[10px] text-gray-400 mt-1">{{ $doc->created_at->format('Y-m-d') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Revenue Breakdown -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-6">تفاصيل الدخل الشهري</h3>
            <div class="space-y-4">
                @php
                    $revenueBreakdown = [
                        ['plan' => 'أساسي', 'count' => $stats['basic_doctors'], 'price' => 299, 'color' => 'blue'],
                        ['plan' => 'احترافي', 'count' => $stats['pro_doctors'], 'price' => 599, 'color' => 'green'],
                        ['plan' => 'عيادة متكاملة', 'count' => $stats['clinic_doctors'], 'price' => 1499, 'color' => 'purple'],
                    ];
                @endphp

                @foreach($revenueBreakdown as $item)
                    <div class="flex items-center justify-between p-4 bg-{{ $item['color'] }}-50 rounded-xl border border-{{ $item['color'] }}-100">
                        <div>
                            <div class="font-bold text-gray-900 text-sm">{{ $item['plan'] }}</div>
                            <div class="text-xs text-gray-500">{{ $item['count'] }} طبيب × {{ number_format($item['price']) }} ج.م</div>
                        </div>
                        <div class="text-lg font-bold text-{{ $item['color'] }}-700">
                            {{ number_format($item['count'] * $item['price']) }} ج.م
                        </div>
                    </div>
                @endforeach

                <div class="flex items-center justify-between p-4 bg-slate-900 rounded-xl mt-2">
                    <span class="font-bold text-white">الإجمالي الشهري</span>
                    <span class="text-2xl font-bold text-emerald-400">{{ number_format($stats['estimated_monthly_revenue']) }} ج.م</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('growthChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'تسجيلات جديدة',
                        data: @json($chartValues),
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1,
                        borderRadius: 8,
                        barPercentage: 0.6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 11 } },
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        },
                        x: {
                            ticks: { font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>
</x-admin-layout>
