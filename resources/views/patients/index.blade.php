<x-app-layout>
    <x-slot name="title">إدارة المرضى</x-slot>
    <x-slot name="header">المرضى</x-slot>

    <div class="card p-0 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/50">
            <form action="{{ route('patients.index') }}" method="GET" class="w-full sm:w-96 relative">
                <input type="text" name="search" value="{{ $searchTerm }}" placeholder="ابحث بالاسم، الهاتف، أو الحالة الطبية..." class="form-input pr-10">
                <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </form>
            <a href="{{ route('patients.create') }}" class="btn btn-primary w-full sm:w-auto">
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                إضافة مريض جديد
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>رقم الهاتف</th>
                        <th>العمر / الجنس</th>
                        <th>تاريخ آخر زيارة</th>
                        <th>تنبيهات</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                        <tr class="{{ $patient->is_flagged ? 'bg-red-50/30' : '' }}">
                            <td class="font-medium text-gray-900">
                                <a href="{{ route('patients.show', $patient) }}" class="hover:text-blue-600 flex items-center gap-2">
                                    {{ $patient->name }}
                                    @if($patient->is_flagged)
                                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z" clip-rule="evenodd" /></svg>
                                    @endif
                                </a>
                            </td>
                            <td dir="ltr" class="text-right">{{ $patient->phone }}</td>
                            <td>{{ $patient->age ?? '-' }} / {{ $patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : '-') }}</td>
                            <td>{{ $patient->last_visit_date ? $patient->last_visit_date->format('Y-m-d') : 'جديد' }}</td>
                            <td>
                                <div class="flex gap-1 flex-wrap">
                                    @foreach($patient->smart_alerts as $alert)
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-{{ $alert['level'] === 'critical' ? 'red' : ($alert['level'] === 'warning' ? 'yellow' : 'blue') }}-100 cursor-help" title="{{ $alert['message'] }}">
                                            {{ $alert['icon'] }}
                                        </span>
                                    @endforeach
                                    @if(empty($patient->smart_alerts))
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:underline text-sm">عرض التفاصيل</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">
                                @if($searchTerm)
                                    لا توجد نتائج مطابقة لبحثك.
                                @else
                                    لم تقم بإضافة أي مرضى بعد.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($patients->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $patients->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
