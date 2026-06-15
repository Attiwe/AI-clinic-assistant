<x-app-layout>
    <x-slot name="title">سجل الخزينة</x-slot>
    <x-slot name="header">🏧 سجل الخزينة اليومية</x-slot>

    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-500">سجل الخزينة اليومية لكل يوم عمل</p>
        <a href="{{ route('cash-register.today') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 text-white text-sm font-semibold rounded-xl hover:bg-amber-700 transition-all shadow-md" id="btn-today-register">
            📅 خزينة اليوم
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" id="registers-table">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">التاريخ</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">رصيد الافتتاح</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">إيرادات</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">مصروفات</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">رصيد الإغلاق</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-gray-500">النقد في اليد</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-gray-500">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($registers as $register)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-gray-700 font-semibold">
                                {{ $register->register_date->format('Y/m/d') }}
                                <span class="text-xs text-gray-400 block">{{ $register->register_date->translatedFormat('l') }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600">{{ number_format($register->opening_balance, 2) }} ج.م</td>
                            <td class="px-5 py-3.5 font-bold text-emerald-600">+{{ number_format($register->total_income, 2) }} ج.م</td>
                            <td class="px-5 py-3.5 font-bold text-rose-600">-{{ number_format($register->total_expenses, 2) }} ج.م</td>
                            <td class="px-5 py-3.5 font-bold text-gray-800">{{ number_format($register->closing_balance, 2) }} ج.م</td>
                            <td class="px-5 py-3.5 font-bold text-amber-600">{{ number_format($register->cash_in_hand, 2) }} ج.م</td>
                            <td class="px-5 py-3.5 text-center">
                                @if($register->is_closed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold">🔒 مغلقة</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold">🟢 مفتوحة</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                                <p>لا يوجد سجلات خزينة بعد</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registers->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $registers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
