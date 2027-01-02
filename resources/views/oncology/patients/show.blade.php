<x-app-layout>
    <x-slot name="title">ملف طب الأورام — {{ $patient->name }}</x-slot>
    <x-slot name="header">ملف طب الأورام — {{ $patient->name }}</x-slot>

    <div class="space-y-6 animate-fadeIn" x-data="{ tab: @js($activeTab) }">
        {{-- Sticky Patient Oncology Header --}}
        <div class="bg-white border border-slate-200/90 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-500/20">
                        {!! \App\Enums\SpecialtyType::Oncology->icon('w-6 h-6') !!}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg sm:text-xl font-black text-slate-900">{{ $patient->name }}</h2>
                            @if($profile)
                                <span class="badge bg-blue-50 text-blue-700 border border-blue-200 font-bold">{{ $profile->cancer_type }}</span>
                                @if($profile->overall_stage || $profile->tnm_summary)
                                    <span class="badge bg-slate-100 text-slate-700 border border-slate-200 font-mono">
                                        {{ trim(($profile->overall_stage ?? '').' '.($profile->tnm_summary ?? '')) }}
                                    </span>
                                @endif
                                <span class="badge bg-blue-50 text-blue-700">{{ $profile->disease_status_label }}</span>
                            @else
                                <span class="badge bg-amber-50 text-amber-800 border border-amber-200">لم يتم تسجيل ملف الأورام الأساسي بعد</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                            <span>#{{ $patient->id }}</span>
                            <span>• {{ $patient->computed_age ?? '-' }} سنة</span>
                            @if($profile?->primary_site) <span>• الموقع: {{ $profile->primary_site }}</span> @endif
                            @if($profile?->diagnosis_date) <span>• تاريخ التشخيص: {{ $profile->diagnosis_date->format('Y-m-d') }}</span> @endif
                            @if($profile?->has_metastasis) <span class="text-rose-600 font-bold">• نقائل موثقة</span> @endif
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('oncology.patients.report', $patient) }}" class="btn btn-primary btn-sm">تقرير Tumor Board</a>
                    <a href="{{ route('oncology.dashboard') }}" class="btn btn-secondary btn-sm">لوحة الأورام</a>
                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary btn-sm">ملف المريض العام</a>
                </div>
            </div>
        </div>

        <div class="card text-sm">
            <p class="font-bold text-rose-700">الحساسية: {{ $patient->oncologyProfile?->allergies ?: 'غير مسجلة' }}</p>
            <p class="text-slate-700">الأمراض المزمنة: {{ $patient->oncologyProfile?->comorbidities ?: 'غير مسجلة' }}</p>
        </div>
        @if($errors->any())
            <div role="alert" class="card border-rose-300 font-bold text-rose-700">{{ $errors->first() }}</div>
        @endif

        {{-- Navigation Tabs --}}
        <div class="flex items-center gap-1.5 p-1.5 bg-white border border-slate-200/90 rounded-2xl overflow-x-auto shadow-xs">
            @php
                $tabs = [
                    'profile' => 'الملف والمرحلة',
                    'pathology' => 'الخزعات والباثولوجي',
                    'treatments' => 'الخطط والدورات العلاجية',
                    'labs' => 'المراقبة المخبرية',
                    'imaging' => 'التصوير وتقييم الاستجابة',
                    'adverse-events' => 'الآثار الجانبية (CTCAE)',
                    'timeline' => 'الجدول الزمني',
                    'ai' => 'المساعد الذكي',
                    'audit' => 'سجل التدقيق',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'"
                    class="px-4 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap transition-all cursor-pointer"
                    :class="tab === '{{ $key }}' ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-sm shadow-blue-500/25' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-50'">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Tab Panels --}}
        <div x-show="tab === 'profile'" x-cloak>
            @include('oncology.patients.partials._profile')
        </div>
        <div x-show="tab === 'pathology'" x-cloak>
            @include('oncology.patients.partials._pathology')
        </div>
        <div x-show="tab === 'treatments'" x-cloak>
            @include('oncology.patients.partials._treatments')
        </div>
        <div x-show="tab === 'labs'" x-cloak>
            @include('oncology.patients.partials._labs')
        </div>
        <div x-show="tab === 'imaging'" x-cloak>
            @include('oncology.patients.partials._imaging')
        </div>
        <div x-show="tab === 'adverse-events'" x-cloak>
            @include('oncology.patients.partials._adverse_events')
        </div>
        <div x-show="tab === 'timeline'" x-cloak>
            @include('oncology.patients.partials._timeline')
        </div>
        <div x-show="tab === 'ai'" x-cloak>
            @include('oncology.patients.partials._ai_assistant')
        </div>
        <div x-show="tab === 'audit'" x-cloak>
            @include('oncology.patients.partials._audit')
        </div>
    </div>

    {{-- Shared Fullscreen Image Lightbox for all Oncology Tabs --}}
    <div
        x-data="{
            open: false,
            src: '',
            name: '',
            date: '',
            download: '',
            show(detail) {
                this.src = detail.src;
                this.name = detail.name || '';
                this.date = detail.date || '';
                this.download = detail.download || '';
                this.open = true;
                document.body.classList.add('overflow-hidden');
            },
            close() {
                this.open = false;
                document.body.classList.remove('overflow-hidden');
            }
        }"
        @open-oncology-lightbox.window="show($event.detail)"
        @keydown.escape.window="if (open) close()"
        x-show="open"
        x-cloak
        @click.self="close()"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-950/90 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
    >
        <div class="w-full max-w-5xl flex items-center justify-between gap-3 mb-3 text-white">
            <div class="min-w-0">
                <div class="font-bold text-sm truncate" x-text="name"></div>
                <div class="text-xs text-slate-300 font-mono" x-text="date"></div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a x-show="download" :href="download" class="btn btn-secondary btn-sm">تحميل</a>
                <button type="button" @click="close()" class="btn btn-danger btn-sm">إغلاق ✕</button>
            </div>
        </div>
        <div class="max-h-[82vh] max-w-5xl overflow-auto rounded-2xl bg-slate-900 p-2">
            <img :src="src" :alt="name" class="max-h-[78vh] w-auto rounded-xl object-contain">
        </div>
    </div>
</x-app-layout>
