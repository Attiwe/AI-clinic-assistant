<x-app-layout>
    <x-slot name="title">مراجعة المتابعة</x-slot>
    <x-slot name="header">مراجعة رد المريض</x-slot>

    <div class="card max-w-3xl mx-auto">
        <div class="flex items-center gap-4 border-b pb-4 mb-6">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl font-bold">
                {{ mb_substr($followUp->patient->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $followUp->patient->name }}</h2>
                <p class="text-sm text-gray-500">موعد الإرسال: {{ $followUp->scheduled_at->format('Y-m-d h:i A') }}</p>
            </div>
            <div class="mr-auto">
                <span class="badge bg-{{ $followUp->risk_level === 'critical' ? 'red' : ($followUp->risk_level === 'warning' ? 'yellow' : 'green') }}-100 text-{{ $followUp->risk_level === 'critical' ? 'red' : ($followUp->risk_level === 'warning' ? 'yellow' : 'green') }}-800">
                    مستوى الخطورة: {{ $followUp->risk_level_label }}
                </span>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 relative">
                <span class="text-xs font-bold text-gray-400 absolute -top-2 bg-white px-2 right-4">الرسالة المرسلة للمريض</span>
                <p class="text-gray-700 text-sm mt-2">{{ $followUp->message_sent ?? 'رسالة متابعة تلقائية...' }}</p>
            </div>

            @if($followUp->status === 'replied')
                <div class="bg-blue-50/50 p-4 rounded-lg border border-blue-100 relative">
                    <span class="text-xs font-bold text-blue-500 absolute -top-2 bg-white px-2 right-4">رد المريض</span>
                    <p class="text-gray-900 font-medium mt-2">"{{ $followUp->patient_reply }}"</p>
                    <span class="text-xs text-gray-400 block mt-2">{{ $followUp->reply_received_at?->diffForHumans() }}</span>
                </div>

                @if($followUp->ai_analysis)
                    @php
                        $analysis = is_string($followUp->ai_analysis) ? json_decode($followUp->ai_analysis, true) : $followUp->ai_analysis;
                    @endphp
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-100 mt-4">
                        <h4 class="font-bold text-purple-900 mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            تحليل الذكاء الاصطناعي
                        </h4>
                        <p class="text-purple-800 text-sm">{{ $analysis['analysis'] ?? 'لا يوجد تحليل مفصل متاح.' }}</p>
                    </div>
                @endif
            @endif
        </div>

        <div class="mt-8 flex gap-3 pt-4 border-t">
            @if($followUp->requires_doctor_review)
                <form action="{{ route('follow-ups.review', $followUp) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary px-8">تعليم كمقروء (تمت المراجعة)</button>
                </form>
            @endif
            <a href="{{ route('patients.show', $followUp->patient) }}" class="btn btn-secondary">فتح ملف المريض</a>
            <a href="{{ route('follow-ups.index') }}" class="btn btn-secondary border-transparent">العودة</a>
        </div>
    </div>
</x-app-layout>
