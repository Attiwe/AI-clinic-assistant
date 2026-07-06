<x-app-layout>
    <x-slot name="title">الإشعارات</x-slot>
    <x-slot name="header">الإشعارات والتنبيهات</x-slot>

    <form id="bulk-actions-form" method="POST" action="{{ route('notifications.bulk-destroy') }}">
        @csrf
        <div class="card p-0 overflow-hidden max-w-4xl mx-auto">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 flex-wrap gap-4">
                <div class="flex items-center gap-3">
                    @if($notifications->count() > 0)
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-5 h-5 cursor-pointer">
                    @endif
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        كل الإشعارات
                    </h3>
                </div>
                <div class="flex items-center gap-2">
                    @if($notifications->count() > 0)
                        <button type="submit" id="delete-selected" class="btn btn-danger btn-sm flex items-center gap-1.5 opacity-50 cursor-not-allowed" disabled onclick="return confirm('هل أنت متأكد من حذف الإشعارات المحددة؟')">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            حذف المحدد
                        </button>
                    @endif
                    @if($notifications->whereNull('read_at')->count() > 0)
                        <button type="button" onclick="document.getElementById('read-all-form').submit();" class="btn btn-secondary btn-sm">تحديد الكل كمقروء</button>
                    @endif
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($notifications as $notification)
                    <div class="p-4 hover:bg-gray-50 transition-colors {{ is_null($notification->read_at) ? 'bg-blue-50/30 border-r-4 border-blue-400' : 'opacity-70' }}">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex items-start gap-3 flex-1 min-w-0">
                                <input type="checkbox" name="ids[]" value="{{ $notification->id }}" class="notification-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4.5 h-4.5 mt-1 cursor-pointer">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        @php
                                            $priorityColor = match($notification->priority) {
                                                'critical' => 'text-red-600',
                                                'high' => 'text-orange-500',
                                                'normal' => 'text-gray-700',
                                                default => 'text-gray-500',
                                            };
                                            $typeIcon = match($notification->type) {
                                                'new_online_booking' => '<svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>',
                                                'appointment_booked' => '<svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>',
                                                'whatsapp_quota_warning' => '<svg class="w-4 h-4 text-yellow-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
                                                'whatsapp_quota_exhausted' => '<svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                                                default => '<svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>',
                                            };
                                        @endphp
                                        {!! $typeIcon !!}
                                        <a href="{{ route('notifications.click', $notification->id) }}" class="font-bold {{ $priorityColor }} hover:underline hover:text-blue-650 transition-colors">
                                            {{ $notification->title }}
                                        </a>
                                        @if(is_null($notification->read_at))
                                            <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-1.5 py-0.5 rounded">جديد</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $notification->body }}</p>
                                    <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if($notification->type === 'ai_escalation')
                                    <a href="{{ route('notifications.click', $notification->id) }}" class="text-indigo-600 text-xs font-bold hover:underline">عرض المتابعة</a>
                                @elseif(in_array($notification->type, ['new_online_booking', 'appointment_booked']))
                                    <a href="{{ route('notifications.click', $notification->id) }}" class="text-green-600 text-xs font-bold hover:underline">عرض المواعيد</a>
                                @elseif($notification->type === 'medical_request_status_changed')
                                    <a href="{{ route('notifications.click', $notification->id) }}" class="text-blue-600 text-xs font-bold hover:underline">عرض الفحص</a>
                                @endif
                                @if(!is_null($notification->data) && isset($notification->data['patient_id']))
                                    <a href="{{ route('patients.show', $notification->data['patient_id']) }}" class="text-blue-650 text-xs hover:underline">عرض المريض</a>
                                @endif
                                @if(is_null($notification->read_at))
                                    <button type="button" onclick="event.preventDefault(); document.getElementById('read-form-{{ $notification->id }}').submit();" class="text-gray-400 hover:text-blue-600 p-1" title="تحديد كمقروء">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </button>
                                @endif
                                <!-- Individual Delete Button -->
                                <button type="button" onclick="event.preventDefault(); if(confirm('هل أنت متأكد من حذف هذا الإشعار؟')) { document.getElementById('delete-form-{{ $notification->id }}').submit(); }" class="text-gray-400 hover:text-red-600 p-1" title="حذف الإشعار">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        <p>لا توجد إشعارات لعرضها.</p>
                    </div>
                @endforelse
            </div>

            @if($notifications->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </form>

    <!-- Hidden Helpers Forms -->
    @if($notifications->whereNull('read_at')->count() > 0)
        <form id="read-all-form" action="{{ route('notifications.read-all') }}" method="POST" class="hidden">
            @csrf
        </form>
    @endif

    @foreach($notifications as $notification)
        @if(is_null($notification->read_at))
            <form id="read-form-{{ $notification->id }}" action="{{ route('notifications.read', $notification->id) }}" method="POST" class="hidden">
                @csrf
            </form>
        @endif
        <form id="delete-form-{{ $notification->id }}" action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAllCheckbox = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.notification-checkbox');
            const deleteBtn = document.getElementById('delete-selected');

            function updateDeleteButtonState() {
                const checkedCount = document.querySelectorAll('.notification-checkbox:checked').length;
                if (deleteBtn) {
                    if (checkedCount > 0) {
                        deleteBtn.disabled = false;
                        deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        deleteBtn.classList.add('hover:bg-red-700');
                    } else {
                        deleteBtn.disabled = true;
                        deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        deleteBtn.classList.remove('hover:bg-red-700');
                    }
                }
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function () {
                    checkboxes.forEach(cb => {
                        cb.checked = selectAllCheckbox.checked;
                    });
                    updateDeleteButtonState();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    updateDeleteButtonState();
                    
                    const allChecked = Array.from(checkboxes).every(c => c.checked);
                    const someChecked = Array.from(checkboxes).some(c => c.checked);
                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = allChecked;
                        selectAllCheckbox.indeterminate = someChecked && !allChecked;
                    }
                });
            });
        });
    </script>
</x-app-layout>
