<x-app-layout>
    <x-slot name="title">إضافة مريض جديد</x-slot>
    <x-slot name="header">إضافة مريض جديد</x-slot>

    <div class="card max-w-4xl mx-auto">
        <form method="POST" action="{{ route('patients.store') }}" class="space-y-6">
            @csrf

            <!-- Basic Info -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الأساسية</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">اسم المريض *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-input">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="form-label">رقم الهاتف (واتساب) *</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required class="form-input text-right" dir="ltr" placeholder="01...">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="age" class="form-label">العمر</label>
                        <input type="number" id="age" name="age" value="{{ old('age') }}" class="form-input" min="1" max="150">
                        @error('age')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="gender" class="form-label">الجنس</label>
                        <select id="gender" name="gender" class="form-input">
                            <option value="">-- اختر --</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                        </select>
                        @error('gender')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <!-- Medical Info -->
            <div class="pt-4">
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">التاريخ المرضي المبدئي</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="form-label">أمراض مزمنة (مفصولة بفاصلة إن وجدت)</label>
                        <input type="text" name="conditions[0][value]" class="form-input" placeholder="مثل: السكري، ضغط الدم">
                        <input type="hidden" name="conditions[0][type]" value="chronic_disease">
                    </div>
                    <div>
                        <label class="form-label">حساسية ضد أدوية معينة؟</label>
                        <input type="text" name="medical_info[allergies][]" class="form-input" placeholder="مثل: بنسلين">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex gap-3">
                <button type="submit" class="btn btn-primary px-8">حفظ وإضافة المريض</button>
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</x-app-layout>
