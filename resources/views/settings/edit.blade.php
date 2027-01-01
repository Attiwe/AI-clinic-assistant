<x-app-layout>
    <x-slot name="title">الإعدادات</x-slot>
    <x-slot name="header">إعدادات العيادة والنظام</x-slot>

    <div class="card max-w-4xl mx-auto">
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Section: Booking Link -->
            @if($user->booking_slug)
            @php
                $bookingUrl = url('/book/' . $user->booking_slug);
                $waText = urlencode("احجز موعدك مع " . $user->name . " عبر الرابط:\n" . $bookingUrl);
            @endphp
            <div class="bg-gradient-to-l from-blue-50/60 via-indigo-50/20 to-white border border-blue-100 rounded-2xl p-5">
                <h3 class="text-base font-bold text-blue-800 mb-1 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                    رابط الحجز الإلكتروني الخاص بك
                </h3>
                <p class="text-xs text-blue-500 font-semibold mb-4">ابعت الرابط ده للمريض عشان يحجز موعده بنفسه — بدون تدخل منك</p>

                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                    <div class="flex items-center gap-2 flex-1 bg-white border border-blue-200 rounded-xl px-4 py-3">
                        <span class="text-sm text-slate-700 font-mono truncate flex-1 select-all" id="settings-booking-url" dir="ltr">{{ $bookingUrl }}</span>
                        <button type="button" onclick="copySettingsUrl()" title="نسخ الرابط"
                                class="shrink-0 p-1.5 rounded-lg bg-blue-100 hover:bg-blue-200 text-blue-700 transition-all hover:scale-110 cursor-pointer">
                            <svg id="settings-copy-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <svg id="settings-check-icon" class="w-4 h-4 hidden text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ $bookingUrl }}" target="_blank"
                           class="flex items-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold transition-all hover:scale-[1.02] shadow-sm whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            معاينة
                        </a>
                        <a href="https://wa.me/?text={{ $waText }}" target="_blank"
                           class="flex items-center gap-2 px-4 py-3 bg-green-500 hover:bg-green-600 text-white rounded-xl text-sm font-bold transition-all hover:scale-[1.02] shadow-sm whitespace-nowrap">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            إرسال عبر واتساب
                        </a>
                    </div>
                </div>

                {{-- Online Booking Toggle & General Hours --}}
                <div class="mt-4 pt-4 border-t border-blue-100/50 space-y-4">
                    <div class="flex items-center justify-between bg-white/70 p-3 rounded-xl border border-blue-100">
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">إظهار جدول المواعيد وإتاحة الحجز الإلكتروني</h4>
                            <p class="text-[11px] text-slate-500 font-medium">عند الإيقاف، لن يستطيع المرضى حجز المواعيد عبر اللينك أو الـ QR، وستظهر لهم رسالة توضح مواعيد عمل العيادة بدلاً من جدول المواعيد.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" name="online_booking_enabled" value="1" 
                                   {{ old('online_booking_enabled', $user->online_booking_enabled ?? true) ? 'checked' : '' }} 
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div>
                        <label for="clinic_working_hours_text" class="form-label text-xs">نص مواعيد عمل العيادة (تظهر للمريض إذا تم إيقاف الحجز)</label>
                        <input type="text" id="clinic_working_hours_text" name="clinic_working_hours_text"
                            value="{{ old('clinic_working_hours_text', $user->clinic_working_hours_text) }}"
                            placeholder="مثال: الحجز يتم في العيادة، والعيادة تفتح يومياً من الساعة 12 ظهراً إلى الساعة 9 مساءً"
                            class="form-input text-sm">
                        @error('clinic_working_hours_text')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Clinic QR Code Section --}}
                <div class="mt-4 pt-4 border-t border-blue-100/50 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">🖨️</span>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">رمز QR الخاص بالعيادة</h4>
                            <p class="text-[11px] text-slate-400 font-medium">اطبع رمز الـ QR وضعه في العيادة ليسهل على المرضى الحجز</p>
                        </div>
                    </div>
                    <div class="flex gap-2 w-full sm:w-auto justify-end">
                        <a href="{{ route('settings.qr-code.download') }}"
                           class="flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-all hover:scale-[1.02] shadow-2xs whitespace-nowrap cursor-pointer">
                            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            تحميل كود QR
                        </a>
                        <a href="{{ route('settings.qr-code.print') }}" target="_blank"
                           class="flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 rounded-xl text-xs font-bold transition-all hover:scale-[1.02] shadow-2xs whitespace-nowrap cursor-pointer">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            طباعة كود QR
                        </a>
                    </div>
                </div>
            </div>
            @endif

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
                                {!! $user->specialtyType()->icon('w-4 h-4 shrink-0 text-blue-600') !!}
                                <span class="font-semibold">{{ $user->specialtyType()->label() }}</span>
                            @elseif($user->specialty)
                                {!! \App\Enums\SpecialtyType::General->icon('w-4 h-4 shrink-0 text-blue-600') !!}
                                <span class="font-semibold">{{ $user->specialty }}</span>
                            @else
                                <span class="font-semibold">-</span>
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
                        <label for="follow_up_duration_days" class="form-label">مدة المتابعة الافتراضية للعيادة (أيام)</label>
                        <input type="number" id="follow_up_duration_days" name="follow_up_duration_days"
                            value="{{ old('follow_up_duration_days', $user->follow_up_duration_days ?? 7) }}" min="1"
                            max="90" required class="form-input text-right" placeholder="مثال: 7">
                        @error('follow_up_duration_days')<p class="form-error">{{ $message }}</p>@enderror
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
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">أوقات العمل للفروع والعيادات</h3>
                <p class="text-sm text-gray-500 mb-6">حدد أوقات العمل لكل عيادة/فرع على حدة لتظهر بشكل دقيق للمرضى في صفحة الحجز الإلكتروني.</p>

                <div class="space-y-6">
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
                    @endphp

                    @foreach($branches as $branch)
                        @php
                            $isDefault = $branch->is_default;
                        @endphp
                        <div class="bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden mb-4">
                            <!-- Accordion Header -->
                            <button type="button" 
                                    class="w-full text-right p-5 bg-gray-50/50 hover:bg-gray-50 flex items-center justify-between transition-colors focus:outline-none cursor-pointer"
                                    onclick="toggleAccordion('branch-hours-{{ $branch->id }}')">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🏢</span>
                                    <span class="text-md font-bold text-gray-900">مواعيد عمل: {{ $branch->name }}</span>
                                    @if($branch->is_default)
                                        <span class="px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold rounded-md">الفرع الرئيسي</span>
                                    @endif
                                </div>
                                <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200 {{ $isDefault ? 'rotate-180' : '' }}" 
                                     id="arrow-branch-hours-{{ $branch->id }}" 
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Accordion Content -->
                            <div id="branch-hours-{{ $branch->id }}" class="{{ $isDefault ? '' : 'hidden' }} p-5 border-t border-gray-100 space-y-3">
                                <div class="space-y-3">
                                    @php
                                        $workingHours = $branch->working_hours ?? [];
                                    @endphp

                                    @foreach($days as $key => $arDay)
                                        @php
                                            $dayData = $workingHours[$key] ?? ['is_open' => false, 'open' => '', 'close' => ''];
                                        @endphp
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-3 bg-gray-50 rounded-lg border border-gray-100">
                                            <label class="flex items-center gap-2 w-32 cursor-pointer">
                                                <input type="checkbox" name="working_hours[{{ $branch->id }}][{{ $key }}][is_open]" value="1" {{ $dayData['is_open'] ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600">
                                                <span class="font-medium text-gray-700">{{ $arDay }}</span>
                                            </label>

                                            <div class="flex flex-wrap items-center gap-3 flex-1">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm text-gray-500">من</span>
                                                    <input type="time" name="working_hours[{{ $branch->id }}][{{ $key }}][open]" value="{{ $dayData['open'] }}"
                                                        class="form-input py-1.5 w-28" dir="ltr">
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm text-gray-500">إلى</span>
                                                    <input type="time" name="working_hours[{{ $branch->id }}][{{ $key }}][close]"
                                                        value="{{ $dayData['close'] }}" class="form-input py-1.5 w-28" dir="ltr">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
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

    <script>
        function copySettingsUrl() {
            const url = document.getElementById('settings-booking-url')?.textContent?.trim();
            if (!url) return;
            navigator.clipboard.writeText(url).then(() => {
                document.getElementById('settings-copy-icon').classList.add('hidden');
                document.getElementById('settings-check-icon').classList.remove('hidden');
                setTimeout(() => {
                    document.getElementById('settings-copy-icon').classList.remove('hidden');
                    document.getElementById('settings-check-icon').classList.add('hidden');
                }, 2000);
            });
        }

        function toggleAccordion(id) {
            const content = document.getElementById(id);
            const arrow = document.getElementById('arrow-' + id);
            if (!content || !arrow) return;
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                arrow.classList.add('rotate-180');
            } else {
                content.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        }
    </script>
</x-app-layout>