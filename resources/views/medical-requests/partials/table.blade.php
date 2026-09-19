<div class="overflow-x-auto min-h-[340px]">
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
                                <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-md inline-flex items-center gap-1"><x-icon name="bone" class="w-3 h-3 text-indigo-600" /> أشعة</span>
                            @else
                                <span class="bg-teal-50 text-teal-700 text-[10px] font-bold px-2 py-0.5 rounded-md inline-flex items-center gap-1"><x-icon name="vial" class="w-3 h-3 text-teal-600" /> تحليل</span>
                            @endif
                        </div>
                        @if($request->body_part)
                            <div class="text-xs text-gray-400 mt-0.5 flex items-center gap-1"><x-icon name="bone" class="w-3 h-3" /> العضو: {{ $request->body_part }}</div>
                        @endif
                    </td>
                    <td class="py-4 px-6 font-medium text-slate-700">
                        <span class="inline-flex items-center gap-1">
                            <x-icon :name="$request->serviceProvider?->providerType?->icon ?? 'hospital'" class="w-3.5 h-3.5 text-slate-400" />
                            {{ $request->serviceProvider?->name }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $request->priority->badgeClass() }}">
                            {{ $request->priority->label() }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center" id="request-status-cell-{{ $request->id }}">
                        @if($request->trashed())
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <span>📦</span>
                                <span>في الأرشيف</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-{{ $request->status->color() }}-50 text-{{ $request->status->color() }}-700 border border-{{ $request->status->color() }}-100" id="request-status-badge-{{ $request->id }}">
                                <span>{{ $request->status->icon() }}</span>
                                <span>{{ $request->status->label() }}</span>
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-xs text-gray-400 font-mono" dir="ltr">
                        {{ $request->created_at->format('Y-m-d H:i') }}
                    </td>
                    <td class="py-4 px-6 text-center">
                        {{-- Dropdown Actions Menu --}}
                        <div class="relative inline-block text-right" x-data="{ open: false }">
                            <button type="button"
                                    @click="open = !open"
                                    @click.away="open = false"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200/90 text-xs font-bold text-gray-700 shadow-xs hover:shadow transition-all cursor-pointer focus:outline-none"
                                    :class="open ? 'bg-indigo-50/50 ring-2 ring-indigo-500/20 border-indigo-200 text-indigo-700' : ''">
                                <span>الإجراءات</span>
                                <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200" :class="open ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open"
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute left-0 {{ $loop->remaining < 2 && $medicalRequests->count() > 2 ? 'bottom-full mb-1.5' : 'top-full mt-1.5' }} w-48 bg-white rounded-2xl shadow-xl border border-gray-100 p-1.5 z-50 text-right space-y-0.5 divide-y divide-gray-50"
                                 style="display: none;">
                                
                                <div class="space-y-0.5">
                                    {{-- View Details --}}
                                    <a href="{{ route('medical-requests.show', $request) }}"
                                       class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-indigo-600 hover:bg-indigo-50/70 rounded-xl transition-colors">
                                        <span class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                            <x-icon name="eye" class="w-3.5 h-3.5" />
                                        </span>
                                        <span>عرض التفاصيل</span>
                                    </a>

                                    @if($request->trashed())
                                        {{-- Restore --}}
                                        <form method="POST" action="{{ route('medical-requests.restore', $request) }}" class="block">
                                            @csrf
                                            <button type="submit"
                                                    class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50 rounded-xl transition-colors cursor-pointer text-right">
                                                <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                                    <x-icon name="rotate-left" class="w-3.5 h-3.5" />
                                                </span>
                                                <span>استعادة الطلب</span>
                                            </button>
                                        </form>

                                        {{-- Force Delete via Modal (only if cancelled) --}}
                                        @if($request->status->value === 'cancelled')
                                            <form method="POST" action="{{ route('medical-requests.force-delete', $request) }}" class="block" id="force-delete-form-{{ $request->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        onclick="openDeleteModal(document.getElementById('force-delete-form-{{ $request->id }}'), 'حذف طلب الفحص نهائياً', 'تحذير: هل أنت متأكد من حذف طلب الفحص «{{ addslashes($request->title) }}» نهائياً وبشكل كامل؟ سيتم مسح كافة البيانات والتقارير المرفوعة ولن تتمكن من استعادته.')"
                                                        class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-xl transition-colors cursor-pointer text-right">
                                                    <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                                        <x-icon name="trash" class="w-3.5 h-3.5" />
                                                    </span>
                                                    <span>حذف نهائي</span>
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        {{-- Cancel (if pending/received) --}}
                                        @if(in_array($request->status->value, ['pending', 'received']))
                                            <form method="POST" action="{{ route('medical-requests.cancel', $request) }}" class="block">
                                                @csrf
                                                <button type="submit"
                                                        onclick="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')"
                                                        class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-50 rounded-xl transition-colors cursor-pointer text-right">
                                                    <span class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                                        <x-icon name="x-mark" class="w-3.5 h-3.5" />
                                                    </span>
                                                    <span>إلغاء الطلب</span>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Archive (Soft Delete via Modal) - Only if cancelled --}}
                                        @if($request->status->value === 'cancelled')
                                            <form method="POST" action="{{ route('medical-requests.destroy', $request) }}" class="block" id="archive-form-{{ $request->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        onclick="openDeleteModal(document.getElementById('archive-form-{{ $request->id }}'), 'نقل الطلب إلى الأرشيف', 'هل أنت متأكد من نقل طلب الفحص «{{ addslashes($request->title) }}» إلى الأرشيف؟ يمكنك استعادته في أي وقت من تبويب الأرشيف.')"
                                                        class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-xl transition-colors cursor-pointer text-right">
                                                    <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                                        <x-icon name="trash" class="w-3.5 h-3.5" />
                                                    </span>
                                                    <span>أرشفة / حذف</span>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 shadow-inner">
                                <x-icon name="file-medical" class="w-8 h-8 text-indigo-600" />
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
    <div class="p-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        {{-- Results info --}}
        <div class="text-xs font-semibold text-gray-500">
            عرض <span class="text-blue-600">{{ $medicalRequests->firstItem() }}</span> إلى <span
                class="text-blue-600">{{ $medicalRequests->lastItem() }}</span> من أصل <span
                class="text-blue-600">{{ $medicalRequests->total() }}</span> طلب فحص
        </div>

        {{-- Pagination buttons --}}
        <nav class="flex items-center gap-1.5 pagination" role="navigation" aria-label="Pagination Navigation">
            {{-- Previous Page Link --}}
            @if ($medicalRequests->onFirstPage())
                <span
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            @else
                <a href="{{ $medicalRequests->appends(request()->query())->previousPageUrl() }}"
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($medicalRequests->appends(request()->query())->getUrlRange(1, $medicalRequests->lastPage()) as $page => $url)
                @if ($page == $medicalRequests->currentPage())
                    <span
                        class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-blue-500/20 border border-blue-600">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                        class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($medicalRequests->hasMorePages())
                <a href="{{ $medicalRequests->appends(request()->query())->nextPageUrl() }}"
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @else
                <span
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            @endif
        </nav>
    </div>
@endif
