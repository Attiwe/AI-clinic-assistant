<div class="overflow-x-auto relative rounded-2xl border border-gray-100 shadow-sm bg-white min-h-[360px]">
    <table class="w-full text-right border-collapse">
        <thead>
            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 backdrop-blur-md z-10">
                <th class="px-6 py-4">المريض</th>
                <th class="px-6 py-4">التنبيهات الطبية</th>
                <th class="px-6 py-4">التاريخ واليوم</th>
                <th class="px-6 py-4">الوقت</th>
                <th class="px-6 py-4">نوع الزيارة</th>
                <th class="px-6 py-4">الحالة</th>
                <th class="px-6 py-4">الدفع</th>
                <th class="px-6 py-4 text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($appointments as $apt)
                @php
                    // Dynamic soft colors for patient avatars
                    $avatarBg = match(strlen($apt->patient?->name ?? '') % 4) {
                        0 => 'bg-blue-50 text-blue-600',
                        1 => 'bg-emerald-50 text-emerald-600',
                        2 => 'bg-purple-50 text-purple-600',
                        default => 'bg-indigo-50 text-indigo-600',
                    };

                    // Appointment Type Badges
                    $typeColor = match($apt->type) {
                        'first_visit' => 'bg-purple-50 text-purple-700 border-purple-100',
                        'follow_up' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                        'emergency' => 'bg-rose-50 text-rose-700 border-rose-100',
                        'routine_check' => 'bg-teal-50 text-teal-700 border-teal-100',
                        default => 'bg-slate-50 text-slate-600 border-slate-100',
                    };

                    // Appointment Status Badges
                    $statusColor = match($apt->status) {
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'scheduled', 'confirmed' => 'bg-blue-50 text-blue-700 border-blue-100',
                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-100',
                        'missed' => 'bg-amber-50 text-amber-700 border-amber-100',
                        'rescheduled' => 'bg-purple-50 text-purple-700 border-purple-100',
                        default => 'bg-slate-50 text-slate-600 border-slate-100',
                    };

                    // Detect appointments about to be auto-marked as missed (within 30-min grace window)
                    $isAboutToBeMissed = false;
                    $minutesUntilMissed = null;
                    if (
                        in_array($apt->status, ['scheduled', 'confirmed']) &&
                        $apt->appointment_date->isToday()
                    ) {
                        $aptDateTime = \Carbon\Carbon::parse(
                            $apt->appointment_date->toDateString() . ' ' . $apt->appointment_time
                        );
                        $diffMins = now()->diffInMinutes($aptDateTime, false); // negative = past
                        // Warning zone: appointment time has passed but within the 30-min grace period
                        if ($diffMins <= 0 && $diffMins > -30) {
                            $isAboutToBeMissed = true;
                            $minutesUntilMissed = 30 + $diffMins; // remaining grace minutes
                        }
                        // Also warn if appointment is in the next 10 minutes (upcoming warning)
                        if ($diffMins > 0 && $diffMins <= 10) {
                            $isAboutToBeMissed = true;
                            $minutesUntilMissed = null; // upcoming, not yet past
                        }
                    }
                @endphp
                <tr class="hover:bg-blue-50/15 transition-all duration-200 group {{ $apt->trashed() ? 'bg-gray-50/50 opacity-75' : '' }} {{ $apt->status === 'missed' ? 'bg-amber-50/20 hover:bg-amber-50/30' : '' }} {{ $isAboutToBeMissed ? 'bg-orange-50/40 hover:bg-orange-50/60' : '' }}">
                    
                    <!-- Patient Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full {{ $avatarBg }} flex items-center justify-center font-bold text-sm border border-white/50 shadow-inner shrink-0 transition-transform group-hover:scale-105">
                                {{ mb_substr($apt->patient?->name ?? '?', 0, 1) }}
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    @if(!$apt->patient || $apt->trashed())
                                        <span class="font-bold text-gray-600">{{ $apt->patient?->name ?? 'مريض محذوف' }}</span>
                                        @if($apt->trashed())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600 border border-gray-200">مؤرشف</span>
                                        @endif
                                    @else
                                        <a href="{{ route('patients.show', $apt->patient) }}" class="font-bold text-gray-900 hover:text-blue-600 transition-colors">
                                            {{ $apt->patient->name }}
                                        </a>
                                    @endif
                                    
                                    @if($apt->patient?->is_flagged)
                                        <span class="text-xs" title="تنبيه طبي نشط">🚩</span>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-400 mt-0.5" dir="ltr">
                                    {{ $apt->patient?->phone }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Medical Alerts Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex gap-1.5 flex-wrap">
                            @php $alerts = $apt->patient?->smart_alerts ?? []; @endphp
                            @forelse($alerts as $alert)
                                @php
                                    $badgeColor = match($alert['level']) {
                                        'critical' => 'bg-red-50 text-red-700 border-red-100/80',
                                        'warning' => 'bg-amber-50 text-amber-700 border-amber-100/80',
                                        default => 'bg-blue-50 text-blue-700 border-blue-100/80',
                                    };
                                @endphp
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[10px] font-bold border {{ $badgeColor }} shadow-sm cursor-help hover:scale-105 transition-transform"
                                    title="{{ $alert['message'] }}">
                                    <span>{{ $alert['icon'] }}</span>
                                    <span>{{ $alert['title'] ?? $alert['message'] }}</span>
                                </span>
                            @empty
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10px] font-bold border border-gray-100 bg-gray-50/50 text-gray-400">لا توجد تنبيهات</span>
                            @endforelse
                        </div>
                    </td>

                    <!-- Date Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-bold text-gray-800">{{ $apt->appointment_date->format('Y-m-d') }}</span>
                            <span class="text-xs text-gray-400">
                                @php
                                    $daysAr = [
                                        'Monday' => 'الأثنين', 'Tuesday' => 'الثلاثاء', 'Wednesday' => 'الأربعاء',
                                        'Thursday' => 'الخميس', 'Friday' => 'الجمعة', 'Saturday' => 'السبت', 'Sunday' => 'الأحد'
                                    ];
                                    $dayEnglish = $apt->appointment_date->format('l');
                                    echo $daysAr[$dayEnglish] ?? $dayEnglish;
                                @endphp
                            </span>
                        </div>
                    </td>

                    <!-- Time Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                        <div class="flex flex-col items-end gap-1">
                            <div class="flex items-center justify-end gap-1.5" dir="ltr">
                                <svg class="w-4 h-4 {{ $isAboutToBeMissed ? 'text-orange-400' : 'text-gray-400' }} shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span class="{{ $isAboutToBeMissed ? 'text-orange-600 font-bold' : '' }}">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</span>
                            </div>
                            @if($isAboutToBeMissed)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-orange-700 border border-orange-200 animate-pulse">
                                    ⚠️
                                    @if($minutesUntilMissed !== null)
                                        سيُلغى خلال {{ $minutesUntilMissed }} د
                                    @else
                                        موعد قريب جداً
                                    @endif
                                </span>
                            @endif
                        </div>
                    </td>

                    <!-- Type Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-semibold border {{ $typeColor }} shadow-sm">
                            {{ $apt->type_label }}
                        </span>
                    </td>

                    <!-- Status Column -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($apt->trashed())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border bg-rose-50 text-rose-700 border-rose-100 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600 shrink-0"></span>
                                محذوف
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusColor }} shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: currentColor;"></span>
                                {{ $apt->status_label }}
                            </span>
                        @endif
                    </td>

                    <!-- Payment Status Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($apt->trashed())
                            <span class="text-gray-400">—</span>
                        @else
                            @php
                                $payStatus = $apt->payment_status ?? 'unpaid';
                                $payStatusColor = match($payStatus) {
                                    'paid' => 'text-emerald-600 bg-emerald-50 border-emerald-100 hover:bg-emerald-100/80',
                                    'partial' => 'text-amber-600 bg-amber-50 border-amber-100 hover:bg-amber-100/80',
                                    default => 'text-gray-500 bg-gray-50 border-gray-200 hover:bg-gray-100/80',
                                };
                            @endphp
                            <button type="button" 
                                    @click="$dispatch('open-payment-modal', {
                                        action: '{{ route('appointments.payment', $apt) }}',
                                        patient_name: '{{ addslashes($apt->patient?->name ?? "مريض محذوف") }}',
                                        fee: '{{ $apt->fee ?? 0 }}',
                                        paid_amount: '{{ $apt->paid_amount ?? 0 }}',
                                        payment_method: '{{ $apt->payment_method ?? 'cash' }}'
                                    })"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold border transition-all cursor-pointer {{ $payStatusColor }}"
                                    title="تعديل تفاصيل الدفع ({{ $apt->payment_status_label }})">
                                @if($payStatus === 'paid')
                                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @elseif($payStatus === 'partial')
                                    <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @else
                                    <svg class="w-3.5 h-3.5 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                @endif
                                <span>{{ $apt->payment_status_label }}</span>
                            </button>
                        @endif
                    </td>

                    <!-- Actions Column -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center" x-data="{ open: false }" :class="open ? 'relative z-30' : 'relative'">
                        @if($apt->trashed())
                            <div class="relative inline-block text-right">
                                <button type="button"
                                        @click="open = !open"
                                        @click.away="open = false"
                                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-xs font-bold text-gray-700 shadow-sm transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-gray-300 active:scale-95">
                                    <span>الإجراءات</span>
                                    <svg class="w-3.5 h-3.5 text-gray-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-cloak
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute left-0 {{ $loop->remaining < 2 && $appointments->count() > 2 ? 'bottom-full mb-1.5' : 'top-full mt-1.5' }} w-48 bg-white rounded-2xl shadow-xl border border-gray-100 p-1.5 z-50 text-right space-y-0.5"
                                     style="display: none;">
                                    <button type="button" 
                                            @click="open = false; $dispatch('open-archived-apt-info', {
                                                id: '{{ $apt->id }}',
                                                patient_name: '{{ addslashes($apt->patient?->name ?? "مريض محذوف") }}',
                                                date: '{{ $apt->appointment_date->format('Y-m-d') }}',
                                                time: '{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}',
                                                type: '{{ $apt->type_label }}',
                                                status: '{{ $apt->status_label }}',
                                                notes: '{{ addslashes(preg_replace('/\s+/', ' ', $apt->notes ?? 'لا توجد')) }}',
                                                cancellation_reason: '{{ addslashes(preg_replace('/\s+/', ' ', $apt->cancellation_reason ?? 'لا يوجد سبب محدد')) }}',
                                                restore_url: '{{ route('appointments.restore', $apt->id) }}',
                                                force_delete_url: '{{ route('appointments.force-delete', $apt->id) }}'
                                            })"
                                            class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-xl transition-colors cursor-pointer text-right">
                                        <span class="w-6 h-6 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z" /></svg>
                                        </span>
                                        <span>عرض بيانات الأرشيف</span>
                                    </button>
                                </div>
                            </div>
                        @else
                            <div class="relative inline-block text-right">
                                <button type="button"
                                        @click="open = !open"
                                        @click.away="open = false"
                                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200/90 text-xs font-bold text-gray-700 shadow-sm hover:shadow transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500/20 active:scale-95"
                                        :class="open ? 'bg-gray-50 ring-2 ring-blue-500/20 border-blue-200' : ''">
                                    <span>الإجراءات</span>
                                    <svg class="w-3.5 h-3.5 text-gray-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-cloak
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute left-0 {{ $loop->remaining < 2 && $appointments->count() > 2 ? 'bottom-full mb-1.5' : 'top-full mt-1.5' }} w-52 bg-white rounded-2xl shadow-xl border border-gray-100 p-1.5 z-50 text-right space-y-0.5 divide-y divide-gray-50"
                                     style="display: none;">
                                    
                                    <div class="space-y-0.5">
                                        <!-- Show details -->
                                        <a href="{{ route('appointments.show', $apt) }}"
                                           class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-blue-600 hover:bg-blue-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </span>
                                            <span>عرض تفاصيل الموعد</span>
                                        </a>

                                        <!-- Record payment -->
                                        <button type="button"
                                                @click="open = false; $dispatch('open-payment-modal', {
                                                    action: '{{ route('appointments.payment', $apt) }}',
                                                    patient_name: '{{ addslashes($apt->patient?->name ?? "مريض محذوف") }}',
                                                    fee: '{{ $apt->fee ?? 0 }}',
                                                    paid_amount: '{{ $apt->paid_amount ?? 0 }}',
                                                    payment_method: '{{ $apt->payment_method ?? 'cash' }}'
                                                })"
                                                class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-emerald-600 hover:bg-emerald-50/70 rounded-xl transition-colors cursor-pointer text-right">
                                            <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </span>
                                            <span>تسجيل الدفع والرسوم</span>
                                        </button>

                                        <!-- Edit appointment -->
                                        <a href="{{ route('appointments.edit', $apt) }}"
                                           class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-gray-700 hover:text-amber-600 hover:bg-amber-50/70 rounded-xl transition-colors">
                                            <span class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </span>
                                            <span>تعديل الموعد</span>
                                        </a>

                                        <!-- Cancel appointment -->
                                        @if($apt->status !== 'completed' && $apt->status !== 'cancelled')
                                            <button type="button"
                                                    @click="open = false; $dispatch('open-cancel-apt-modal', {
                                                        id: '{{ $apt->id }}',
                                                        patient_name: '{{ addslashes($apt->patient?->name ?? "مريض محذوف") }}',
                                                        action: '{{ route('appointments.cancel', $apt) }}'
                                                    })"
                                                    class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-orange-600 hover:text-orange-700 hover:bg-orange-50/70 rounded-xl transition-colors cursor-pointer text-right">
                                                <span class="w-6 h-6 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                    </svg>
                                                </span>
                                                <span>إلغاء الحجز</span>
                                            </button>
                                        @endif
                                    </div>

                                    <div class="pt-1 mt-1">
                                        <!-- Delete/Archive appointment -->
                                        <button type="button"
                                                @click="open = false; $dispatch('open-archive-apt-modal', {
                                                    id: '{{ $apt->id }}',
                                                    patient_name: '{{ addslashes($apt->patient?->name ?? "مريض محذوف") }}',
                                                    date: '{{ $apt->appointment_date->format('Y-m-d') }}',
                                                    action: '{{ route('appointments.destroy', $apt) }}'
                                                })"
                                                class="flex items-center gap-2.5 w-full px-3 py-2 text-xs font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50/70 rounded-xl transition-colors cursor-pointer text-right">
                                            <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </span>
                                            <span>أرشفة الموعد</span>
                                        </button>
                                    </div>

                                </div>
                            </div>
                        @endif
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-400 text-sm">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-blue-50/50 flex items-center justify-center border border-blue-100/30 shadow-inner text-blue-500">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-base">لا توجد مواعيد متاحة</p>
                                <p class="text-xs text-gray-400 mt-1">تأكد من اختيار فلاتر التصفية الصحيحة</p>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($appointments->hasPages())
    <div class="p-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        {{-- Results info --}}
        <div class="text-xs font-semibold text-gray-500">
            عرض <span class="text-blue-600">{{ $appointments->firstItem() }}</span> إلى <span
                class="text-blue-600">{{ $appointments->lastItem() }}</span> من أصل <span
                class="text-blue-600">{{ $appointments->total() }}</span> موعد
        </div>

        {{-- Pagination buttons --}}
        <nav class="flex items-center gap-1.5 pagination" role="navigation" aria-label="Pagination Navigation">
            {{-- Previous Page Link --}}
            @if ($appointments->onFirstPage())
                <span
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            @else
                <a href="{{ $appointments->appends(['filter' => $filter, 'search' => $search ?? ''])->previousPageUrl() }}"
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($appointments->appends(['filter' => $filter, 'search' => $search ?? ''])->getUrlRange(1, $appointments->lastPage()) as $page => $url)
                @if ($page == $appointments->currentPage())
                    <span
                        class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-blue-500/20 border border-blue-600">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                        class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($appointments->hasMorePages())
                <a href="{{ $appointments->appends(['filter' => $filter, 'search' => $search ?? ''])->nextPageUrl() }}"
                    class="w-9 h-9 rounded-xl bg-white text-gray-600 border border-gray-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-all duration-200 text-xs shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @else
                <span
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-300 border border-gray-100 flex items-center justify-center cursor-not-allowed text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            @endif
        </nav>
    </div>
@endif
