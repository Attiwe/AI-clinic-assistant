<x-app-layout>
    <x-slot name="title">تعديل بيانات الدواء</x-slot>
    <x-slot name="header">تعديل بيانات الدواء</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden animate-fadeIn">
            <div class="px-8 py-6 border-b border-gray-50 bg-gradient-to-l from-blue-50/40">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span>✏️</span>
                    تعديل بيانات الدواء: {{ $clinicMedicine->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">قم بتحديث معلومات الدواء ومستويات المخزون الحالية</p>
            </div>

            <form method="POST" action="{{ route('clinic-medicines.update', $clinicMedicine) }}" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 space-y-1">
                        @foreach($errors->all() as $error)
                            <p class="text-xs text-rose-600 font-bold flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                {{-- Name --}}
                <div>
                    <label for="name" class="form-label font-bold text-gray-800">اسم الدواء <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $clinicMedicine->name) }}" required
                           class="form-input @error('name') border-red-400 focus:ring-red-100 focus:border-red-400 @enderror"
                           placeholder="مثال: باراسيتامول 500 مجم">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Barcode --}}
                    <div>
                        <label for="barcode" class="form-label font-bold text-gray-800">الباركود / الكود</label>
                        <input type="text" id="barcode" name="barcode" value="{{ old('barcode', $clinicMedicine->barcode) }}"
                               class="form-input font-mono"
                               placeholder="مثال: 6281058108015">
                        @error('barcode') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Unit --}}
                    <div>
                        <label for="unit" class="form-label font-bold text-gray-800">وحدة القياس <span class="text-red-500">*</span></label>
                        <select id="unit" name="unit" required class="form-input">
                            @foreach(['علبة', 'شريط', 'حبة', 'كبسولة', 'أمبول', 'كيس', 'مل', 'جرام'] as $u)
                                <option value="{{ $u }}" {{ old('unit', $clinicMedicine->unit) === $u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                        @error('unit') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    {{-- Purchase Price --}}
                    <div>
                        <label for="purchase_price" class="form-label font-bold text-gray-800">سعر الشراء (ج.م) <span class="text-red-500">*</span></label>
                        <input type="number" id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $clinicMedicine->purchase_price) }}" required min="0" step="0.01"
                               class="form-input">
                        @error('purchase_price') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Selling Price --}}
                    <div>
                        <label for="selling_price" class="form-label font-bold text-gray-800">سعر البيع (ج.م) <span class="text-red-500">*</span></label>
                        <input type="number" id="selling_price" name="selling_price" value="{{ old('selling_price', $clinicMedicine->selling_price) }}" required min="0" step="0.01"
                               class="form-input">
                        @error('selling_price') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Stock Quantity --}}
                    <div>
                        <label for="stock_quantity" class="form-label font-bold text-gray-800">الكمية المتاحة <span class="text-red-500">*</span></label>
                        <input type="number" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $clinicMedicine->stock_quantity) }}" required min="0"
                               class="form-input">
                        @error('stock_quantity') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Low Stock Threshold --}}
                <div>
                    <label for="low_stock_threshold" class="form-label font-bold text-gray-800">حد التنبيه (مخزون منخفض)</label>
                    <input type="number" id="low_stock_threshold" name="low_stock_threshold" value="{{ old('low_stock_threshold', $clinicMedicine->low_stock_threshold) }}" min="0"
                           class="form-input" placeholder="سيتم التنبيه عندما يقل المخزون عن هذا الحد">
                    @error('low_stock_threshold') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="form-label font-bold text-gray-800">وصف / ملاحظات</label>
                    <textarea id="description" name="description" rows="3"
                              class="form-input resize-none"
                              placeholder="اكتب أي ملاحظات إضافية عن الدواء...">{{ old('description', $clinicMedicine->description) }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Image Upload with AlpineJS Preview --}}
                <div x-data="{ photoPreview: null }">
                    <input type="file" id="image" name="image" accept="image/*" class="hidden" x-ref="photo"
                           x-on:change="
                                const file = $refs.photo.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                           ">

                    <label class="form-label font-bold text-gray-800">تحديث صورة الدواء (اختياري)</label>

                    <div class="mt-2 flex items-center gap-4">
                        {{-- Preview Box --}}
                        <div class="relative w-20 h-20 rounded-2xl border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors flex items-center justify-center cursor-pointer overflow-hidden bg-gray-50/50 group"
                             @click="$refs.photo.click()">
                            
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                @if($clinicMedicine->image_path)
                                    <img src="{{ asset('storage/' . $clinicMedicine->image_path) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center p-2 flex flex-col items-center">
                                        <span class="text-[18px] text-gray-400 group-hover:scale-110 transition-transform">📷</span>
                                        <span class="text-[10px] text-gray-400 font-bold mt-1 group-hover:text-blue-500">تغيير الصورة</span>
                                    </div>
                                @endif
                            </template>
                        </div>
                        <div>
                            <button type="button" class="btn btn-secondary btn-sm rounded-xl font-bold cursor-pointer" @click="$refs.photo.click()">
                                تصفح الجهاز
                            </button>
                            <p class="text-xs text-gray-400 mt-1.5">JPG، PNG، WebP — حجم أقصى 2 ميجابايت</p>
                        </div>
                    </div>
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Active Status --}}
                <div class="flex items-center gap-3 p-4 bg-gray-50/50 rounded-2xl border border-gray-100">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="w-4.5 h-4.5 text-blue-600 rounded border-gray-300 cursor-pointer"
                           {{ old('is_active', $clinicMedicine->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm font-semibold text-gray-700 cursor-pointer select-none">
                        الدواء نشط وجاهز للبيع في الفواتير
                    </label>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-gray-55">
                    <a href="{{ route('clinic-medicines.index') }}"
                       class="w-full sm:w-auto px-4 py-2.5 text-center text-sm text-gray-400 hover:text-gray-700 font-bold transition-colors">
                        إلغاء
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto btn btn-primary rounded-xl px-6 py-2.5 font-bold cursor-pointer text-center"
                            id="save-medicine-btn">
                        حفظ التغييرات
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
