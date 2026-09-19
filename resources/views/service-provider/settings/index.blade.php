<x-service-provider-layout>
    <x-slot name="header">إعدادات تشغيل المركز</x-slot>

    <div class="max-w-3xl mx-auto">
        <form method="POST" action="{{ route('service-provider.settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="card space-y-6">
                <h3 class="font-bold text-slate-900 border-b pb-3 mb-2 flex items-center gap-2">
                    <x-icon name="sliders" class="w-5 h-5 text-indigo-600" />
                    <span>خيارات التشغيل</span>
                </h3>

                {{-- Toggles --}}
                <div class="space-y-4">
                    <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100/80">
                        <input type="checkbox" name="auto_accept" id="auto_accept" value="1" 
                               {{ ($provider->details['auto_accept'] ?? false) ? 'checked' : '' }}
                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <label for="auto_accept" class="text-xs font-bold text-slate-800 block cursor-pointer">الموافقة التلقائية على الطلبات الواردة</label>
                            <p class="text-[10px] text-slate-400 mt-1 leading-normal">تفعيل هذا الخيار سيقوم بتحويل حالة الطلب تلقائياً إلى "تم الاستلام" بمجرد إرساله من الطبيب دون الحاجة للنقر اليدوي.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100/80">
                        <input type="checkbox" name="notify_email" id="notify_email" value="1" 
                               {{ ($provider->details['notify_email'] ?? false) ? 'checked' : '' }}
                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <label for="notify_email" class="text-xs font-bold text-slate-800 block cursor-pointer">استقبال تنبيهات البريد الإلكتروني</label>
                            <p class="text-[10px] text-slate-400 mt-1 leading-normal">أرسل إشعار بريد إلكتروني تلقائي لعنوان المركز عند ورود طلبات فحوصات جديدة من العيادات.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100/80">
                        <input type="checkbox" name="notify_whatsapp" id="notify_whatsapp" value="1" 
                               {{ ($provider->details['notify_whatsapp'] ?? false) ? 'checked' : '' }}
                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <label for="notify_whatsapp" class="text-xs font-bold text-slate-800 block cursor-pointer">استقبال تنبيهات واتساب</label>
                            <p class="text-[10px] text-slate-400 mt-1 leading-normal">أرسل إشعار واتساب تلقائي لرقم المركز عند وجود أي طلبات فحص معلقة.</p>
                        </div>
                    </div>
                </div>

                {{-- Center notes --}}
                <div class="pt-2">
                    <label for="notes" class="block text-xs font-bold text-slate-700 mb-1.5">ملاحظات تشغيلية للمركز (تظهر للأطباء)</label>
                    <textarea id="notes" name="notes" rows="4" 
                              placeholder="مثال: مواعيد عمل المركز من 9 صباحاً لـ 10 مساءً، تتوفر أشعة الرنين المغناطيسي بفرع المهندسين فقط..." 
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y">{{ $provider->details['notes'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl text-sm shadow-md transition-all cursor-pointer">
                    <x-icon name="save" class="w-4 h-4" />
                    <span>حفظ إعدادات التشغيل</span>
                </button>
            </div>
        </form>
    </div>
</x-service-provider-layout>
