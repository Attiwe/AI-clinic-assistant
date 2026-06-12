<x-app-layout>
    <x-slot name="title">حالات تقويم الأسنان</x-slot>

    <x-slot name="header">
        سجل حالات تقويم الأسنان
    </x-slot>

    {{-- Cases index responsive header banner --}}
    <div class="card mb-6 bg-gradient-to-br from-white to-slate-55/40 shadow-xs">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900">سجل حالات تقويم الأسنان</h2>
                <p class="text-gray-500 mt-1 text-xs sm:text-sm font-semibold">عرض وإدارة الحالات الطبية والمالية للمرضى الخاضعين لتقويم الأسنان</p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <a href="{{ route('ortho.dashboard') }}" class="btn btn-secondary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto whitespace-nowrap">
                    ← لوحة الإحصائيات
                </a>
                <a href="{{ route('ortho.cases.create') }}" class="btn btn-primary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-sm w-full sm:w-auto whitespace-nowrap">
                    ➕ بدء حالة جديدة
                </a>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card mb-8">
        <form action="{{ route('ortho.cases.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search field -->
            <div>
                <label for="search" class="block text-xs font-bold text-gray-700 mb-1.5">البحث عن مريض</label>
                <input type="text" name="search" id="search" value="{{ $search }}" placeholder="اسم المريض أو رقم الهاتف..."
                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
            </div>

            <!-- Brace Type Filter -->
            <div>
                <label for="brace_type" class="block text-xs font-bold text-gray-700 mb-1.5">نوع التقويم</label>
                <select name="brace_type" id="brace_type"
                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    <option value="">-- الكل --</option>
                    @foreach($braceTypes as $type)
                        <option value="{{ $type->value }}" {{ $braceType === $type->value ? 'selected' : '' }}>
                             {{ $type->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status" class="block text-xs font-bold text-gray-700 mb-1.5">حالة الحالة</label>
                <select name="status" id="status"
                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    <option value="">-- الكل --</option>
                    @foreach($statuses as $stat)
                        <option value="{{ $stat->value }}" {{ $status === $stat->value ? 'selected' : '' }}>
                            {{ $stat->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary flex-1 py-2.5 text-xs font-bold justify-center cursor-pointer shadow-xs">
                    🔍 تصفية النتائج
                </button>
                @if($search || $status || $braceType)
                    <a href="{{ route('ortho.cases.index') }}" class="btn btn-secondary py-2.5 text-xs font-bold justify-center shadow-xs">
                        🧹 إعادة تعيين
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Cases Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 font-bold text-xs uppercase tracking-wider">
                        <th class="p-4">المريض</th>
                        <th class="p-4">نوع التقويم</th>
                        <th class="p-4 text-center">الحالة</th>
                        <th class="p-4">تاريخ البدء</th>
                        <th class="p-4">المدة المتوقعة</th>
                        <th class="p-4">إجمالي التكلفة</th>
                        <th class="p-4">المسدد</th>
                        <th class="p-4">المتبقي</th>
                        <th class="p-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($cases as $case)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-4 font-bold text-gray-900">
                                <a href="{{ route('ortho.cases.show', $case) }}" class="hover:text-blue-600">
                                    {{ $case->patient->name }}
                                </a>
                                <div class="text-[10px] text-gray-400 font-normal mt-0.5" dir="ltr">{{ $case->patient->phone }}</div>
                            </td>
                            <td class="p-4 font-semibold text-gray-700">
                                {{ $case->brace_type->label() }}
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border {{ $case->status->bgClass() }}">
                                    {{ $case->status->label() }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-600 font-semibold" dir="ltr">
                                {{ $case->start_date->format('Y-m-d') }}
                            </td>
                            <td class="p-4 text-gray-600 font-semibold">
                                {{ $case->estimated_duration_months }} شهراً
                            </td>
                            <td class="p-4 font-bold text-gray-900">
                                {{ number_format($case->total_amount, 2) }} ج.م
                            </td>
                            <td class="p-4 font-bold text-emerald-600">
                                {{ number_format($case->paid_amount, 2) }} ج.م
                            </td>
                            <td class="p-4 font-bold text-indigo-600">
                                {{ number_format($case->remaining_amount, 2) }} ج.م
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('ortho.cases.show', $case) }}" class="btn btn-secondary text-xs font-bold py-1 px-2.5 shadow-2xs hover:bg-gray-100" title="تفاصيل الحالة">
                                        👁️ عرض
                                    </a>
                                    <a href="{{ route('ortho.cases.edit', $case) }}" class="btn btn-secondary text-xs font-bold py-1 px-2.5 text-amber-600 border-amber-200 hover:bg-amber-50" title="تعديل">
                                        ✏️ تعديل
                                    </a>
                                    <form action="{{ route('ortho.cases.destroy', $case) }}" method="POST" class="inline"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذه الحالة وكل سجلاتها الطبية والمالية؟ لا يمكن التراجع عن هذا الإجراء.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary text-xs font-bold py-1 px-2.5 text-red-600 border-red-200 hover:bg-red-50 cursor-pointer" title="حذف">
                                            🗑️ حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-xs text-gray-400 italic">لا توجد حالات تقويم تتطابق مع معايير البحث والصفية.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination links -->
        @if($cases->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $cases->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
