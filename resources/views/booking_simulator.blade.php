<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محاكي الحجز الذكي - Smart Booking Simulator</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
    </style>
</head>
  <body class="min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100 flex flex-col h-[700px]">
        
        <!-- Header -->
        <div class="bg-emerald-600 text-white p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center font-bold text-lg">🤖</div>
            <div>
                <h1 class="font-bold text-base leading-tight">مساعد الحجز الذكي (تجربة محاكاة)</h1>
                <p class="text-xs text-emerald-100">عيادة: {{ $doctor->clinic_name }} | الطبيب: {{ $doctor->name }}</p>
            </div>
            <div class="mr-auto">
                <span class="inline-flex items-center rounded-full bg-emerald-700 px-2 py-1 text-xs font-medium text-emerald-100 ring-1 ring-inset ring-emerald-500/20">نشط الآن</span>
            </div>
        </div>

        <!-- System state banner -->
        <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 text-xs text-gray-600 flex justify-between">
            <span>المريض: <strong class="text-gray-800">{{ $patient->name }} ({{ $patient->phone }})</strong></span>
            <span>حالة الجلسة: <strong class="text-blue-600">{{ $sessionState }}</strong></span>
        </div>

        <!-- Chat Area -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-[#efeae2]" id="chat-messages">
            
            <!-- System Welcome -->
            <div class="flex justify-center">
                <span class="bg-white/80 text-gray-500 text-[11px] px-3 py-1 rounded-full shadow-sm border border-gray-200/50">
                    تم فتح محادثة تجريبية لمحاكاة الواتساب للعيادة.
                </span>
            </div>

            <!-- Pre-populated messages or history -->
            @foreach($history as $msg)
                <div class="flex {{ $msg->direction === 'inbound' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[80%] rounded-lg p-3 shadow-sm text-sm relative {{ $msg->direction === 'inbound' ? 'bg-[#d9fdd3] text-gray-800 rounded-tr-none' : 'bg-white text-gray-800 rounded-tl-none' }}">
                        <p class="whitespace-pre-line">{!! e($msg->content) !!}</p>
                        <span class="text-[9px] text-gray-400 block text-left mt-1">{{ $msg->created_at->format('h:i A') }}</span>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- Quick Suggestions -->
        <div class="p-2 bg-gray-50 border-t border-gray-200 flex flex-wrap gap-2 justify-center">
            <button onclick="sendQuick('احجز لي موعد')" class="text-xs bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold px-3 py-1.5 rounded-full border border-emerald-200 transition">احجز لي موعد 📅</button>
            <button onclick="sendQuick('1')" class="text-xs bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold px-3 py-1.5 rounded-full border border-blue-200 transition">رقم 1 🔢</button>
            <button onclick="sendQuick('نعم')" class="text-xs bg-green-50 hover:bg-green-100 text-green-700 font-semibold px-3 py-1.5 rounded-full border border-green-200 transition">نعم (تأكيد) ✅</button>
            <button onclick="sendQuick('لا')" class="text-xs bg-red-50 hover:bg-red-100 text-red-700 font-semibold px-3 py-1.5 rounded-full border border-red-200 transition">لا (إلغاء) ❌</button>
            <form method="POST" action="{{ route('booking.simulator.reset') }}" class="inline">
                @csrf
                <button type="submit" class="text-xs bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1.5 rounded-full transition">إعادة ضبط 🔄</button>
            </form>
        </div>

        <!-- Input Area -->
        <form method="POST" action="{{ route('booking.simulator.send') }}" class="p-3 bg-[#f0f2f5] border-t border-gray-200 flex gap-2">
            @csrf
            <input 
                type="text" 
                id="message-input"
                name="message" 
                placeholder="اكتب رسالة كأنك مريض..." 
                required 
                autocomplete="off"
                class="flex-1 bg-white border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
            >
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-full p-2.5 flex items-center justify-center transition shadow-sm">
                <svg class="w-5 h-5 transform rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </form>

    </div>

    <script>
        // Scroll chat to bottom
        const chat = document.getElementById('chat-messages');
        chat.scrollTop = chat.scrollHeight;

        // Quick send utility
        function sendQuick(text) {
            document.getElementById('message-input').value = text;
            document.getElementById('message-input').form.submit();
        }

        // Focus input on load
        document.getElementById('message-input').focus();
    </script>
</body>
</html>
