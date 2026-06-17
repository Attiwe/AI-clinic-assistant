<x-app-layout>
    <x-slot name="title">الإعدادات</x-slot>
    <x-slot name="header">إعدادات العيادة والنظام</x-slot>

    <div class="card max-w-4xl mx-auto">
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Section: Clinic Info -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الأساسية للعيادة</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="clinic_name" class="form-label">اسم العيادة</label>
                        <input type="text" id="clinic_name" name="clinic_name"
                            value="{{ old('clinic_name', $user->clinic_name) }}" required class="form-input">
                        @error('clinic_name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">التخصص الطبي للحساب</label>
                        <div class="form-input bg-gray-50 border-gray-200 text-gray-500 flex items-center gap-2 select-none h-[42px] cursor-not-allowed">
                            @if($user->specialtyType())
                                <span>{{ $user->specialtyType()->icon() }}</span>
                                <span class="font-semibold">{{ $user->specialtyType()->label() }}</span>
                            @else
                                <span class="font-semibold">{{ $user->specialty ?? '-' }}</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <label for="phone" class="form-label">رقم هاتف العيادة</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                            class="form-input text-right" dir="ltr">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="doctor_phone" class="form-label">رقم هاتف الدكتور (لتلقي رسائل الواتساب)</label>
                        <input type="text" id="doctor_phone" name="doctor_phone"
                            value="{{ old('doctor_phone', $user->doctor_phone) }}" class="form-input text-right"
                            dir="ltr" placeholder="مثال: 01205186859">
                        @error('doctor_phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="reminder_minutes_before" class="form-label">إرسال التنبيه قبل الموعد بـ
                            (دقيقة)</label>
                        <input type="number" id="reminder_minutes_before" name="reminder_minutes_before"
                            value="{{ old('reminder_minutes_before', $user->reminder_minutes_before ?? 120) }}" min="1"
                            max="4320" required class="form-input text-right" placeholder="مثال: 120">
                        @error('reminder_minutes_before')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="appointment_duration_minutes" class="form-label">مدة جلسة التشخيص / الكشف (دقيقة)</label>
                        <input type="number" id="appointment_duration_minutes" name="appointment_duration_minutes"
                            value="{{ old('appointment_duration_minutes', $user->appointment_duration_minutes ?? 25) }}" min="5"
                            max="120" required class="form-input text-right" placeholder="مثال: 25">
                        @error('appointment_duration_minutes')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="clinic_address" class="form-label">عنوان العيادة</label>
                        <input type="text" id="clinic_address" name="clinic_address"
                            value="{{ old('clinic_address', $user->clinic_address) }}" class="form-input">
                        @error('clinic_address')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <!-- Section: Working Hours -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">أوقات العمل</h3>
                <p class="text-sm text-gray-500 mb-4">حدد أوقات العمل لتتمكن خدمة الذكاء الاصطناعي من الإجابة على
                    استفسارات المرضى.</p>

                <div class="space-y-3">
                    @php
                        $days = [
                            'saturday' => 'السبت',
                            'sunday' => 'الأحد',
                            'monday' => 'الإثنين',
                            'tuesday' => 'الثلاثاء',
                            'wednesday' => 'الأربعاء',
                            'thursday' => 'الخميس',
                            'friday' => 'الجمعة'
                        ];
                        $workingHours = $user->working_hours ?? [];
                    @endphp

                    @foreach($days as $key => $arDay)
                        @php
                            $dayData = $workingHours[$key] ?? ['is_open' => false, 'open' => '', 'close' => ''];
                        @endphp
                        <div
                            class="flex flex-col sm:flex-row sm:items-center gap-4 p-3 bg-gray-50 rounded-lg border border-gray-100">
                            <label class="flex items-center gap-2 w-32 cursor-pointer">
                                <input type="checkbox" name="working_hours[{{ $key }}][is_open]" value="1" {{ $dayData['is_open'] ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600">
                                <span class="font-medium text-gray-700">{{ $arDay }}</span>
                            </label>

                            <div class="flex flex-wrap items-center gap-3 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-500">من</span>
                                    <input type="time" name="working_hours[{{ $key }}][open]" value="{{ $dayData['open'] }}"
                                        class="form-input py-1.5 w-28" dir="ltr">
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-500">إلى</span>
                                    <input type="time" name="working_hours[{{ $key }}][close]"
                                        value="{{ $dayData['close'] }}" class="form-input py-1.5 w-28" dir="ltr">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Section: Integrations -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">الربط البرمجي (Integrations)</h3>
                <div class="space-y-4">
                    <div class="bg-green-50 p-4 rounded-lg border border-green-100">
                        <h4 class="font-bold text-green-800 mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            إعدادات واتساب Cloud API (الرسمي من Meta)
                        </h4>

                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="form-label text-green-900">معرّف رقم الهاتف (Meta Phone Number ID)</label>
                                <input type="text" name="whatsapp_phone_number_id"
                                    value="{{ old('whatsapp_phone_number_id', $user->whatsapp_phone_number_id) }}"
                                    placeholder="مثال: 123456789012345" class="form-input bg-white" dir="ltr">
                                <p class="text-xs text-green-700 mt-1">أدخل معرّف رقم الهاتف الموفر من Meta Business
                                    Suite.</p>
                            </div>
                            <div>
                                <label class="form-label text-green-900">رمز الوصول الدائم (Meta System User Access
                                    Token)</label>
                                <input type="password" name="whatsapp_access_token"
                                    value="{{ old('whatsapp_access_token', $user->whatsapp_access_token ? '********' : '') }}"
                                    class="form-input bg-white" dir="ltr">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="w-full sm:w-auto btn btn-primary px-8 text-center">حفظ الإعدادات</button>
            </div>
        </form>
    </div>
</x-app-layout>