<x-app-layout>
    <x-slot name="title">تعديل طلب #{{ $serviceRequest->request_number }}</x-slot>
    <x-slot name="header">تعديل طلب #{{ $serviceRequest->request_number }}</x-slot>

    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">تعديل طلب #{{ $serviceRequest->request_number }}</h1>
            <a href="{{ route('service-requests.show', $serviceRequest) }}" class="text-sm text-gray-500 hover:text-gray-700">← العودة</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('service-requests.update', $serviceRequest) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">مزود الخدمة *</label>
                    <select name="provider_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        @foreach($providers as $provider)
                            <option value="{{ $provider->id }}" {{ old('provider_id', $serviceRequest->provider_id) == $provider->id ? 'selected' : '' }}>{{ $provider->type->icon() }} {{ $provider->name }} — {{ $provider->city }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">نوع الخدمة *</label>
                        <input type="text" name="type" value="{{ old('type', $serviceRequest->type) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">الاستعجال *</label>
                        <select name="urgency" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                            @foreach($urgencyLevels as $urgency)
                                <option value="{{ $urgency->value }}" {{ old('urgency', $serviceRequest->urgency->value) == $urgency->value ? 'selected' : '' }}>{{ $urgency->icon() }} {{ $urgency->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">عنوان الطلب *</label>
                    <input type="text" name="title" value="{{ old('title', $serviceRequest->title) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">الدواعي الإكلينيكية</label>
                    <textarea name="clinical_indication" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">{{ old('clinical_indication', $serviceRequest->clinical_indication) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">التشخيص</label>
                    <textarea name="diagnosis" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">{{ old('diagnosis', $serviceRequest->diagnosis) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">ملاحظات</label>
                    <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">{{ old('notes', $serviceRequest->notes) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">إرفاق ملفات إضافية</label>
                    <input type="file" name="files[]" multiple class="w-full text-sm border border-gray-200 rounded-lg p-2">
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700">حفظ التعديلات</button>
                    <a href="{{ route('service-requests.show', $serviceRequest) }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
