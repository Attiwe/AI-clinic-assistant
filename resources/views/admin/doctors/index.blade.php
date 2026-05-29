<x-admin-layout>
    <x-slot name="title">إدارة الأطباء</x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">الطبيب</th>
                        <th class="px-6 py-4">البيانات</th>
                        <th class="px-6 py-4">الخطة</th>
                        <th class="px-6 py-4">الإحصائيات</th>
                        <th class="px-6 py-4">الحالة</th>
                        <th class="px-6 py-4">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($doctors as $doc)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold">
                                        {{ mb_substr($doc->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 text-sm">{{ $doc->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $doc->specialty }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $doc->clinic_name }}</div>
                                <div class="text-xs text-gray-500" dir="ltr">{{ $doc->phone }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $doc->subscription_plan === 'pro' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $doc->subscription_plan }}
                                </span>
                                @if($doc->subscription_ends_at)
                                    <div class="text-[10px] text-gray-400 mt-1">ينتهي: {{ $doc->subscription_ends_at->format('Y-m-d') }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-gray-600">مرضى: <span class="font-bold text-gray-900">{{ $doc->patients_count }}</span></div>
                                <div class="text-xs text-gray-600">مواعيد: <span class="font-bold text-gray-900">{{ $doc->appointments_count }}</span></div>
                                <div class="text-xs text-gray-600">صيدليات: <span class="font-bold text-gray-900">{{ count($doc->default_pharmacy_ids ?? []) }}</span></div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 py-1 px-2 rounded-full text-xs font-medium {{ $doc->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $doc->is_active ? 'bg-green-600' : 'bg-red-600' }}"></span>
                                    {{ $doc->is_active ? 'نشط' : 'معطل' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.doctors.show', $doc) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="تفاصيل">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </a>
                                    <form action="{{ route('admin.doctors.toggle', $doc) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="p-2 text-gray-400 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-all" title="{{ $doc->is_active ? 'تعطيل' : 'تفعيل' }}">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-6 bg-gray-50">
            {{ $doctors->links() }}
        </div>
    </div>
</x-admin-layout>
