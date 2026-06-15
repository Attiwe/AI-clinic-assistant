<x-app-layout>
    <x-slot name="title">إضافة مصروف</x-slot>
    <x-slot name="header">➕ إضافة مصروف جديد</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="expense-form-container">
            <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" id="expense-form">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Category --}}
                    <div>
                        <label for="category" class="block text-sm font-bold text-gray-700 mb-1.5">الفئة <span class="text-red-500">*</span></label>
                        <select name="category" id="category" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400">
                            <option value="">اختر الفئة</option>
                            @foreach(\App\Models\Expense::CATEGORIES as $k => $v)
                                <option value="{{ $k }}" {{ old('category') === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label for="amount" class="block text-sm font-bold text-gray-700 mb-1.5">المبلغ (ج.م) <span class="text-red-500">*</span></label>
                        <input type="number" name="amount" id="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400">
                        @error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Date --}}
                    <div>
                        <label for="expense_date" class="block text-sm font-bold text-gray-700 mb-1.5">التاريخ <span class="text-red-500">*</span></label>
                        <input type="date" name="expense_date" id="expense_date" value="{{ old('expense_date', now()->toDateString()) }}" required
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400">
                        @error('expense_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Payment Method --}}
                    <div>
                        <label for="payment_method" class="block text-sm font-bold text-gray-700 mb-1.5">طريقة الدفع <span class="text-red-500">*</span></label>
                        <select name="payment_method" id="payment_method" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400">
                            @foreach(\App\Models\Transaction::PAYMENT_METHODS as $k => $v)
                                <option value="{{ $k }}" {{ old('payment_method', 'cash') === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                        @error('payment_method') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Description --}}
                    <div class="sm:col-span-2">
                        <label for="description" class="block text-sm font-bold text-gray-700 mb-1.5">الوصف</label>
                        <textarea name="description" id="description" rows="3" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400" placeholder="وصف المصروف...">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Recurring --}}
                    <div>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="recurring" value="1" {{ old('recurring') ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-gray-300 text-violet-600 focus:ring-violet-500" id="recurring-checkbox"
                                onchange="document.getElementById('recurring-period-wrapper').classList.toggle('hidden', !this.checked)">
                            <span class="text-sm font-semibold text-gray-700">مصروف دوري</span>
                        </label>
                    </div>

                    {{-- Recurring Period --}}
                    <div id="recurring-period-wrapper" class="{{ old('recurring') ? '' : 'hidden' }}">
                        <label for="recurring_period" class="block text-sm font-bold text-gray-700 mb-1.5">فترة التكرار</label>
                        <select name="recurring_period" id="recurring_period" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400">
                            <option value="">اختر</option>
                            <option value="weekly" {{ old('recurring_period') === 'weekly' ? 'selected' : '' }}>أسبوعي</option>
                            <option value="monthly" {{ old('recurring_period') === 'monthly' ? 'selected' : '' }}>شهري</option>
                            <option value="yearly" {{ old('recurring_period') === 'yearly' ? 'selected' : '' }}>سنوي</option>
                        </select>
                    </div>

                    {{-- Receipt Upload --}}
                    <div class="sm:col-span-2">
                        <label for="receipt" class="block text-sm font-bold text-gray-700 mb-1.5">صورة الإيصال (اختياري)</label>
                        <input type="file" name="receipt" id="receipt" accept="image/*"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                        @error('receipt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('expenses.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-semibold">← رجوع</a>
                    <button type="submit" class="px-6 py-2.5 bg-rose-600 text-white text-sm font-semibold rounded-xl hover:bg-rose-700 transition-all shadow-md" id="btn-save-expense">
                        💾 حفظ المصروف
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
