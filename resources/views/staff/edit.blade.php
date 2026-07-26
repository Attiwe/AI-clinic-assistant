<x-app-layout>
    <x-slot name="title">تعديل الموظف — {{ $staff->name }}</x-slot>
    <x-slot name="header">تعديل بيانات الموظف</x-slot>

    <div class="card max-w-3xl mx-auto">
        <form method="POST" action="{{ route('staff.update', $staff) }}" class="p-6 space-y-8" x-data="staffForm()" id="staff-edit-form">
            @csrf
            @method('PUT')

            {{-- Basic Info --}}
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-purple-500">👤</span>
                    البيانات الأساسية
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="form-label">اسم الموظف <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $staff->name) }}" required class="form-input">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">البريد الإلكتروني <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $staff->email) }}" required class="form-input" dir="ltr">
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="form-label">رقم الهاتف</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $staff->phone) }}" class="form-input" dir="ltr">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="job_title" class="form-label">المسمى الوظيفي</label>
                        <input type="text" id="job_title" name="job_title" value="{{ old('job_title', $staff->job_title) }}" class="form-input">
                        @error('job_title')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="form-label">كلمة المرور الجديدة <span class="text-gray-400 font-normal">(اتركها فارغة للإبقاء)</span></label>
                        <input type="password" id="password" name="password" class="form-input" dir="ltr" placeholder="••••••">
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" dir="ltr" placeholder="••••••">
                    </div>
                </div>
            </div>

            {{-- Branch --}}
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-blue-500">🏢</span>
                    الفرع / العيادة
                </h3>
                <div>
                    <label for="branch_id" class="form-label">الفرع <span class="text-red-500">*</span></label>
                    <select id="branch_id" name="branch_id" required class="form-input">
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $staff->branch_id) == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                                @if($branch->is_default) (الفرع الرئيسي) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('branch_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Role & Permissions --}}
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-green-500">🔐</span>
                    الصلاحيات
                </h3>

                <input type="hidden" name="role_template" value="custom">

                {{-- Manual Permissions --}}
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">تعديل الصلاحيات يدوياً:</p>
                        <div class="flex gap-2">
                            <button type="button" @click="selectAll()" class="text-xs text-blue-600 hover:underline cursor-pointer">تحديد الكل</button>
                            <span class="text-gray-300">|</span>
                            <button type="button" @click="deselectAll()" class="text-xs text-red-600 hover:underline cursor-pointer">إلغاء الكل</button>
                        </div>
                    </div>

                    @php $currentPermissions = old('permissions', $staff->permissions ?? []); @endphp
                    @foreach($permissionGroups as $groupName => $group)
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-4">
                            <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <span>{{ $group['icon'] }}</span>
                                {{ $groupName }}
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach($group['permissions'] as $permission)
                                    <label class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->value }}"
                                            {{ in_array($permission->value, $currentPermissions) ? 'checked' : '' }}
                                            class="w-4 h-4 rounded text-purple-600 border-gray-300 focus:ring-purple-500/20"
                                            id="perm-{{ $permission->value }}">
                                        <span class="text-sm text-gray-600">{{ $permission->label() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Submit --}}
            <div class="pt-4 flex items-center gap-3 border-t border-gray-100">
                <button type="submit" class="btn btn-primary px-8" id="staff-update-btn">حفظ التعديلات</button>
                <a href="{{ route('staff.index') }}" class="btn bg-gray-100 text-gray-600 hover:bg-gray-200 px-6">إلغاء</a>
            </div>
        </form>
    </div>

    <script>
        function staffForm() {
            return {
                selectAll() {
                    document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = true);
                },
                deselectAll() {
                    document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
                }
            };
        }
    </script>
</x-app-layout>
