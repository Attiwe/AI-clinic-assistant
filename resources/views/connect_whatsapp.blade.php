<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ربط هاتف العيادة بالواتساب</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-100 p-6 text-center space-y-6">
        
        <!-- Header -->
        <div class="space-y-2">
            <div class="w-16 h-16 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-3xl mx-auto shadow-inner">💬</div>
            <h1 class="text-xl font-bold text-gray-800">ربط واتساب العيادة (محلياً)</h1>
            <p class="text-xs text-gray-500">امسح الرمز ضوئياً للبدء في استقبال وإرسال رسائل المواعيد فوراً من هاتفك الحقيقي.</p>
        </div>

        <!-- Connection Status -->
        <div class="bg-green-50 rounded-xl p-4 border border-green-100 text-sm text-green-800 space-y-1">
            <p class="font-bold">اسم الجلسة: <span class="font-mono text-green-600">{{ $instance }}</span></p>
            <p class="text-xs text-green-700">تم ضبط الـ Webhook تلقائياً لإرسال الرسائل لـ Laravel!</p>
        </div>

        <!-- QR Code Box -->
        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 flex flex-col items-center justify-center relative min-h-[250px]">
            @if(isset($isConnected) && $isConnected)
                <div class="text-emerald-600 space-y-3">
                    <svg class="w-20 h-20 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-lg font-bold">الهاتف متصل بنجاح! ✅</p>
                    <p class="text-sm text-gray-600">رقم العيادة مربوط وجاهز لاستقبال وإرسال رسائل الحجز.</p>
                </div>
            @elseif($qrCodeBase64)
                <img src="{{ $qrCodeBase64 }}" alt="QR Code" class="w-48 h-48 shadow-md rounded-lg border border-white">
                <p class="text-xs text-gray-500 mt-4 animate-pulse">افتح واتساب في هاتفك ➔ الأجهزة المرتبطة ➔ امسح الكود</p>
            @else
                <div class="text-gray-400 space-y-2">
                    <svg class="w-12 h-12 mx-auto animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3 3L22 4" />
                    </svg>
                    <p class="text-sm font-semibold">جارٍ توليد الـ QR Code من سيرفر Evolution...</p>
                </div>
            @endif
        </div>

        <!-- Instructions -->
        <div class="text-right text-xs text-gray-600 space-y-2 bg-gray-50 p-4 rounded-xl border border-gray-100">
            <h3 class="font-bold text-gray-800">📌 طريقة الربط من هاتفك:</h3>
            <ol class="list-decimal list-inside space-y-1 pr-1">
                <li>افتح تطبيق <strong>واتساب</strong> على الهاتف المراد ربطه بالعيادة.</li>
                <li>اضغط على <strong>الإعدادات</strong> (Settings) ➔ <strong>الأجهزة المرتبطة</strong> (Linked Devices).</li>
                <li>اضغط على <strong>ربط جهاز</strong> (Link a Device).</li>
                <li>وجّه كاميرا الهاتف نحو الرمز المربع (QR Code) أعلاه لمسحه.</li>
            </ol>
        </div>

        <!-- Back to Simulator -->
        <div class="pt-2">
            <a href="{{ route('booking.simulator') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold underline">← الذهاب لمحاكي الشات الداخلي للتجربة السريعة</a>
        </div>

    </div>

</body>
</html>
