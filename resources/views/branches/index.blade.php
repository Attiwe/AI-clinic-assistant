<x-app-layout>
    <x-slot name="title">إدارة الفروع</x-slot>
    <x-slot name="header">إدارة الفروع والعيادات</x-slot>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">فروعي وعياداتي</h2>
            <p class="text-sm text-gray-500 mt-1">أدر جميع فروعك وعياداتك وتفاصيل ساعات العمل من مكان واحد</p>
        </div>
        <a href="{{ route('branches.create') }}"
           class="btn btn-primary rounded-xl px-5 py-2.5 shadow-sm hover:shadow transition-all"
           id="add-branch-btn">
            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            إضافة فرع جديد
        </a>
    </div>

    {{-- Branches Grid --}}
    @if($branches->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">لا توجد فروع بعد</h3>
            <p class="text-sm text-gray-500 mb-6">ابدأ بإضافة أول فرع أو عيادة لتفعيل النظام</p>
            <a href="{{ route('branches.create') }}" class="btn btn-primary rounded-xl">
                إضافة الفرع الأول
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($branches as $branch)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden group"
                     id="branch-card-{{ $branch->id }}">

                    {{-- Card Header / Logo Area --}}
                    <div class="relative h-32 bg-gradient-to-br from-slate-900 via-indigo-950 to-blue-900 flex items-center justify-center overflow-hidden">
                        {{-- Subtle background glow pattern --}}
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-400 via-transparent to-transparent"></div>
                        <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl"></div>
                        <div class="absolute -left-10 -top-10 w-32 h-32 bg-indigo-500/10 rounded-full blur-2xl"></div>

                        @if($branch->logo)
                            <img src="{{ asset('storage/'.$branch->logo) }}" alt="{{ $branch->name }}"
                                 class="w-16 h-16 rounded-2xl object-cover border-4 border-white/20 shadow-xl group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white/85" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                        @endif

                        {{-- Badges --}}
                        <div class="absolute top-3 right-3 flex gap-1.5 z-10">
                            @if($branch->is_default)
                                <span class="px-2 py-0.5 bg-amber-400/20 text-amber-300 border border-amber-400/30 text-[10px] font-extrabold rounded-full backdrop-blur-md">افتراضي</span>
                            @endif
                            @if($currentBranch && $currentBranch->id === $branch->id)
                                <span class="px-2 py-0.5 bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 text-[10px] font-extrabold rounded-full backdrop-blur-md flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    نشط
                                </span>
                            @endif
                            @if(!$branch->is_active)
                                <span class="px-2 py-0.5 bg-rose-400/20 text-rose-300 border border-rose-400/30 text-[10px] font-extrabold rounded-full backdrop-blur-md">موقوف</span>
                            @endif
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-6">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors truncate" title="{{ $branch->name }}">{{ $branch->name }}</h3>
                                @if($branch->specialty)
                                    <span class="inline-block px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold mt-1">
                                        {{ $branch->specialty }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-2.5 mt-4">
                            @if($branch->address)
                                <p class="text-xs text-gray-500 flex items-center gap-2">
                                    <span class="text-gray-400 shrink-0">📍</span>
                                    <span class="truncate" title="{{ $branch->address }}">{{ $branch->address }}</span>
                                </p>
                            @endif
                            @if($branch->phone)
                                <p class="text-xs text-gray-500 flex items-center gap-2">
                                    <span class="text-gray-400 shrink-0">📞</span>
                                    <span>{{ $branch->phone }}</span>
                                </p>
                            @endif
                        </div>

                        {{-- Stats --}}
                        <div class="grid grid-cols-2 gap-2 mt-5 pt-4 border-t border-gray-100/60">
                            <div class="bg-gray-50/50 rounded-xl p-2.5 text-center hover:bg-blue-50/20 transition-colors duration-200">
                                <p class="text-base font-extrabold text-gray-800">{{ $branch->patients_count }}</p>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">المرضى المسجلين</p>
                            </div>
                            <div class="bg-gray-50/50 rounded-xl p-2.5 text-center hover:bg-blue-50/20 transition-colors duration-200">
                                <p class="text-base font-extrabold text-gray-800">{{ $branch->appointments_count }}</p>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">المواعيد</p>
                            </div>
                        </div>
                    </div>

                    {{-- Card Actions --}}
                    <div class="px-6 pb-6 pt-3 flex items-center justify-between gap-2 border-t border-gray-50/60 mt-1">
                        <div class="flex items-center gap-1.5 flex-1 min-w-0">
                            {{-- Switch to this branch --}}
                            @if(!$currentBranch || $currentBranch->id !== $branch->id)
                                @if($branch->is_active)
                                    <form method="POST" action="{{ route('branches.switch', $branch) }}" class="inline-block">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 text-xs font-bold rounded-lg transition-all duration-200 cursor-pointer"
                                                id="switch-branch-{{ $branch->id }}">
                                            تفعيل
                                        </button>
                                    </form>
                                @endif
                            @endif

                            {{-- Set as default --}}
                            @if(!$branch->is_default)
                                <form method="POST" action="{{ route('branches.set-default', $branch) }}" class="inline-block">
                                    @csrf
                                    <button type="submit"
                                            class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-500 hover:text-white text-amber-600 text-xs font-bold rounded-lg transition-all duration-200 cursor-pointer"
                                            id="default-branch-{{ $branch->id }}"
                                            title="تعيين كفرع افتراضي">
                                        ★ افتراضي
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            <a href="{{ route('branches.edit', $branch) }}"
                               class="px-2.5 py-1.5 bg-gray-50 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-lg transition-all duration-200"
                               id="edit-branch-{{ $branch->id }}">
                                تعديل
                            </a>

                            {{-- Delete --}}
                            @if(auth()->user()->branches()->count() > 1)
                                <form method="POST" action="{{ route('branches.destroy', $branch) }}"
                                      onsubmit="return confirm('هل أنت متأكد من حذف فرع «{{ $branch->name }}»؟')"
                                      class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-xs font-bold rounded-lg transition-all duration-200 cursor-pointer"
                                            id="delete-branch-{{ $branch->id }}">
                                        حذف
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
