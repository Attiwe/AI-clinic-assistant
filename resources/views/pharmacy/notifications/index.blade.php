<x-pharmacy-layout :pharmacy="$pharmacy">
    <x-slot name="title">الإشعارات</x-slot>
    <x-slot name="header">إشعارات الصيدلية</x-slot>

    <form id="bulk-actions-form" method="POST" action="{{ route('pharmacy.notifications.bulk-destroy') }}">
        @csrf
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 flex-wrap gap-4">
                <div class="flex items-center gap-3">
                    @if($notifications->count() > 0)
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 w-5 h-5 cursor-pointer">
                    @endif
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        كل الإشعارات المستلمة
                    </h3>
                </div>
                
                @if($notifications->count() > 0)
                    <button type="submit" id="delete-selected" class="inline-flex items-center justify-center px-3 py-1.5 bg-red-50 text-red-700 hover:bg-red-100 font-semibold rounded-lg text-xs transition-colors opacity-50 cursor-not-allowed" disabled onclick="return confirm('هل أنت متأكد من حذف الإشعارات المحددة؟')">
                        <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        حذف المحدد
                    </button>
                @endif
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($notifications as $notification)
                    <div class="p-5 hover:bg-gray-50/50 transition-colors {{ is_null($notification->read_at) ? 'bg-emerald-50/20 border-r-4 border-emerald-500' : 'opacity-75' }}">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex items-start gap-3 flex-1 min-w-0">
                                <input type="checkbox" name="ids[]" value="{{ $notification->id }}" class="notification-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 w-4.5 h-4.5 mt-1 cursor-pointer">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-bold text-gray-900 text-sm">{{ $notification->title }}</span>
                                        @if(is_null($notification->read_at))
                                            <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full">جديد</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-600 leading-relaxed">{{ $notification->body }}</p>
                                    <p class="text-[10px] text-gray-400 mt-2 font-medium">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                @if(!is_null($notification->data) && isset($notification->data['prescription_id']))
                                    <a href="{{ route('pharmacy.prescriptions.show', $notification->data['prescription_id']) }}" class="inline-flex items-center justify-center px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg text-xs transition-colors">
                                        عرض الروشتة
                                    </a>
                                @endif
                                @if(is_null($notification->read_at))
                                    <button type="button" onclick="event.preventDefault(); document.getElementById('read-form-{{ $notification->id }}').submit();" class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-emerald-600 flex items-center justify-center transition-colors border border-gray-200/40" title="تحديد كمقروء">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                @endif
                                <!-- Individual Delete Button -->
                                <button type="button" onclick="event.preventDefault(); if(confirm('هل أنت متأكد من حذف هذا الإشعار؟')) { document.getElementById('delete-form-{{ $notification->id }}').submit(); }" class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-red-600 flex items-center justify-center transition-colors border border-gray-200/40" title="حذف الإشعار">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142a2 2 0 01-1.838 2H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-16 text-center text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <p class="text-sm">لا توجد إشعارات حالياً.</p>
                    </div>
                @endforelse
            </div>

            @if($notifications->hasPages())
                <div class="p-6 border-t border-gray-100">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </form>

    <!-- Hidden Helpers Forms -->
    @foreach($notifications as $notification)
        @if(is_null($notification->read_at))
            <form id="read-form-{{ $notification->id }}" action="{{ route('pharmacy.notifications.read', $notification->id) }}" method="POST" class="hidden">
                @csrf
            </form>
        @endif
        <form id="delete-form-{{ $notification->id }}" action="{{ route('pharmacy.notifications.destroy', $notification->id) }}" method="POST" class="hidden">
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
                        deleteBtn.classList.add('hover:bg-red-100');
                    } else {
                        deleteBtn.disabled = true;
                        deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        deleteBtn.classList.remove('hover:bg-red-100');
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
</x-pharmacy-layout>
