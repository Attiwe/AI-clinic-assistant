<x-app-layout>
    <x-slot name="title">تعديل جدول مواعيد دواء — {{ $patient->name }}</x-slot>
    <x-slot name="header">تعديل جدول مواعيد دواء</x-slot>

    <div class="max-w-4xl mx-auto p-4 md:p-6" x-data="medicationScheduleEditForm()">
        <div class="mb-6 flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div
                    class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shadow-inner shrink-0">
                    💊
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">تعديل جدول: {{ $schedule->medication_name }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">المريض: {{ $patient->name }}</p>
                </div>
            </div>
            <a href="{{ route('patients.show', $patient) }}"
                class="px-4 py-2 rounded-xl bg-gray-50 border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all flex items-center gap-1.5 shadow-sm">
                <span>◀ العودة لملف المريض</span>
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <p class="font-bold mb-1">يرجى تصحيح الأخطاء التالية:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('medication-schedules.update', [$patient, $schedule]) }}"
            class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-5">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2">بيانات الدواء</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">اسم الدواء <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="medication_name"
                            value="{{ old('medication_name', $schedule->medication_name) }}" required
                            class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">الجرعة</label>
                        <input type="text" name="dosage" value="{{ old('dosage', $schedule->dosage) }}"
                            class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">تعليمات وتوجيهات الاستخدام</label>
                    <textarea name="instructions" rows="2"
                        class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">{{ old('instructions', $schedule->instructions) }}</textarea>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-5">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2">نظام التكرار والمواعيد</h3>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">نظام التكرار <span
                            class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach($frequencyTypes as $freq)
                            <label
                                class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition-all text-xs font-bold"
                                :class="frequencyType === '{{ $freq->value }}' ? 'border-indigo-500 bg-indigo-50/50 text-indigo-900 shadow-sm' : 'border-gray-200 text-gray-600 hover:bg-gray-50'">
                                <input type="radio" name="frequency_type" value="{{ $freq->value }}" x-model="frequencyType"
                                    class="text-indigo-600 focus:ring-indigo-500">
                                <span>{{ $freq->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div x-show="frequencyType === 'daily' || frequencyType === 'specific_days'" class="space-y-3">
                    <label class="block text-xs font-bold text-gray-700">أوقات الجرعات في اليوم</label>
                    <div class="flex flex-wrap gap-2 items-center">
                        <template x-for="(time, index) in doseTimes" :key="index">
                            <div
                                class="flex items-center gap-1 bg-gray-100 px-3 py-1.5 rounded-xl border border-gray-200">
                                <input type="time" :name="'dose_times[]'" x-model="doseTimes[index]"
                                    class="bg-transparent border-none p-0 text-xs font-bold focus:ring-0">
                                <button type="button" @click="removeDoseTime(index)"
                                    class="text-gray-400 hover:text-red-500 text-base font-bold leading-none pr-1">×</button>
                            </div>
                        </template>
                        <button type="button" @click="addDoseTime()"
                            class="px-3 py-1.5 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold hover:bg-indigo-100 transition-all">
                            + إضافة وقت جرعة
                        </button>
                    </div>
                </div>

                <div x-show="frequencyType === 'specific_days'" class="space-y-2">
                    <label class="block text-xs font-bold text-gray-700">الأيام المحددة في الأسبوع</label>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $days = [
                                'sat' => 'السبت',
                                'sun' => 'الأحد',
                                'mon' => 'الإثنين',
                                'tue' => 'الثلاثاء',
                                'wed' => 'الأربعاء',
                                'thu' => 'الخميس',
                                'fri' => 'الجمعة',
                            ];
                        @endphp
                        @foreach($days as $code => $name)
                            <label class="flex items-center gap-1.5 px-3 py-2 rounded-xl border text-xs cursor-pointer"
                                :class="specificDays.includes('{{ $code }}') ? 'border-indigo-500 bg-indigo-50 text-indigo-900 font-bold' : 'border-gray-200 text-gray-600'">
                                <input type="checkbox" name="specific_days[]" value="{{ $code }}" x-model="specificDays"
                                    class="rounded text-indigo-600 focus:ring-indigo-500">
                                <span>{{ $name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div x-show="frequencyType === 'every_n_hours'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">الفاصل الزمني بالساعات</label>
                        <input type="number" name="interval_hours" min="1" max="24"
                            value="{{ old('interval_hours', $schedule->interval_hours ?? 8) }}"
                            class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">وقت أول جرعة في اليوم</label>
                        <input type="time" name="dose_times[]"
                            value="{{ !empty($schedule->dose_times) ? $schedule->dose_times[0] : '08:00' }}"
                            class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-gray-100 pt-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">تاريخ البدء <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="starts_at"
                            value="{{ old('starts_at', $schedule->starts_at->format('Y-m-d')) }}" required
                            class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">تاريخ الانتهاء (اختياري)</label>
                        <input type="date" name="ends_at"
                            value="{{ old('ends_at', $schedule->ends_at?->format('Y-m-d')) }}"
                            class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">المنطقة الزمنية</label>
                        <select name="timezone"
                            class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="Africa/Cairo" {{ $schedule->timezone === 'Africa/Cairo' ? 'selected' : '' }}>
                                القاهرة (UTC+2 / UTC+3)</option>
                            <option value="Asia/Riyadh" {{ $schedule->timezone === 'Asia/Riyadh' ? 'selected' : '' }}>مكة
                                المكرمة / الرياض (UTC+3)</option>
                            <option value="Asia/Dubai" {{ $schedule->timezone === 'Asia/Dubai' ? 'selected' : '' }}>دبي
                                (UTC+4)</option>
                            <option value="UTC" {{ $schedule->timezone === 'UTC' ? 'selected' : '' }}>توقيت جرينتش (UTC)
                            </option>
                        </select>
                    </div>
                </div>

                <div class="pt-2 flex flex-col md:flex-row gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $schedule->is_active ? 'checked' : '' }}
                            class="rounded text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-gray-800">الجدول نشط</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="auto_remind" value="1" {{ $schedule->auto_remind ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-gray-800">إرسال التنبيهات التلقائية</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('patients.show', $patient) }}"
                    class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-all">
                    إلغاء
                </a>
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-200 transition-all">
                    حفظ التعديلات
                </button>
            </div>
        </form>
    </div>

    @php
        $defaultDoseTimes = $schedule->dose_times ?: ['08:00', '20:00'];
        $defaultSpecificDays = $schedule->specific_days ?: ['sat', 'sun', 'mon', 'tue', 'wed', 'thu', 'fri'];
        $freqVal = old('frequency_type', is_object($schedule->frequency_type) ? $schedule->frequency_type->value : $schedule->frequency_type);
        $selectedDoseTimes = old('dose_times', $defaultDoseTimes);
        $selectedSpecificDays = old('specific_days', $defaultSpecificDays);
    @endphp

    <script>
        function medicationScheduleEditForm() {
            return {
                frequencyType: @json($freqVal),
                doseTimes: @json($selectedDoseTimes),
                specificDays: @json($selectedSpecificDays),

                addDoseTime() {
                    this.doseTimes.push('12:00');
                },

                removeDoseTime(index) {
                    if (this.doseTimes.length > 1) {
                        this.doseTimes.splice(index, 1);
                    }
                }
            };
        }
    </script>
</x-app-layout>