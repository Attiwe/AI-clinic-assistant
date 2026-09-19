<x-service-provider-layout>
    <x-slot name="header">الطلبات الواردة للمركز</x-slot>

    <div class="space-y-6">
        
        {{-- Search and Filter panel --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" action="{{ route('service-provider.requests.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-3 flex-1">
                @if($statusFilter)
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                @endif
                <div class="relative flex-1 max-w-md">
                    <input type="text" name="search" value="{{ $searchTerm }}" 
                           placeholder="ابحث باسم المريض، اسم الطبيب، أو الطلب..." 
                           class="w-full pl-4 pr-11 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all placeholder-slate-400 bg-white" autocomplete="off">
                    <span class="absolute right-4 top-3 text-slate-400">
                        <x-icon name="search" class="w-4 h-4 text-slate-400" />
                    </span>
                </div>
                <button type="submit" class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-sm text-sm">بحث</button>
            </form>

            {{-- Tabs --}}
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200/50 self-start md:self-auto shrink-0 shadow-inner overflow-x-auto max-w-full">
                <a href="{{ route('service-provider.requests.index', ['status' => '', 'search' => $searchTerm]) }}" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap {{ empty($statusFilter) ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">الكل</a>
                <a href="{{ route('service-provider.requests.index', ['status' => 'pending', 'search' => $searchTerm]) }}" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap {{ $statusFilter === 'pending' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">بانتظار الاستلام</a>
                <a href="{{ route('service-provider.requests.index', ['status' => 'in_progress', 'search' => $searchTerm]) }}" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap {{ $statusFilter === 'in_progress' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">تحت التنفيذ</a>
                <a href="{{ route('service-provider.requests.index', ['status' => 'completed', 'search' => $searchTerm]) }}" class="px-4 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap {{ $statusFilter === 'completed' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">المكتملة</a>
            </div>
        </div>

        {{-- Requests List Table --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-6 text-center">الرقم</th>
                            <th class="py-4 px-6">المريض</th>
                            <th class="py-4 px-6">الفحص / الطلب</th>
                            <th class="py-4 px-6">الطبيب المرسل</th>
                            <th class="py-4 px-6 text-center">الأولوية</th>
                            <th class="py-4 px-6 text-center">الحالة</th>
                            <th class="py-4 px-6">التاريخ</th>
                            <th class="py-4 px-6 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        @forelse($medicalRequests as $request)
                            <tr class="hover:bg-slate-50/20 transition-colors">
                                <td class="py-4 px-6 font-bold text-slate-800 text-center">#{{ $request->id }}</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900">{{ $request->patient?->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono mt-0.5" dir="ltr">{{ $request->patient?->phone }}</div>
                                </td>
                                <td class="py-4 px-6 font-bold text-indigo-950">
                                    {{ $request->title }}
                                    @if($request->body_part)
                                        <div class="text-xs text-slate-400 font-normal mt-0.5 flex items-center gap-1">
                                            <x-icon name="bone" class="w-3 h-3 text-slate-400" />
                                            <span>العضو: {{ $request->body_part }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 font-medium text-slate-700">د. {{ $request->doctor?->name }}</td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $request->priority->badgeClass() }}">
                                        {{ $request->priority->label() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-{{ $request->status->color() }}-50 text-{{ $request->status->color() }}-700 border border-{{ $request->status->color() }}-100">
                                        <span>{{ $request->status->icon() }}</span>
                                        <span>{{ $request->status->label() }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-400 font-mono" dir="ltr">
                                    {{ $request->created_at->format('Y-m-d H:i') }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <a href="{{ route('service-provider.requests.show', $request) }}" class="inline-flex px-4 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 font-bold text-xs transition-all shadow-2xs" id="view-request-{{ $request->id }}">
                                        فتح الطلب
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 shadow-inner text-indigo-600">
                                            <x-icon name="folder-open" class="w-8 h-8" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-700 text-sm">لم يتم العثور على طلبات مطابقة</p>
                                            <p class="text-xs text-slate-400 mt-1">تأكد من شروط البحث أو الفلاتر المحددة.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($medicalRequests->hasPages())
                <div class="p-6 border-t border-slate-100 pagination">
                    {{ $medicalRequests->links() }}
                </div>
            @endif
        </div>
    </div>
</x-service-provider-layout>
