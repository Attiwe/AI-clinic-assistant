<x-app-layout>
    <x-slot name="title">سجل المعاملات</x-slot>
    <x-slot name="header">📋 سجل المعاملات المالية</x-slot>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6" id="transactions-filters">
        <form method="GET" action="{{ route('accounting.transactions') }}" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">من تاريخ</label>
                <input type="date" name="from" value="{{ $from }}" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-from">
            </div>
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">إلى تاريخ</label>
                <input type="date" name="to" value="{{ $to }}" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-to">
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">النوع</label>
                <select name="type" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-type">
                    <option value="">الكل</option>
                    <option value="income" {{ $type === 'income' ? 'selected' : '' }}>إيراد</option>
                    <option value="expense" {{ $type === 'expense' ? 'selected' : '' }}>مصروف</option>
                    <option value="refund" {{ $type === 'refund' ? 'selected' : '' }}>إرجاع</option>
                </select>
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">الفئة</label>
                <select name="category" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-category">
                    <option value="">الكل</option>
                    <optgroup label="إيرادات">
                        @foreach(\App\Models\Transaction::INCOME_CATEGORIES as $k => $v)
                            <option value="{{ $k }}" {{ $category === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="مصروفات">
                        @foreach(\App\Models\Transaction::EXPENSE_CATEGORIES as $k => $v)
                            <option value="{{ $k }}" {{ $category === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-gray-500 mb-1.5">بحث</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="اسم المريض أو الوصف..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" id="filter-search">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-violet-600 text-white text-sm font-semibold rounded-xl hover:bg-violet-700 transition-all shadow-md" id="btn-filter">
                    بحث
                </button>
                <a href="{{ route('accounting.transactions.export', ['from' => $from, 'to' => $to, 'type' => $type, 'category' => $category]) }}"
                    class="px-4 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all" id="btn-export">
                    📥 تصدير CSV
                </a>
            </div>
        </form>
    </div>

    {{-- Totals Strip --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-emerald-50 rounded-xl p-4 text-center border border-emerald-100">
            <p class="text-xs font-bold text-emerald-600 mb-1">إيرادات</p>
            <p class="text-lg font-black text-emerald-700">{{ number_format($totals['income'], 2) }} ج.م</p>
        </div>
        <div class="bg-rose-50 rounded-xl p-4 text-center border border-rose-100">
            <p class="text-xs font-bold text-rose-600 mb-1">مصروفات</p>
            <p class="text-lg font-black text-rose-700">{{ number_format($totals['expense'], 2) }} ج.م</p>
        </div>
        <div class="bg-violet-50 rounded-xl p-4 text-center border border-violet-100">
            <p class="text-xs font-bold text-violet-600 mb-1">صافي</p>
            <p class="text-lg font-black {{ ($totals['income'] - $totals['expense'] - $totals['refund']) >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                {{ number_format($totals['income'] - $totals['expense'] - $totals['refund'], 2) }} ج.م
            </p>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="transactions-table-container">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="transactions-table">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">التاريخ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">النوع</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الفئة</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">المريض</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">المبلغ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">طريقة الدفع</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الوصف</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transactions as $t)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-gray-700 font-medium">{{ $t->transaction_date->format('Y/m/d') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold
                                    {{ $t->type === 'income' ? 'bg-emerald-50 text-emerald-700' : ($t->type === 'expense' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ $t->type_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $t->category_label }}</td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $t->patient?->name ?? '—' }}</td>
                            <td class="px-5 py-3.5 font-bold {{ $t->type === 'income' ? 'text-emerald-600' : ($t->type === 'expense' ? 'text-rose-600' : 'text-amber-600') }}">
                                {{ $t->formatted_amount }}
                            </td>
                            <td class="px-5 py-3.5 text-gray-500 text-xs">{{ $t->payment_method_label }}</td>
                            <td class="px-5 py-3.5 text-gray-500 text-xs truncate max-w-[200px]" title="{{ $t->description }}">{{ $t->description ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                    <p>لا توجد معاملات في هذه الفترة</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
