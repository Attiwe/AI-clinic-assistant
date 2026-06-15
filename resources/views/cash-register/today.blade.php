<x-app-layout>
    <x-slot name="title">خزينة اليوم</x-slot>
    <x-slot name="header">📅 خزينة اليوم — {{ now()->translatedFormat('l d F Y') }}</x-slot>

    {{-- Register Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center" id="reg-opening">
            <p class="text-xs font-bold text-gray-500 mb-1">رصيد الافتتاح</p>
            <p class="text-xl font-black text-gray-800">{{ number_format($register->opening_balance, 2) }} <span class="text-sm text-gray-400">ج.م</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm p-5 text-center" id="reg-income">
            <p class="text-xs font-bold text-emerald-600 mb-1">إيرادات اليوم</p>
            <p class="text-xl font-black text-emerald-600">+{{ number_format($register->total_income, 2) }} <span class="text-sm text-emerald-400">ج.م</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-5 text-center" id="reg-expenses">
            <p class="text-xs font-bold text-rose-600 mb-1">مصروفات اليوم</p>
            <p class="text-xl font-black text-rose-600">-{{ number_format($register->total_expenses, 2) }} <span class="text-sm text-rose-400">ج.م</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-5 text-center" id="reg-cash">
            <p class="text-xs font-bold text-amber-600 mb-1">النقد في اليد</p>
            <p class="text-xl font-black text-amber-600">{{ number_format($register->cash_in_hand, 2) }} <span class="text-sm text-amber-400">ج.م</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-violet-100 shadow-sm p-5 text-center" id="reg-closing">
            <p class="text-xs font-bold text-violet-600 mb-1">رصيد الإغلاق</p>
            <p class="text-xl font-black text-violet-700">{{ number_format($register->closing_balance, 2) }} <span class="text-sm text-violet-400">ج.م</span></p>
        </div>
    </div>

    {{-- Close Register --}}
    @if(!$register->is_closed)
        <div class="bg-amber-50 rounded-2xl border border-amber-200 p-5 mb-6" id="close-register-form">
            <form method="POST" action="{{ route('cash-register.close') }}" onsubmit="return confirm('هل أنت متأكد من إغلاق خزينة اليوم؟ لن يمكن التعديل بعد الإغلاق.')">
                @csrf
                <div class="flex flex-wrap items-end gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-bold text-amber-700 mb-1.5">ملاحظات الإغلاق (اختياري)</label>
                        <textarea name="notes" rows="2" class="w-full border border-amber-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-amber-200 focus:border-amber-400 bg-white" placeholder="أي ملاحظات عن خزينة اليوم..."></textarea>
                    </div>
                    <button type="submit" class="px-6 py-2.5 bg-amber-600 text-white text-sm font-semibold rounded-xl hover:bg-amber-700 transition-all shadow-md" id="btn-close-register">
                        🔒 إغلاق الخزينة
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-gray-50 rounded-2xl border border-gray-200 p-5 mb-6 text-center">
            <p class="text-gray-600 font-semibold">🔒 تم إغلاق خزينة اليوم في {{ $register->closed_at?->format('h:i A') }}</p>
            @if($register->notes)
                <p class="text-sm text-gray-500 mt-1">{{ $register->notes }}</p>
            @endif
        </div>
    @endif

    {{-- Today's Transactions --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="today-transactions">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-gray-800">📋 معاملات اليوم ({{ $transactions->count() }})</h3>
            <a href="{{ route('cash-register.index') }}" class="text-xs text-violet-600 font-semibold hover:underline">سجل الأيام السابقة →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الوقت</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">النوع</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">الفئة</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">المريض</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">المبلغ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">طريقة الدفع</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transactions as $t)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-gray-500 text-xs">{{ $t->created_at->format('h:i A') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                                <p>لا توجد معاملات اليوم بعد</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
