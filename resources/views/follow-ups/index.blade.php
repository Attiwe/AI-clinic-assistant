<x-app-layout>
    <x-slot name="title">المتابعات</x-slot>
    <x-slot name="header">المتابعات عبر واتساب</x-slot>

    <!-- Needs Review Section -->
    @if($needsReview->count() > 0)
    <div class="card p-0 overflow-hidden border-red-100 shadow-sm shadow-red-100 mb-8">
        <div class="p-4 bg-red-50 border-b border-red-100 flex items-center justify-between">
            <h3 class="font-bold text-red-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                ردود تحتاج مراجعتك ({{ $needsReview->total() }})
            </h3>
        </div>
        <div class="divide-y divide-red-100">
            @foreach($needsReview as $followup)
                <div class="p-4 bg-white hover:bg-red-50/30 transition-colors flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <a href="{{ route('patients.show', $followup->patient) }}" class="font-bold text-gray-900 hover:text-blue-600">{{ $followup->patient->name }}</a>
                            <span class="text-xs text-gray-500">{{ $followup->reply_received_at?->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100">"{{ $followup->patient_reply }}"</p>
                    </div>
                    <form action="{{ route('follow-ups.review', $followup) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm whitespace-nowrap">تعليم كمقروء</button>
                    </form>
                </div>
            @endforeach
        </div>
        @if($needsReview->hasPages())
            <div class="p-4 border-t border-red-100 bg-white">
                {{ $needsReview->links() }}
            </div>
        @endif
    </div>
    @endif

    <!-- Pending Follow-ups -->
    <div class="card p-0 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-900">متابعات مجدولة (قيد الانتظار)</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>المريض</th>
                        <th>موعد الإرسال</th>
                        <th>تاريخ الزيارة</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pending as $followup)
                        <tr>
                            <td class="font-medium">
                                <a href="{{ route('patients.show', $followup->patient) }}" class="text-gray-900 hover:text-blue-600">{{ $followup->patient->name }}</a>
                            </td>
                            <td>
                                <form action="{{ route('follow-ups.reschedule', $followup) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="datetime-local" name="scheduled_at" value="{{ $followup->scheduled_at->format('Y-m-d\TH:i') }}" class="form-input text-xs py-1 px-2 border rounded w-44" dir="ltr">
                                    <button type="submit" class="btn btn-primary btn-sm py-1 px-2 text-xs">تحديث</button>
                                </form>
                            </td>
                            <td>{{ $followup->appointment->appointment_date->format('Y-m-d') }}</td>
                            <td>
                                <x-status-badge :status="$followup->status" :label="$followup_label ?? $followup->status_label" />
                            </td>
                            <td>
                                @if($followup->status === 'pending')
                                    <form action="{{ route('follow-ups.send', $followup) }}" method="POST" class="inline mr-3">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-700 font-bold text-xs ml-2">
                                            إرسال الآن
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('follow-ups.destroy', $followup) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء هذه المتابعة المجدولة؟');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-xs">
                                        إلغاء المتابعة
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-500">لا توجد رسائل متابعة مجدولة.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($pending->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $pending->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
