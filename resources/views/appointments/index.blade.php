<x-app-layout>
    <x-slot name="title">المواعيد</x-slot>
    <x-slot name="header">إدارة المواعيد</x-slot>

    <div class="card p-0 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-900">كل المواعيد</h3>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                حجز موعد جديد
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>المريض</th>
                        <th>التاريخ</th>
                        <th>الوقت</th>
                        <th>النوع</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $apt)
                        <tr>
                            <td class="font-medium">
                                <a href="{{ route('patients.show', $apt->patient) }}" class="text-gray-900 hover:text-blue-600">{{ $apt->patient->name }}</a>
                            </td>
                            <td dir="ltr" class="text-right">{{ $apt->appointment_date->format('Y-m-d') }}</td>
                            <td dir="ltr" class="text-right">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</td>
                            <td>{{ $apt->type_label }}</td>
                            <td>
                                <x-status-badge :status="$apt->status" :label="$apt->status_label" />
                            </td>
                            <td>
                                <a href="{{ route('appointments.show', $apt) }}" class="text-blue-600 hover:underline text-sm">التفاصيل</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">لا توجد مواعيد حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($appointments->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
