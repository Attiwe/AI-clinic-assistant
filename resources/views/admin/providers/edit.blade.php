<x-admin-layout>
    <x-slot name="title">تعديل بيانات مزود الخدمة</x-slot>

    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-slate-800">تعديل بيانات مزود الخدمة</h1>
                <p class="text-xs text-slate-500 mt-1">تحديث معلومات حساب: {{ $provider->name }}</p>
            </div>
            <a href="{{ route('admin.providers.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">← العودة للقائمة</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-xs">
            <form method="POST" action="{{ route('admin.providers.update', $provider) }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">الاسم بالعربية *</label>
                        <input type="text" name="name" value="{{ old('name', $provider->name) }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">الاسم بالإنجليزية</label>
                        <input type="text" name="name_en" value="{{ old('name_en', $provider->name_en) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">النوع *</label>
                        <select name="type" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                            @foreach($providerTypes as $type)
                                <option value="{{ $type->value }}" {{ old('type', $provider->type->value) == $type->value ? 'selected' : '' }}>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">البريد الإلكتروني *</label>
                        <input type="email" name="email" value="{{ old('email', $provider->email) }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500 @error('email') border-rose-400 @enderror">
                        @error('email')<p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">رقم الهاتف *</label>
                        <input type="text" name="phone" value="{{ old('phone', $provider->phone) }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">المدينة</label>
                        <input type="text" name="city" value="{{ old('city', $provider->city) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">رقم الترخيص الطبي</label>
                        <input type="text" name="license_number" value="{{ old('license_number', $provider->license_number) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">اسم الشخص المسؤول</label>
                        <input type="text" name="contact_person" value="{{ old('contact_person', $provider->contact_person) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">هاتف الشخص المسؤول</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $provider->contact_phone) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">العنوان بالتفصيل</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">{{ old('address', $provider->address) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">الوصف العام</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-medical-500">{{ old('description', $provider->description) }}</textarea>
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="px-6 py-2.5 bg-medical-600 hover:bg-medical-700 text-white rounded-xl text-xs font-bold transition-colors">حفظ التعديلات</button>
                    <a href="{{ route('admin.providers.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
