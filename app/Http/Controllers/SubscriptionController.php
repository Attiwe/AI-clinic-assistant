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
                    'إضافة حتى فرعين/عيادتين فقط ⚠️',
                    'لا تشمل صيدلية العيادة ❌',
                    'لا تشمل مبيعات العيادة والأدوية ❌',
                    'لا تشمل الاتصال بالصيدليات الخارجية ❌',
                ];
            } elseif ($key === 'pro' || $key === 'clinic') {
                $featuresList = [
                    'جميع مميزات الباقة الأساسية',
                    'إضافة فروع وعيادات غير محدودة',
                    'تفعيل صيدلية العيادة بالكامل ✅',
                    'إدارة مبيعات العيادة ومخازن الأدوية ✅',
                    'الاتصال والربط مع الصيدليات الخارجية ✅',
                    'دعم فني متكامل ومميز',
                ];
            }

            // Avoid adding legacy 'clinic' separately if user is already showing 'pro',
            // or merge them. Let's merge them: if pro is shown, clinic is redundant,
            // but let's check: if $user->subscription_plan is clinic, show it under pro card or let it display normally.
            // Actually, we can skip showing 'clinic' key to avoid duplicate cards on the UI (pro and clinic are identical).
            if ($key === 'clinic') {
                continue;
            }

            $plans[$key] = [
                'name' => $plan['name'],
                'price' => $key === 'trial' ? 'مجاناً' : number_format($plan['prices']['monthly']).' ج.م',
                'period' => $key === 'trial' ? '14 يوم' : 'شهرياً',
                'prices' => $plan['prices'],
                'original_prices' => $plan['original_prices'] ?? null,
                'features' => $featuresList,
                'max_branches' => $plan['max_branches'],
                'highlight' => ($key === 'pro') ? ($user->subscription_plan === 'pro' || $user->subscription_plan === 'clinic') : ($user->subscription_plan === $key),
                'badge' => (($key === 'pro') && ($user->subscription_plan === 'pro' || $user->subscription_plan === 'clinic')) || ($user->subscription_plan === $key) ? 'خطتك الحالية' : null,
            ];
        }

        return view('subscription.index', compact('user', 'plans'));
    }
}
