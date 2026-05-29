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

    <!-- Pharmacy Network Insights -->
    <div class="mb-8">
        <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
            </svg>
            تحليلات شبكة الصيدليات وتدفق الروشتات
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Pharmacies -->
            <div class="bg-gradient-to-br from-emerald-50/50 to-white p-6 rounded-2xl shadow-sm border border-emerald-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">إجمالي الصيدليات</span>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_pharmacies']) }}</div>
                <div class="text-xs text-gray-400 mt-1">صيدلية مسجلة في النظام</div>
            </div>

            <!-- Linked Connections -->
            <div class="bg-gradient-to-br from-teal-50/50 to-white p-6 rounded-2xl shadow-sm border border-teal-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-teal-50 text-teal-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">الروابط النشطة</span>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_linked_connections']) }}</div>
                <div class="text-xs text-gray-400 mt-1">ارتباط طبيب بصيدلية</div>
            </div>

            <!-- Dispatched Prescriptions -->
            <div class="bg-gradient-to-br from-blue-50/50 to-white p-6 rounded-2xl shadow-sm border border-blue-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">الروشتات المرسلة</span>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_dispatched_prescriptions']) }}</div>
                <div class="text-xs text-gray-400 mt-1">مشاركتها مع الصيدليات</div>
            </div>

            <!-- Fulfillment Rate -->
            <div class="bg-gradient-to-br from-indigo-50/50 to-white p-6 rounded-2xl shadow-sm border border-indigo-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">معدل الصرف الفعلي</span>
                </div>
                <div class="text-3xl font-bold text-gray-950">{{ $stats['prescription_fulfillment_rate'] }}%</div>
                <div class="mt-2 w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-indigo-600 h-full rounded-full" style="width: {{ $stats['prescription_fulfillment_rate'] }}%"></div>
                </div>
                <div class="text-[10px] text-gray-400 mt-1 flex justify-between">
                    <span>صُرِفَت: {{ number_format($stats['total_completed_prescriptions']) }}</span>
                    <span>معلقة: {{ number_format($stats['total_dispatched_prescriptions'] - $stats['total_completed_prescriptions']) }}</span>
                </div>
            </div>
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
                                <div class="text-xs text-gray-500">{{ $doc->specialty }} - {{ $doc->clinic_name }} | 🏥 الصيدليات: {{ count($doc->default_pharmacy_ids ?? []) }}</div>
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

    <!-- Top Active Pharmacies -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8 mt-8">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                أكثر الصيدليات نشاطاً في المنصة
            </h3>
            <span class="text-xs text-gray-400 font-medium">مرتبة حسب عدد الروشتات المستقبلة</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 font-bold border-b border-gray-100">
                        <th class="p-4">الصيدلية</th>
                        <th class="p-4 text-center">الأطباء المرتبطين</th>
                        <th class="p-4 text-center">الروشتات المستلمة</th>
                        <th class="p-4 text-center">الروشتات المصروفة</th>
                        <th class="p-4 text-center">معدل الصرف</th>
                        <th class="p-4 text-center">تاريخ التسجيل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($topPharmacies as $pharmacy)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-gray-900">{{ $pharmacy['name'] }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ $pharmacy['phone'] }} | {{ $pharmacy['address'] }}</div>
                            </td>
                            <td class="p-4 text-center font-semibold text-gray-700">
                                {{ $pharmacy['linked_doctors_count'] }}
                            </td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-semibold">
                                    {{ $pharmacy['prescriptions_received'] }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 bg-green-50 text-green-700 rounded-full text-xs font-semibold">
                                    {{ $pharmacy['prescriptions_completed'] }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                @php
                                    $rate = $pharmacy['fulfillment_rate'];
                                    $rateColor = 'text-gray-600 bg-gray-55';
                                    if ($rate >= 75) {
                                        $rateColor = 'text-green-705 bg-green-50';
                                    } elseif ($rate >= 40) {
                                        $rateColor = 'text-yellow-705 bg-yellow-50';
                                    } elseif ($rate > 0) {
                                        $rateColor = 'text-red-705 bg-red-50';
                                    }
                                @endphp
                                <span class="px-2 py-0.5 rounded text-xs font-bold {{ $rateColor }}">
                                    {{ $rate }}%
                                </span>
                            </td>
                            <td class="p-4 text-center text-xs text-gray-450">
                                @php
                                    $phModel = \App\Models\Pharmacy::find($pharmacy['id']);
                                @endphp
                                {{ $phModel ? $phModel->created_at->format('Y-m-d') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400">
                                <div class="text-3xl mb-2">🏥</div>
                                لا توجد بيانات صيدليات نشطة حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
