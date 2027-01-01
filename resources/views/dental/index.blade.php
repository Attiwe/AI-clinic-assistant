<x-app-layout>
    <x-slot name="title">إدارة الأسنان</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">مركز إدارة الأسنان</h1>
                <p class="text-sm text-slate-500 mt-1">متابعة ملفات المرضى وخريطة الأسنان وحالات التقويم من مكان واحد.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if(staff_can('patients.create'))
                    <a href="{{ route('patients.create') }}" class="btn btn-primary">إضافة مريض</a>
                @endif
                <a href="{{ route('ortho.dashboard') }}" class="btn btn-secondary">لوحة التقويم</a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="rounded-2xl border border-sky-100 bg-gradient-to-l from-sky-50 via-white to-white p-5 sm:p-7">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-800">
                        <span class="h-2 w-2 rounded-full bg-sky-600"></span>
                        مساحة عمل طبيب الأسنان
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-black text-slate-900">كل ملف أسنان يبدأ من هنا</h2>
                    <p class="mt-2 text-sm leading-7 text-slate-600">ابحث عن المريض، افتح خريطة الأسنان التفاعلية، وراجع ملف التقويم ومتابعات العلاج بدون الحاجة للتنقل بين صفحات غير واضحة.</p>
                </div>
                <div class="grid grid-cols-2 gap-2 sm:gap-3 min-w-0 lg:min-w-[280px]">
                    <a href="{{ route('patients.index') }}" class="rounded-xl border border-white bg-white px-4 py-3 text-center shadow-sm hover:border-sky-200">
                        <span class="block text-xs font-bold text-slate-500">جميع المرضى</span>
                        <span class="mt-1 block text-sm font-black text-slate-800">فتح الملفات ←</span>
                    </a>
                    <a href="{{ route('ortho.cases.index') }}" class="rounded-xl border border-white bg-white px-4 py-3 text-center shadow-sm hover:border-sky-200">
                        <span class="block text-xs font-bold text-slate-500">تقويم الأسنان</span>
                        <span class="mt-1 block text-sm font-black text-slate-800">عرض الحالات ←</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" aria-label="إحصائيات الأسنان">
            <div class="card border border-slate-200">
                <p class="text-sm font-bold text-slate-500">إجمالي المرضى</p>
                <p class="mt-2 text-3xl font-black text-slate-900 tabular-nums">{{ number_format($stats['patients']) }}</p>
                <p class="mt-1 text-xs text-slate-400">ملفات المرضى المسجلة للطبيب</p>
            </div>
            <div class="card border border-slate-200">
                <p class="text-sm font-bold text-slate-500">الأسنان المسجلة</p>
                <p class="mt-2 text-3xl font-black text-sky-700 tabular-nums">{{ number_format($stats['teeth']) }}</p>
                <p class="mt-1 text-xs text-slate-400">سجلات الأسنان في الخرائط الطبية</p>
            </div>
            <div class="card border border-rose-100 bg-rose-50/40">
                <p class="text-sm font-bold text-rose-700">تحتاج تدخلًا علاجيًا</p>
                <p class="mt-2 text-3xl font-black text-rose-700 tabular-nums">{{ number_format($stats['needs_treatment']) }}</p>
                <p class="mt-1 text-xs text-rose-500">حسب الحالات المسجلة للأسنان</p>
            </div>
            <div class="card border border-emerald-100 bg-emerald-50/40">
                <p class="text-sm font-bold text-emerald-700">حالات التقويم النشطة</p>
                <p class="mt-2 text-3xl font-black text-emerald-700 tabular-nums">{{ number_format($stats['active_orthodontic_cases']) }}</p>
                <p class="mt-1 text-xs text-emerald-600">حالات تقويم قيد المتابعة</p>
            </div>
        </section>

        <section class="card border border-slate-200 p-4 sm:p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-black text-slate-900">ملفات المرضى</h2>
                    <p class="text-sm text-slate-500 mt-1">افتح خريطة المريض مباشرة أو انتقل إلى ملفه الطبي الكامل.</p>
                </div>
                <form method="GET" action="{{ route('dental.index') }}" class="flex w-full md:w-auto gap-2">
                    <label for="dental-patient-search" class="sr-only">ابحث باسم المريض أو رقم الهاتف</label>
                    <input id="dental-patient-search" type="search" name="search" value="{{ $search }}"
                        placeholder="اسم المريض أو رقم الهاتف" class="form-input w-full md:w-72" />
                    <button type="submit" class="btn btn-primary shrink-0">بحث</button>
                    @if($search)
                        <a href="{{ route('dental.index') }}" class="btn btn-secondary shrink-0">مسح</a>
                    @endif
                </form>
            </div>

            <div class="space-y-3">
                @forelse($patients as $patient)
                    <article class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 rounded-xl border border-slate-100 bg-slate-50/70 p-4 hover:border-sky-200 hover:bg-white transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="h-11 w-11 shrink-0 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-black text-lg">
                                {{ mb_substr($patient->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <a href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'dental']) }}"
                                    class="font-black text-slate-900 hover:text-sky-700 transition-colors">{{ $patient->name }}</a>
                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                    <span dir="ltr">{{ $patient->phone }}</span>
                                    <span>{{ $patient->treated_count }} سن مسجل</span>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 sm:flex gap-2">
                            <a href="{{ route('dental.chart', $patient) }}" class="btn btn-primary justify-center text-xs">فتح خريطة الأسنان</a>
                            <a href="{{ route('patients.show', ['patient' => $patient, 'tab' => 'dental']) }}" class="btn btn-secondary justify-center text-xs">ملف المريض</a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-12 text-center">
                        <div class="text-3xl mb-3" aria-hidden="true">🦷</div>
                        <h3 class="font-black text-slate-800">{{ $search ? 'لا توجد نتائج مطابقة' : 'لا توجد ملفات مرضى بعد' }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $search ? 'جرّب البحث باسم مختلف أو رقم هاتف آخر.' : 'أضف مريضًا جديدًا أو افتح قائمة المرضى للبدء.' }}</p>
                        @if(!$search && staff_can('patients.create'))
                            <a href="{{ route('patients.create') }}" class="btn btn-primary inline-flex mt-4">إضافة أول مريض</a>
                        @endif
                    </div>
                @endforelse
            </div>

            @if($patients->hasPages())
                <div class="mt-5 border-t border-slate-100 pt-4">{{ $patients->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
