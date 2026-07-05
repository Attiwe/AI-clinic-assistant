<x-provider-layout :title="'كتالوج الخدمات'" :header="'كتالوج الخدمات'">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-gray-900">خدماتك ({{ $catalog->total() }})</h3>
        <a href="{{ route('provider.catalog.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">+ إضافة خدمة</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-right px-5 py-3 font-medium">الكود</th>
                        <th class="text-right px-5 py-3 font-medium">الاسم</th>
                        <th class="text-right px-5 py-3 font-medium">التصنيف</th>
                        <th class="text-right px-5 py-3 font-medium">السعر</th>
                        <th class="text-right px-5 py-3 font-medium">المدة</th>
                        <th class="text-center px-5 py-3 font-medium">الحالة</th>
                        <th class="text-center px-5 py-3 font-medium">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($catalog as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 font-mono text-xs text-blue-600">{{ $item->code }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $item->name }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $item->category }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $item->price ? number_format($item->price, 2) . ' ' . $item->currency : '—' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $item->turnaround_hours ? $item->turnaround_hours . ' ساعة' : '—' }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $item->is_active ? 'نشط' : 'متوقف' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('provider.catalog.edit', $item) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">تعديل</a>
                                <form method="POST" action="{{ route('provider.catalog.destroy', $item) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخدمة؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-gray-400">لا توجد خدمات في الكتالوج.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($catalog->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $catalog->links() }}</div>
        @endif
    </div>
</x-provider-layout>
