<x-app-layout>
    <x-slot name="title">تعديل الموعد</x-slot>
    <x-slot name="header">تعديل بيانات الموعد</x-slot>

    <div class="card max-w-3xl mx-auto animate-fadeIn">
        <form method="POST" action="{{ route('appointments.update', $appointment) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="patient_id" class="form-label">المريض *</label>
                <select id="patient_id" name="patient_id" required class="form-input">
                    <option value="">-- اختر المريض --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} - {{ $patient->phone }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="appointment_date" class="form-label">تاريخ الموعد *</label>
                    <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required class="form-input" dir="ltr">
                    @error('appointment_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="appointment_time" class="form-label">وقت الموعد *</label>
                    <input type="time" id="appointment_time" name="appointment_time" value="{{ old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i')) }}" required class="form-input" dir="ltr">
                    @error('appointment_time')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="type" class="form-label">نوع الزيارة *</label>
                <select id="type" name="type" required class="form-input">
                    <option value="first_visit" {{ old('type', $appointment->type) == 'first_visit' ? 'selected' : '' }}>كشف جديد (زيارة أولى)</option>
                    <option value="follow_up" {{ old('type', $appointment->type) == 'follow_up' ? 'selected' : '' }}>متابعة طبية (إعادة)</option>
                    <option value="emergency" {{ old('type', $appointment->type) == 'emergency' ? 'selected' : '' }}>حالة طارئة</option>
                    <option value="routine_check" {{ old('type', $appointment->type) == 'routine_check' ? 'selected' : '' }}>فحص دوري</option>
                </select>
                @error('type')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="chief_complaint" class="form-label">الشكوى الرئيسية</label>
                <input type="text" id="chief_complaint" name="chief_complaint" value="{{ old('chief_complaint', $appointment->chief_complaint) }}" class="form-input" placeholder="مثال: ألم في البطن، ارتفاع درجة الحرارة...">
                @error('chief_complaint')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="btn btn-primary px-8">حفظ التغييرات</button>
                <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</x-app-layout>
