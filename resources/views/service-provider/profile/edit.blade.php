<x-service-provider-layout>
    <x-slot name="header">الملف الشخصي للمركز</x-slot>

    <div class="max-w-3xl mx-auto">
        <form method="POST" action="{{ route('service-provider.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Basic Info --}}
            <div class="card">
                <h3 class="font-bold text-slate-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <x-icon name="hospital-user" class="w-5 h-5 text-indigo-600" />
                    <span>البيانات الأساسية للمركز</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-500 mb-1.5">اسم المركز الطبي / الجهة *</label>
                        <input type="text" id="name" name="name" required value="{{ old('name', $provider->name) }}" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white">
                        @error('name')<p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-500 mb-1.5">البريد الإلكتروني للصيدلية/المركز (لا يمكن تعديله)</label>
                        <input type="email" id="email" disabled value="{{ $provider->email }}" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm bg-slate-50 text-slate-400 font-medium select-none" dir="ltr">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-500 mb-1.5">رقم الهاتف للاتصال</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $provider->phone) }}" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" placeholder="01XXXXXXXXX" dir="ltr">
                        @error('phone')<p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="license_number" class="block text-xs font-bold text-slate-500 mb-1.5">رقم الترخيص الطبي للمنشأة</label>
                        <input type="text" id="license_number" name="license_number" value="{{ old('license_number', $provider->license_number) }}" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" placeholder="مثال: LIC-12345">
                        @error('license_number')<p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs font-bold text-slate-500 mb-1.5">العنوان بالتفصيل</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $provider->address) }}" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white">
                        @error('address')<p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200 overflow-hidden flex items-center justify-center shrink-0 text-slate-300">
                        @if($provider->logo)
                            <img src="{{ asset('storage/' . $provider->logo) }}" class="w-full h-full object-cover">
                        @else
                            <x-icon name="image" class="w-8 h-8" />
                        @endif
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-500 mb-1.5">شعار المركز (Logo)</label>
                        <input type="file" name="logo" accept="image/*" class="text-xs text-slate-500 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">المقاس المفضل: مربع 256x256 بكسل. الصيغ المسموحة: JPG, PNG, GIF</p>
                        @error('logo')<p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Reset Password --}}
            <div class="card">
                <h3 class="font-bold text-slate-900 border-b pb-3 mb-5 flex items-center gap-2">
                    <x-icon name="key" class="w-5 h-5 text-indigo-600" />
                    <span>تعديل كلمة المرور للدخول</span>
                </h3>
                <p class="text-xs text-slate-400 mb-4">اترك الحقول فارغة إذا كنت لا ترغب في تغيير كلمة المرور الحالية.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-500 mb-1.5">كلمة المرور الجديدة</label>
                        <input type="password" id="password" name="password" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" dir="ltr">
                        @error('password')<p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-500 mb-1.5">تأكيد كلمة المرور الجديدة</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 bg-white" dir="ltr">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl text-sm shadow-md transition-all cursor-pointer">
                    <x-icon name="save" class="w-4 h-4" />
                    <span>حفظ تعديلات الملف الشخصي</span>
                </button>
            </div>
        </form>
    </div>
</x-service-provider-layout>
