<x-app-layout>
    <x-slot name="title">طلبات الخدمات الطبية</x-slot>
    <x-slot name="header">طلبات الخدمات الطبية</x-slot>

    <div class="space-y-6">
        {{-- Navigation Tabs --}}
        <div class="flex border-b border-gray-200">
            <a href="{{ route('service-requests.index') }}" class="px-6 py-3 text-sm font-bold text-blue-600 border-b-2 border-blue-600">طلبات الخدمات المرسلة</a>
            <a href="{{ route('service-requests.providers.directory') }}" class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">دليل مزودي الخدمات</a>
        </div>

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">طلبات الخدمات الطبية</h1>
                <p class="text-sm text-gray-500 mt-1">إدارة طلبات الأشعة والتحاليل والخدمات المرسلة لمزودي الخدمات</p>
            </div>
            <a href="{{ route('service-requests.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-medium hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                طلب خدمة جديد
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <p class="text-xs text-gray-500">الكل</p>
                <p class="text-xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <p class="text-xs text-gray-500">مسودات</p>
                <p class="text-xl font-bold text-gray-500">{{ $stats['draft'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-yellow-100 shadow-sm text-center">
                <p class="text-xs text-yellow-600">بانتظار</p>
                <p class="text-xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-orange-100 shadow-sm text-center">
                <p class="text-xs text-orange-600">قيد التنفيذ</p>
                <p class="text-xl font-bold text-orange-600">{{ $stats['in_progress'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-green-100 shadow-sm text-center">
                <p class="text-xs text-green-600">مكتملة</p>
                <p class="text-xl font-bold text-green-600">{{ $stats['completed'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-red-100 shadow-sm text-center">
                <p class="text-xs text-red-600">مرفوضة</p>
                <p class="text-xl font-bold text-red-600">{{ $stats['rejected'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <p class="text-xs text-gray-500">ملغية</p>
                <p class="text-xl font-bold text-gray-400">{{ $stats['cancelled'] }}</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <form method="GET" action="{{ route('service-requests.index') }}" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">بحث</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="رقم الطلب، عنوان، اسم مريض..."
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="min-w-[140px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">الحالة</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
                        <option value="">الكل</option>
                        @foreach(\App\Enums\ServiceRequestStatus::cases() as $status)
                            <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">بحث</button>
                <a href="{{ route('service-requests.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">إعادة تعيين</a>
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-right px-5 py-3 font-medium">رقم الطلب</th>
                            <th class="text-right px-5 py-3 font-medium">المريض</th>
                            <th class="text-right px-5 py-3 font-medium">مزود الخدمة</th>
                            <th class="text-right px-5 py-3 font-medium">الخدمة</th>
                            <th class="text-right px-5 py-3 font-medium">الاستعجال</th>
                            <th class="text-right px-5 py-3 font-medium">الحالة</th>
                            <th class="text-right px-5 py-3 font-medium">التاريخ</th>
                            <th class="text-center px-5 py-3 font-medium">إجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($serviceRequests as $request)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-5 py-3 font-mono text-xs text-blue-600">{{ $request->request_number }}</td>
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $request->patient?->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $request->provider?->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $request->title }}</td>
                            <td class="px-5 py-3">{{ $request->urgency->icon() }} {{ $request->urgency->label() }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ match($request->status->color()) {
                                        'green' => 'bg-green-100 text-green-700',
                                        'yellow' => 'bg-yellow-100 text-yellow-700',
                                        'red' => 'bg-red-100 text-red-700',
                                        'blue' => 'bg-blue-100 text-blue-700',
                                        'orange' => 'bg-orange-100 text-orange-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    } }}">
                                    {{ $request->status->icon() }} {{ $request->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">{{ $request->created_at->format('Y-m-d') }}</td>
                            <td class="px-5 py-3 text-center">
                                <a href="{{ route('service-requests.show', $request) }}" class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">عرض</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-gray-400">لا توجد طلبات خدمات حالياً.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($serviceRequests->hasPages())
            <div class="p-4 border-t border-gray-100">{{ $serviceRequests->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
