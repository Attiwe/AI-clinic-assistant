<x-app-layout>
    <x-slot name="title">سجل المبيعات</x-slot>
    <x-slot name="header">سجل المبيعات والفواتير</x-slot>

    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-emerald-50 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">🧾</div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold">عدد الفواتير</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_invoices'] }}</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-blue-50 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">💰</div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold">إجمالي الإيرادات</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_revenue'], 2) }}<span class="text-sm font-normal text-gray-400 mr-1">ج.م</span></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-purple-50 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">💊</div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold">وحدات مُباعة</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_items_sold']) }}</p>
                </div>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/30">
                <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
                    {{-- Search + Period --}}
                    <div class="flex flex-col sm:flex-row gap-3 flex-1">
                        <form action="{{ route('clinic-sales.index') }}" method="GET" class="relative max-w-sm w-full">
                            <input type="hidden" name="period" value="{{ $period }}">
                            <input type="text" name="search" value="{{ $search }}" placeholder="ابحث برقم الفاتورة أو اسم المريض..."
                                class="w-full pl-4 pr-10 py-2.5 text-sm rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                            <button type="submit" class="absolute right-3 top-3 text-gray-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </button>
                        </form>

                        {{-- Period Filter --}}
                        <div class="flex items-center gap-1 bg-gray-100 p-1 rounded-xl">
                            @foreach(['today'=>'اليوم','week'=>'الأسبوع','month'=>'هذا الشهر','all'=>'الكل'] as $val=>$label)
                                <a href="{{ route('clinic-sales.index', ['period'=>$val,'search'=>$search]) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all whitespace-nowrap {{ $period===$val ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('clinic-sales.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md shadow-emerald-500/20 transition-all shrink-0"
                       id="btn-new-sale-index">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        بيع دواء جديد
                    </a>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider">
                            <th class="py-3.5 px-6">رقم الفاتورة</th>
                            <th class="py-3.5 px-6">المريض</th>
                            <th class="py-3.5 px-6">الأدوية</th>
                            <th class="py-3.5 px-6">الإجمالي</th>
                            <th class="py-3.5 px-6">الصافي</th>
                            <th class="py-3.5 px-6">التاريخ</th>
                            <th class="py-3.5 px-6">العمليات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($sales as $sale)
                            <tr class="hover:bg-gray-50/60 transition-colors" id="sale-row-{{ $sale->id }}">
                                <td class="py-4 px-6">
                                    <span class="font-mono font-bold text-blue-600 text-xs bg-blue-50 px-2 py-1 rounded-lg">{{ $sale->invoice_number }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    @if($sale->patient)
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $sale->patient->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $sale->patient->phone }}</p>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs font-semibold">— بدون مريض محدد —</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-wrap gap-1 max-w-[200px]">
                                        @foreach($sale->items->take(2) as $item)
                                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-lg font-semibold">
                                                {{ $item->medicine?->name }} ×{{ $item->quantity }}
                                            </span>
                                        @endforeach
                                        @if($sale->items->count() > 2)
                                            <span class="text-xs text-gray-400 font-semibold">+{{ $sale->items->count() - 2 }} أخرى</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-bold text-gray-900">{{ number_format($sale->total_amount, 2) }} <span class="text-xs text-gray-400">ج.م</span></td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-emerald-600">{{ number_format($sale->net_amount, 2) }}</span>
                                    <span class="text-xs text-gray-400 mr-1">ج.م</span>
                                    @if($sale->discount > 0)
                                        <span class="text-xs text-rose-500 font-semibold block">خصم: {{ number_format($sale->discount, 2) }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-gray-500">
                                    <div class="font-semibold">{{ $sale->sold_at->format('Y-m-d') }}</div>
                                    <div class="text-xs text-gray-400">{{ $sale->sold_at->format('H:i') }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-start gap-1.5">
                                        <!-- View -->
                                        <a href="{{ route('clinic-sales.show', $sale) }}"
                                           class="p-2 rounded-xl bg-blue-50/50 hover:bg-blue-100 border border-blue-100/50 text-blue-600 transition-colors shadow-sm"
                                           id="view-sale-{{ $sale->id }}" title="عرض">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <!-- Edit -->
                                        <a href="{{ route('clinic-sales.edit', $sale) }}"
                                           class="p-2 rounded-xl bg-amber-50/50 hover:bg-amber-100 border border-amber-100/50 text-amber-600 transition-colors shadow-sm"
                                           id="edit-sale-{{ $sale->id }}" title="تعديل">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <!-- Delete -->
                                        <form action="{{ route('clinic-sales.destroy', $sale) }}" method="POST" class="inline" id="delete-sale-form-{{ $sale->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="openDeleteModal(this.closest('form'), 'حذف الفاتورة', 'تحذير: هل أنت متأكد من حذف الفاتورة رقم «{{ $sale->invoice_number }}»؟ سيتم حذف الفاتورة وإرجاع كافة الأدوية المباعة إلى مخزن الصيدلية.')"
                                                    class="p-2 rounded-xl bg-rose-50/50 hover:bg-rose-100 border border-rose-100/50 text-rose-600 transition-colors shadow-sm cursor-pointer"
                                                    title="حذف"
                                                    id="delete-sale-{{ $sale->id }}">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="text-5xl">🧾</div>
                                        <p class="text-gray-400 font-semibold">لا توجد مبيعات في هذه الفترة</p>
                                        <a href="{{ route('clinic-sales.create') }}" class="mt-2 px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 transition-colors">
                                            ابدأ أول عملية بيع
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($sales->hasPages())
                <div class="p-6 border-t border-gray-50">{{ $sales->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
