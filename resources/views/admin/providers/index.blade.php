<x-admin-layout>
    <x-slot name="title">إدارة مزودي الخدمات الطبية</x-slot>

    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-slate-800">إدارة مزودي الخدمات الطبية</h1>
                <p class="text-xs text-slate-500 mt-1">عرض وتوثيق وتفعيل حسابات مراكز الأشعة ومعامل التحاليل</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-xs">
            <form method="GET" action="{{ route('admin.providers.index') }}" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">بحث بالاسم أو البريد</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-medical-500 focus:ring-4 focus:ring-medical-500/10 outline-none">
                </div>
                <div class="w-40">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">النوع</label>
                    <select name="type" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white">
                        <option value="">الكل</option>
                        @foreach($providerTypes as $type)
                            <option value="{{ $type->value }}" {{ request('type') == $type->value ? 'selected' : '' }}>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">الحالة</label>
                    <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white">
                        <option value="">الكل</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>معطل</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>موثق</option>
                        <option value="unverified" {{ request('status') == 'unverified' ? 'selected' : '' }}>غير موثق</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900">فلترة</button>
                <a href="{{ route('admin.providers.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-200">إعادة تعيين</a>
            </form>
        </div>

        {{-- Providers List --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">الاسم</th>
                            <th class="px-6 py-4">النوع</th>
                            <th class="px-6 py-4">المضاف بواسطة</th>
                            <th class="px-6 py-4">البريد الإلكتروني</th>
                            <th class="px-6 py-4">رقم الهاتف</th>
                            <th class="px-6 py-4 text-center">التوثيق</th>
                            <th class="px-6 py-4 text-center">الحالة</th>
                            <th class="px-6 py-4 text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($providers as $p)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $p->name }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1">
                                    <span>{{ $p->type->icon() }}</span>
                                    <span>{{ $p->type->label() }}</span>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ $p->doctor?->name ?? 'عام / إدارة النظام' }}
                            </td>
                            <td class="px-6 py-4 font-mono text-slate-500">{{ $p->email }}</td>
                            <td class="px-6 py-4 font-mono text-slate-600">{{ $p->phone }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($p->is_verified)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 border border-green-150">✅ موثق</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-150">⚠️ قيد الانتظار</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($p->is_active)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-150">نشط</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-150">معطل</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 border-t border-slate-100">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.providers.show', $p) }}" class="text-medical-600 hover:text-medical-800 font-bold">عرض</a>
                                    <a href="{{ route('admin.providers.edit', $p) }}" class="text-slate-600 hover:text-slate-800 font-bold">تعديل</a>
                                    @if(!$p->is_verified)
                                    <form method="POST" action="{{ route('admin.providers.verify', $p) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-800 font-bold cursor-pointer">توثيق</button>
                                    </form>
                                    @endif
                                    @if($p->is_active)
                                    <form method="POST" action="{{ route('admin.providers.suspend', $p) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold cursor-pointer">تعطيل</button>
                                    </form>
                                    @else
                                    <form method="POST" action="{{ route('admin.providers.verify', $p) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-emerald-600 hover:text-emerald-800 font-bold cursor-pointer">تنشيط</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-bold">لا يوجد مزودي خدمات.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($providers->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $providers->links() }}</div>
            @endif
        </div>
    </div>
</x-admin-layout>
