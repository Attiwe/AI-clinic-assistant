<x-app-layout>
    <x-slot name="title">مراجعة المتابعة</x-slot>
    <x-slot name="header">مراجعة رد المريض</x-slot>

    <div class="card max-w-3xl mx-auto">
        <div class="flex items-center gap-4 border-b pb-4 mb-6">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl font-bold">
                {{ mb_substr($followUp->patient->name ?? '؟', 0, 1) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $followUp->patient->name ?? 'مريض محذوف' }}</h2>
                <div class="flex items-center gap-3 text-xs text-gray-500 mt-1 flex-wrap">
                    <span>موعد الإرسال: {{ $followUp->scheduled_at->format('Y-m-d h:i A') }}</span>
                    <span>•</span>
                    @if($followUp->computed_expires_at)
                        <span class="{{ $followUp->isExpired() ? 'text-rose-600 font-bold' : 'text-emerald-700 font-semibold' }}">
                            {{ $followUp->isExpired() ? '⏰ انتهت فترة المتابعة' : '⏳ سارية حتى ' . $followUp->computed_expires_at->format('Y-m-d') . ' (متبقي ' . $followUp->remaining_days . ' يوم)' }}
                        </span>
                    @endif
                </div>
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

            {{-- ── Patient Portal AI Conversations & Doctor Reply UI ── --}}
            @if($followUp->aiConversations->isNotEmpty())
                <div class="border-t pt-6 mt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span>💬</span> محادثات المريض مع المساعد الذكي
                    </h3>
                    
                    @foreach($followUp->aiConversations as $conversation)
                        <div class="bg-slate-50 rounded-xl border border-gray-100 p-4 mb-4">
                            <div class="flex justify-between items-center mb-3 pb-2 border-b border-gray-200/60">
                                <span class="text-xs font-bold text-gray-500">محادثة #{{ $loop->iteration }} - بدءاً من {{ $conversation->created_at?->format('Y-m-d h:i A') }}</span>
                                <div class="flex items-center gap-2">
                                    @if($conversation->escalated_to_human)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            ⚠️ تم التصعيد للطبيب
                                        </span>
                                    @endif
                                    @if($conversation->doctor_replied)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ✅ تم رد الطبيب
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if($conversation->escalation_reason && $conversation->escalated_to_human)
                                <div class="bg-amber-50 text-amber-905 border border-amber-150 rounded-lg p-3 text-xs mb-3 font-semibold">
                                    سبب التصعيد: {{ $conversation->escalation_reason }}
                                </div>
                            @endif

                            {{-- Message Bubbles --}}
                            <div class="space-y-3 max-h-96 overflow-y-auto p-3 mb-4 bg-white rounded-lg border border-gray-100 shadow-inner" style="display: flex; flex-direction: column; gap: 12px;">
                                @forelse($conversation->messages ?? [] as $msg)
                                    <div style="display: flex; flex-direction: column; align-items: {{ $msg['role'] === 'user' ? 'flex-start' : 'flex-end' }};">
                                        <div class="rounded-xl px-4 py-2 text-sm shadow-xs" style="max-width: 85%;
                                            {{ $msg['role'] === 'user' ? 'background-color: #f1f5f9; color: #1e293b; border-bottom-right-radius: 2px;' : 
                                               ($msg['role'] === 'doctor' ? 'background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: #065f46; border: 1px solid #a7f3d0; border-bottom-left-radius: 2px; font-weight: 500;' : 
                                               'background-color: #e0f2fe; color: #0369a1; border-bottom-left-radius: 2px;') }}">
                                            <div style="font-size: 10px; font-weight: 700; opacity: 0.6; margin-bottom: 4px;">
                                                {{ $msg['role'] === 'user' ? 'المريض' : ($msg['role'] === 'doctor' ? 'د. ' . $followUp->doctor->name : 'المساعد الذكي') }}
                                            </div>
                                            <p style="margin: 0; line-height: 1.5; white-space: pre-wrap;">{{ $msg['content'] }}</p>
                                        </div>
                                        <span style="font-size: 9px; color: #94a3b8; margin-top: 4px; padding: 0 4px;">
                                            {{ isset($msg['timestamp']) ? \Carbon\Carbon::parse($msg['timestamp'])->diffForHumans() : '' }}
                                        </span>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-400 italic text-center py-4">لا توجد رسائل في هذه المحادثة.</p>
                                @endforelse
                            </div>

                            {{-- Reply Input --}}
                            <form action="{{ route('ai-conversations.doctor-reply', $conversation) }}" method="POST" class="mt-3">
                                @csrf
                                <div class="flex flex-col gap-2">
                                    <label for="reply_{{ $conversation->id }}" class="text-xs font-bold text-gray-700 flex items-center justify-between">
                                        <span>رد الطبيب المباشر للمريض في الشات:</span>
                                        @if($conversation->doctor_replied)
                                            <span class="text-[10px] text-emerald-600 font-semibold">✓ قمت بالرد سابقاً ويمكنك إضافة ردود جديدة</span>
                                        @endif
                                    </label>
                                    <div class="flex gap-2">
                                        <textarea 
                                            id="reply_{{ $conversation->id }}" 
                                            name="reply" 
                                            rows="2" 
                                            required 
                                            placeholder="اكتب ردك المباشر هنا... سيظهر فوراً للمريض في نافذة محادثة المساعد الذكي ✉️"
                                            class="flex-1 rounded-xl border border-gray-300 p-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-white shadow-xs"
                                        ></textarea>
                                        <button type="submit" class="btn btn-primary bg-emerald-600 hover:bg-emerald-700 border-transparent px-5 self-end shrink-0 h-11 flex items-center justify-center font-bold text-white text-sm rounded-xl shadow-sm cursor-pointer transition-all hover:scale-[1.02]">
                                            إرسال الرد ✉️
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-8 flex items-center gap-3 pt-4 border-t flex-wrap">
            <button type="button"
                    onclick="openExtendModal('{{ route('follow-ups.extend', $followUp) }}', '{{ $followUp->patient?->name ?? 'المريض' }}', '{{ $followUp->computed_expires_at ? ($followUp->isExpired() ? 'منتهية' : 'سارية حتى ' . $followUp->computed_expires_at->format('Y-m-d')) : 'سارية' }}')"
                    class="btn bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200 font-extrabold flex items-center gap-1.5 transition-all shadow-xs cursor-pointer">
                <x-icon name="clock" class="w-4 h-4" /> تمديد مدة المتابعة
            </button>
            @if($followUp->requires_doctor_review)
                <form action="{{ route('follow-ups.review', $followUp) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary px-8">تعليم كمقروء (تمت المراجعة)</button>
                </form>
            @endif
            @if($followUp->patient)
                <a href="{{ route('patients.show', $followUp->patient) }}" class="btn btn-secondary">فتح ملف المريض</a>
            @endif
            <a href="{{ route('follow-ups.index') }}" class="btn btn-secondary border-transparent">العودة</a>
        </div>
    </div>
</x-app-layout>
