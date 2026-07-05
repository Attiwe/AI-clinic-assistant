<x-admin-layout>
    <x-slot name="title">{{ $provider->name }}</x-slot>

    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-slate-800">{{ $provider->name }}</h1>
                <p class="text-xs text-slate-500 mt-1">عرض تفاصيل مزود الخدمة وكتالوج الخدمات الخاص به</p>
            </div>
            <a href="{{ route('admin.providers.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">← العودة للقائمة</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Profile Details --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">{{ $provider->type->icon() }}</span>
                        <div>
                            <h3 class="font-extrabold text-sm text-slate-800">{{ $provider->name }}</h3>
                            <p class="text-[11px] text-slate-400 font-bold mt-0.5">{{ $provider->type->label() }}</p>
                        </div>
                    </div>
                    <hr class="border-slate-100">
                    <div class="space-y-2 text-xs">
                        <div><span class="text-slate-400 font-bold">البريد الإلكتروني:</span> <span class="font-mono text-slate-700">{{ $provider->email }}</span></div>
                        <div><span class="text-slate-400 font-bold">الهاتف:</span> <span class="font-mono text-slate-700">{{ $provider->phone }}</span></div>
                        <div><span class="text-slate-400 font-bold">المدينة:</span> <span class="text-slate-700">{{ $provider->city ?? '—' }}</span></div>
                        <div><span class="text-slate-400 font-bold">العنوان:</span> <span class="text-slate-700">{{ $provider->address ?? '—' }}</span></div>
                        <div><span class="text-slate-400 font-bold">الترخيص:</span> <span class="text-slate-700 font-mono">{{ $provider->license_number ?? '—' }}</span></div>
                    </div>
                </div>
            </div>

            {{-- Catalog --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-xs">
                    <h3 class="font-extrabold text-sm text-slate-800 mb-4">كتالوج الخدمات الطبية ({{ $provider->serviceCatalog->count() }})</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                                <tr>
                                    <th class="px-4 py-3">الكود</th>
                                    <th class="px-4 py-3">الخدمة</th>
                                    <th class="px-4 py-3">التصنيف</th>
                                    <th class="px-4 py-3">السعر</th>
                                    <th class="px-4 py-3">المدة المتوقعة</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($provider->serviceCatalog as $item)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-medical-600">{{ $item->code }}</td>
                                    <td class="px-4 py-3 font-bold text-slate-800">{{ $item->name }}</td>
                                    <td class="px-4 py-3 text-slate-500">{{ $item->category }}</td>
                                    <td class="px-4 py-3 font-bold text-slate-800">{{ $item->price ? number_format($item->price, 2) . ' ' . $item->currency : '—' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $item->turnaround_hours ? $item->turnaround_hours . ' ساعة' : '—' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-400 font-bold">لا يوجد خدمات مضافة بالكتالوج.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
