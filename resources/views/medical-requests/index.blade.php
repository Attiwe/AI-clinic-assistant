<x-app-layout>
    <x-slot name="title">طلبات الفحوصات - {{ $patient->name }}</x-slot>

    <x-slot name="header">طلبات الفحوصات الطبية للمريض</x-slot>

    <div class="relative min-h-[80vh] bg-gradient-to-br from-indigo-50/40 via-white to-indigo-50/20 p-1 md:p-4 rounded-[2rem] shadow-sm space-y-6">

        {{-- Page Header Area & Action Buttons --}}
        <div class="bg-white rounded-3xl border border-gray-100 p-6 md:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-3">
                        <x-icon name="file-medical" class="w-6 h-6 text-indigo-600" /> طلبات الفحوصات الخارجية
                    </h2>
                    <p class="text-gray-500 mt-1 text-sm">
                        المريض: <a href="{{ route('patients.show', $patient) }}" class="text-indigo-600 hover:underline font-bold">{{ $patient->name }}</a>
                        — الفحوصات والتحاليل المرسلة لمراكز الخدمات
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('medical-requests.create', $patient) }}" class="w-full sm:w-auto btn btn-primary text-center">
                        + إنشاء طلب فحص جديد
                    </a>
                    <a href="{{ route('patients.show', $patient) }}" class="w-full sm:w-auto btn btn-secondary text-center">
                        ← العودة لملف المريض
                    </a>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        @php
            $totalCount = $patient->medicalRequests()->count();
            $pendingCount = $patient->medicalRequests()->whereIn('status', ['pending', 'received', 'under_review', 'in_progress'])->count();
            $completedCount = $patient->medicalRequests()->where('status', 'completed')->count();
            $patientArchivedCount = $patient->medicalRequests()->onlyTrashed()->count();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-indigo-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-indigo-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <x-icon name="folder-open" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">إجمالي الطلبات</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-amber-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <x-icon name="hourglass-half" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">تحت التنفيذ</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-emerald-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <x-icon name="circle-check" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">مكتملة</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $completedCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-rose-50 shadow-sm flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/5 hover:-translate-y-0.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-inner shrink-0">
                    <x-icon name="trash" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400">الأرشيف</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1">{{ $patientArchivedCount }}</p>
                </div>
            </div>
        </div>

        {{-- Core Controller Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-indigo-900/5 border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100/60 bg-gray-50/20 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-2">
                    <x-icon name="clipboard-list" class="w-4 h-4 text-slate-400" />
                    <h3 class="font-bold text-gray-900 text-sm">سجل الفحوصات الطبية للمريض</h3>
                </div>
                <div class="flex items-center gap-1 bg-gray-100 p-1.5 rounded-2xl border border-gray-200/50 self-start sm:self-auto shrink-0 shadow-inner">
                    <a href="{{ route('medical-requests.index', $patient) }}" class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all {{ empty($statusFilter) ? 'bg-white text-indigo-600 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">النشطة</a>
                    <a href="{{ route('medical-requests.index', ['patient' => $patient, 'status' => 'archived']) }}" class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all {{ $statusFilter === 'archived' ? 'bg-white text-rose-600 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">📦 الأرشيف ({{ $patientArchivedCount }})</a>
                </div>
            </div>

            <div class="p-6 md:p-8" id="requests-table-container">
                @include('medical-requests.partials.table', ['medicalRequests' => $medicalRequests])
            </div>
        </div>
    </div>
</x-app-layout>
