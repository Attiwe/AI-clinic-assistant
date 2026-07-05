<x-provider-layout :title="'الطلبات'" :header="'إدارة الطلبات'">
    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('provider.requests.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-medium text-gray-600 mb-1">بحث</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="رقم الطلب، اسم المريض..."
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="min-w-[140px]">
                <label class="block text-xs font-medium text-gray-600 mb-1">الحالة</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">الكل</option>
                    @foreach(\App\Enums\ServiceRequestStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-[120px]">
                <label class="block text-xs font-medium text-gray-600 mb-1">الاستعجال</label>
                <select name="urgency" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">الكل</option>
                    @foreach(\App\Enums\ServiceRequestUrgency::cases() as $urgency)
                        <option value="{{ $urgency->value }}" {{ request('urgency') == $urgency->value ? 'selected' : '' }}>{{ $urgency->label() }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">بحث</button>
            <a href="{{ route('provider.requests.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">إعادة تعيين</a>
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
                        <th class="text-right px-5 py-3 font-medium">الطبيب</th>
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
                        <td class="px-5 py-3 text-gray-600">{{ $request->doctor?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $request->title }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1 text-xs">{{ $request->urgency->icon() }} {{ $request->urgency->label() }}</span>
                        </td>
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
                            <a href="{{ route('provider.requests.show', $request) }}" class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">عرض</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-gray-400">لا توجد طلبات.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($serviceRequests->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $serviceRequests->withQueryString()->links() }}
        </div>
        @endif
    </div>
</x-provider-layout>
