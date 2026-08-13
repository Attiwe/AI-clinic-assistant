<x-app-layout>
    <x-slot name="title">الأشعة والتحاليل - {{ $patient->name }}</x-slot>

    <x-slot name="header">الأشعة والتحاليل للمريض</x-slot>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-6">

        {{-- Page Header Area & Action Buttons --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-3">
                        🩻 الأشعة والتحاليل
                    </h2>
                    <p class="text-gray-500 mt-1 text-sm">
                        المريض: <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:underline font-bold">{{ $patient->name }}</a>
                        — سجل الأشعة والتحاليل المخبرية
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('radiologies.create', $patient) }}" class="w-full sm:w-auto btn btn-primary text-center">
                        + إضافة نتيجة أشعة / تحليل
                    </a>
                    <a href="{{ route('patients.show', $patient) }}" class="w-full sm:w-auto btn btn-secondary text-center">
                        ← العودة لملف المريض
                    </a>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        @php
            $totalCount = $radiologies->total();
            $abnormalCount = $patient->radiologies()->where('status', 'abnormal')->count();
            $pendingCount = $patient->radiologies()->where('status', 'pending')->count();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-blue-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner shrink-0">🩻</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الأشعة والتحاليل</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-inner shrink-0">⚠️</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">نتائج غير طبيعية</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $abnormalCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">⏳</div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">بانتظار النتيجة</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }}</p>
                </div>
            </div>
        </div>

        {{-- Core Controller Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/20 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <span class="text-xl">📋</span>
                    <h3 class="font-bold text-gray-900 text-sm">سجل الفحوصات الطبية للمريض</h3>
                </div>
            </div>

            <div class="p-6 md:p-8" id="radiologies-table-container">
                @include('radiologies.partials.table')
            </div>
        </div>
    </div>
</x-app-layout>
