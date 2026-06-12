<x-app-layout>
    <x-slot name="title">تعديل حالة التقويم - {{ $case->patient->name }}</x-slot>

    <x-slot name="header">
        تعديل حالة التقويم
    </x-slot>

    {{-- Page responsive header --}}
    <div class="max-w-3xl mx-auto mb-6">
        <div class="card bg-gradient-to-br from-white to-slate-55/40 shadow-xs">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900">تعديل بيانات حالة التقويم</h2>
                    <p class="text-gray-500 mt-1 text-xs sm:text-sm font-semibold">تحديث ملف التقويم للمريض: <span class="font-bold text-gray-800">{{ $case->patient->name }}</span></p>
                </div>
                <a href="{{ route('ortho.cases.show', $case) }}" class="btn btn-secondary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto whitespace-nowrap">
                    ← إلغاء والعودة للملف
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto">
        <form action="{{ route('ortho.cases.update', $case) }}" method="POST" class="card space-y-6">
            @csrf
            @method('PUT')

            <!-- Patient Information (Readonly) -->
            <div>
                <span class="block text-sm font-bold text-gray-700 mb-2">المريض</span>
                <div class="w-full bg-gray-50 border border-gray-200 text-gray-700 rounded-xl px-4 py-3 text-sm font-semibold flex items-center gap-2">
                    👤 {{ $case->patient->name }} (الهاتف: {{ $case->patient->phone }})
                </div>
            </div>

            <!-- Brace Type Selector -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">نوع التقويم <span class="text-red-500">*</span></label>
                <input type="hidden" name="brace_type" id="brace_type" value="{{ old('brace_type', $case->brace_type->value) }}">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" id="brace-selector">
                    @foreach($braceTypes as $type)
                        <button type="button" data-value="{{ $type->value }}"
                            class="brace-btn flex flex-col items-center justify-center p-4 rounded-xl border-2 border-gray-200 bg-white hover:border-blue-300 hover:bg-blue-50/10 transition-all text-center cursor-pointer">
                            <span class="text-2xl mb-1">
                                @if($type->value === 'metal') 😬
                                @elseif($type->value === 'ceramic') 💎
                                @else ✨
                                @endif
                            </span>
                            <span class="text-xs font-bold text-gray-700">{{ $type->label() }}</span>
                        </button>
                    @endforeach
                </div>
                @error('brace_type') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <!-- Case Status -->
            <div>
                <label for="status" class="block text-sm font-bold text-gray-700 mb-2">حالة التقويم الحالية <span class="text-red-500">*</span></label>
                <select name="status" id="status" required
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    @foreach($statuses as $stat)
                        <option value="{{ $stat->value }}" {{ old('status', $case->status->value) === $stat->value ? 'selected' : '' }}>
                            {{ $stat->label() }}
                        </option>
                    @endforeach
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Dates and Duration -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-bold text-gray-700 mb-2">تاريخ البدء / تركيب التقويم <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $case->start_date->format('Y-m-d')) }}" required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Duration -->
                <div>
                    <label for="estimated_duration_months" class="block text-sm font-bold text-gray-700 mb-2">المدة المقدرة للعلاج (بالأشهر) <span class="text-red-500">*</span></label>
                    <input type="number" name="estimated_duration_months" id="estimated_duration_months" value="{{ old('estimated_duration_months', $case->estimated_duration_months) }}" required min="1" max="120"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    @error('estimated_duration_months') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Financial Details -->
            <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100 space-y-4">
                <!-- Total Amount -->
                <div>
                    <label for="total_amount" class="block text-sm font-bold text-gray-700 mb-2">إجمالي تكلفة علاج التقويم (ج.م) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="total_amount" id="total_amount" value="{{ old('total_amount', $case->total_amount) }}" required min="0" placeholder="مثال: 15000"
                        class="w-full bg-white rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    @error('total_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Note regarding paid amount -->
                <div class="text-xs text-gray-500 leading-relaxed bg-blue-50/30 p-3 rounded-lg border border-blue-100/50">
                    ℹ️ <strong>ملاحظة مالية:</strong> تم دفع <strong>{{ number_format($case->paid_amount, 2) }} ج.م</strong> حتى الآن. يتم تحديث هذا المبلغ تلقائياً بناءً على إيصالات سداد الأقساط المسجلة في ملف المريض. لتغيير المبلغ المدفوع، قم بإضافة أو حذف دفعات السداد في صفحة تفاصيل الحالة.
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">ملاحظات الطبيب وتفاصيل خطة العلاج</label>
                <textarea name="notes" id="notes" rows="4" placeholder="اكتب الملاحظات التشخيصية أو تفاصيل الأقساط المتفق عليها..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y">{{ old('notes', $case->notes) }}</textarea>
                @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <hr class="border-gray-100">

            <!-- Submit buttons -->
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary flex-1 py-3 justify-center shadow-md cursor-pointer">
                    💾 حفظ التعديلات
                </button>
                <a href="{{ route('ortho.cases.show', $case) }}" class="btn btn-secondary py-3 px-6 justify-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeInput = document.getElementById('brace_type');
            const btns = document.querySelectorAll('.brace-btn');

            function selectType(value) {
                typeInput.value = value;
                btns.forEach(btn => {
                    if (btn.dataset.value === value) {
                        btn.classList.remove('border-gray-200', 'bg-white');
                        btn.classList.add('border-blue-500', 'bg-blue-50/20', 'ring-4', 'ring-blue-100/50');
                    } else {
                        btn.classList.remove('border-blue-500', 'bg-blue-50/20', 'ring-4', 'ring-blue-100/50');
                        btn.classList.add('border-gray-200', 'bg-white');
                    }
                });
            }

            btns.forEach(btn => {
                btn.addEventListener('click', () => {
                    selectType(btn.dataset.value);
                });
            });

            selectType(typeInput.value || 'metal');
        });
    </script>
</x-app-layout>
