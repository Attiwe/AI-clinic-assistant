<div class="card">
    <h3 class="font-black text-slate-800 mb-5">الجدول الزمني الشامل لمسار مريض الأورام</h3>

    @if($timeline->isEmpty())
        <p class="text-center text-slate-400 py-8">لا توجد أحداث مسجلة على الجدول الزمني بعد.</p>
    @else
        <div class="relative border-r-2 border-slate-200 pr-6 space-y-5">
            @foreach($timeline as $event)
                <div class="relative">
                    <span class="absolute -right-[31px] top-1.5 w-3.5 h-3.5 rounded-full bg-{{ $event['color'] }}-500 ring-4 ring-white"></span>
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/40">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge bg-{{ $event['color'] }}-100 text-{{ $event['color'] }}-800">{{ $event['category_label'] }}</span>
                                <span class="font-black text-sm text-slate-900">{{ $event['title'] }}</span>
                                @if($event['badge'])
                                    <span class="badge bg-white border border-slate-200 text-slate-700">{{ $event['badge'] }}</span>
                                @endif
                            </div>
                            <span class="font-mono text-xs text-slate-500">{{ $event['date'] }}</span>
                        </div>
                        @if($event['summary'])
                            <p class="text-xs text-slate-600 mt-1.5">{{ $event['summary'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
