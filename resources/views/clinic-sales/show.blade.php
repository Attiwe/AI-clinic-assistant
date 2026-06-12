<x-app-layout>
    <x-slot name="title">فاتورة {{ $sale->invoice_number }}</x-slot>
    <x-slot name="header">تفاصيل الفاتورة</x-slot>

    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('clinic-sales.index') }}" class="hover:text-blue-600 font-semibold transition-colors">سجل المبيعات</a>
            <svg class="w-3 h-3 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-bold text-gray-700">{{ $sale->invoice_number }}</span>
        </div>

        {{-- Invoice Card --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl overflow-hidden" id="invoice-printable">
            {{-- Invoice Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-8 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold">فاتورة بيع</h1>
                        <p class="text-blue-200 text-sm mt-1">{{ $sale->sold_at->format('d/m/Y — H:i') }}</p>
                    </div>
                    <div class="text-left">
                        <p class="text-sm text-blue-200">رقم الفاتورة</p>
                        <p class="text-xl font-mono font-bold mt-0.5">{{ $sale->invoice_number }}</p>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-blue-200 text-xs font-bold uppercase">الطبيب / العيادة</p>
                        <p class="font-bold mt-0.5">{{ $sale->doctor->name }}</p>
                        @if($sale->doctor->clinic_name)
                            <p class="text-blue-200 text-xs">{{ $sale->doctor->clinic_name }}</p>
                        @endif
                    </div>
                    <div class="text-left">
                        <p class="text-blue-200 text-xs font-bold uppercase">المريض</p>
                        @if($sale->patient)
                            <p class="font-bold mt-0.5">{{ $sale->patient->name }}</p>
                            <p class="text-blue-200 text-xs">{{ $sale->patient->phone }}</p>
                        @else
                            <p class="text-blue-200 mt-0.5">— بيع نقدي —</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Items Table --}}
            <div class="p-6 md:p-8">
                <table class="w-full text-right text-sm mb-6">
                    <thead>
                        <tr class="border-b-2 border-gray-100 text-xs font-bold text-gray-400 uppercase">
                            <th class="pb-3">#</th>
                            <th class="pb-3">الدواء</th>
                            <th class="pb-3 text-center">الكمية</th>
                            <th class="pb-3">سعر الوحدة</th>
                            <th class="pb-3 text-left">المجموع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($sale->items as $i => $item)
                            <tr>
                                <td class="py-3 text-gray-400 text-xs font-bold">{{ $i + 1 }}</td>
                                <td class="py-3">
                                    <p class="font-bold text-gray-900">{{ $item->medicine?->name ?? '—' }}</p>
                                    <p class="text-xs text-gray-400">{{ $item->medicine?->unit }}</p>
                                </td>
                                <td class="py-3 text-center font-bold text-gray-700">{{ $item->quantity }}</td>
                                <td class="py-3 font-semibold text-gray-700">{{ number_format($item->unit_price, 2) }} ج.م</td>
                                <td class="py-3 font-bold text-gray-900 text-left">{{ number_format($item->subtotal, 2) }} ج.م</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Totals --}}
                <div class="border-t border-gray-100 pt-4 space-y-2 max-w-xs mr-auto">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">الإجمالي الفرعي</span>
                        <span class="font-bold">{{ number_format($sale->total_amount, 2) }} ج.م</span>
                    </div>
                    @if($sale->discount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-rose-500">الخصم</span>
                            <span class="font-bold text-rose-500">- {{ number_format($sale->discount, 2) }} ج.م</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-2 mt-2">
                        <span class="text-gray-800">الصافي المستحق</span>
                        <span class="text-emerald-600">{{ number_format($sale->net_amount, 2) }} ج.م</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">المبلغ المدفوع</span>
                        <span class="font-bold">{{ number_format($sale->paid_amount, 2) }} ج.م</span>
                    </div>
                    @if($sale->change > 0)
                        <div class="flex justify-between text-sm bg-blue-50 rounded-xl px-3 py-2">
                            <span class="text-blue-700 font-bold">الباقي (تسليم)</span>
                            <span class="font-bold text-blue-700">{{ number_format($sale->change, 2) }} ج.م</span>
                        </div>
                    @endif
                </div>

                @if($sale->notes)
                    <div class="mt-6 p-4 bg-amber-50 rounded-xl border border-amber-100">
                        <p class="text-xs font-bold text-amber-700 mb-1">ملاحظات</p>
                        <p class="text-sm text-amber-900">{{ $sale->notes }}</p>
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="px-8 pb-6 flex justify-between items-center border-t border-gray-100 pt-4">
                <span class="text-xs text-gray-400">تاريخ الإصدار: {{ $sale->created_at->format('d/m/Y H:i') }}</span>
                <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-colors" id="btn-print-invoice">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    طباعة الفاتورة
                </button>
            </div>
        </div>

        <div class="flex flex-wrap justify-between items-center w-full gap-3">
            <div class="flex gap-3">
                <a href="{{ route('clinic-sales.index') }}" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-colors">
                    ← العودة لسجل المبيعات
                </a>
                <a href="{{ route('clinic-sales.create', $sale->patient_id ? ['patient_id'=>$sale->patient_id] : []) }}"
                   class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition-colors">
                    + بيع جديد
                </a>
            </div>
            
            <div class="flex gap-2">
                <a href="{{ route('clinic-sales.edit', $sale) }}"
                   class="px-5 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 font-bold text-sm transition-colors"
                   id="btn-edit-sale">
                    تعديل الفاتورة
                </a>
                
                <form action="{{ route('clinic-sales.destroy', $sale) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            onclick="openDeleteModal(this.closest('form'), 'حذف الفاتورة', 'تحذير: هل أنت متأكد من حذف الفاتورة رقم «{{ $sale->invoice_number }}»؟ لا يمكن التراجع عن هذا الإجراء وسيتم إرجاع الأدوية المباعة للمخزون.')"
                            class="px-5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 font-bold text-sm transition-colors cursor-pointer"
                            id="btn-delete-sale">
                        حذف الفاتورة
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
