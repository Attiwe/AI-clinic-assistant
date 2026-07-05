<x-app-layout>
    <x-slot name="title">{{ $provider->name }}</x-slot>
    <x-slot name="header">{{ $provider->name }}</x-slot>

    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $provider->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">عرض تفاصيل مزود الخدمة وكتالوج الخدمات الطبية</p>
            </div>
            <div class="flex items-center gap-2">
                @if($provider->doctor_id === auth()->id())
                    <a href="{{ route('service-requests.providers.edit-provider', $provider) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition-colors">✏️ تعديل البيانات</a>
                    <form method="POST" action="{{ route('service-requests.providers.toggle-active-provider', $provider) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-xs font-bold rounded-lg transition-colors cursor-pointer {{ $provider->is_active ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-green-50 text-green-600 hover:bg-green-100' }}">
                            {{ $provider->is_active ? '🚫 تعطيل الحساب' : '✅ تفعيل الحساب' }}
                        </button>
                    </form>
                @endif
                <a href="{{ route('service-requests.providers.directory') }}" class="text-sm text-gray-500 hover:text-gray-700">← العودة للدليل</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Details --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">{{ $provider->type->icon() }}</span>
                        <div>
                            <h3 class="font-bold text-gray-900 text-base">{{ $provider->name }}</h3>
                            <p class="text-xs text-gray-400 font-semibold mt-0.5">{{ $provider->type->label() }}</p>
                        </div>
                    </div>
                    <hr class="border-gray-150">
                    <div class="space-y-3 text-sm">
                        <div><span class="text-gray-500 font-medium">البريد الإلكتروني:</span> <span class="font-mono text-gray-800">{{ $provider->email }}</span></div>
                        <div><span class="text-gray-500 font-medium">الهاتف:</span> <span class="font-mono text-gray-800">{{ $provider->phone }}</span></div>
                        <div><span class="text-gray-500 font-medium">المدينة:</span> <span class="text-gray-800">{{ $provider->city ?? '—' }}</span></div>
                        <div><span class="text-gray-500 font-medium">العنوان:</span> <span class="text-gray-800">{{ $provider->address ?? '—' }}</span></div>
                        <div><span class="text-gray-500 font-medium">رقم الترخيص:</span> <span class="text-gray-800 font-mono">{{ $provider->license_number ?? '—' }}</span></div>
                        <div>
                            <span class="text-gray-500 font-medium">الحالة:</span> 
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold {{ $provider->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                {{ $provider->is_active ? 'نشط' : 'معطل' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Catalog --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="font-bold text-gray-900 text-base mb-4">كتالوج الخدمات الطبية ({{ $provider->serviceCatalog->count() }})</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right text-sm">
                            <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3">الكود</th>
                                    <th class="px-4 py-3">الخدمة</th>
                                    <th class="px-4 py-3">التصنيف</th>
                                    <th class="px-4 py-3">السعر</th>
                                    <th class="px-4 py-3">المدة المتوقعة</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-150 font-medium">
                                @forelse($provider->serviceCatalog as $item)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-blue-600 text-xs">{{ $item->code }}</td>
                                    <td class="px-4 py-3 text-gray-900">{{ $item->name }}</td>
                                    <td class="px-4 py-3 text-gray-500">{{ $item->category }}</td>
                                    <td class="px-4 py-3 font-bold text-gray-900">{{ $item->price ? number_format($item->price, 2) . ' ' . $item->currency : '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $item->turnaround_hours ? $item->turnaround_hours . ' ساعة' : '—' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-400 font-bold">لا يوجد خدمات مضافة بالكتالوج.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
