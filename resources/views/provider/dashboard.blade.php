<x-provider-layout :title="'لوحة التحكم'" :header="'لوحة التحكم'">
    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-xs text-gray-500 mb-1">إجمالي الطلبات</p>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-yellow-100 shadow-sm">
            <p class="text-xs text-yellow-600 mb-1">طلبات جديدة</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['new'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-indigo-100 shadow-sm">
            <p class="text-xs text-indigo-600 mb-1">مقبولة</p>
            <p class="text-2xl font-bold text-indigo-600">{{ $stats['accepted'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-orange-100 shadow-sm">
            <p class="text-xs text-orange-600 mb-1">قيد التنفيذ</p>
            <p class="text-2xl font-bold text-orange-600">{{ $stats['in_progress'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-green-100 shadow-sm">
            <p class="text-xs text-green-600 mb-1">مكتملة</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['completed'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-blue-100 shadow-sm">
            <p class="text-xs text-blue-600 mb-1">مكتملة اليوم</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['completed_today'] }}</p>
        </div>
    </div>

    {{-- Recent Requests --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">أحدث الطلبات</h3>
            <a href="{{ route('provider.requests.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">عرض الكل ←</a>
        </div>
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
                    @forelse($recentRequests as $request)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 font-mono text-xs text-blue-600">{{ $request->request_number }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $request->patient?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $request->doctor?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $request->title }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1 text-xs">
                                {{ $request->urgency->icon() }}
                                <span class="font-medium">{{ $request->urgency->label() }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                {{ match($request->status->color()) {
                                    'green' => 'bg-green-100 text-green-700',
                                    'yellow' => 'bg-yellow-100 text-yellow-700',
                                    'red' => 'bg-red-100 text-red-700',
                                    'blue' => 'bg-blue-100 text-blue-700',
                                    'indigo' => 'bg-indigo-100 text-indigo-700',
                                    'orange' => 'bg-orange-100 text-orange-700',
                                    'cyan' => 'bg-cyan-100 text-cyan-700',
                                    'teal' => 'bg-teal-100 text-teal-700',
                                    default => 'bg-gray-100 text-gray-700',
                                } }}">
                                {{ $request->status->icon() }} {{ $request->status->label() }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ $request->created_at->format('Y-m-d') }}</td>
                        <td class="px-5 py-3 text-center">
                            <a href="{{ route('provider.requests.show', $request) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                عرض
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-gray-400">لا توجد طلبات حالياً.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-provider-layout>
