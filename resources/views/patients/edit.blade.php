<x-app-layout>
    <x-slot name="title">تعديل بيانات المريض - {{ $patient->name }}</x-slot>
    <x-slot name="header">تعديل بيانات المريض: {{ $patient->name }}</x-slot>

    <div class="card max-w-4xl mx-auto">
        <form method="POST" action="{{ route('patients.update', $patient) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الأساسية</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">اسم المريض *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $patient->name) }}" required class="form-input">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="form-label">رقم الهاتف (واتساب) *</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" required class="form-input text-right" dir="ltr" placeholder="01...">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="age" class="form-label">العمر</label>
                        <input type="number" id="age" name="age" value="{{ old('age', $patient->age) }}" class="form-input" min="1" max="150">
                        @error('age')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="gender" class="form-label">الجنس</label>
                        <select id="gender" name="gender" class="form-input">
                            <option value="">-- اختر --</option>
                            <option value="male" {{ old('gender', $patient->gender) == 'male' ? 'selected' : '' }}>ذكر</option>
                            <option value="female" {{ old('gender', $patient->gender) == 'female' ? 'selected' : '' }}>أنثى</option>
                        </select>
                        @error('gender')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="blood_type" class="form-label">فصيلة الدم</label>
                        <select id="blood_type" name="blood_type" class="form-input" dir="ltr">
                            <option value="">-- اختر --</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                <option value="{{ $bt }}" {{ old('blood_type', $patient->blood_type) == $bt ? 'selected' : '' }}>{{ $bt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="national_id" class="form-label">الرقم القومي</label>
                        <input type="text" id="national_id" name="national_id" value="{{ old('national_id', $patient->national_id) }}" class="form-input" dir="ltr" maxlength="14">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">معلومات الاتصال</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="address" class="form-label">العنوان</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $patient->address) }}" class="form-input">
                    </div>
                    <div>
                        <label for="emergency_contact_name" class="form-label">اسم شخص للطوارئ</label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}" class="form-input">
                    </div>
                    <div>
                        <label for="emergency_contact_phone" class="form-label">هاتف الطوارئ</label>
                        <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}" class="form-input" dir="ltr">
                    </div>
                    <div>
                        <label for="notes" class="form-label">ملاحظات</label>
                        <textarea id="notes" name="notes" class="form-input" rows="2">{{ old('notes', $patient->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">التاريخ المرضي</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="form-label">الأمراض المزمنة (مفصولة بفاصلة)</label>
                        <input type="text" name="conditions[0][value]" class="form-input" placeholder="مثل: السكري، ضغط الدم"
                            value="{{ old('conditions.0.value', $patient->conditions->where('type', 'chronic_disease')->pluck('value')->implode('، ')) }}">
                        <input type="hidden" name="conditions[0][type]" value="chronic_disease">
                    </div>
                    <div>
                        <label class="form-label">الحساسية</label>
                        @php $existingAllergies = $patient->medicalInfo?->allergies ?? []; @endphp
                        <input type="text" name="medical_info[allergies][]" class="form-input" placeholder="مثل: بنسلين"
                            value="{{ old('medical_info.allergies.0', is_array($existingAllergies) ? implode('، ', $existingAllergies) : $existingAllergies) }}">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex gap-3">
                <button type="submit" class="btn btn-primary px-8">حفظ التعديلات</button>
                <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</x-app-layout>
