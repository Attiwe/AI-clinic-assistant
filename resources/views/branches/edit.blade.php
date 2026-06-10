<x-app-layout>
    <x-slot name="title">تعديل الفرع — {{ $branch->name }}</x-slot>
    <x-slot name="header">تعديل بيانات الفرع</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden animate-fadeIn">
            <div class="px-8 py-6 border-b border-gray-50 bg-gradient-to-l from-blue-50/40">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span>⚙️</span>
                    تعديل: {{ $branch->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">تحديث معلومات الفرع وتعديل ساعات ومواعيد العمل</p>
            </div>

            <form method="POST" action="{{ route('branches.update', $branch) }}" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div>
                    <label for="name" class="form-label font-bold text-gray-800">اسم الفرع أو العيادة <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $branch->name) }}"
                           class="form-input @error('name') border-red-400 focus:ring-red-100 focus:border-red-400 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Specialty --}}
                    <div>
                        <label for="specialty" class="form-label font-bold text-gray-800">التخصص الطبي</label>
                        <select id="specialty" name="specialty" class="form-input">
                            <option value="">— اختر التخصص —</option>
                            @foreach(\App\Enums\SpecialtyType::cases() as $spec)
                                <option value="{{ $spec->value }}"
                                    {{ old('specialty', $branch->specialty?->value) === $spec->value ? 'selected' : '' }}>
                                    {{ $spec->icon() }} {{ $spec->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="form-label font-bold text-gray-800">رقم الهاتف للفرع</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $branch->phone) }}"
                               class="form-input">
                    </div>
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="form-label font-bold text-gray-800">العنوان بالتفصيل</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $branch->address) }}"
                           class="form-input">
                </div>

                {{-- Logo Upload with AlpineJS Preview --}}
                <div x-data="{ photoPreview: null }">
                    <input type="file" id="logo" name="logo" accept="image/*" class="hidden" x-ref="photo"
                           x-on:change="
                                const file = $refs.photo.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                           ">

                    <label class="form-label font-bold text-gray-800">شعار الفرع أو العيادة</label>

                    <div class="mt-2 flex items-center gap-4">
                        {{-- Preview Box --}}
                        <div class="relative w-20 h-20 rounded-2xl border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors flex items-center justify-center cursor-pointer overflow-hidden bg-gray-50/50 group"
                             @click="$refs.photo.click()">
                            
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                @if($branch->logo)
                                    <img src="{{ asset('storage/'.$branch->logo) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center p-2 flex flex-col items-center">
                                        <span class="text-[18px] text-gray-400 group-hover:scale-110 transition-transform">📷</span>
                                        <span class="text-[10px] text-gray-400 font-bold mt-1 group-hover:text-blue-500">اختر صورة</span>
                                    </div>
                                @endif
                            </template>
                        </div>
                        <div>
                            <button type="button" class="btn btn-secondary btn-sm rounded-xl font-bold cursor-pointer" @click="$refs.photo.click()">
                                تغيير الشعار
                            </button>
                            <p class="text-xs text-gray-400 mt-1.5">JPG، PNG، WebP — حجم أقصى 2 ميجابايت</p>
                        </div>
                    </div>
                    @error('logo') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Dynamic Working Hours Selector --}}
                <div class="border-t border-gray-100 pt-6 mt-6" x-data="{ showHours: false }">
                    <button type="button" @click="showHours = !showHours" 
                            class="flex items-center justify-between w-full py-3.5 text-sm font-bold text-gray-800 border border-gray-200 rounded-xl px-4 hover:bg-gray-50/50 transition-all select-none cursor-pointer">
                        <span class="flex items-center gap-2">
                            <span>📅</span>
                            تعديل ساعات العمل الرسمية للفرع
                        </span>
                        <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="showHours ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="showHours" x-transition class="mt-4 space-y-3 bg-gray-50/55 p-4 rounded-2xl border border-gray-100/80">
                        @php
                            $days = [
                                'saturday' => 'السبت',
                                'sunday' => 'الأحد',
                                'monday' => 'الاثنين',
                                'tuesday' => 'الثلاثاء',
                                'wednesday' => 'الأربعاء',
                                'thursday' => 'الخميس',
                                'friday' => 'الجمعة',
                            ];
                            $existingHours = old('working_hours', $branch->working_hours ?? [
                                'saturday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'sunday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'monday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'tuesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'wednesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'thursday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'friday' => ['open' => '', 'close' => '', 'is_open' => false],
                            ]);
                        @endphp

                        @foreach($days as $key => $label)
                            @php
                                $dayConfig = $existingHours[$key] ?? ['open' => '09:00', 'close' => '17:00', 'is_open' => false];
                                $isOpen = (bool)($dayConfig['is_open'] ?? false);
                            @endphp
                            <div x-data="{ isOpen: {{ $isOpen ? 'true' : 'false' }} }" 
                                 class="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 bg-white rounded-xl border border-gray-150/65 gap-3 transition-shadow hover:shadow-sm">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="working_hours[{{ $key }}][is_open]" value="1"
                                           x-model="isOpen" id="day-{{ $key }}"
                                           class="w-4.5 h-4.5 text-blue-600 rounded border-gray-300 focus:ring-blue-500/20 cursor-pointer">
                                    <label for="day-{{ $key }}" class="text-sm font-bold text-gray-800 cursor-pointer select-none">{{ $label }}</label>
                                </div>

                                <div class="flex flex-wrap items-center gap-2" x-show="isOpen" x-transition>
                                    <span class="text-xs text-gray-400">من</span>
                                    <input type="time" name="working_hours[{{ $key }}][open]" value="{{ $dayConfig['open'] ?? '09:00' }}"
                                           class="w-28 px-3 py-1.5 border border-gray-250 rounded-lg text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 outline-none" dir="ltr">
                                    <span class="text-xs text-gray-400">إلى</span>
                                    <input type="time" name="working_hours[{{ $key }}][close]" value="{{ $dayConfig['close'] ?? '17:00' }}"
                                           class="w-28 px-3 py-1.5 border border-gray-250 rounded-lg text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 outline-none" dir="ltr">
                                </div>
                                <div class="text-xs text-gray-400 italic" x-show="!isOpen">مغلق 💤</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Active Status --}}
                <div class="flex items-center gap-3 p-4 bg-gray-50/50 rounded-2xl border border-gray-100">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="w-4.5 h-4.5 text-blue-600 rounded border-gray-300 cursor-pointer"
                           {{ old('is_active', $branch->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm font-semibold text-gray-700 cursor-pointer select-none">
                        الفرع نشط ومفعّل لاستقبال المواعيد
                    </label>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-gray-55">
                    <a href="{{ route('branches.index') }}"
                       class="w-full sm:w-auto px-4 py-2.5 text-center text-sm text-gray-400 hover:text-gray-700 font-bold transition-colors">
                        إلغاء
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto btn btn-primary rounded-xl px-6 py-2.5 font-bold cursor-pointer text-center"
                            id="update-branch-btn">
                        حفظ التغييرات
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
