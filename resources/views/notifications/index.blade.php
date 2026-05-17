<x-app-layout>
    <x-slot name="title">الإشعارات</x-slot>
    <x-slot name="header">الإشعارات والتنبيهات</x-slot>

    <div class="card p-0 overflow-hidden max-w-4xl mx-auto">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                كل الإشعارات
            </h3>
            @if($notifications->whereNull('read_at')->count() > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">تحديد الكل كمقروء</button>
                </form>
            @endif
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($notifications as $notification)
                <div class="p-4 hover:bg-gray-50 transition-colors {{ is_null($notification->read_at) ? 'bg-blue-50/30 border-r-4 border-blue-400' : 'opacity-70' }}">
                    <div class="flex justify-between items-start gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                @php
                                    $priorityColor = match($notification->priority) {
                                        'critical' => 'text-red-600',
                                        'high' => 'text-orange-500',
                                        'normal' => 'text-gray-700',
                                        default => 'text-gray-500',
                                    };
                                @endphp
                                <span class="font-bold {{ $priorityColor }}">{{ $notification->title }}</span>
                                @if(is_null($notification->read_at))
                                    <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-1.5 py-0.5 rounded">جديد</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600">{{ $notification->body }}</p>
                            <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if(!is_null($notification->data) && isset($notification->data['patient_id']))
                                <a href="{{ route('patients.show', $notification->data['patient_id']) }}" class="text-blue-600 text-xs hover:underline">عرض المريض</a>
                            @endif
                            @if(is_null($notification->read_at))
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-gray-400 hover:text-blue-600 p-1" title="تحديد كمقروء">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </button>
                                </form>
                            @endif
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
</x-app-layout>
