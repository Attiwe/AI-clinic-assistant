<x-admin-layout>
    <x-slot name="title">ملف الطبيب - {{ $doctor->name }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-slate-600 font-bold transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            العودة إلى قائمة الأطباء
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Profile Card --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-3xl mx-auto flex items-center justify-center text-4xl font-black shadow-xl shadow-blue-200 mb-5">
                    {{ mb_substr($doctor->name, 0, 1) }}
                </div>
                <h3 class="text-xl font-black text-slate-800">{{ $doctor->name }}</h3>
                <p class="text-sm text-slate-500 font-bold mt-1">{{ $doctor->specialty }}</p>
                <div class="mt-5 flex justify-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold {{ $doctor->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50' : 'bg-rose-50 text-rose-700 border border-rose-200/50' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $doctor->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        {{ $doctor->is_active ? 'حساب نشط' : 'حساب معطل' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold {{ $doctor->pharmacy_enabled ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50' : 'bg-slate-50 text-slate-400 border border-slate-200/50' }}">
                        🏥 {{ $doctor->pharmacy_enabled ? 'الصيدلية مفعلة' : 'الصيدلية معطلة' }}
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                    تفاصيل العيادة
                </h4>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-500 font-bold">اسم العيادة</span>
                        <span class="font-bold text-slate-800">{{ $doctor->clinic_name }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-500 font-bold">العنوان</span>
                        <span class="font-bold text-slate-800">{{ $doctor->clinic_address }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-slate-500 font-bold">الهاتف</span>
                        <span class="font-bold text-slate-800" dir="ltr">{{ $doctor->phone }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-slate-500 font-bold">تاريخ الانضمام</span>
                        <span class="font-bold text-slate-800">{{ $doctor->created_at->format('Y-m-d') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Stats Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800">{{ $doctor->patients_count }}</div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">مريض</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800">{{ $doctor->appointments_count }}</div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">موعد</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800">{{ $doctor->follow_ups_count }}</div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">متابعة</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800">{{ $doctor->whatsapp_messages_count }}</div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">رسالة WA</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-center shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <div class="text-2xl font-black text-slate-800">{{ count($doctor->default_pharmacy_ids ?? []) }}</div>
                    <div class="text-[10px] text-slate-400 font-extrabold mt-1">صيدلية</div>
                </div>
            </div>

            {{-- Subscription Management --}}
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-600 rounded-full"></span>
                    إدارة الاشتراك
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Current Plan --}}
                    <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2">الباقة الحالية</div>
                            <div class="flex items-center justify-between gap-4 mb-4">
                                <div class="text-2xl font-black text-blue-600 uppercase">{{ $doctor->subscription_plan }}</div>
                                <div class="text-[10px] text-slate-500 font-bold">تنتهي: {{ $doctor->subscription_ends_at?->format('Y-m-d') ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <form action="{{ route('admin.doctors.update-plan', $doctor) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-extrabold text-slate-400 mb-1">نوع الباقة</label>
                                <select name="plan" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    <option value="trial" {{ $doctor->subscription_plan === 'trial' ? 'selected' : '' }}>تجريبي</option>
                                    <option value="basic" {{ $doctor->subscription_plan === 'basic' ? 'selected' : '' }}>أساسي</option>
                                    <option value="pro" {{ $doctor->subscription_plan === 'pro' ? 'selected' : '' }}>احترافي</option>
                                    <option value="clinic" {{ $doctor->subscription_plan === 'clinic' ? 'selected' : '' }}>عيادة متكاملة</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-extrabold text-slate-400 mb-1">دورة الفاتورة (Billing Cycle)</label>
                                <select name="billing_cycle" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    <option value="monthly" {{ ($doctor->billing_cycle ?? 'monthly') === 'monthly' ? 'selected' : '' }}>شهري (Monthly)</option>
                                    <option value="quarterly" {{ ($doctor->billing_cycle ?? 'monthly') === 'quarterly' ? 'selected' : '' }}>ربع سنوي - 3 أشهر (Quarterly)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-extrabold text-slate-400 mb-1">تاريخ نهاية الاشتراك</label>
                                <input type="date" name="subscription_ends_at" value="{{ $doctor->subscription_ends_at?->format('Y-m-d') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </div>
                            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-700 text-white py-2 rounded-xl text-xs font-bold transition-all shadow-sm">حفظ التغييرات</button>
                        </form>
                    </div>

                    {{-- Extend Trial --}}
                    <div class="p-5 bg-blue-50 rounded-2xl border border-blue-100/50">
                        <div class="text-[10px] font-extrabold text-blue-500 uppercase tracking-wider mb-2">تمديد الفترة</div>
                        <p class="text-xs text-blue-800 font-bold mb-3">إضافة أيام لصلاحية الحساب</p>
                        <form action="{{ route('admin.doctors.extend-trial', $doctor) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="number" name="days" value="7" min="1" class="w-20 bg-white border border-blue-200 rounded-xl px-3 py-2 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition-colors">تمديد</button>
                        </form>
                    </div>

                    {{-- Clinic Pharmacy Toggle --}}
                    <div class="p-5 bg-emerald-50 rounded-2xl border border-emerald-100/50 flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider mb-2 flex justify-between items-center">
                                <span>صيدلية العيادة</span>
                                @if($doctor->pharmacy_requested && !$doctor->pharmacy_enabled)
                                    <span class="bg-rose-100 text-rose-700 text-[9px] font-black px-2 py-0.5 rounded-full animate-pulse">مطلوب التفعيل 🔔</span>
                                @endif
                            </div>
                            <p class="text-xs text-emerald-800 font-bold mb-4">إدارة الأدوية والمبيعات</p>
                        </div>
                        <form action="{{ route('admin.doctors.toggle-pharmacy', $doctor) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition-all {{ $doctor->pharmacy_enabled ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-600 border border-slate-200/50 shadow-sm' }}">
                                {{ $doctor->pharmacy_enabled ? 'تعطيل الصيدلية' : 'تفعيل الصيدلية' }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-5 pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-3" x-data="{ showDeleteModal: false }">
                    <form action="{{ route('admin.doctors.toggle', $doctor) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-3.5 rounded-2xl font-extrabold text-sm transition-all {{ $doctor->is_active ? 'bg-rose-50 text-rose-600 border border-rose-200/50 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-600 border border-emerald-200/50 hover:bg-emerald-100' }}">
                            {{ $doctor->is_active ? 'تعطيل الحساب فوراً' : 'تفعيل الحساب الآن' }}
                        </button>
                    </form>
                    
                    <button type="button" @click="showDeleteModal = true" class="flex-1 py-3.5 rounded-2xl font-extrabold text-sm bg-rose-600 hover:bg-rose-700 text-white shadow-md shadow-rose-500/10 transition-all cursor-pointer">
                        حذف حساب الطبيب
                    </button>

                    {{-- Delete Confirmation Modal --}}
                    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                        <div @click.away="showDeleteModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden border border-slate-100 text-right" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100">
                            <div class="p-6 border-b border-slate-100 bg-rose-50/50 text-right">
                                <h3 class="font-extrabold text-slate-800 flex items-center gap-2 text-base justify-start">
                                    <svg class="w-5.5 h-5.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    تأكيد نقل الطبيب لسلة المهملات
                                </h3>
                                <p class="text-xs text-slate-500 mt-1.5">أنت على وشك حذف حساب الدكتور: <strong class="text-slate-800">{{ $doctor->name }}</strong></p>
                            </div>
                            <div class="p-6 text-slate-600 text-xs leading-relaxed text-right">
                                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-slate-700 flex gap-2.5 items-start font-semibold">
                                    <span class="text-lg">ℹ️</span>
                                    <span>سيتم نقل حساب الطبيب إلى سلة المهملات (تعطيل مؤقت). ستتمكن من مراجعة الطبيب واستعادته أو حذفه نهائياً لاحقاً.</span>
                                </div>
                            </div>
                            <div class="p-6 bg-slate-50 flex items-center gap-3 justify-end border-t border-slate-100">
                                <button type="button" @click="showDeleteModal = false" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">إلغاء</button>
                                <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-rose-500/10">
                                        تأكيد الحذف المؤقت
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Linked Pharmacies --}}
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h4 class="font-extrabold text-slate-800 text-sm mb-5 flex items-center gap-2">
                    <span class="w-1 h-4 bg-teal-600 rounded-full"></span>
                    الصيدليات المرتبطة
                </h4>
                @php
                    $linkedPharmacies = \App\Models\Pharmacy::whereIn('id', $doctor->default_pharmacy_ids ?? [])->get();
                @endphp
                @if($linkedPharmacies->isEmpty())
                    <div class="text-center py-8">
                        <div class="text-4xl mb-3">🏥</div>
                        <p class="text-xs font-bold text-slate-400">هذا الطبيب غير مرتبط بأي صيدليات حالياً</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($linkedPharmacies as $pharmacy)
                            <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 flex items-center justify-between gap-4 hover:bg-slate-100/30 transition-colors">
                                <div>
                                    <span class="font-bold text-slate-800 text-sm block">{{ $pharmacy->name }}</span>
                                    <span class="text-[11px] text-slate-400 font-bold mt-0.5 block">{{ $pharmacy->address ?? 'بدون عنوان' }}</span>
                                </div>
                                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg shrink-0" dir="ltr">{{ $pharmacy->phone ?? '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
