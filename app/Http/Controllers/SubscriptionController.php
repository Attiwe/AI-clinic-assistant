<?php

namespace App\Http\Controllers;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $plans = [
            'trial' => [
                'name' => 'تجريبي',
                'price' => 'مجاناً',
                'period' => '14 يوم',
                'features' => [
                    'حتى 10 مرضى',
                    'حتى 30 موعد شهرياً',
                    'متابعات أساسية',
                    'دعم عبر البريد الإلكتروني',
                ],
                'highlight' => $user->subscription_plan === 'trial',
                'badge' => $user->subscription_plan === 'trial' ? 'الخطة الحالية' : null,
            ],
            'basic' => [
                'name' => 'أساسي',
                'price' => '299 ج.م',
                'period' => 'شهرياً',
                'features' => [
                    'مرضى غير محدود',
                    'حتى 100 موعد شهرياً',
                    'متابعات واتساب تلقائية',
                    'تقارير وتحليلات أساسية',
                    'دعم عبر الواتساب',
                ],
                'highlight' => $user->subscription_plan === 'basic',
                'badge' => $user->subscription_plan === 'basic' ? 'خطتك الحالية' : null,
            ],
            'pro' => [
                'name' => 'احترافي',
                'price' => '599 ج.م',
                'period' => 'شهرياً',
                'features' => [
                    'مرضى غير محدود',
                    'مواعيد غير محدودة',
                    'متابعات واتساب تلقائية',
                    'ردود ذكاء اصطناعي',
                    'ملخصات ذكية للمرضى',
                    'تقارير وتحليلات متقدمة',
                    'دعم فني متميز',
                ],
                'highlight' => $user->subscription_plan === 'pro',
                'badge' => $user->subscription_plan === 'pro' ? 'خطتك الحالية' : null,
            ],
            'clinic' => [
                'name' => 'عيادة متكاملة',
                'price' => '1,499 ج.م',
                'period' => 'شهرياً',
                'features' => [
                    'مرضى غير محدود',
                    'مواعيد غير محدودة',
                    'متابعات واتساب تلقائية',
                    'ردود ذكاء اصطناعي متقدمة',
                    'ملخصات ذكية مع تحليل مخاطر',
                    'حسابات متعددة للأطباء',
                    'تقارير متقدمة للمجموعة',
                    'دعم فني VIP',
                    'استشارة مخصصة للتطبيق',
                ],
                'highlight' => $user->subscription_plan === 'clinic',
                'badge' => $user->subscription_plan === 'clinic' ? 'خطتك الحالية' : null,
            ],
        ];

        return view('subscription.index', compact('user', 'plans'));
    }
}
