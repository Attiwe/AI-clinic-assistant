<x-app-layout>
    <x-slot name="title">لوحة الحسابات</x-slot>
    <x-slot name="header">💰 لوحة الحسابات</x-slot>

    {{-- Period Selector --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2 bg-white rounded-xl px-1.5 py-1.5 border border-gray-100 shadow-sm">
            @foreach(['today' => 'اليوم', 'week' => 'الأسبوع', 'month' => 'الشهر', 'year' => 'السنة'] as $key => $label)
                <a href="{{ route('accounting.dashboard', ['period' => $key]) }}"
                    class="px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 {{ $period === $key ? 'bg-violet-600 text-white shadow-md' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800' }}"
                    id="period-{{ $key }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('accounting.transactions') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all shadow-sm" id="btn-transactions">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                سجل المعاملات
            </a>
            <a href="{{ route('accounting.report-pdf', ['from' => $from, 'to' => $to]) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-violet-600 text-white text-sm font-semibold rounded-xl hover:bg-violet-700 transition-all shadow-md" id="btn-report-pdf">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                تقرير PDF
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {{-- Today Income --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-today-income">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 8v1" /></svg>
                </div>
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">إيرادات اليوم</span>
            </div>
            <p class="text-2xl font-black text-gray-900">{{ number_format($todaySummary['total_income'], 2) }} <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
        </div>

        {{-- Today Expenses --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-today-expenses">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-400 to-rose-600 flex items-center justify-center shadow-lg shadow-rose-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-lg">مصروفات اليوم</span>
            </div>
            <p class="text-2xl font-black text-gray-900">{{ number_format($todaySummary['total_expenses'], 2) }} <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
        </div>

        {{-- Period Net Profit --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-net-profit">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center shadow-lg shadow-violet-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <span class="text-xs font-bold text-violet-600 bg-violet-50 px-2 py-1 rounded-lg">صافي الربح</span>
            </div>
            <p class="text-2xl font-black {{ $summary['net_profit'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ number_format($summary['net_profit'], 2) }} <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
        </div>

        {{-- Cash Register --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition-shadow" id="card-cash-register">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                </div>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">
                    {{ $todayRegister->is_closed ? '🔒 مغلقة' : '🟢 مفتوحة' }}
                </span>
            </div>
            <p class="text-2xl font-black text-gray-900">{{ number_format($todayRegister->cash_in_hand, 2) }} <span class="text-sm font-semibold text-gray-400">ج.م</span></p>
            <p class="text-xs text-gray-400 mt-1">خزينة اليوم</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Revenue Distribution Chart --}}
        <div class="lg:col-span-1 bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="revenue-chart-container">
            <h3 class="text-base font-bold text-gray-800 mb-4">📊 توزيع الإيرادات</h3>
            <div class="flex justify-center">
                <canvas id="revenueChart" width="250" height="250"></canvas>
            </div>
            <div class="mt-4 space-y-2">
                @php
                    $categoryColors = ['appointment_fee' => '#10b981', 'medicine_sale' => '#6366f1', 'orthodontic_payment' => '#f59e0b', 'other_income' => '#8b5cf6'];
                    $categoryLabels = \App\Models\Transaction::INCOME_CATEGORIES;
                @endphp
                @foreach($summary['by_category'] as $cat => $total)
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full" style="background: {{ $categoryColors[$cat] ?? '#94a3b8' }}"></div>
                            <span class="text-gray-600">{{ $categoryLabels[$cat] ?? $cat }}</span>
                        </div>
                        <span class="font-bold text-gray-800">{{ number_format((float)$total, 2) }} ج.م</span>
                    </div>
                @endforeach
                @if(empty($summary['by_category']))
                    <p class="text-center text-gray-400 text-sm py-4">لا توجد إيرادات في هذه الفترة</p>
                @endif
            </div>
        </div>

        {{-- 7-Day Trend Chart --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="trend-chart-container">
            <h3 class="text-base font-bold text-gray-800 mb-4">📈 اتجاه الإيرادات والمصروفات — آخر 7 أيام</h3>
            <canvas id="trendChart" height="120"></canvas>
        </div>
    </div>

    {{-- P&L Summary + Recent Transactions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- P&L --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="pnl-summary">
            <h3 class="text-base font-bold text-gray-800 mb-4">📋 الأرباح والخسائر</h3>

            <div class="space-y-3 mb-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm font-semibold text-gray-600">إجمالي الإيرادات</span>
                    <span class="text-sm font-bold text-emerald-600">+{{ number_format($pnl['total_revenue'], 2) }} ج.م</span>
                </div>
                @foreach($pnl['revenue'] as $cat => $total)
                    <div class="flex items-center justify-between py-1 pr-4">
                        <span class="text-xs text-gray-500">{{ \App\Models\Transaction::INCOME_CATEGORIES[$cat] ?? $cat }}</span>
                        <span class="text-xs font-semibold text-gray-600">{{ number_format((float)$total, 2) }} ج.م</span>
                    </div>
                @endforeach
            </div>

            <div class="space-y-3 mb-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm font-semibold text-gray-600">إجمالي المصروفات</span>
                    <span class="text-sm font-bold text-rose-600">-{{ number_format($pnl['total_expenses'], 2) }} ج.م</span>
                </div>
                @foreach($pnl['expenses'] as $cat => $total)
                    <div class="flex items-center justify-between py-1 pr-4">
                        <span class="text-xs text-gray-500">{{ \App\Models\Transaction::EXPENSE_CATEGORIES[$cat] ?? $cat }}</span>
                        <span class="text-xs font-semibold text-gray-600">{{ number_format((float)$total, 2) }} ج.م</span>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between py-3 border-t-2 border-gray-200 mt-2">
                <span class="text-base font-bold text-gray-900">صافي الربح</span>
                <span class="text-base font-black {{ $pnl['net_profit'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ number_format($pnl['net_profit'], 2) }} ج.م</span>
            </div>
        </div>

        {{-- Recent Transactions --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="recent-transactions">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-800">🔄 آخر المعاملات</h3>
                <a href="{{ route('accounting.transactions') }}" class="text-xs font-semibold text-violet-600 hover:underline">عرض الكل →</a>
            </div>

            @forelse($recentTransactions as $t)
                <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center {{ $t->type === 'income' ? 'bg-emerald-50 text-emerald-600' : ($t->type === 'expense' ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600') }}">
                            @if($t->type === 'income')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" /></svg>
                            @elseif($t->type === 'expense')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" /></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $t->category_label }}</p>
                            <p class="text-xs text-gray-400">{{ $t->patient?->name ?? '—' }} · {{ $t->transaction_date->format('m/d') }}</p>
                        </div>
                    </div>
                    <span class="text-sm font-bold {{ $t->type === 'income' ? 'text-emerald-600' : ($t->type === 'expense' ? 'text-rose-600' : 'text-amber-600') }}">
                        {{ $t->formatted_amount }}
                    </span>
                </div>
            @empty
                <div class="text-center py-8">
                    <p class="text-gray-400 text-sm">لا توجد معاملات بعد</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Charts JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Revenue Donut Chart
            const revenueData = @json($summary['by_category']);
            const categoryLabels = @json(\App\Models\Transaction::INCOME_CATEGORIES);
            const categoryColors = {'appointment_fee': '#10b981', 'medicine_sale': '#6366f1', 'orthodontic_payment': '#f59e0b', 'other_income': '#8b5cf6'};

            const labels = Object.keys(revenueData).map(k => categoryLabels[k] || k);
            const values = Object.values(revenueData);
            const colors = Object.keys(revenueData).map(k => categoryColors[k] || '#94a3b8');

            if (values.length > 0) {
                new Chart(document.getElementById('revenueChart'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: colors,
                            borderWidth: 0,
                            hoverOffset: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        cutout: '65%',
                        plugins: {
                            legend: { display: false },
                        }
                    }
                });
            }

            // 7-Day Trend Chart
            const trendData = @json($dailyTrend);
            new Chart(document.getElementById('trendChart'), {
                type: 'bar',
                data: {
                    labels: trendData.map(d => d.day),
                    datasets: [
                        {
                            label: 'إيرادات',
                            data: trendData.map(d => d.income),
                            backgroundColor: 'rgba(16, 185, 129, 0.8)',
                            borderRadius: 6,
                        },
                        {
                            label: 'مصروفات',
                            data: trendData.map(d => d.expenses),
                            backgroundColor: 'rgba(244, 63, 94, 0.8)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } }
                    },
                    plugins: {
                        legend: { position: 'top', labels: { font: { family: 'inherit' } } },
                    }
                }
            });
        });
    </script>
</x-app-layout>
