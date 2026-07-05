<x-app-layout>
    <x-slot name="title">طلب خدمة جديد</x-slot>
    <x-slot name="header">طلب خدمة جديد</x-slot>

    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">طلب خدمة جديد</h1>
            <a href="{{ route('service-requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← العودة</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('service-requests.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                {{-- Patient --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">المريض *</label>
                    <select name="patient_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 @error('patient_id') border-red-400 @enderror">
                        <option value="">اختر المريض</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ (old('patient_id', $selectedPatient?->id) == $patient->id) ? 'selected' : '' }}>{{ $patient->name }} — {{ $patient->phone }}</option>
                        @endforeach
                    </select>
                    @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Provider --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">مزود الخدمة *</label>
                    <select name="provider_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 @error('provider_id') border-red-400 @enderror" id="provider-select">
                        <option value="">اختر مزود الخدمة</option>
                        @foreach($providers as $provider)
                            <option value="{{ $provider->id }}" {{ old('provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->type->icon() }} {{ $provider->name }} ({{ $provider->type->label() }}) — {{ $provider->city }}</option>
                        @endforeach
                    </select>
                    @error('provider_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Type --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">نوع الخدمة *</label>
                        <input type="text" name="type" value="{{ old('type') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 @error('type') border-red-400 @enderror" placeholder="أشعة، تحليل دم، إلخ">
                        @error('type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    {{-- Urgency --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">درجة الاستعجال *</label>
                        <select name="urgency" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                            @foreach($urgencyLevels as $urgency)
                                <option value="{{ $urgency->value }}" {{ old('urgency', 'routine') == $urgency->value ? 'selected' : '' }}>{{ $urgency->icon() }} {{ $urgency->label() }}</option>
                            @endforeach
                        </select>
                        @error('urgency')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">عنوان الطلب *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 @error('title') border-red-400 @enderror" placeholder="مثال: أشعة سينية على الصدر">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Clinical Indication --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">الدواعي الإكلينيكية</label>
                    <textarea name="clinical_indication" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">{{ old('clinical_indication') }}</textarea>
                </div>

                {{-- Diagnosis --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">التشخيص</label>
                    <textarea name="diagnosis" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">{{ old('diagnosis') }}</textarea>
                </div>

                {{-- Notes --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">ملاحظات</label>
                    <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                </div>

                {{-- Files --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">إرفاق ملفات</label>
                    <input type="file" name="files[]" multiple class="w-full text-sm border border-gray-200 rounded-lg p-2">
                    <p class="text-xs text-gray-400 mt-1">يمكنك إرفاق حتى 10 ملفات (حد أقصى 20MB لكل ملف)</p>
                    @error('files')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
                    <button type="submit" name="send_immediately" value="0" class="px-6 py-2.5 bg-gray-600 text-white rounded-lg font-medium hover:bg-gray-700 transition-colors">حفظ كمسودة</button>
                    <button type="submit" name="send_immediately" value="1" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">حفظ وإرسال فوراً</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
