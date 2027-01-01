<x-app-layout>
    <x-slot name="title">رسائل المرضى</x-slot>
    <x-slot name="header">صندوق محادثات المرضى المحوّلة للموظفين</x-slot>
<div class="container mx-auto px-4 py-6" dir="rtl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">صندوق محادثات المرضى</h1>
        <p class="mt-1 text-sm text-gray-500">المحادثات التي تم تحويلها من المساعد الذكي إلى موظفي العيادة.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl bg-green-50 p-3 text-green-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl bg-red-50 p-3 text-red-700">{{ session('error') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($conversations as $conversation)
            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-gray-900">{{ $conversation->patient?->name ?? 'مريض غير معروف' }}</h2>
                        <p class="text-sm text-gray-500">{{ $conversation->patient?->phone }}</p>
                        <p class="mt-2 text-sm text-amber-700">سبب التحويل: {{ $conversation->escalation_reason ?: 'طلب مساعدة بشرية' }}</p>
                    </div>
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">بانتظار موظف العيادة</span>
                </div>

                <div class="my-4 max-h-72 space-y-2 overflow-y-auto rounded-xl bg-gray-50 p-3">
                    @foreach(($conversation->messages ?? []) as $message)
                        <div class="max-w-[90%] rounded-xl p-3 {{ in_array($message['role'] ?? '', ['staff', 'doctor', 'assistant']) ? 'mr-auto bg-blue-50 text-blue-900' : 'ml-auto bg-white text-gray-800 border border-gray-100' }}">
                            <div class="mb-1 text-xs font-bold">{{ match($message['role'] ?? '') { 'staff' => 'موظف العيادة', 'doctor' => 'الدكتور', 'assistant' => 'المساعد الذكي', default => 'المريض' } }}</div>
                            <p class="whitespace-pre-wrap text-sm">{{ $message['content'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('receptionist-inbox.reply', $conversation) }}" class="flex flex-col gap-3">
                    @csrf
                    <textarea name="reply" rows="2" required maxlength="2000" class="w-full rounded-xl border border-gray-300 p-3" placeholder="اكتب ردك للمريض..."></textarea>
                    <div class="flex flex-wrap gap-2">
                        <button class="rounded-xl bg-blue-600 px-5 py-2 text-white">إرسال عبر واتساب</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('receptionist-inbox.close', $conversation) }}" class="mt-2">
                    @csrf
                    <button class="rounded-xl border border-gray-300 px-4 py-2 text-sm text-gray-700">إنهاء المحادثة</button>
                </form>
            </section>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">لا توجد محادثات تحتاج تدخلًا بشريًا حاليًا.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $conversations->links() }}</div>
</div>
</x-app-layout>
