<div class="overflow-x-auto">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/50 border-b border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-wider">
                <th class="py-4 px-6 text-center">الرقم</th>
                <th class="py-4 px-6">المريض</th>
                <th class="py-4 px-6">الفحص / الطلب</th>
                <th class="py-4 px-6">مقدم الخدمة</th>
                <th class="py-4 px-6 text-center">الأولوية</th>
                <th class="py-4 px-6 text-center">الحالة</th>
                <th class="py-4 px-6">التاريخ</th>
                <th class="py-4 px-6 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 text-sm" id="medical-requests-table-body">
            @forelse($medicalRequests as $request)
                <tr class="hover:bg-slate-50/50 transition-colors" id="request-row-{{ $request->id }}">
                    <td class="py-4 px-6 font-bold text-slate-800 text-center">#{{ $request->id }}</td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900">{{ $request->patient?->name }}</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5" dir="ltr">{{ $request->patient?->phone }}</div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900 flex items-center gap-1.5">
                            <span>{{ $request->title }}</span>
                            @if($request->request_type === 'radiology')
                                <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-md">☢️ أشعة</span>
                            @else
                                <span class="bg-teal-50 text-teal-700 text-[10px] font-bold px-2 py-0.5 rounded-md">🧪 تحليل</span>
                            @endif
                        </div>
                        @if($request->body_part)
                            <div class="text-xs text-gray-400 mt-0.5"><i class="fa-solid fa-bone text-[10px]"></i> العضو: {{ $request->body_part }}</div>
                        @endif
                    </td>
                    <td class="py-4 px-6 font-medium text-slate-700">
                        <span class="inline-flex items-center gap-1">
                            <i class="fa-solid {{ $request->serviceProvider?->providerType?->icon ?? 'fa-hospital' }} text-slate-400 text-xs"></i>
                            {{ $request->serviceProvider?->name }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $request->priority->badgeClass() }}">
                            {{ $request->priority->label() }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center" id="request-status-cell-{{ $request->id }}">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-{{ $request->status->color() }}-50 text-{{ $request->status->color() }}-700 border border-{{ $request->status->color() }}-100" id="request-status-badge-{{ $request->id }}">
                            <span>{{ $request->status->icon() }}</span>
                            <span>{{ $request->status->label() }}</span>
                        </span>
                    </td>
                    <td class="py-4 px-6 text-xs text-gray-400 font-mono" dir="ltr">
                        {{ $request->created_at->format('Y-m-d H:i') }}
                    </td>
                    <td class="py-4 px-6 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('medical-requests.show', $request) }}" class="inline-flex w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-lg items-center justify-center transition-all shadow-sm" title="عرض التفاصيل">
                                <i class="fa-regular fa-eye text-sm"></i>
                            </a>
                            
                            @if(in_array($request->status->value, ['pending', 'received']))
                                <form method="POST" action="{{ route('medical-requests.cancel', $request) }}" class="inline-block" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                                    @csrf
                                    <button type="submit" class="inline-flex w-8 h-8 bg-red-50 text-red-500 hover:bg-red-600 hover:text-white rounded-lg items-center justify-center transition-all shadow-sm cursor-pointer" title="إلغاء الطلب">
                                        <i class="fa-solid fa-ban text-sm"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 shadow-inner">
                                <i class="fa-solid fa-file-waveform text-indigo-600 text-2xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد طلبات فحوصات حالياً</p>
                                <p class="text-xs text-gray-400 mt-1">عند إنشاء طلب فحص لمريض من ملفه الطبي، سيظهر هنا.</p>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($medicalRequests->hasPages())
    <div class="mt-6 border-t border-gray-100 pt-6 pagination">
        {{ $medicalRequests->links() }}
    </div>
@endif
