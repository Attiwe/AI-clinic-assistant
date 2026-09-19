<x-service-provider-layout>
    <x-slot name="header">التنبيهات الواردة للمركز</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">إشعارات وتنبيهات النظام</h2>
                <p class="text-xs text-slate-400 mt-1">قائمة بالتنبيهات المتعلقة بالطلبات والتحويلات الجديدة الواردة من الأطباء</p>
            </div>
            
            @if($notifications->isNotEmpty())
                <form method="POST" action="{{ route('service-provider.notifications.bulk-destroy') }}" onsubmit="return confirm('هل أنت متأكد من تفريغ كافة الإشعارات؟')">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 py-2 px-4 rounded-xl text-xs font-bold transition-all cursor-pointer">
                        <x-icon name="trash" class="w-3.5 h-3.5 text-red-600" />
                        <span>تفريغ كافة الإشعارات</span>
                    </button>
                </form>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            @forelse($notifications as $n)
                <div class="p-5 border-b border-slate-50 flex items-start justify-between gap-4 {{ is_null($n->read_at) ? 'bg-indigo-50/15' : '' }}">
                    <div class="flex gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                            <x-icon name="bell" class="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-slate-800 text-sm">{{ $n->title }}</h4>
                                @if(is_null($n->read_at))
                                    <span class="w-2.5 h-2.5 bg-indigo-600 rounded-full" title="جديد"></span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $n->body }}</p>
                            <span class="text-[10px] text-slate-400 font-mono block mt-1" dir="ltr">{{ $n->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($n->data && isset($n->data['request_id']))
                            <a href="{{ route('service-provider.requests.show', $n->data['request_id']) }}" class="btn bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 py-1.5 px-3 rounded-lg text-[10px] font-bold transition-all">
                                عرض الطلب
                            </a>
                        @endif

                        <form method="POST" action="{{ route('service-provider.notifications.destroy', $n->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg hover:bg-red-50 text-slate-300 hover:text-red-500 transition-colors" title="حذف">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-slate-400">
                    <div class="w-16 h-16 rounded-3xl bg-slate-50 flex items-center justify-center border border-slate-100 shadow-inner mx-auto mb-3 text-slate-300">
                        <x-icon name="bell-slash" class="w-8 h-8" />
                    </div>
                    <p class="font-bold text-slate-700 text-sm">علبة الوارد فارغة</p>
                    <p class="text-xs text-slate-400 mt-1">لا توجد إشعارات جديدة حالياً.</p>
                </div>
            @endforelse

            @if($notifications->hasPages())
                <div class="p-6 border-t border-slate-100 pagination">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-service-provider-layout>
