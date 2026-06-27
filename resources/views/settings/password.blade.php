<x-app-layout>
    <x-slot name="title">تغيير كلمة المرور</x-slot>
    <x-slot name="header">تغيير كلمة المرور</x-slot>

    <div class="card max-w-2xl mx-auto">
        <form method="POST" action="{{ route('settings.password.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">تغيير كلمة المرور الخاصة بحسابك</h3>

                <div class="space-y-4">
                    <div>
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" disabled
                            class="form-input bg-gray-50 border-gray-200 text-gray-500 cursor-not-allowed text-right"
                            dir="ltr">
                    </div>

                    <div>
                        <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                        <input type="password" id="current_password" name="current_password" required
                            class="form-input text-right" dir="ltr">
                        @error('current_password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">كلمة المرور الجديدة</label>
                        <input type="password" id="password" name="password" required class="form-input text-right"
                            dir="ltr">
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">تأكيد كلمة المرور الجديدة</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="form-input text-right" dir="ltr">
                        @error('password_confirmation')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="w-full sm:w-auto btn btn-primary px-8 text-center">تحديث كلمة
                    المرور</button>
            </div>
        </form>
    </div>
</x-app-layout>