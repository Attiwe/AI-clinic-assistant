<x-app-layout>
    <x-slot name="title">حجز موعد</x-slot>
    <x-slot name="header">حجز موعد جديد</x-slot>

    <div class="card max-w-3xl mx-auto">
        <form method="POST" action="{{ route('appointments.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="patient_id" class="form-label">المريض *</label>
                <select id="patient_id" name="patient_id" required class="form-input">
                    <option value="">-- اختر المريض --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ (old('patient_id') ?? $patientId ?? '') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} - {{ $patient->phone }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')<p class="form-error">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-500 mt-1"><a href="{{ route('patients.create') }}" class="text-blue-600 hover:underline">أو إضافة مريض جديد</a></p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="appointment_date" class="form-label">تاريخ الموعد *</label>
                    <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required class="form-input" dir="ltr">
                    @error('appointment_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="appointment_time" class="form-label">وقت الموعد *</label>
                    <input type="time" id="appointment_time" name="appointment_time" value="{{ old('appointment_time') }}" required class="form-input" dir="ltr">
                    @error('appointment_time')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="type" class="form-label">نوع الزيارة *</label>
                <select id="type" name="type" required class="form-input">
                    <option value="first_visit" {{ old('type') == 'first_visit' ? 'selected' : '' }}>كشف جديد (زيارة أولى)</option>
                    <option value="follow_up" {{ old('type') == 'follow_up' ? 'selected' : '' }}>متابعة طبية (إعادة)</option>
                    <option value="emergency" {{ old('type') == 'emergency' ? 'selected' : '' }}>حالة طارئة</option>
                    <option value="routine_check" {{ old('type') == 'routine_check' ? 'selected' : '' }}>فحص دوري</option>
                </select>
                @error('type')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="chief_complaint" class="form-label">الشكوى الرئيسية</label>
                <input type="text" id="chief_complaint" name="chief_complaint" value="{{ old('chief_complaint') }}" class="form-input" placeholder="مثال: ألم في البطن، ارتفاع درجة الحرارة...">
                @error('chief_complaint')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="btn btn-primary px-8">تأكيد الحجز</button>
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</x-app-layout>
