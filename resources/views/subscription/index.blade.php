<x-app-layout>
    <x-slot name="title">الاشتراك</x-slot>
    <x-slot name="header">إدارة الاشتراك</x-slot>

    <div class="max-w-5xl mx-auto space-y-8">
        
        <!-- Current Status -->
        <div class="card flex flex-col md:flex-row items-center justify-between gap-6 border-blue-100 bg-blue-50/20">
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">حالة الاشتراك الحالي</h3>
                <div class="flex items-center gap-3">
                    @if($user->isOnTrial())
                        <span class="badge bg-amber-100 text-amber-800 text-sm px-3 py-1">فترة تجريبية مجانية</span>
                        <span class="text-gray-600 font-medium">متبقي {{ $user->trialDaysRemaining() }} يوم</span>
                    @else
                        <span class="badge bg-green-100 text-green-800 text-sm px-3 py-1">باقة {{ ucfirst($user->subscription_plan) }}</span>
                        <span class="text-gray-600 font-medium">ينتهي في: {{ $user->subscription_ends_at?->format('Y-m-d') ?? 'غير محدد' }}</span>
                    @endif
                </div>
            </div>
            
            <div class="text-left">
                @if(!$user->isSubscriptionActive())
                    <p class="text-red-600 font-bold mb-2">انتهى اشتراكك. يرجى التجديد لتتمكن من استخدام النظام.</p>
                @endif
            </div>
        </div>

        <!-- Plans -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Basic Plan -->
            <div class="card relative flex flex-col">
                <div class="text-center mb-6">
                    <h3 class="text-lg font-bold text-gray-900">الأساسية</h3>
                    <div class="mt-4 flex items-center justify-center gap-1">
                        <span class="text-3xl font-bold">500</span>
                        <span class="text-gray-500">ج.م / شهر</span>
                    </div>
                </div>
                <ul class="space-y-3 mb-8 flex-1">
                    <li class="flex items-center gap-2 text-sm text-gray-600"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> إدارة مواعيد ومرضى</li>
                    <li class="flex items-center gap-2 text-sm text-gray-600"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> ربط واتساب (إرسال فقط)</li>
                    <li class="flex items-center gap-2 text-sm text-gray-400"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg> <del>مساعد الذكاء الاصطناعي</del></li>
                </ul>
                <button class="btn btn-secondary w-full">اختيار الباقة</button>
            </div>

            <!-- Pro Plan (Recommended) -->
            <div class="card relative flex flex-col border-blue-500 shadow-md transform md:-translate-y-4">
                <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                    <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full">الأكثر شيوعاً</span>
                </div>
                <div class="text-center mb-6 mt-4">
                    <h3 class="text-xl font-bold text-blue-600">الاحترافية</h3>
                    <div class="mt-4 flex items-center justify-center gap-1">
                        <span class="text-4xl font-bold">900</span>
                        <span class="text-gray-500">ج.م / شهر</span>
                    </div>
                </div>
                <ul class="space-y-3 mb-8 flex-1">
                    <li class="flex items-center gap-2 text-sm text-gray-700 font-medium"><svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> جميع ميزات الباقة الأساسية</li>
                    <li class="flex items-center gap-2 text-sm text-gray-700 font-medium"><svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> محادثات واتساب متبادلة</li>
                    <li class="flex items-center gap-2 text-sm text-gray-700 font-medium"><svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> رد آلي بالذكاء الاصطناعي</li>
                    <li class="flex items-center gap-2 text-sm text-gray-700 font-medium"><svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> تحليل متابعات المرضى</li>
                </ul>
                <button class="btn btn-primary w-full text-lg">الترقية الآن</button>
            </div>

            <!-- Clinic Center -->
            <div class="card relative flex flex-col">
                <div class="text-center mb-6">
                    <h3 class="text-lg font-bold text-gray-900">مركز طبي</h3>
                    <div class="mt-4 flex items-center justify-center gap-1">
                        <span class="text-3xl font-bold">1500</span>
                        <span class="text-gray-500">ج.م / شهر</span>
                    </div>
                </div>
                <ul class="space-y-3 mb-8 flex-1">
                    <li class="flex items-center gap-2 text-sm text-gray-600"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> جميع الميزات الاحترافية</li>
                    <li class="flex items-center gap-2 text-sm text-gray-600"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> حسابات لعدة أطباء</li>
                    <li class="flex items-center gap-2 text-sm text-gray-600"><svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> دعم فني مخصص (VIP)</li>
                </ul>
                <button class="btn btn-secondary w-full">تواصل معنا</button>
            </div>
        </div>
    </div>
</x-app-layout>
