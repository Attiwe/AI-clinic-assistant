<x-admin-layout>
    <x-slot name="title">نظرة عامة على المنصة</x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">إجمالي الأطباء</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_doctors'] }}</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">باقة PRO</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['pro_doctors'] }}</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-yellow-50 text-yellow-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">الفترة التجريبية</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['trial_doctors'] }}</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">دخل شهري تقديري</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['estimated_monthly_revenue']) }} ج.م</div>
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
                                <div class="font-bold text-gray-900 text-sm">{{ $doc->name }}</div>
                                <div class="text-xs text-gray-500">{{ $doc->specialty }} - {{ $doc->clinic_name }}</div>
                            </div>
                        </div>
                        <div class="text-left">
                            <span class="inline-block px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider {{ $doc->subscription_plan === 'pro' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $doc->subscription_plan }}
                            </span>
                            <div class="text-[10px] text-gray-400 mt-1">{{ $doc->created_at->format('Y-m-d') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- System Alerts/Stats -->
        <div class="bg-slate-900 rounded-2xl shadow-sm p-8 text-white">
            <h3 class="font-bold text-xl mb-6">حالة المنصة</h3>
            <div class="space-y-6">
                <div class="flex justify-between items-center p-4 bg-slate-800 rounded-xl">
                    <span class="text-slate-400">حسابات معطلة</span>
                    <span class="text-2xl font-bold text-red-400">{{ $stats['total_doctors'] - $stats['active_doctors'] }}</span>
                </div>
                <div class="flex justify-between items-center p-4 bg-slate-800 rounded-xl">
                    <span class="text-slate-400">اشتراكات منتهية</span>
                    <span class="text-2xl font-bold text-orange-400">{{ $stats['expired_doctors'] }}</span>
                </div>
                <div class="mt-8 p-6 bg-blue-600/20 border border-blue-500/30 rounded-2xl">
                    <p class="text-sm text-blue-200 leading-relaxed italic">
                        "ملاحظة: يتم تقدير الدخل الشهري بناءً على عدد المشتركين في باقة PRO (500 ج.م شهرياً)."
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
