<x-app-layout>
    <x-slot name="title">طلب فحص #{{ $request->id }} — {{ $request->patient?->name }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('medical-requests.index', $request->patient) }}" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                <x-icon name="arrow-right" class="w-5 h-5" />
            </a>
            <h2>طلب فحص طبي رقم #{{ $request->id }}</h2>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto space-y-6">
        
        {{-- Status Bar Card --}}
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400">حالة الطلب الحالية</span>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-bold bg-{{ $request->status->color() }}-50 text-{{ $request->status->color() }}-700 border border-{{ $request->status->color() }}-100" id="request-status-badge">
                        <span>{{ $request->status->icon() }}</span>
                        <span>{{ $request->status->label() }}</span>
                    </span>
                    <span class="text-xs text-slate-400 font-medium">آخر تحديث: {{ $request->updated_at->diffForHumans() }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($request->trashed())
                    <form method="POST" action="{{ route('medical-requests.restore', $request) }}" onsubmit="return confirm('هل تريد استعادة طلب الفحص من الأرشيف؟')">
                        @csrf
                        <button type="submit" class="btn bg-emerald-600 hover:bg-emerald-700 text-white py-2.5 px-4 font-bold rounded-xl flex items-center gap-1.5 shadow-sm cursor-pointer">
                            <x-icon name="rotate-left" class="w-4 h-4" /> استعادة الطلب
                        </button>
                    </form>
                    @if($request->status->value === 'cancelled')
                        <form method="POST" action="{{ route('medical-requests.force-delete', $request) }}" id="show-force-delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    onclick="openDeleteModal(document.getElementById('show-force-delete-form'), 'حذف طلب الفحص نهائياً', '⚠️ تحذير: هل أنت متأكد من حذف هذا الطلب نهائياً وبشكل كامل؟ سيتم مسح كافة البيانات والمرفقات ولن تتمكن من التراجع عنها.')"
                                    class="btn bg-rose-600 hover:bg-rose-700 text-white py-2.5 px-4 font-bold rounded-xl flex items-center gap-1.5 shadow-sm cursor-pointer">
                                <x-icon name="trash" class="w-4 h-4" /> حذف نهائي
                            </button>
                        </form>
                    @endif
                @else
                    @if(in_array($request->status->value, ['pending', 'received']))
                        <form method="POST" action="{{ route('medical-requests.cancel', $request) }}" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                            @csrf
                            <button type="submit" class="btn btn-secondary text-amber-600 hover:bg-amber-50 hover:border-amber-200 py-2.5 px-4 font-bold rounded-xl flex items-center gap-1.5 cursor-pointer">
                                <x-icon name="x-mark" class="w-4 h-4" /> إلغاء الطلب
                            </button>
                        </form>
                    @endif
                    @if($request->status->value === 'cancelled')
                        <form method="POST" action="{{ route('medical-requests.destroy', $request) }}" id="show-archive-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    onclick="openDeleteModal(document.getElementById('show-archive-form'), 'نقل الطلب إلى الأرشيف', 'هل أنت متأكد من نقل هذا الطلب إلى الأرشيف؟ يمكنك استعادته في أي وقت من تبويب الأرشيف.')"
                                    class="btn btn-secondary text-red-600 hover:bg-red-50 hover:border-red-200 py-2.5 px-4 font-bold rounded-xl flex items-center gap-1.5 cursor-pointer"
                                    title="نقل إلى الأرشيف">
                                <x-icon name="trash" class="w-4 h-4" /> أرشفة الطلب
                            </button>
                        </form>
                    @endif
                @endif
                <a href="{{ $request->patient ? route('medical-requests.index', $request->patient) : route('medical-requests.global-index') }}" class="btn btn-secondary py-2.5 px-5 font-bold rounded-xl">
                    العودة لقائمة الطلبات
                </a>
            </div>
        </div>

        @if($request->trashed())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-rose-800">
                <div class="flex items-center gap-2.5">
                    <span class="text-2xl">📦</span>
                    <div>
                        <p class="font-bold text-sm">هذا الطلب موجود حالياً في الأرشيف (تم نقله للأرشيف في {{ $request->deleted_at->format('Y-m-d H:i') }})</p>
                        <p class="text-xs text-rose-600 mt-0.5">يمكنك استعادة الطلب ليعود لقائمتك النشطة، أو حذفه نهائياً من النظام.</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Left: Timeline & Service Provider Info --}}
            <div class="lg:col-span-1 space-y-6">
                
                {{-- Service Provider Card --}}
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <x-icon name="hospital" class="w-4 h-4 text-indigo-600" /> مقدم الخدمة (المركز)
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <x-icon :name="$request->serviceProvider?->providerType?->icon ?? 'hospital'" class="w-5 h-5" />
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-sm">{{ $request->serviceProvider?->name }}</h4>
                                <span class="text-xs text-slate-400 font-medium">{{ $request->serviceProvider?->providerType?->name }}</span>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs font-semibold text-slate-600 border-t pt-3">
                            @if($request->serviceProvider?->phone)
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">الهاتف:</span>
                                    <span class="font-mono" dir="ltr">{{ $request->serviceProvider->phone }}</span>
                                </div>
                            @endif
                            @if($request->serviceProvider?->address)
                                <div class="flex items-start justify-between gap-3">
                                    <span class="text-slate-400 shrink-0">العنوان:</span>
                                    <span class="text-left">{{ $request->serviceProvider->address }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Status History (Timeline) --}}
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <x-icon name="clock" class="w-4 h-4 text-indigo-600" /> مسار حركة الطلب (Timeline)
                    </h3>
                    <div class="relative pl-2 pr-6 border-r-2 border-slate-100 space-y-6 py-2">
                        @foreach($request->statusHistory->sortBy('created_at') as $history)
                            <div class="relative">
                                {{-- Icon Bullet --}}
                                <div class="absolute -right-9 top-0.5 w-6 h-6 rounded-full bg-{{ $history->to_status->color() }}-100 flex items-center justify-center text-[10px] text-{{ $history->to_status->color() }}-700 ring-4 ring-white">
                                    <span>{{ $history->to_status->icon() }}</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center gap-2">
                                        <h4 class="font-bold text-slate-800 text-xs">{{ $history->to_status->label() }}</h4>
                                        <span class="text-[10px] text-slate-400 font-mono" dir="ltr">{{ $history->created_at->format('m-d H:i') }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400">بواسطة: {{ $history->actor_name }}</p>
                                    @if($history->notes)
                                        <p class="text-[11px] bg-slate-50 border border-slate-100 p-2 rounded-lg text-slate-600 leading-relaxed mt-1.5">{{ $history->notes }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- Right: Request details & results --}}
            <div class="lg:col-span-2 space-y-6">
                
                {{-- Request Details Card --}}
                <div class="card">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center gap-2">
                        <x-icon name="file-medical" class="w-4 h-4 text-indigo-600" /> تفاصيل الطلب المرسل
                    </h3>

                    <div class="grid grid-cols-2 gap-4 text-xs font-semibold border-b pb-4 mb-4">
                        <div>
                            <span class="text-slate-400 block mb-1">اسم المريض:</span>
                            @if($request->patient)
                                <a href="{{ route('patients.show', $request->patient) }}" class="text-indigo-600 hover:underline font-bold text-sm">{{ $request->patient->name }}</a>
                            @else
                                <span class="font-bold text-slate-500 text-sm">مريض محذوف</span>
                            @endif
                        </div>
                        @if($request->request_type === 'radiology' || $request->body_part)
                            <div>
                                <span class="text-slate-400 block mb-1">العضو / المنطقة:</span>
                                <span class="font-bold text-slate-800 text-sm">{{ $request->body_part ?? '-' }}</span>
                            </div>
                        @endif
                        @foreach($request->formattedDetails() as $detailLabel => $detailValue)
                            <div>
                                <span class="text-slate-400 block mb-1">{{ $detailLabel }}:</span>
                                <span class="font-bold text-slate-800 text-sm">{{ $detailValue }}</span>
                            </div>
                        @endforeach
                        <div>
                            <span class="text-slate-400 block mb-1">الأولوية:</span>
                            <span class="font-bold text-sm inline-flex px-2 py-0.5 rounded-md {{ $request->priority->badgeClass() }}">{{ $request->priority->label() }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-1">تاريخ الطلب:</span>
                            <span class="font-bold text-slate-800 font-mono text-sm" dir="ltr">{{ $request->created_at->format('Y-m-d H:i') }}</span>
                        </div>
                    </div>

                    <div class="space-y-4 text-sm text-slate-700 font-medium">
                        <div>
                            <h4 class="font-bold text-slate-800 text-xs mb-1.5">الفحص المطلوب:</h4>
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-slate-800 font-bold">{{ $request->title }}</div>
                        </div>

                        @if($request->clinical_info)
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">التشخيص والأعراض السريرية:</h4>
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed">{{ $request->clinical_info }}</div>
                            </div>
                        @endif

                        @if($request->description)
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs mb-1.5">توجيهات الطبيب للمركز:</h4>
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed">{{ $request->description }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Direct PDF Upload Card for Doctor/Staff --}}
                <div class="card border-indigo-100 bg-gradient-to-br from-white via-indigo-50/20 to-slate-50/40 shadow-sm">
                    <h3 class="font-bold text-slate-900 border-b pb-3 mb-4 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <x-icon name="file-pdf" class="w-5 h-5 text-red-500" />
                            <span>رفع تقرير التحاليل/الفحوصات الطبي (PDF / صور)</span>
                        </span>
                        <span class="text-[11px] text-indigo-700 bg-indigo-50 border border-indigo-200 px-2.5 py-0.5 rounded-full font-bold">PDF, JPG, PNG</span>
                    </h3>

                    <form action="{{ route('medical-requests.upload-attachment', $request) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ملخص النتيجة أو التقرير الطبي (اختياري):</label>
                            <textarea name="result_summary" rows="2" class="form-input text-xs w-full rounded-xl border-slate-200" placeholder="أدخل ملخص نتائج الفحص أو التحليل هنا...">{{ old('result_summary', $request->result_summary) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">اختر ملف التقرير (PDF أو صور):</label>
                            <input type="file" name="files[]" multiple accept="application/pdf,image/*" required class="w-full text-xs text-slate-500 file:ml-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer bg-white p-2 border border-slate-200 rounded-xl">
                            <p class="text-[11px] text-slate-400 mt-1">يمكنك إرفاق تقرير التحاليل أو الفحوصات بصيغة PDF أو الصور (الحد الأقصى 15 ميجابايت لكل ملف).</p>
                        </div>

                        @if($request->status->value !== 'completed')
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="mark_completed" value="1" id="mark_completed" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <label for="mark_completed" class="text-xs font-bold text-slate-700 cursor-pointer">تحديث حالة الطلب إلى [مكتمل / تم تسليم النتيجة]</label>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary text-xs py-2.5 px-5 font-bold shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                            <x-icon name="upload" class="w-4 h-4" /> رفع التقرير PDF والنتائج الآن
                        </button>
                    </form>
                </div>

                {{-- Results / Output Card --}}
                @if($request->status->value === 'completed')
                    <div class="card bg-gradient-to-br from-white to-indigo-50/10 border-indigo-100 shadow-md shadow-indigo-500/5">
                        <h3 class="font-bold text-indigo-950 border-b pb-3 mb-4 flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <x-icon name="clipboard-list" class="w-4 h-4 text-indigo-600" />
                                تقرير الفحص والنتائج الواردة
                            </span>
                            @if($request->completed_at)
                                <span class="text-[10px] text-indigo-500 font-mono" dir="ltr">تاريخ التسليم: {{ $request->completed_at->format('Y-m-d H:i') }}</span>
                            @endif
                        </h3>

                        @if($request->result_summary)
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs flex items-center gap-1.5"><x-icon name="clipboard-list" class="w-3.5 h-3.5 text-slate-400" /> ملخص النتيجة (التقرير):</h4>
                                <div class="bg-white border border-indigo-100 rounded-2xl p-4 leading-relaxed text-slate-800 font-medium select-all shadow-inner">{{ $request->result_summary }}</div>
                            </div>
                        @endif

                        @if($request->center_notes)
                            <div class="space-y-2 mb-6">
                                <h4 class="font-bold text-slate-800 text-xs flex items-center gap-1.5"><x-icon name="chat" class="w-3.5 h-3.5 text-slate-400" /> ملاحظات المركز الإضافية:</h4>
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed text-slate-600 font-medium">{{ $request->center_notes }}</div>
                            </div>
                        @endif

                        {{-- Attachments / Uploaded Files --}}
                        @if($request->attachments->isNotEmpty())
                            <div class="space-y-3">
                                <h4 class="font-bold text-slate-800 text-xs flex items-center gap-1.5"><x-icon name="link" class="w-3.5 h-3.5 text-slate-400" /> الملفات والمرفقات والتقارير المرفوعة (PDF/صور):</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($request->attachments as $file)
                                        <div class="flex items-center justify-between gap-3 p-3 bg-white border border-slate-100 rounded-xl shadow-2xs">
                                            <a href="{{ route('medical-requests.view-attachment', [$request, $file]) }}" target="_blank" class="flex items-center gap-2.5 overflow-hidden flex-1 group" title="عرض ومعاينة الملف">
                                                <div class="w-10 h-10 rounded-lg bg-slate-50 group-hover:bg-indigo-50 flex items-center justify-center shrink-0 transition-colors">
                                                    @if($file->is_image)
                                                        <x-icon name="image" class="w-5 h-5 text-slate-500 group-hover:text-indigo-600" />
                                                    @else
                                                        <x-icon name="file-pdf" class="w-5 h-5 text-red-500 group-hover:text-indigo-600" />
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-slate-700 group-hover:text-indigo-600 truncate transition-colors" title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                                                    <span class="text-[10px] text-slate-400 font-mono">{{ $file->formatted_size }}</span>
                                                </div>
                                            </a>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <a href="{{ route('medical-requests.view-attachment', [$request, $file]) }}" 
                                                   target="_blank"
                                                   class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-indigo-600 hover:text-white text-slate-500 flex items-center justify-center transition-colors shadow-2xs"
                                                   title="عرض ومعاينة الملف">
                                                    <x-icon name="eye" class="w-4 h-4" />
                                                </a>
                                                <a href="{{ route('medical-requests.download', [$request, $file]) }}" 
                                                   class="w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 flex items-center justify-center transition-colors shadow-2xs"
                                                   title="تحميل الملف">
                                                    <x-icon name="download" class="w-4 h-4" />
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="p-8 text-center bg-slate-50 rounded-3xl border border-slate-100 text-slate-400">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center border border-slate-100 shadow-inner mx-auto mb-3">
                            <x-icon name="hourglass-half" class="w-7 h-7 text-slate-300 animate-pulse" />
                        </div>
                        <p class="font-bold text-slate-700 text-sm">الطلب بانتظار المراجعة والنتائج</p>
                        <p class="text-xs text-slate-400 mt-1">يمكنك استخدام صندوق الرفع بالأعلى لإدراج تقرير PDF وملاحظات النتيجة مباشرة.</p>
                    </div>
                @endif

            </div>

        </div>
    </div>

    {{-- Realtime Update Script --}}
    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const doctorId = {{ auth()->id() }};
            const requestId = {{ $request->id }};

            try {
                const pusher = new Pusher('{{ env("PUSHER_APP_KEY", "app-key") }}', {
                    wsHost: '{{ env("PUSHER_HOST", "127.0.0.1") }}',
                    wsPort: {{ env("PUSHER_PORT", 6001) }},
                    wssPort: {{ env("PUSHER_PORT", 6001) }},
                    forceTLS: false,
                    disableStats: true,
                    enabledTransports: ['ws', 'wss'],
                    cluster: '{{ env("PUSHER_APP_CLUSTER", "mt1") }}'
                });

                const channel = pusher.subscribe('doctor.' + doctorId);
                channel.bind('medical-request.status-changed', function(data) {
                    if (parseInt(data.id) === requestId) {
                        // Play a notification sound
                        try {
                            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2019/2019-120.wav');
                            audio.play();
                        } catch(e) {}

                        // Reload page dynamically to pull latest status timeline and results
                        setTimeout(() => {
                            window.location.reload();
                        }, 800);
                    }
                });
            } catch (e) {
                console.error('Pusher configuration error:', e);
            }
        });
    </script>
</x-app-layout>
