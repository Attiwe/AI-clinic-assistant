<x-app-layout>
    <x-slot name="title">ملف التقويم - {{ $case->patient->name }}</x-slot>

    <x-slot name="header">
        ملف تقويم المريض: {{ $case->patient->name }}
    </x-slot>

    {{-- Case details responsive header banner --}}
    <div class="card mb-6 bg-gradient-to-br from-white to-slate-50/40 shadow-xs">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                    <span>🦷</span>
                    ملف تقويم المريض: {{ $case->patient->name }}
                </h2>
                <p class="text-gray-500 mt-1 text-xs sm:text-sm font-semibold flex flex-wrap items-center gap-1.5">
                    <span>رقم الحالة: #{{ $case->id }}</span>
                    @if($case->patient_id)
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('patients.show', $case->patient_id) }}" class="text-blue-600 hover:underline font-bold inline-flex items-center gap-1">
                            📂 ملف المريض الشخصي العام
                        </a>
                    @endif
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                <a href="{{ route('ortho.cases.index') }}" class="btn btn-secondary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto whitespace-nowrap">
                    ← سجل الحالات
                </a>
                <a href="{{ route('ortho.cases.edit', $case) }}" class="btn btn-secondary font-bold text-xs sm:text-sm text-amber-600 border-amber-200 hover:bg-amber-50 flex items-center justify-center gap-1.5 w-full sm:w-auto whitespace-nowrap">
                    ✏️ تعديل بيانات الحالة
                </a>
            </div>
        </div>
    </div>

    <!-- Financial & Medical Summary Header Card -->
    <div class="card mb-8 bg-gradient-to-br from-white to-slate-50/50">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 divide-y md:divide-y-0 md:divide-x md:divide-x-reverse divide-gray-100">
            <!-- Medical Info -->
            <div class="space-y-3 pb-4 md:pb-0">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">تفاصيل خطة العلاج</h3>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-gray-500 block">نوع التقويم:</span>
                        <span class="font-bold text-gray-800 text-sm mt-0.5 block">{{ $case->brace_type->label() }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">الحالة:</span>
                        <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold border {{ $case->status->bgClass() }}">
                            {{ $case->status->label() }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">تاريخ البدء:</span>
                        <span class="font-semibold text-gray-800 mt-0.5 block" dir="ltr">{{ $case->start_date->format('Y-m-d') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">المدة المقدرة:</span>
                        <span class="font-semibold text-gray-800 mt-0.5 block">{{ $case->estimated_duration_months }} شهراً</span>
                    </div>
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="space-y-3 py-4 md:py-0 md:px-6">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">الخلاصة المالية</h3>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <div>
                        <span class="text-gray-500 block">التكلفة الإجمالية:</span>
                        <span class="font-bold text-gray-900 text-sm mt-0.5 block">{{ number_format($case->total_amount, 2) }} ج.م</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">المبلغ المدفوع:</span>
                        <span class="font-bold text-emerald-600 text-sm mt-0.5 block">{{ number_format($case->paid_amount, 2) }} ج.م</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">المبلغ المتبقي:</span>
                        <span class="font-bold text-indigo-600 text-sm mt-0.5 block">{{ number_format($case->remaining_amount, 2) }} ج.م</span>
                    </div>
                </div>
                <!-- Progress bar -->
                <div class="mt-4">
                    <div class="flex justify-between items-center text-[10px] font-bold text-gray-500 mb-1">
                        <span>نسبة سداد تكلفة العلاج</span>
                        <span class="text-emerald-600">{{ $case->progress_percent }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden shadow-inner">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-400 h-2 rounded-full transition-all duration-500" style="width: {{ $case->progress_percent }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Patient Quick Info -->
            <div class="space-y-3 pt-4 md:pt-0 md:px-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">بيانات المريض</h3>
                    <div class="text-xs space-y-1.5">
                        <div class="flex justify-between"><span class="text-gray-500">العمر:</span> <span class="font-medium text-gray-800">{{ $case->patient->age ?? '-' }} سنة</span></div>
                        <div class="flex justify-between"><span class="text-gray-500">الجنس:</span> <span class="font-medium text-gray-800">{{ $case->patient->gender === 'male' ? 'ذكر' : 'أنثى' }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-500">الهاتف:</span> <span class="font-medium text-gray-800" dir="ltr">{{ $case->patient->phone }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabbed Panel -->
    <div x-data="{ tab: 'sessions' }">
        <!-- Navigation Tabs -->
        <div class="flex overflow-x-auto sm:overflow-visible border-b border-gray-200 mb-6 bg-white p-2.5 rounded-xl shadow-2xs gap-1.5 no-scrollbar scroll-smooth">
            <button @click="tab = 'sessions'" :class="tab === 'sessions' ? 'bg-blue-50 border-blue-500 text-blue-700 shadow-3xs' : 'border-transparent text-gray-500 hover:text-gray-900 hover:bg-gray-50'"
                class="flex-1 min-w-[150px] sm:min-w-0 shrink-0 py-3 px-4 rounded-lg border-b-2 text-center text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 whitespace-nowrap">
                📅 جلسات المتابعة والزيارات ({{ $sessions->count() }})
            </button>
            <button @click="tab = 'financial'" :class="tab === 'financial' ? 'bg-blue-50 border-blue-500 text-blue-700 shadow-3xs' : 'border-transparent text-gray-500 hover:text-gray-900 hover:bg-gray-50'"
                class="flex-1 min-w-[150px] sm:min-w-0 shrink-0 py-3 px-4 rounded-lg border-b-2 text-center text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 whitespace-nowrap">
                💵 الدفعات والأقساط المالية
            </button>
            <button @click="tab = 'gallery'" :class="tab === 'gallery' ? 'bg-blue-50 border-blue-500 text-blue-700 shadow-3xs' : 'border-transparent text-gray-500 hover:text-gray-900 hover:bg-gray-50'"
                class="flex-1 min-w-[150px] sm:min-w-0 shrink-0 py-3 px-4 rounded-lg border-b-2 text-center text-xs font-bold transition-all cursor-pointer flex items-center justify-center gap-2 whitespace-nowrap">
                🖼️ معرض الصور والأشعة ({{ $photos->count() }})
            </button>
        </div>

        <!-- Tab Contents -->
        <div>
            <!-- TAB 1: SESSIONS -->
            <div x-show="tab === 'sessions'" x-transition class="space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Session logger form -->
                    <div class="lg:col-span-1">
                        <div class="card sticky top-6">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>➕</span> تسجيل جلسة متابعة جديدة
                            </h3>
                            @if($errors->any())
        <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs font-bold text-rose-700">{{ $errors->first() }}</div>
    @endif
    <form action="{{ route('ortho.sessions.store', $case) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="session_date" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ الجلسة <span class="text-red-500">*</span></label>
                                    <input type="date" name="session_date" id="session_date" value="{{ date('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <div>
                                    <label for="adjustments_made" class="block text-xs font-bold text-gray-700 mb-1.5">الإجراءات والتعديلات الحالية</label>
                                    <textarea name="adjustments_made" id="adjustments_made" rows="3" placeholder="مثال: تغيير السلك العلوي وتنشيط المطاط..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y"></textarea>
                                </div>
                                <div>
                                    <label for="doctor_notes" class="block text-xs font-bold text-gray-700 mb-1.5">ملاحظات الطبيب وتوجيهات المريض</label>
                                    <textarea name="doctor_notes" id="doctor_notes" rows="2" placeholder="أي تعليمات للمريض أو ملاحظات سريعة..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y"></textarea>
                                </div>
                                <div>
                                    <label for="next_appointment_date" class="block text-xs font-bold text-gray-700 mb-1.5">موعد الزيارة القادمة (اختياري)</label>
                                    <input type="date" name="next_appointment_date" id="next_appointment_date" min="{{ date('Y-m-d') }}"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <div>
                                    <label for="next_appointment_time" class="block text-xs font-bold text-gray-700 mb-1.5">الساعة (لحجز الموعد في جدول المواعيد)</label>
                                    <input type="time" name="next_appointment_time" id="next_appointment_time"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs" dir="ltr">
                                </div>
                                <button type="submit" class="btn btn-primary w-full py-3 justify-center shadow-md cursor-pointer font-bold text-xs">
                                    💾 تسجيل الجلسة والمتابعة
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Sessions Timeline -->
                    <div class="lg:col-span-2">
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-6 flex items-center gap-1.5">
                                <span>📅</span> الخط الزمني لزيارات وجلسات التقويم
                            </h3>
                            @if($sessions->isNotEmpty())
                                <div class="relative border-r-2 border-blue-100 mr-3 space-y-6 pb-4">
                                    @foreach($sessions as $session)
                                        <div class="relative pr-6">
                                            <!-- Bullet point -->
                                            <div class="absolute -right-[7px] top-1.5 w-3.5 h-3.5 rounded-full bg-blue-500 border-2 border-white ring-4 ring-blue-50 shadow-xs"></div>
                                            
                                            <!-- Card container -->
                                            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 hover:shadow-xs transition-shadow">
                                                <div class="flex justify-between items-start gap-4">
                                                    <div>
                                                        <span class="inline-block px-2.5 py-0.5 bg-blue-100/60 text-blue-800 text-[10px] font-extrabold rounded-md shadow-3xs">
                                                            زيارة متابعة رقم #{{ $session->session_number }}
                                                        </span>
                                                        <span class="text-xs text-gray-400 font-bold mr-2" dir="ltr">
                                                            📅 {{ $session->session_date->format('Y-m-d') }}
                                                        </span>
                                                    </div>
                                                    
                                                    <form action="{{ route('ortho.sessions.destroy', [$case, $session]) }}" method="POST"
                                                        onsubmit="return confirm('هل أنت متأكد من حذف سجل هذه الجلسة؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 cursor-pointer font-bold" title="حذف الجلسة">
                                                            🗑️ حذف
                                                        </button>
                                                    </form>
                                                </div>

                                                <!-- Modifications -->
                                                @if($session->adjustments_made)
                                                    <div class="mt-3">
                                                        <span class="text-xs font-bold text-gray-500 block">الإجراءات والتعديلات:</span>
                                                        <p class="text-xs text-gray-800 mt-1 leading-relaxed whitespace-pre-line bg-white border border-gray-100/50 p-2.5 rounded-lg">
                                                            {{ $session->adjustments_made }}
                                                        </p>
                                                    </div>
                                                @endif

                                                <!-- Notes -->
                                                @if($session->doctor_notes)
                                                    <div class="mt-2.5">
                                                        <span class="text-xs font-bold text-gray-500 block">ملاحظات الدكتور:</span>
                                                        <p class="text-xs text-gray-600 mt-0.5 italic leading-relaxed">
                                                            "{{ $session->doctor_notes }}"
                                                        </p>
                                                    </div>
                                                @endif

                                                <!-- Next Appointment Date -->
                                                @if($session->next_appointment_date)
                                                    <div class="mt-3 pt-2.5 border-t border-gray-200/50 flex items-center justify-between text-[11px]">
                                                        <span class="font-bold text-indigo-600">🔔 الزيارة القادمة المجدولة:</span>
                                                        <span class="font-extrabold text-indigo-700 bg-indigo-50 border border-indigo-100/60 px-2 py-0.5 rounded shadow-3xs" dir="ltr">
                                                            {{ $session->next_appointment_date->format('Y-m-d') }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12 text-gray-400 text-xs italic">لا توجد جلسات متابعة مسجلة بعد. استخدم النموذج الجانبي لتسجيل أول جلسة!</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: FINANCIAL -->
            <div x-show="tab === 'financial'" x-transition class="space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Record payments & installments templates -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- Record Manual Payment Card -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>💵</span> تسجيل دفعة مالية جديدة
                            </h3>
                            <form action="{{ route('ortho.payments.store', $case) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="amount" class="block text-xs font-bold text-gray-700 mb-1.5">المبلغ المدفوع (ج.م) <span class="text-red-500">*</span></label>
                                    <input type="number" step="0.01" name="amount" id="amount" required min="1" max="{{ $case->remaining_amount }}" placeholder="مثال: 1000"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <div>
                                    <label for="payment_date" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ الدفع <span class="text-red-500">*</span></label>
                                    <input type="date" name="payment_date" id="payment_date" value="{{ date('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <div>
                                    <label for="payment_method" class="block text-xs font-bold text-gray-700 mb-1.5">طريقة الدفع <span class="text-red-500">*</span></label>
                                    <select name="payment_method" id="payment_method" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                        <option value="cash">نقداً</option>
                                        <option value="card">بطاقة ائتمان / فيزا</option>
                                        <option value="bank_transfer">تحويل بنكي / محفظة إلكترونية</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="payment_notes" class="block text-xs font-bold text-gray-700 mb-1.5">ملاحظات الدفعة</label>
                                    <input type="text" name="notes" id="payment_notes" placeholder="قسط شهر كذا، دفعة إضافية..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <button type="submit" class="btn btn-primary w-full py-3 justify-center shadow-md cursor-pointer font-bold text-xs">
                                    💾 تسجيل السداد والمبلغ
                                </button>
                            </form>
                        </div>

                        <!-- Auto Installments generator Card -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>📅</span> جدولة وتوليد الأقساط تلقائياً
                            </h3>
                            <p class="text-xs text-gray-500 mb-4 leading-relaxed">
                                سيقوم النظام بحذف أي أقساط معلقة (غير مسددة) وتوليد جدول أقساط جديدة بقيمة متساوية على مدى الشهور المتبقية.
                            </p>
                            <form action="{{ route('ortho.cases.generate-installments', $case) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="installment_amount" class="block text-xs font-bold text-gray-700 mb-1.5">قيمة القسط الشهري الواحد (ج.م) <span class="text-red-500">*</span></label>
                                    <input type="number" name="installment_amount" id="installment_amount" required min="1" placeholder="مثال: 500"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <div>
                                    <label for="installment_start" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ استحقاق أول قسط <span class="text-red-500">*</span></label>
                                    <input type="date" name="start_date" id="installment_start" value="{{ date('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <button type="submit" class="btn btn-secondary w-full py-3 justify-center border-indigo-200 text-indigo-700 hover:bg-indigo-50 cursor-pointer font-bold text-xs"
                                    onsubmit="return confirm('سيتم إعادة جدولة الأقساط غير المسددة، هل تود المتابعة؟')">
                                    ⚙️ توليد جدول الأقساط
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Right: Payments and pending list -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Pending Installments list -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>⏳</span> الأقساط المجدولة والمعلقة
                            </h3>
                            @php
                                $pendingPayments = $payments->where('status', 'pending');
                            @endphp
                            @if($pendingPayments->isNotEmpty())
                                <div class="overflow-x-auto">
                                    <table class="w-full text-right border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 font-bold">
                                                <th class="p-3">رقم القسط</th>
                                                <th class="p-3">تاريخ الاستحقاق</th>
                                                <th class="p-3">المبلغ</th>
                                                <th class="p-3">الملاحظات</th>
                                                <th class="p-3 text-center">الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($pendingPayments as $index => $pay)
                                                @php
                                                    $isOverdue = $pay->due_date && $pay->due_date->isPast();
                                                @endphp
                                                <tr class="{{ $isOverdue ? 'bg-red-50/20' : '' }} hover:bg-gray-55/30 transition-colors">
                                                    <td class="p-3 font-bold text-gray-800">قسط #{{ $index + 1 }}</td>
                                                    <td class="p-3 font-semibold {{ $isOverdue ? 'text-red-600' : 'text-gray-600' }}" dir="ltr">
                                                        {{ $pay->due_date?->format('Y-m-d') }}
                                                        @if($isOverdue) <span class="text-[9px] bg-red-100 text-red-800 px-1 py-0.5 rounded font-extrabold mr-1">متأخر</span> @endif
                                                    </td>
                                                    <td class="p-3 font-bold text-gray-900">{{ number_format($pay->amount, 2) }} ج.م</td>
                                                    <td class="p-3 text-gray-500 italic">{{ $pay->notes }}</td>
                                                    <td class="p-3 text-center">
                                                        <div class="flex items-center justify-center gap-1.5">
                                                            <form action="{{ route('ortho.payments.pay', [$case, $pay]) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="payment_date" value="{{ date('Y-m-d') }}">
                                                                <input type="hidden" name="payment_method" value="cash">
                                                                <button type="submit" class="btn btn-primary text-[10px] font-extrabold py-1 px-2.5 bg-emerald-600 hover:bg-emerald-500 border-emerald-600 shadow-2xs cursor-pointer">
                                                                    💵 تحصيل كاش
                                                                </button>
                                                            </form>
                                                            <form action="{{ route('ortho.payments.destroy', [$case, $pay]) }}" method="POST"
                                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا القسط؟')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-gray-400 hover:text-red-600 p-1 cursor-pointer" title="حذف القسط">
                                                                    🗑️
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-center py-6 text-gray-400 text-xs italic">لا توجد أقساط معلقة مجدولة حالياً.</p>
                            @endif
                        </div>

                        <!-- Paid Payments history -->
                        <div class="card">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>🟢</span> تاريخ الدفعات المقبوضة والمسددة
                            </h3>
                            @php
                                $paidPayments = $payments->where('status', 'paid');
                            @endphp
                            @if($paidPayments->isNotEmpty())
                                <div class="overflow-x-auto">
                                    <table class="w-full text-right border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 font-bold">
                                                <th class="p-3">تاريخ الدفع</th>
                                                <th class="p-3">المبلغ</th>
                                                <th class="p-3">طريقة الدفع</th>
                                                <th class="p-3">البيان / ملاحظات</th>
                                                <th class="p-3 text-center">حذف</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($paidPayments as $pay)
                                                <tr class="hover:bg-gray-50/50 transition-colors">
                                                    <td class="p-3 font-semibold text-gray-750" dir="ltr">{{ $pay->payment_date?->format('Y-m-d') }}</td>
                                                    <td class="p-3 font-bold text-emerald-600">{{ number_format($pay->amount, 2) }} ج.م</td>
                                                    <td class="p-3 font-medium text-gray-700">{{ $pay->method_label }}</td>
                                                    <td class="p-3 text-gray-600">{{ $pay->notes ?: 'سداد قسط' }}</td>
                                                    <td class="p-3 text-center">
                                                        <form action="{{ route('ortho.payments.destroy', [$case, $pay]) }}" method="POST"
                                                            onsubmit="return confirm('تنبيه: سيؤدي حذف الدفعة إلى إنقاص إجمالي المبلغ المدفوع للحالة، هل أنت متأكد؟')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold cursor-pointer" title="حذف الدفعة">
                                                                🗑️
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-center py-6 text-gray-400 text-xs italic">لا توجد أي دفعات مستلمة مسجلة بعد.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: GALLERY -->
            <div x-show="tab === 'gallery'" x-transition class="space-y-6">
                <!-- Upload form & image slider widget -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Upload Form -->
                    <div class="lg:col-span-1">
                        <div class="card sticky top-6">
                            <h3 class="font-bold text-gray-900 border-b pb-3 mb-4 flex items-center gap-1.5">
                                <span>📤</span> رفع صورة جديدة للملف
                            </h3>
                            <form action="{{ route('ortho.photos.store', $case) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="photo" class="block text-xs font-bold text-gray-700 mb-1.5">اختر ملف الصورة <span class="text-red-500">*</span></label>
                                    <input type="file" name="photo" id="photo" required accept="image/*"
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <div>
                                    <label for="photo_type" class="block text-xs font-bold text-gray-700 mb-1.5">تصنيف الصورة / موضعها <span class="text-red-500">*</span></label>
                                    <select name="photo_type" id="photo_type" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                        <option value="progress">صورة متابعة مرحلية (Progress)</option>
                                        <option value="before">قبل العلاج (Before)</option>
                                        <option value="after">بعد العلاج (After)</option>
                                        <option value="xray">صورة أشعة (X-Ray)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="taken_at" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ التقاط الصورة <span class="text-red-500">*</span></label>
                                    <input type="date" name="taken_at" id="taken_at" value="{{ date('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                                </div>
                                <div>
                                    <label for="description" class="block text-xs font-bold text-gray-700 mb-1.5">وصف أو تعليق طبي</label>
                                    <input type="text" name="description" id="description" placeholder="مثال: إطباق الأسنان الجانبي بعد 6 أشهر..."
                                        class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                                </div>
                                <button type="submit" class="btn btn-primary w-full py-3 justify-center shadow-md cursor-pointer font-bold text-xs">
                                    📤 رفع الصورة وحفظها
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Gallery List & slider comparison -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Before & After Comparison Interactive Slider -->
                        @php
                            $beforePhoto = $photos->where('photo_type', 'before')->first();
                            $afterPhoto = $photos->where('photo_type', 'after')->first();
                        @endphp
                        @if($beforePhoto && $afterPhoto)
                            <div class="card">
                                <h3 class="font-bold text-gray-900 border-b pb-3 mb-5 flex items-center gap-1.5">
                                    <span>✨</span> مقارنة تفاعلية لحالة المريض (قبل / بعد)
                                </h3>
                                
                                <div x-data="{ sliderVal: 50 }" class="relative overflow-hidden rounded-2xl border border-gray-200 w-full max-w-lg mx-auto bg-gray-100 select-none shadow-sm" style="aspect-ratio: 4/3;">
                                    <!-- Before Image (Base background) -->
                                    <img src="{{ $beforePhoto->photo_url }}" class="absolute inset-0 w-full h-full object-cover pointer-events-none">
                                    <div class="absolute right-4 bottom-4 bg-red-600/80 text-white font-bold text-[10px] px-2 py-0.5 rounded shadow-sm z-10">قبل العلاج</div>

                                    <!-- After Image (Overlay, width dynamically set by sliderVal) -->
                                    <div class="absolute inset-0 h-full overflow-hidden" :style="'width: ' + sliderVal + '%'">
                                        <img src="{{ $afterPhoto->photo_url }}" class="absolute inset-0 w-full h-full object-cover pointer-events-none" style="max-width: none; width: 100%; height: 100%;">
                                        <div class="absolute left-4 bottom-4 bg-emerald-600/80 text-white font-bold text-[10px] px-2 py-0.5 rounded shadow-sm z-10">بعد العلاج</div>
                                    </div>

                                    <!-- Slider Bar control overlay -->
                                    <div class="absolute top-0 bottom-0 w-1 bg-white cursor-ew-resize flex items-center justify-center z-20 shadow-lg" :style="'left: ' + sliderVal + '%'">
                                        <div class="w-8 h-8 rounded-full bg-white border border-gray-200 shadow-md flex items-center justify-center text-xs font-black text-gray-600 select-none">↔</div>
                                    </div>

                                    <!-- Invisible HTML Range Input covering the whole container -->
                                    <input type="range" min="0" max="100" x-model="sliderVal" 
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-30 m-0 p-0">
                                </div>
                            </div>
                        @endif

                        <!-- Main visual categorized grid -->
                        <div class="card" x-data="{ galleryTab: 'all' }">
                            <div class="flex justify-between items-center border-b pb-3 mb-4">
                                <h3 class="font-bold text-gray-900 flex items-center gap-1.5">
                                    <span>🖼️</span> أرشيف صور الأشعة ومراحل العلاج
                                </h3>
                                
                                <div class="flex gap-1 bg-gray-100 p-1 rounded-lg text-[10px] font-bold">
                                    <button @click="galleryTab = 'all'" :class="galleryTab === 'all' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">الكل</button>
                                    <button @click="galleryTab = 'before'" :class="galleryTab === 'before' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">قبل</button>
                                    <button @click="galleryTab = 'after'" :class="galleryTab === 'after' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">بعد</button>
                                    <button @click="galleryTab = 'progress'" :class="galleryTab === 'progress' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">متابعة</button>
                                    <button @click="galleryTab = 'xray'" :class="galleryTab === 'xray' ? 'bg-white text-gray-900 shadow-3xs' : 'text-gray-500 hover:text-gray-900'" class="px-2 py-1 rounded transition-all cursor-pointer">أشعة</button>
                                </div>
                            </div>

                            @if($photos->isNotEmpty())
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                    @foreach($photos as $photo)
                                        <div x-show="galleryTab === 'all' || galleryTab === '{{ $photo->photo_type }}'" x-transition 
                                            class="group relative bg-gray-50 border border-gray-100 rounded-xl overflow-hidden shadow-2xs hover:shadow-md transition-all">
                                            <!-- Image -->
                                            <div class="aspect-square w-full overflow-hidden bg-gray-100">
                                                <a href="{{ $photo->photo_url }}" target="_blank">
                                                    <img src="{{ $photo->photo_url }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                </a>
                                            </div>

                                            <!-- Badge on image -->
                                            @php
                                                $badgeClass = match($photo->photo_type) {
                                                    'before' => 'bg-red-100 text-red-800 border-red-200',
                                                    'after' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                    'progress' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                    'xray' => 'bg-purple-100 text-purple-800 border-purple-200',
                                                    default => 'bg-gray-100 text-gray-800 border-gray-200',
                                                };
                                            @endphp
                                            <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded-md text-[9px] font-extrabold border {{ $badgeClass }} shadow-3xs">
                                                {{ $photo->type_label }}
                                            </span>

                                            <!-- Delete icon overlay -->
                                            <form action="{{ route('ortho.photos.destroy', [$case, $photo]) }}" method="POST"
                                                class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 transition-opacity"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذه الصورة نهائياً؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-6 h-6 rounded-lg bg-white/95 border border-red-200 text-red-500 flex items-center justify-center text-xs shadow-md cursor-pointer hover:bg-red-50" title="حذف الصورة">
                                                    🗑️
                                                </button>
                                            </form>

                                            <!-- Metadata Footer -->
                                            <div class="p-2.5 bg-white border-t border-gray-100">
                                                <p class="text-[10px] font-bold text-gray-800 truncate" title="{{ $photo->description }}">{{ $photo->description ?: 'بدون وصف' }}</p>
                                                <span class="text-[9px] text-gray-400 font-bold block mt-0.5" dir="ltr">📅 {{ $photo->taken_at->format('Y-m-d') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12 text-gray-400 text-xs italic">لا توجد صور أو أشعة مرفوعة بعد. استخدم النموذج الجانبي لرفع أول ملف!</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
