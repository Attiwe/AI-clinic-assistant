<x-app-layout>
    <x-slot name="title">طلب #{{ $serviceRequest->request_number }}</x-slot>
    <x-slot name="header">طلب #{{ $serviceRequest->request_number }}</x-slot>

    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">طلب #{{ $serviceRequest->request_number }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $serviceRequest->title }}</p>
            </div>
            <div class="flex items-center gap-2">
                @if($serviceRequest->isDraft())
                <form method="POST" action="{{ route('service-requests.send', $serviceRequest) }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">📤 إرسال للمزود</button>
                </form>
                <a href="{{ route('service-requests.edit', $serviceRequest) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">✏️ تعديل</a>
                @endif
                <a href="{{ route('service-requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← العودة</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">تفاصيل الطلب</h3>
                        <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-medium
                            {{ match($serviceRequest->status->color()) {
                                'green' => 'bg-green-100 text-green-700',
                                'yellow' => 'bg-yellow-100 text-yellow-700',
                                'red' => 'bg-red-100 text-red-700',
                                'blue' => 'bg-blue-100 text-blue-700',
                                'orange' => 'bg-orange-100 text-orange-700',
                                default => 'bg-gray-100 text-gray-700',
                            } }}">
                            {{ $serviceRequest->status->icon() }} {{ $serviceRequest->status->label() }}
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><span class="text-gray-500">النوع:</span> <span class="font-medium">{{ $serviceRequest->type }}</span></div>
                        <div><span class="text-gray-500">الاستعجال:</span> {{ $serviceRequest->urgency->icon() }} {{ $serviceRequest->urgency->label() }}</div>
                        <div><span class="text-gray-500">مزود الخدمة:</span> <span class="font-medium">{{ $serviceRequest->provider?->name }}</span></div>
                        <div><span class="text-gray-500">المريض:</span> <span class="font-medium">{{ $serviceRequest->patient?->name }}</span></div>
                        @if($serviceRequest->scheduled_at)
                        <div><span class="text-gray-500">الموعد:</span> <span class="font-medium text-cyan-700">{{ $serviceRequest->scheduled_at->format('Y-m-d H:i') }}</span></div>
                        @endif
                    </div>
                    @if($serviceRequest->clinical_indication)
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs font-medium text-blue-700 mb-1">الدواعي الإكلينيكية</p>
                        <p class="text-sm text-blue-900">{{ $serviceRequest->clinical_indication }}</p>
                    </div>
                    @endif
                    @if($serviceRequest->diagnosis)
                    <div class="mt-3 p-3 bg-purple-50 rounded-lg">
                        <p class="text-xs font-medium text-purple-700 mb-1">التشخيص</p>
                        <p class="text-sm text-purple-900">{{ $serviceRequest->diagnosis }}</p>
                    </div>
                    @endif
                    @if($serviceRequest->notes)
                    <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs font-medium text-gray-600 mb-1">ملاحظات</p>
                        <p class="text-sm text-gray-800">{{ $serviceRequest->notes }}</p>
                    </div>
                    @endif
                    @if($serviceRequest->rejection_reason)
                    <div class="mt-4 p-3 bg-red-50 rounded-lg border border-red-200">
                        <p class="text-xs font-medium text-red-700 mb-1">❌ سبب الرفض</p>
                        <p class="text-sm text-red-900">{{ $serviceRequest->rejection_reason }}</p>
                    </div>
                    @endif
                </div>

                {{-- Results --}}
                @if($serviceRequest->isCompleted())
                <div class="bg-white rounded-xl border border-green-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-green-700 mb-4">✅ النتائج</h3>
                    @if($serviceRequest->result_summary)
                    <div class="p-3 bg-green-50 rounded-lg mb-3">
                        <p class="text-xs font-medium text-green-700 mb-1">ملخص النتائج</p>
                        <p class="text-sm text-green-900">{{ $serviceRequest->result_summary }}</p>
                    </div>
                    @endif
                    @if($serviceRequest->provider_report)
                    <div class="p-3 bg-gray-50 rounded-lg mb-3">
                        <p class="text-xs font-medium text-gray-600 mb-1">التقرير التفصيلي</p>
                        <p class="text-sm text-gray-800 whitespace-pre-line">{{ $serviceRequest->provider_report }}</p>
                    </div>
                    @endif
                    @if($serviceRequest->provider_notes)
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs font-medium text-blue-700 mb-1">ملاحظات المزود</p>
                        <p class="text-sm text-blue-900">{{ $serviceRequest->provider_notes }}</p>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Files --}}
                @if($serviceRequest->files->count())
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">الملفات ({{ $serviceRequest->files->count() }})</h4>
                    <div class="space-y-2">
                        @foreach($serviceRequest->files as $file)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <span>{{ $file->file_type->icon() }}</span>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $file->original_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $file->file_size_for_humans }} — {{ $file->file_type->label() }}
                                        @if($file->is_final_report) <span class="text-green-600 font-medium">— تقرير نهائي</span> @endif
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('service-requests.files.download', $file) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">تحميل</a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-4">
                {{-- Status Timeline --}}
                @if($serviceRequest->statusHistory->count())
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <h4 class="font-semibold text-gray-900 mb-3">سجل الحالات</h4>
                    <div class="space-y-3">
                        @foreach($serviceRequest->statusHistory as $history)
                        <div class="flex items-start gap-3 text-sm">
                            <div class="w-2 h-2 rounded-full bg-blue-400 mt-2 shrink-0"></div>
                            <div>
                                <p class="text-gray-900 font-medium">{{ $history->to_status }}</p>
                                <p class="text-xs text-gray-500">{{ $history->created_at->format('Y-m-d H:i') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Cancel --}}
                @if(!$serviceRequest->status->isTerminal() && $serviceRequest->status !== \App\Enums\ServiceRequestStatus::InProgress)
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <form method="POST" action="{{ route('service-requests.cancel', $serviceRequest) }}" x-data="{ show: false }">
                        @csrf
                        <button type="button" @click="show = !show" class="w-full bg-red-50 text-red-600 py-2 rounded-lg text-sm font-medium hover:bg-red-100">إلغاء الطلب</button>
                        <div x-show="show" x-cloak class="mt-3">
                            <textarea name="cancellation_reason" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm" placeholder="سبب الإلغاء..." required></textarea>
                            <button type="submit" class="mt-2 w-full bg-red-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-red-700">تأكيد الإلغاء</button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
