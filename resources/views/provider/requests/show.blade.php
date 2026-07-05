<x-provider-layout :title="'طلب #' . $serviceRequest->request_number" :header="'تفاصيل الطلب #' . $serviceRequest->request_number">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Request Info --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">{{ $serviceRequest->title }}</h3>
                    <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-medium
                        {{ match($serviceRequest->status->color()) {
                            'green' => 'bg-green-100 text-green-700',
                            'yellow' => 'bg-yellow-100 text-yellow-700',
                            'red' => 'bg-red-100 text-red-700',
                            'blue' => 'bg-blue-100 text-blue-700',
                            'orange' => 'bg-orange-100 text-orange-700',
                            'indigo' => 'bg-indigo-100 text-indigo-700',
                            default => 'bg-gray-100 text-gray-700',
                        } }}">
                        {{ $serviceRequest->status->icon() }} {{ $serviceRequest->status->label() }}
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">رقم الطلب:</span> <span class="font-mono text-blue-600">{{ $serviceRequest->request_number }}</span></div>
                    <div><span class="text-gray-500">النوع:</span> <span class="font-medium">{{ $serviceRequest->type }}</span></div>
                    <div><span class="text-gray-500">الاستعجال:</span> <span>{{ $serviceRequest->urgency->icon() }} {{ $serviceRequest->urgency->label() }}</span></div>
                    <div><span class="text-gray-500">التاريخ:</span> <span>{{ $serviceRequest->created_at->format('Y-m-d H:i') }}</span></div>
                    @if($serviceRequest->scheduled_at)
                    <div><span class="text-gray-500">الموعد:</span> <span class="font-medium text-cyan-700">{{ $serviceRequest->scheduled_at->format('Y-m-d H:i') }}</span></div>
                    @endif
                    @if($serviceRequest->category)
                    <div><span class="text-gray-500">التصنيف:</span> <span>{{ $serviceRequest->category }}</span></div>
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
                    <p class="text-xs font-medium text-gray-600 mb-1">ملاحظات الطبيب</p>
                    <p class="text-sm text-gray-800">{{ $serviceRequest->notes }}</p>
                </div>
                @endif
            </div>

            {{-- Patient & Doctor Info --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">بيانات المريض</h4>
                    <p class="text-base font-bold text-gray-900">{{ $serviceRequest->patient?->name ?? '—' }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ $serviceRequest->patient?->phone ?? '' }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">الطبيب المحوّل</h4>
                    <p class="text-base font-bold text-gray-900">{{ $serviceRequest->doctor?->name ?? '—' }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ $serviceRequest->doctor?->email ?? '' }}</p>
                </div>
            </div>

            {{-- Files --}}
            @if($serviceRequest->files->count())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">الملفات المرفقة ({{ $serviceRequest->files->count() }})</h4>
                <div class="space-y-2">
                    @foreach($serviceRequest->files as $file)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <span>{{ $file->file_type->icon() }}</span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $file->original_name }}</p>
                                <p class="text-xs text-gray-500">{{ $file->file_size_for_humans }} — {{ $file->file_type->label() }}</p>
                            </div>
                        </div>
                        <a href="{{ route('provider.requests.files.download', [$serviceRequest, $file]) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">تحميل</a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Results (if completed) --}}
            @if($serviceRequest->isCompleted() && ($serviceRequest->provider_report || $serviceRequest->result_summary))
            <div class="bg-white rounded-xl border border-green-200 shadow-sm p-6">
                <h4 class="text-sm font-semibold text-green-700 mb-3">✅ النتائج</h4>
                @if($serviceRequest->result_summary)
                <div class="p-3 bg-green-50 rounded-lg mb-3">
                    <p class="text-xs font-medium text-green-700 mb-1">ملخص النتائج</p>
                    <p class="text-sm text-green-900">{{ $serviceRequest->result_summary }}</p>
                </div>
                @endif
                @if($serviceRequest->provider_report)
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs font-medium text-gray-600 mb-1">التقرير التفصيلي</p>
                    <p class="text-sm text-gray-800 whitespace-pre-line">{{ $serviceRequest->provider_report }}</p>
                </div>
                @endif
            </div>
            @endif

            {{-- Status History --}}
            @if($serviceRequest->statusHistory->count())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">سجل الحالات</h4>
                <div class="space-y-3">
                    @foreach($serviceRequest->statusHistory as $history)
                    <div class="flex items-start gap-3 text-sm">
                        <div class="w-2 h-2 rounded-full bg-blue-400 mt-2 shrink-0"></div>
                        <div>
                            <p class="text-gray-900 font-medium">{{ $history->to_status }}</p>
                            <p class="text-xs text-gray-500">{{ $history->created_at->format('Y-m-d H:i') }} — {{ $history->changed_by_type }}</p>
                            @if($history->reason)<p class="text-xs text-gray-600 mt-1">{{ $history->reason }}</p>@endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Actions Sidebar --}}
        <div class="space-y-4">
            @php $status = $serviceRequest->status; @endphp

            @if($status === \App\Enums\ServiceRequestStatus::PendingAcceptance)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 space-y-3">
                <h4 class="font-semibold text-gray-900">إجراءات الطلب</h4>
                <form method="POST" action="{{ route('provider.requests.accept', $serviceRequest) }}">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 text-white py-2.5 rounded-lg font-medium hover:bg-green-700 transition-colors">✅ قبول الطلب</button>
                </form>
                <form method="POST" action="{{ route('provider.requests.reject', $serviceRequest) }}" x-data="{ showReject: false }">
                    @csrf
                    <button type="button" @click="showReject = !showReject" class="w-full bg-red-50 text-red-600 py-2.5 rounded-lg font-medium hover:bg-red-100 transition-colors">❌ رفض الطلب</button>
                    <div x-show="showReject" x-cloak class="mt-3">
                        <textarea name="rejection_reason" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-red-500" placeholder="سبب الرفض..." required></textarea>
                        @error('rejection_reason')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        <button type="submit" class="mt-2 w-full bg-red-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-red-700">تأكيد الرفض</button>
                    </div>
                </form>
            </div>
            @endif

            @if($status === \App\Enums\ServiceRequestStatus::Accepted)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 space-y-3">
                <h4 class="font-semibold text-gray-900">إجراءات</h4>
                <form method="POST" action="{{ route('provider.requests.schedule', $serviceRequest) }}">
                    @csrf
                    <label class="block text-sm text-gray-600 mb-1">تحديد موعد</label>
                    <input type="datetime-local" name="scheduled_at" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm mb-2" required>
                    @error('scheduled_at')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror
                    <button type="submit" class="w-full bg-cyan-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-cyan-700">📅 تحديد الموعد</button>
                </form>
                <form method="POST" action="{{ route('provider.requests.start', $serviceRequest) }}">
                    @csrf
                    <button type="submit" class="w-full bg-orange-600 text-white py-2.5 rounded-lg font-medium hover:bg-orange-700">🔄 بدء التنفيذ</button>
                </form>
            </div>
            @endif

            @if($status === \App\Enums\ServiceRequestStatus::Scheduled)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 space-y-3">
                <h4 class="font-semibold text-gray-900">إجراءات</h4>
                <form method="POST" action="{{ route('provider.requests.collect-sample', $serviceRequest) }}">
                    @csrf
                    <button type="submit" class="w-full bg-teal-600 text-white py-2.5 rounded-lg font-medium hover:bg-teal-700">🧫 تسجيل سحب العينة</button>
                </form>
                <form method="POST" action="{{ route('provider.requests.start', $serviceRequest) }}">
                    @csrf
                    <button type="submit" class="w-full bg-orange-600 text-white py-2.5 rounded-lg font-medium hover:bg-orange-700">🔄 بدء التنفيذ</button>
                </form>
            </div>
            @endif

            @if($status === \App\Enums\ServiceRequestStatus::SampleCollected)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <form method="POST" action="{{ route('provider.requests.start', $serviceRequest) }}">
                    @csrf
                    <button type="submit" class="w-full bg-orange-600 text-white py-2.5 rounded-lg font-medium hover:bg-orange-700">🔄 بدء التنفيذ</button>
                </form>
            </div>
            @endif

            @if($status === \App\Enums\ServiceRequestStatus::InProgress)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 space-y-4">
                <h4 class="font-semibold text-gray-900">إكمال الطلب ورفع النتائج</h4>
                <form method="POST" action="{{ route('provider.requests.complete', $serviceRequest) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">ملخص النتائج</label>
                            <textarea name="result_summary" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm" placeholder="ملخص موجز..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">التقرير التفصيلي</label>
                            <textarea name="provider_report" rows="4" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm" placeholder="التقرير الكامل..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">ملاحظات</label>
                            <textarea name="provider_notes" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm" placeholder="ملاحظات إضافية..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">رفع ملفات النتائج</label>
                            <input type="file" name="files[]" multiple class="w-full text-sm border border-gray-200 rounded-lg p-2">
                        </div>
                        <button type="submit" class="w-full bg-green-600 text-white py-2.5 rounded-lg font-medium hover:bg-green-700">✅ إكمال الطلب وإرسال النتائج</button>
                    </div>
                </form>
            </div>
            @endif

            {{-- Cancel (if not terminal) --}}
            @if(!$status->isTerminal() && $status !== \App\Enums\ServiceRequestStatus::InProgress)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <form method="POST" action="{{ route('provider.requests.cancel', $serviceRequest) }}" x-data="{ showCancel: false }">
                    @csrf
                    <button type="button" @click="showCancel = !showCancel" class="w-full bg-gray-100 text-gray-600 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">إلغاء الطلب</button>
                    <div x-show="showCancel" x-cloak class="mt-3">
                        <textarea name="cancellation_reason" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm" placeholder="سبب الإلغاء..." required></textarea>
                        <button type="submit" class="mt-2 w-full bg-red-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-red-700">تأكيد الإلغاء</button>
                    </div>
                </form>
            </div>
            @endif

            {{-- Upload additional files --}}
            @if(!$status->isTerminal())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <h4 class="font-semibold text-gray-900 mb-3">رفع ملفات إضافية</h4>
                <form method="POST" action="{{ route('provider.requests.upload-files', $serviceRequest) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="files[]" multiple class="w-full text-sm border border-gray-200 rounded-lg p-2 mb-2" required>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-blue-700">رفع الملفات</button>
                </form>
            </div>
            @endif

            <a href="{{ route('provider.requests.index') }}" class="block text-center text-sm text-gray-500 hover:text-gray-700 font-medium">← العودة للطلبات</a>
        </div>
    </div>
</x-provider-layout>
