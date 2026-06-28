<?php

namespace App\Http\Controllers;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $plansConfig = config('subscriptions.plans');

        $plans = [];
        foreach ($plansConfig as $key => $plan) {
            // Check if trial and user is not on trial, skip it
            if ($key === 'trial' && ! $user->isOnTrial()) {
                continue;
            }

            // Map features to readable Arabic descriptions for UI
            $featuresList = [];
            if ($key === 'trial') {
                $featuresList = [
                    'جميع المميزات مفعلة بالكامل',
                    'صيدلية العيادة والمبيعات مفعلة',
                    'الربط بالصيدليات الخارجية',
                    'إدارة الفروع والعيادات بلا حدود',
                    'متابعة الحالات المرضية بالذكاء الاصطناعي',
                ];
            } elseif ($key === 'basic') {
                $featuresList = [
                    'إدارة المرضى والمواعيد',
                    'التقارير الطبية والروشتات الإلكترونية',
                    'إضافة فرع/عيادة واحدة فقط ⚠️',
                    'ربط صيدلية واحدة فقط ⚠️',
                    'لا تشمل صيدلية العيادة ❌',
                    'لا تشمل مبيعات العيادة والأدوية ❌',
                    'لا تشمل الاتصال بالصيدليات الخارجية ❌',
                ];
            } elseif ($key === 'pro') {
                $featuresList = [
                    'جميع مميزات باقة Starter',
                    'إضافة حتى فرعين/عيادتين ⚠️',
                    'ربط حتى صيدليتين ⚠️',
                    'تفعيل صيدلية العيادة بالكامل ✅',
                    'إدارة مبيعات العيادة ومخازن الأدوية ✅',
                    'الاتصال والربط مع الصيدليات الخارجية ✅',
                    'دعم فني متكامل ومميز',
                ];
            } elseif ($key === 'clinic') {
                $featuresList = [
                    'جميع مميزات باقة Pro',
                    'إضافة فروع وعيادات غير محدودة ✅',
                    'ربط صيدليات غير محدودة ✅',
                    'تفعيل صيدلية العيادة بالكامل ✅',
                    'إدارة مبيعات العيادة ومخازن الأدوية ✅',
                    'الاتصال والربط مع الصيدليات الخارجية ✅',
                    'دعم فني متكامل ومميز VIP',
                ];
            }

            $plans[$key] = [
                'name' => $plan['name'],
                'price' => $key === 'trial' ? 'مجاناً' : number_format($plan['prices']['monthly']).' ج.م',
                'period' => $key === 'trial' ? '14 يوم' : 'شهرياً',
                'prices' => $plan['prices'],
                'original_prices' => $plan['original_prices'] ?? null,
                'features' => $featuresList,
                'max_branches' => $plan['max_branches'],
                'max_pharmacies' => $plan['max_pharmacies'],
                'highlight' => ($key === 'pro') ? ($user->subscription_plan === 'pro') : (($key === 'clinic') ? ($user->subscription_plan === 'clinic') : ($user->subscription_plan === $key)),
                'badge' => ($user->subscription_plan === $key || ($key === 'pro' && $user->subscription_plan === 'pro') || ($key === 'clinic' && $user->subscription_plan === 'clinic')) ? 'خطتك الحالية' : null,
            ];
        }

        return view('subscription.index', compact('user', 'plans'));
    }
}
