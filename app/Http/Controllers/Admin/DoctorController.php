<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::withCount(['patients', 'appointments'])->latest()->paginate(20);

        return view('admin.doctors.index', compact('doctors'));
    }

    public function show(Doctor $doctor)
    {
        $doctor->loadCount(['patients', 'appointments', 'followUps', 'whatsappMessages']);

        return view('admin.doctors.show', compact('doctor'));
    }

    public function toggleActive(Doctor $doctor)
    {
        $doctor->update(['is_active' => ! $doctor->is_active]);

        $status = $doctor->is_active ? 'تفعيل' : 'تعطيل';

        return back()->with('success', "تم {$status} حساب الدكتور {$doctor->name} بنجاح.");
    }

    public function extendTrial(Request $request, Doctor $doctor)
    {
        $request->validate(['days' => 'required|integer|min:1']);

        $currentEnd = $doctor->subscription_ends_at ?? now();
        $newEnd = $currentEnd->addDays($request->days);

        $doctor->update([
            'subscription_ends_at' => $newEnd,
            'subscription_plan' => $doctor->subscription_plan === 'trial' ? 'trial' : $doctor->subscription_plan,
        ]);

        return back()->with('success', "تم تمديد الفترة للدكتور {$doctor->name} لمدة {$request->days} يوم.");
    }

    public function updatePlan(Request $request, Doctor $doctor)
    {
        $request->validate(['plan' => 'required|in:trial,basic,pro,clinic']);

        $planData = ['subscription_plan' => $request->plan];

        // When upgrading from trial, set subscription end date if not set
        if ($request->plan !== 'trial' && ! $doctor->subscription_ends_at) {
            $planData['subscription_ends_at'] = now()->addMonth();
        }

        $doctor->update($planData);

        $planLabels = [
            'trial' => 'تجريبي',
            'basic' => 'أساسي',
            'pro' => 'احترافي',
            'clinic' => 'عيادة متكاملة',
        ];

        return back()->with('success', "تم تغيير الباقة إلى {$planLabels[$request->plan]}.");
    }
}
