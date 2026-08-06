<div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                @if(empty($patient))
                    <th class="px-6 py-4">المريض</th>
                @endif
                <th class="px-6 py-4">النوع</th>
                <th class="px-6 py-4">العنوان</th>
                <th class="px-6 py-4">المنطقة</th>
                <th class="px-6 py-4">التاريخ</th>
                <th class="px-6 py-4">الحالة</th>
                <th class="px-6 py-4">الملفات</th>
                <th class="px-6 py-4 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($radiologies as $radiology)
                <tr class="hover:bg-blue-50/15 transition-all duration-200 group">
                    @if(empty($patient))
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($radiology->patient)
                                <a href="{{ route('patients.show', $radiology->patient) }}" class="font-bold text-gray-900 hover:text-blue-600 transition-colors">
                                    {{ $radiology->patient->name }}
                                </a>
                            @else
                                <span class="text-xs font-semibold text-gray-400">مريض محذوف</span>
                            @endif
                        </td>
                    @endif
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">{{ $radiology->type_icon }}</span>
                            <span class="text-xs font-bold text-gray-700">{{ $radiology->type_label }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('radiologies.show', $radiology) }}" class="font-bold text-gray-900 hover:text-blue-600 transition-colors text-sm">
                            {{ $radiology->title }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                        {{ $radiology->body_part ?? '—' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium" dir="ltr">
                        {{ $radiology->radiology_date->format('Y-m-d') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $statusClass = match($radiology->status->value) {
                                'normal' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'abnormal' => 'bg-red-50 text-red-700 border-red-100',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                default => 'bg-gray-50 text-gray-600 border-gray-100'
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                            {{ $radiology->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-medium">
                        {{ $radiology->files->count() }} {{ $radiology->files->count() === 1 ? 'ملف' : 'ملفات' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('radiologies.show', $radiology) }}"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white text-xs font-bold transition-all">
                                عرض
                            </a>
                            <a href="{{ route('radiologies.edit', $radiology) }}"
                                class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-600 text-amber-600 hover:text-white text-xs font-bold transition-all">
                                تعديل
                            </a>
                            <form action="{{ route('radiologies.destroy', $radiology) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    onclick="openDeleteModal(this.closest('form'), 'حذف الأشعة', 'هل أنت متأكد من حذف «{{ $radiology->title }}»؟ سيتم حذف جميع الملفات المرفقة.')"
                                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition-all cursor-pointer">
                                    حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ empty($patient) ? 8 : 7 }}" class="px-6 py-12 text-center text-gray-400 text-sm">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner text-3xl">
                                🩻
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد أشعة أو تحاليل مطابقة</p>
                                <p class="text-xs text-gray-400 mt-1">لم يتم العثور على أي فحوصات مسجلة</p>
                            </div>
                            @if(!empty($patient))
                                <a href="{{ route('radiologies.create', $patient) }}" class="btn btn-primary mt-2">
                                    + إضافة أشعة / تحليل
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($radiologies->hasPages())
    <div class="p-6 border-t border-gray-100 flex items-center justify-between pagination">
        {{ $radiologies->links() }}
    </div>
@endif
